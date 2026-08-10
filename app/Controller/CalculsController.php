<?php
App::uses('AppController', 'Controller');

class CalculsController extends AppController
{
    function calculs()
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $this->requestAction('refplannings/system_mise_ajour_planing');

        $db = $this->Calcul->getDataSource();
        $db->execute('SET SESSION unique_checks = 0');
        $db->execute('SET SESSION foreign_key_checks = 0');
        $db->execute('SET autocommit = 0');

        $this->_loadCalculsModels();
        list($date_debut, $date_fin, $date_debut_load, $date_fin_plus2) = $this->_calculsDateRange();
        $allUserIds = $this->_calculsAllUserIds();
        $refBreaks  = $this->_calculsRefBreaks();

        $this->Calcul->deleteAll([
            'Calcul.date >=' => $date_debut,
            'Calcul.date <=' => $date_fin,
            'Calcul.valide'  => 0
        ], false);

        $BATCH_SIZE = 200;
        $totalUsers = count($allUserIds);
        for ($offset = 0; $offset < $totalUsers; $offset += $BATCH_SIZE) {
            $batchIds = array_slice($allUserIds, $offset, $BATCH_SIZE);
            if (empty($batchIds)) break;
            $this->_runUserBatch($batchIds, $date_debut, $date_fin, $date_debut_load, $date_fin_plus2, $refBreaks);
            gc_collect_cycles();
        }

        $db->execute('COMMIT');
        $db->execute('SET autocommit = 1');
        $db->execute('SET SESSION foreign_key_checks = 1');
        $db->execute('SET SESSION unique_checks = 1');

        $this->set('anomalies', []);
    }

    /**
     * JSON: start Générer — planning update + wipe old calculs + return user total
     */
    public function progress_init()
    {
        $this->autoRender = false;
        $this->response->type('application/json');
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        try {
            $this->requestAction('refplannings/system_mise_ajour_planing');

            $this->_loadCalculsModels();
            list($date_debut, $date_fin, $date_debut_load, $date_fin_plus2) = $this->_calculsDateRange();
            $allUserIds = $this->_calculsAllUserIds();
            $total = count($allUserIds);

            $this->Calcul->deleteAll([
                'Calcul.date >=' => $date_debut,
                'Calcul.date <=' => $date_fin,
                'Calcul.valide'  => 0
            ], false);

            $this->Session->write('CalculsProgress', [
                'date_debut'      => $date_debut,
                'date_fin'        => $date_fin,
                'date_debut_load' => $date_debut_load,
                'date_fin_plus2'  => $date_fin_plus2,
                'total'           => $total,
                'batch_size'      => 100,
            ]);

            echo json_encode([
                'success'    => true,
                'total'      => $total,
                'batch_size' => 100,
                'date_debut' => $date_debut,
                'date_fin'   => $date_fin,
                'message'    => 'Planning OK — démarrage des calculs',
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * JSON: process one user batch — returns Users done/total (%)
     */
    public function progress_batch()
    {
        $this->autoRender = false;
        $this->response->type('application/json');
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $state = $this->Session->read('CalculsProgress');
        if (empty($state) || empty($state['total'])) {
            echo json_encode(['success' => false, 'message' => 'Session expirée — relancez Générer']);
            return;
        }

        $offset    = isset($this->request->data['offset']) ? (int)$this->request->data['offset'] : 0;
        $BATCH     = !empty($state['batch_size']) ? (int)$state['batch_size'] : 100;
        $total     = (int)$state['total'];

        if ($offset < 0) $offset = 0;
        if ($offset >= $total) {
            echo json_encode([
                'success'  => true,
                'done'     => $total,
                'total'    => $total,
                'percent'  => 100,
                'finished' => true,
            ]);
            return;
        }

        try {
            $this->_loadCalculsModels();
            $refBreaks = $this->_calculsRefBreaks();

            $batchUsers = $this->User->find('all', [
                'conditions' => ['User.archive' => '1'],
                'fields'     => ['User.id'],
                'order'      => ['User.id' => 'ASC'],
                'limit'      => $BATCH,
                'offset'     => $offset,
                'recursive'  => -1,
            ]);
            $batchIds = Hash::extract($batchUsers, '{n}.User.id');
            unset($batchUsers);

            if (!empty($batchIds)) {
                $this->_runUserBatch(
                    $batchIds,
                    $state['date_debut'],
                    $state['date_fin'],
                    $state['date_debut_load'],
                    $state['date_fin_plus2'],
                    $refBreaks
                );
            }

            $done = min($offset + $BATCH, $total);
            $percent = $total > 0 ? (int)round(($done / $total) * 100) : 100;
            $finished = ($done >= $total);

            if ($finished) {
                $this->Session->delete('CalculsProgress');
            }

            echo json_encode([
                'success'  => true,
                'done'     => $done,
                'total'    => $total,
                'percent'  => $percent,
                'finished' => $finished,
                'next_offset' => $done,
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    private function _loadCalculsModels()
    {
        $this->loadModel('User');
        $this->loadModel('Pointage');
        $this->loadModel('Planing');
        $this->loadModel('Refplanning');
        $this->loadModel('Tache');
        $this->loadModel('Calcul');
    }

    private function _calculsDateRange()
    {
        $date_debut = date('Y-m-d', strtotime('-3 days'));
        $date_fin   = date('Y-m-d');
        $date_debut_load = date('Y-m-d', strtotime($date_debut . ' -2 days')) . ' 00:00:00';
        $date_fin_plus2  = $date_fin . ' 23:59:59';
        return [$date_debut, $date_fin, $date_debut_load, $date_fin_plus2];
    }

    private function _calculsAllUserIds()
    {
        $this->User->recursive = -1;
        $allUsers = $this->User->find('all', [
            'conditions' => ['User.archive' => '1'],
            'fields'     => ['User.id'],
            'order'      => ['User.id' => 'ASC'],
        ]);
        $ids = Hash::extract($allUsers, '{n}.User.id');
        unset($allUsers);
        return $ids;
    }

    private function _calculsRefBreaks()
    {
        $allRefs   = $this->Refplanning->find('all', ['recursive' => -1]);
        $refBreaks = [];
        foreach ($allRefs as $ref)
            $refBreaks[(int)$ref['Refplanning']['id']] = (int)$ref['Refplanning']['break'];
        unset($allRefs);
        return $refBreaks;
    }

    /**
     * Process one batch of user IDs (shifts + calcul inserts + tache updates)
     */
    private function _runUserBatch($batchIds, $date_debut, $date_fin, $date_debut_load, $date_fin_plus2, $refBreaks)
    {
        if (empty($batchIds)) return;

        $toInsert = [];
        $toTache  = [];

        $batchPlanings = $this->Planing->find('all', [
            'conditions' => [
                'Planing.user_id' => $batchIds,
                'Planing.date >=' => $date_debut,
                'Planing.date <=' => $date_fin_plus2
            ],
            'recursive' => -1,
            'order'     => ['Planing.user_id', 'Planing.date ASC']
        ]);
        $planingsByUser = [];
        foreach ($batchPlanings as $p)
            $planingsByUser[$p['Planing']['user_id']][] = $p['Planing'];
        unset($batchPlanings);

        $batchPointages = $this->Pointage->find('all', [
            'conditions' => [
                'Pointage.user_id' => $batchIds,
                'Pointage.archive' => 1,
                'Pointage.date >=' => $date_debut_load,
                'Pointage.date <=' => $date_fin_plus2
            ],
            'fields'    => ['Pointage.user_id', 'Pointage.date', 'Pointage.etat', 'Pointage.add_by'],
            'recursive' => -1,
            'order'     => ['Pointage.user_id', 'Pointage.date ASC']
        ]);

        $DEDUP_SECONDS = 180;
        $punchesByUser = [];
        $rawByUser     = [];
        foreach ($batchPointages as $p) {
            $uid = (int)$p['Pointage']['user_id'];
            $rawByUser[$uid][] = [
                $p['Pointage']['date'],
                $p['Pointage']['add_by']
            ];
        }
        unset($batchPointages);

        // Dedup only — pairing is decided later from planning type (J vs N)
        foreach ($rawByUser as $uid => $pointages) {
            $clean  = [];
            $lastTs = null;
            foreach ($pointages as $ptg) {
                $ts = strtotime($ptg[0]);
                if ($lastTs !== null && ($ts - $lastTs) < $DEDUP_SECONDS)
                    continue;
                $clean[] = [
                    'datetime' => $ptg[0],
                    'ts'       => $ts,
                    'date'     => substr($ptg[0], 0, 10),
                    'time'     => substr($ptg[0], 11, 8),
                    'manual'   => ($ptg[1] !== null) ? 1 : 0
                ];
                $lastTs = $ts;
            }
            foreach ($clean as $pt) {
                $punchesByUser[$uid][$pt['date']][] = $pt;
            }
        }
        unset($rawByUser);

        $batchTaches = $this->Tache->find('all', [
            'conditions' => [
                'Tache.user_id'       => $batchIds,
                'Tache.date_tache >=' => $date_debut,
                'Tache.date_tache <=' => $date_fin
            ],
            'recursive' => -1
        ]);
        $tachesByUser = [];
        foreach ($batchTaches as $t)
            $tachesByUser[$t['Tache']['user_id']][$t['Tache']['date_tache']] = 1;
        unset($batchTaches);

        $batchValid = $this->Calcul->find('all', [
            'conditions' => [
                'Calcul.user_id' => $batchIds,
                'Calcul.date >=' => $date_debut,
                'Calcul.date <=' => $date_fin,
                'Calcul.valide'  => 1
            ],
            'fields'    => ['Calcul.user_id', 'Calcul.date', 'Calcul.type'],
            'recursive' => -1
        ]);
        $validCalcByUser = [];
        foreach ($batchValid as $c)
            $validCalcByUser[$c['Calcul']['user_id']][$c['Calcul']['date']][$c['Calcul']['type']] = 1;
        unset($batchValid);

        foreach ($batchIds as $uid) {
            $rawPlanings = isset($planingsByUser[$uid])  ? $planingsByUser[$uid]  : [];
            $punches     = isset($punchesByUser[$uid])   ? $punchesByUser[$uid]   : [];
            $taches      = isset($tachesByUser[$uid])    ? $tachesByUser[$uid]    : [];
            $validCalcs  = isset($validCalcByUser[$uid]) ? $validCalcByUser[$uid] : [];

            $planings    = [];
            $planings_rh = [];
            foreach ($rawPlanings as $p) {
                $planings[$p['date']][] = $p;
                if ($p['refplanning_id'] == null)
                    $planings_rh[$p['date']] = $p;
            }

            foreach ($planings_rh as $date => $planingrh) {
                if (isset($validCalcs[$date])) continue;
                $toInsert[] = [
                    'user_id'              => $uid,
                    'date'                 => $date,
                    'heure_entree'         => null,
                    'heure_sortie'         => null,
                    'duree_minutes'        => 0,
                    'duree_heures_minutes' => '0h 0m',
                    'planing_id'           => $planingrh['id'],
                    'heure_debut_planing'  => $planingrh['heure_debut1'],
                    'heure_fin_planing'    => $planingrh['heure_fin1'],
                    'type'                 => $planingrh['type'],
                    'refplanning_id'       => null,
                ];
            }

            foreach ($planings as $date => $dayPlanings) {
                foreach ($dayPlanings as $planing) {
                    if (isset($validCalcs[$date][$planing['type']])) continue;

                    $shift = $this->_resolveShiftFromPlanning($punches, $date, $planing);
                    if (empty($shift) || empty($shift['in']) || empty($shift['out'])) continue;

                    $entry_time = $shift['in'];
                    $exit_time  = $shift['out'];
                    $manual     = $shift['manual'] ?? 0;

                    $d = [];
                    $d['user_id']              = $uid;
                    $d['date']                 = $date;
                    $d['manual']               = $manual ? 1 : null;
                    $d['heure_entree']         = $entry_time;
                    $d['heure_sortie']         = $exit_time;
                    $d['planing_id']           = $planing['id'];
                    $d['heure_debut_planing']  = $planing['heure_debut1'];
                    $d['heure_fin_planing']    = $planing['heure_fin1'];
                    $d['type']                 = $planing['type'];
                    $d['refplanning_id']       = $planing['refplanning_id'];
                    $d['duree_minutes']        = $this->system_calculs_def_heures($entry_time, $exit_time);
                    $d['duree_heures_minutes'] = floor($d['duree_minutes'] / 60) . 'h ' . ($d['duree_minutes'] % 60) . 'm';
                    $d['def_entrer']           = $this->system_diff_minutes_pour_planing($entry_time, $planing['heure_debut1']);
                    $d['def_sortie']           = $this->system_diff_minutes_pour_planing($exit_time, $planing['heure_fin1']);
                    $d['def_entrer_retard']    = $d['def_entrer'] < 0 ? $d['def_entrer'] : 0;
                    $d['def_sortie_enticipe']  = $d['def_sortie'] > 0 ? $d['def_sortie'] : 0;

                    $today             = date('Y-m-d');
                    $planning_start_ts = strtotime($today . ' ' . $d['heure_debut_planing']);
                    $planning_end_ts   = strtotime($today . ' ' . $d['heure_fin_planing']);
                    $arrival_ts        = strtotime($today . ' ' . $entry_time);
                    $exit_ts           = strtotime($today . ' ' . $exit_time);

                    if ($planning_end_ts <= $planning_start_ts) $planning_end_ts += 86400;
                    if ($exit_ts < $arrival_ts)                 $exit_ts         += 86400;
                    if ($exit_ts < $planning_start_ts && $exit_ts < strtotime($today . ' 12:00:00'))
                        $exit_ts += 86400;

                    $heure_pratique = $this->system_calculs_heures_pratiques_tolerees(
                        $arrival_ts,
                        $exit_ts,
                        $planning_start_ts,
                        $planning_end_ts
                    );

                    $effective_start = ($arrival_ts <= $planning_start_ts)
                        ? $d['heure_debut_planing'] : $entry_time;
                    $raw_pratique = $this->system_calculs_def_heures($effective_start, $exit_time);

                    $d['heures_sup'] = ($exit_ts > $planning_end_ts)
                        ? (int)round(($exit_ts - $planning_end_ts) / 60) : 0;

                    $break_minutes = isset($refBreaks[(int)$planing['refplanning_id']])
                        ? $refBreaks[(int)$planing['refplanning_id']] : 0;

                    $total_minutes_raw = (int)round($raw_pratique);
                    if ($total_minutes_raw > 720) {
                        $d['excess_hours'] = $total_minutes_raw - 720;
                    } else {
                        $d['excess_hours'] = 0;
                    }

                    $capped_minutes = max(0, (int)round($heure_pratique) - $break_minutes);
                    if ($capped_minutes > 720) {
                        $capped_minutes = 720;
                    }
                    $d['heures_pratiques'] = round($capped_minutes / 60, 4);
                    $hh = floor($capped_minutes / 60);
                    $mm = $capped_minutes % 60;
                    $d['heures_pratiques_str'] = str_pad($hh, 2, '0', STR_PAD_LEFT) . ':' . str_pad($mm, 2, '0', STR_PAD_LEFT);

                    $toInsert[] = $d;

                    if (isset($taches[$date])) {
                        $worked_minutes = (int)round($heure_pratique);
                        $tache_minutes  = ($worked_minutes <= 300) ? $worked_minutes : 720;
                        $tache_minutes  = max(0, $tache_minutes - $break_minutes);
                        $th = floor($tache_minutes / 60);
                        $tm = $tache_minutes % 60;
                        $toTache[] = [
                            'user_id'              => $uid,
                            'date'                 => $date,
                            'heures_pratiques'     => round($tache_minutes / 60, 4),
                            'heures_pratiques_str' => str_pad($th, 2, '0', STR_PAD_LEFT) . ':' . str_pad($tm, 2, '0', STR_PAD_LEFT),
                        ];
                    }

                    if (count($toInsert) >= 500) {
                        $this->_bulkInsertCalculs($toInsert);
                        $toInsert = [];
                    }
                }
            }
        }

        unset($planingsByUser, $punchesByUser, $tachesByUser, $validCalcByUser);

        if (!empty($toInsert)) {
            $this->_bulkInsertCalculs($toInsert);
        }

        foreach ($toTache as $t) {
            $this->Calcul->updateAll(
                [
                    'Calcul.tache'                => 1,
                    'Calcul.heures_pratiques'     => $t['heures_pratiques'],
                    'Calcul.heures_pratiques_str' => "'" . $t['heures_pratiques_str'] . "'",
                    'Calcul.excess_hours'         => 0
                ],
                ['Calcul.user_id' => $t['user_id'], 'Calcul.date' => $t['date']]
            );
        }
    }

    /**
     * Night if type N/NUIT, or planning crosses midnight, or start >= 18:00
     */
    private function _isNightPlanning($planing)
    {
        $type = strtoupper(trim((string)($planing['type'] ?? '')));
        if ($type === 'N' || $type === 'NUIT') {
            return true;
        }

        $start = trim(str_replace('h', ':', (string)($planing['heure_debut1'] ?? '')));
        $end   = trim(str_replace('h', ':', (string)($planing['heure_fin1'] ?? '')));
        if ($start === '' || $end === '') {
            return false;
        }
        if (strlen($start) === 5) $start .= ':00';
        if (strlen($end) === 5) $end .= ':00';

        $tsStart = strtotime('2000-01-01 ' . $start);
        $tsEnd   = strtotime('2000-01-01 ' . $end);
        if ($tsStart === false || $tsEnd === false) {
            return false;
        }
        if ($tsEnd <= $tsStart) {
            return true;
        }
        return ($start >= '18:00:00');
    }

    /**
     * Resolve IN/OUT from punches using planning type.
     * J: same-day morning IN + later OUT
     * N: evening IN (>=17:00) + next morning OUT (<12:00)
     */
    private function _resolveShiftFromPlanning($punchesByDate, $date, $planing)
    {
        $isNight = $this->_isNightPlanning($planing);

        if ($isNight) {
            $entry = null;
            $exit  = null;

            if (!empty($punchesByDate[$date])) {
                foreach ($punchesByDate[$date] as $p) {
                    if ($p['time'] >= '17:00:00') {
                        $entry = $p;
                        break;
                    }
                }
            }

            $next = date('Y-m-d', strtotime($date . ' +1 day'));
            if (!empty($punchesByDate[$next])) {
                foreach ($punchesByDate[$next] as $p) {
                    if ($p['time'] < '12:00:00') {
                        $exit = $p;
                        break;
                    }
                }
            }

            if (!$entry || !$exit) {
                return null;
            }

            return [
                'in'     => $entry['time'],
                'out'    => $exit['time'],
                'manual' => (!empty($entry['manual']) || !empty($exit['manual'])) ? 1 : 0,
            ];
        }

        // Day (J): IN = first punch before 17:00, OUT = last punch at/after 12:00 same day
        $pts = !empty($punchesByDate[$date]) ? $punchesByDate[$date] : [];
        if (count($pts) < 2) {
            return null;
        }

        $inP  = null;
        $outP = null;
        foreach ($pts as $p) {
            if ($p['time'] < '17:00:00' && $inP === null) {
                $inP = $p;
            }
            if ($p['time'] >= '12:00:00') {
                $outP = $p;
            }
        }

        if ($inP && $outP && $outP['ts'] > $inP['ts']) {
            return [
                'in'     => $inP['time'],
                'out'    => $outP['time'],
                'manual' => (!empty($inP['manual']) || !empty($outP['manual'])) ? 1 : 0,
            ];
        }

        return [
            'in'     => $pts[0]['time'],
            'out'    => $pts[1]['time'],
            'manual' => (!empty($pts[0]['manual']) || !empty($pts[1]['manual'])) ? 1 : 0,
        ];
    }

    private function _bulkInsertCalculs($rows)
    {
        if (empty($rows)) return;

        $db     = $this->Calcul->getDataSource();
        $table  = $db->fullTableName($this->Calcul);
        $cols   = [
            'user_id',
            'date',
            'manual',
            'heure_entree',
            'heure_sortie',
            'duree_minutes',
            'duree_heures_minutes',
            'planing_id',
            'heure_debut_planing',
            'heure_fin_planing',
            'type',
            'refplanning_id',
            'def_entrer',
            'def_sortie',
            'def_entrer_retard',
            'def_sortie_enticipe',
            'heures_sup',
            'excess_hours',
            'heures_pratiques',
            'heures_pratiques_str',
            'valide'
        ];

        $placeholders = [];
        $values       = [];

        foreach ($rows as $row) {
            $placeholders[] = '(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)';
            $values[] = $row['user_id']             ?? null;
            $values[] = $row['date']                ?? null;
            $values[] = $row['manual']              ?? null;
            $values[] = $row['heure_entree']        ?? null;
            $values[] = $row['heure_sortie']        ?? null;
            $values[] = $row['duree_minutes']       ?? 0;
            $values[] = $row['duree_heures_minutes'] ?? '0h 0m';
            $values[] = $row['planing_id']          ?? null;
            $values[] = $row['heure_debut_planing'] ?? null;
            $values[] = $row['heure_fin_planing']   ?? null;
            $values[] = $row['type']                ?? null;
            $values[] = $row['refplanning_id']      ?? null;
            $values[] = $row['def_entrer']          ?? 0;
            $values[] = $row['def_sortie']          ?? 0;
            $values[] = $row['def_entrer_retard']   ?? 0;
            $values[] = $row['def_sortie_enticipe'] ?? 0;
            $values[] = $row['heures_sup']          ?? 0;
            $values[] = $row['excess_hours']        ?? 0;
            $values[] = $row['heures_pratiques']    ?? 0;
            $values[] = $row['heures_pratiques_str'] ?? '00:00';
        }

        $sql = "INSERT INTO $table (" . implode(',', $cols) . ") VALUES " . implode(',', $placeholders);
        $db->execute($sql, ['log' => false], $values);
    }

    function system_auto_calculs(
        $date_debut,
        $date_fin,
        $user_id,
        $rawPlanings = [],
        $shifts      = [],  // [date => ['in' => HH:MM:SS, 'out' => HH:MM:SS, 'manual' => 0/1]]
        $refBreaks   = [],
        $tachesDates = [],
        $validCalcs  = []
    ) {
        // ============ Organize plannings ============
        $planings    = [];
        $planings_rh = [];
        foreach ($rawPlanings as $p) {
            $planings[$p['date']][] = $p;
            if ($p['refplanning_id'] == null)
                $planings_rh[$p['date']] = $p;
        }

        // ============ RH plannings (no pointage needed) ============
        foreach ($planings_rh as $date => $planingrh) {
            if (isset($validCalcs[$date])) continue;
            $this->Calcul->create();
            $this->Calcul->save([
                'user_id'              => $user_id,
                'date'                 => $date,
                'heure_entree'         => null,
                'heure_sortie'         => null,
                'duree_minutes'        => 0,
                'duree_heures_minutes' => '0h 0m',
                'planing_id'           => $planingrh['id'],
                'heure_debut_planing'  => $planingrh['heure_debut1'],
                'heure_fin_planing'    => $planingrh['heure_fin1'],
                'type'                 => $planingrh['type'],
                'refplanning_id'       => null,
            ]);
        }

        // ============ Process each planning ============
        $anomalies = [];

        foreach ($planings as $date => $dayPlanings) {
            foreach ($dayPlanings as $planing) {

                // Skip if already validated
                if (isset($validCalcs[$date][$planing['type']])) continue;

                // ============ Get entry/exit from sequence-based shifts ============
                if (!isset($shifts[$date])) continue;

                $shift      = $shifts[$date];
                $entry_time = $shift['in']  ?? null;
                $exit_time  = $shift['out'] ?? null;
                $manual     = $shift['manual'] ?? 0;

                // Need both entry and exit to calculate
                if (empty($entry_time) || empty($exit_time)) continue;

                // ============ Build calcul ============
                $d = [];
                $d['user_id']          = $user_id;
                $d['date']             = $date;
                $d['manual']           = $manual ? 1 : null;
                $d['heure_entree']     = $entry_time;
                $d['heure_sortie']     = $exit_time;
                $d['planing_id']       = $planing['id'];
                $d['heure_debut_planing'] = $planing['heure_debut1'];
                $d['heure_fin_planing']   = $planing['heure_fin1'];
                $d['type']             = $planing['type'];
                $d['refplanning_id']   = $planing['refplanning_id'];

                $d['duree_minutes']        = $this->system_calculs_def_heures($entry_time, $exit_time);
                $d['duree_heures_minutes'] = floor($d['duree_minutes'] / 60) . 'h ' . ($d['duree_minutes'] % 60) . 'm';

                $d['def_entrer']          = $this->system_diff_minutes_pour_planing($entry_time, $planing['heure_debut1']);
                $d['def_sortie']          = $this->system_diff_minutes_pour_planing($exit_time, $planing['heure_fin1']);
                $d['def_entrer_retard']   = $d['def_entrer'] < 0 ? $d['def_entrer'] : 0;
                $d['def_sortie_enticipe'] = $d['def_sortie'] > 0 ? $d['def_sortie'] : 0;

                // ============ Calculate hours ============
                $today             = date('Y-m-d');
                $planning_start_ts = strtotime($today . ' ' . $d['heure_debut_planing']);
                $planning_end_ts   = strtotime($today . ' ' . $d['heure_fin_planing']);
                $arrival_ts        = strtotime($today . ' ' . $entry_time);
                $exit_ts           = strtotime($today . ' ' . $exit_time);

                // Handle midnight crossing
                if ($planning_end_ts <= $planning_start_ts) $planning_end_ts += 86400;
                if ($exit_ts < $arrival_ts)                 $exit_ts         += 86400;
                if ($exit_ts < $planning_start_ts && $exit_ts < strtotime($today . ' 12:00:00'))
                    $exit_ts += 86400;

                // Tolerance rule: late<=30 OK / early<=15 OK; else deduct ALL late/early minutes
                $heure_pratique = $this->system_calculs_heures_pratiques_tolerees(
                    $arrival_ts,
                    $exit_ts,
                    $planning_start_ts,
                    $planning_end_ts
                );

                // excess_hours unchanged: based on raw punch duration from effective start
                $effective_start = ($arrival_ts <= $planning_start_ts)
                    ? $d['heure_debut_planing'] : $entry_time;
                $raw_pratique = $this->system_calculs_def_heures($effective_start, $exit_time);

                $d['heures_sup'] = ($exit_ts > $planning_end_ts)
                    ? (int)round(($exit_ts - $planning_end_ts) / 60) : 0;

                $break_minutes = isset($refBreaks[(int)$planing['refplanning_id']])
                    ? $refBreaks[(int)$planing['refplanning_id']] : 0;

                $total_minutes_raw = (int)round($raw_pratique);
                if ($total_minutes_raw > 720) {
                    $d['excess_hours'] = $total_minutes_raw - 720;
                } else {
                    $d['excess_hours'] = 0;
                }

                $capped_minutes = max(0, (int)round($heure_pratique) - $break_minutes);
                if ($capped_minutes > 720) {
                    $capped_minutes = 720;
                }
                $d['heures_pratiques'] = round($capped_minutes / 60, 4);
                $h = floor($capped_minutes / 60);
                $m = $capped_minutes % 60;
                $d['heures_pratiques_str'] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($m, 2, '0', STR_PAD_LEFT);

                $this->Calcul->create();
                $this->Calcul->save($d);

                // ============ Tache rule ============
                if (isset($tachesDates[$date])) {
                    $worked_minutes = (int)round($heure_pratique);
                    $tache_minutes  = ($worked_minutes <= 300) ? $worked_minutes : 720;
                    $tache_minutes  = max(0, $tache_minutes - $break_minutes);
                    $th = floor($tache_minutes / 60);
                    $tm = $tache_minutes % 60;
                    $tache_str = str_pad($th, 2, '0', STR_PAD_LEFT) . ':' . str_pad($tm, 2, '0', STR_PAD_LEFT);

                    $this->Calcul->updateAll(
                        [
                            'Calcul.tache'                => 1,
                            'Calcul.heures_pratiques'     => round($tache_minutes / 60, 4),
                            'Calcul.heures_pratiques_str' => "'$tache_str'",
                            'Calcul.excess_hours'         => 0
                        ],
                        ['Calcul.user_id' => $user_id, 'Calcul.date' => $date]
                    );
                }
            }
        }

        return $anomalies;
    }


    public function validerDates()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        if (!$this->request->is('post')) {
            echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
            return;
        }

        $user_id = (int)$this->request->data('user_id');
        $dates   = $this->request->data('dates');

        if (empty($user_id) || empty($dates) || !is_array($dates)) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }

        $this->loadModel('Calcul');

        $calculsToUpdate = $this->Calcul->find('all', [
            'conditions' => [
                'Calcul.user_id'        => $user_id,
                'Calcul.date'           => $dates,
                'Calcul.excess_hours >' => 0
            ],
            'recursive' => -1
        ]);

        foreach ($calculsToUpdate as $c) {
            $totalMins = (int)round($c['Calcul']['heures_pratiques'] * 60) + (int)$c['Calcul']['excess_hours'];
            $newHeures = round($totalMins / 60, 4);
            $h         = floor($totalMins / 60);
            $m         = $totalMins % 60;
            $newStr    = str_pad($h, 2, '0', STR_PAD_LEFT) . ':' . str_pad($m, 2, '0', STR_PAD_LEFT);

            $this->Calcul->updateAll(
                [
                    'Calcul.heures_pratiques'     => $newHeures,
                    'Calcul.heures_pratiques_str' => "'$newStr'",
                    'Calcul.excess_hours'         => 0
                ],
                [
                    'Calcul.user_id' => $user_id,
                    'Calcul.date'    => $c['Calcul']['date']
                ]
            );
        }

        $result = $this->Calcul->updateAll(
            ['Calcul.valide' => 1],
            [
                'Calcul.user_id' => $user_id,
                'Calcul.date'    => $dates
            ]
        );

        echo json_encode($result ? ['success' => true] : ['success' => false, 'message' => 'Mise à jour échouée']);
    }


    function system_calculs_def_heures($heure_entree, $heure_sortie)
    {
        foreach (['heure_entree', 'heure_sortie'] as $var) {
            $$var = str_replace('h', ':', trim($$var));
            $$var = preg_replace('/^(\d{1,2}):(\d{2})$/', '$1:$2:00', $$var);
            $$var = preg_replace('/^(\d{1,2}):(\d{2}):$/', '$1:$2:00', $$var);
        }

        $today = date('Y-m-d');
        $t1 = strtotime("$today $heure_entree");
        $t2 = strtotime("$today $heure_sortie");

        if ($t1 === false || $t2 === false) return 0;
        if ($t2 < $t1) $t2 += 24 * 60 * 60;

        return ($t2 - $t1) / 60;
    }

    /**
     * Planned shift hours with entry/exit tolerances.
     * - Late <= 30 min: no penalty; late > 30: deduct ALL late minutes
     * - Early <= 15 min: no penalty; early > 15: deduct ALL early minutes
     *
     * @return float minutes
     */
    function system_calculs_heures_pratiques_tolerees($arrival_ts, $exit_ts, $planning_start_ts, $planning_end_ts)
    {
        $TOL_ENTREE = 30;
        $TOL_SORTIE = 15;

        if ($planning_start_ts === false || $planning_end_ts === false) {
            return 0;
        }

        $planned_minutes = (int)round(($planning_end_ts - $planning_start_ts) / 60);
        if ($planned_minutes < 0) {
            $planned_minutes = 0;
        }

        $late_minutes = 0;
        if ($arrival_ts !== false && $arrival_ts > $planning_start_ts) {
            $late_minutes = (int)round(($arrival_ts - $planning_start_ts) / 60);
        }

        $early_minutes = 0;
        if ($exit_ts !== false && $exit_ts < $planning_end_ts) {
            $early_minutes = (int)round(($planning_end_ts - $exit_ts) / 60);
        }

        $penalty = 0;
        if ($late_minutes > $TOL_ENTREE) {
            $penalty += $late_minutes;
        }
        if ($early_minutes > $TOL_SORTIE) {
            $penalty += $early_minutes;
        }

        return max(0, $planned_minutes - $penalty);
    }


    function system_diff_minutes_pour_planing($heure1, $heure2)
    {
        foreach (['heure1', 'heure2'] as $var) {
            $$var = str_replace('h', ':', trim($$var));
            $$var = preg_replace('/^(\d{1,2}):(\d{2})$/', '$1:$2:00', $$var);
            $$var = preg_replace('/^(\d{1,2}):(\d{2}):$/', '$1:$2:00', $$var);
        }

        $today = date('Y-m-d');
        $t1 = strtotime("$today $heure1");
        $t2 = strtotime("$today $heure2");

        if ($t1 === false || $t2 === false) return 0;

        $diff = ($t2 - $t1) / 60;

        if ($diff < -720)     $diff += 1440;
        elseif ($diff > 720)  $diff -= 1440;

        return round($diff, 0);
    }


    public function validerFromExcel()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        $date_debut = isset($_POST['date_debut']) ? trim($_POST['date_debut']) : '';
        $date_fin   = isset($_POST['date_fin'])   ? trim($_POST['date_fin'])   : '';
        $file       = isset($_FILES['excel_file']) ? $_FILES['excel_file']    : null;

        if (empty($date_debut) || empty($date_fin) || empty($file) || $file['error'] !== 0) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }

        require_once 'SimpleXLSX.php';
        $this->loadModel('User');

        $tmp     = $file['tmp_name'];
        $valided = 0;

        if ($xlsx = SimpleXLSX::parse($tmp)) {
            $jj = 0;
            foreach ($xlsx->rows() as $row) {
                $jj++;
                if ($jj == 1) continue;

                $matricule = trim($row[0]);
                if (empty($matricule)) continue;

                $user = $this->User->find('first', [
                    'conditions' => [
                        'User.mat_client' => $matricule,
                        'User.archive'    => 1
                    ]
                ]);

                if (empty($user)) continue;

                $user_id = (int)$user['User']['id'];

                $calculs = $this->Calcul->find('all', [
                    'conditions' => [
                        'Calcul.user_id'        => $user_id,
                        'Calcul.date >='        => $date_debut,
                        'Calcul.date <='        => $date_fin,
                        'Calcul.excess_hours >' => 0,
                        'Calcul.valide'         => 0
                    ],
                    'recursive' => -1
                ]);

                foreach ($calculs as $calcul) {
                    $heures       = (float)$calcul['Calcul']['heures_pratiques'];
                    $excess       = (int)$calcul['Calcul']['excess_hours'];
                    $newHeures    = $heures + ($excess / 60);
                    $totalMins    = (int)round($newHeures * 60);
                    $hh           = str_pad(floor($totalMins / 60), 2, '0', STR_PAD_LEFT);
                    $mm           = str_pad($totalMins % 60, 2, '0', STR_PAD_LEFT);
                    $newHeuresStr = "$hh:$mm";

                    $this->Calcul->updateAll(
                        [
                            'Calcul.heures_pratiques'     => $newHeures,
                            'Calcul.heures_pratiques_str' => "'$newHeuresStr'",
                            'Calcul.excess_hours'         => 0,
                            'Calcul.valide'               => 1
                        ],
                        [
                            'Calcul.user_id' => $user_id,
                            'Calcul.date'    => $calcul['Calcul']['date'],
                            'Calcul.valide'  => 0
                        ]
                    );
                    $valided++;
                }
            }
        }

        echo json_encode(['success' => true, 'valided' => $valided]);
    }
}
