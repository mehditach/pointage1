<?php

use Mpdf\Tag\Li;

App::uses('AppController', 'Controller');
App::import('Controller', 'users');
App::uses('PlanningUpdater', 'Lib');

/**
 * Refplannings Controller
 *
 * @property Refplanning $Refplanning
 * @property PaginatorComponent $Paginator
 */
class StatsController extends AppController
{

    public $uses = array('User', 'Departement', 'Typerh', 'Calcul');

    public function statwithhour($date_debut = null, $date_fin = null)
    {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $this->loadModel("User");
        $this->loadModel("Departement");
        $this->loadModel("Calcul");
        $this->loadModel("Typerh");
        $this->loadModel("Pointage");
        $this->loadModel("Planing");

        // ============ Période ============
        if ($this->request->is('post') && !empty($this->request->data["daterange"])) {
            $dr = explode(" / ", $this->request->data["daterange"]);
            if (count($dr) === 2) {
                $date_debut = trim($dr[0]);
                $date_fin   = trim($dr[1]);
            }
        }

        if (empty($date_debut) || empty($date_fin)) {

            $today = new DateTime('today');
            $day   = (int) $today->format('d');

            if ($day >= 21) {
                // 21 this month → 20 next month
                $start = new DateTime('first day of this month');
                $start->setDate($start->format('Y'), $start->format('m'), 21);

                $end = clone $start;
                $end->modify('+1 month')->setDate($end->format('Y'), $end->format('m'), 20);
            } else {
                // 21 last month → 20 this month
                $end = new DateTime('first day of this month');
                $end->setDate($end->format('Y'), $end->format('m'), 20);

                $start = clone $end;
                $start->modify('-1 month')->setDate($start->format('Y'), $start->format('m'), 21);
            }

            $date_debut = $start->format('Y-m-d');
            $date_fin   = $end->format('Y-m-d');
        }

        $days = (int)((strtotime($date_fin) - strtotime($date_debut)) / 86400);

        // ============ Filters ============
        $filter_societe   = isset($_POST['societe_id'])     && $_POST['societe_id']     !== '' ? (int)$_POST['societe_id']     : null;
        $filter_chantier  = isset($_POST['chantier_id'])    && $_POST['chantier_id']    !== '' ? (int)$_POST['chantier_id']    : null;
        $filter_section   = isset($_POST['section_id'])     && $_POST['section_id']     !== '' ? (int)$_POST['section_id']     : null;
        $filter_dept      = isset($_POST['departement_id']) && $_POST['departement_id'] !== '' ? (int)$_POST['departement_id'] : null;
        $filter_poste     = isset($_POST['poste_id'])       && $_POST['poste_id']       !== '' ? (int)$_POST['poste_id']       : null;

        // Catégorie: by default HORAIRE; empty on POST = Tous
        if ($this->request->is('post')) {
            $filter_categorie = isset($_POST['categorie_id']) && $_POST['categorie_id'] !== ''
                ? (int)$_POST['categorie_id']
                : null;
        } else {
            $this->loadModel('Categorie');
            $horaire = $this->Categorie->find('first', [
                'fields' => ['Categorie.id'],
                'conditions' => ['Categorie.categorite' => 'HORAIRE'],
                'recursive' => -1
            ]);
            $filter_categorie = !empty($horaire['Categorie']['id'])
                ? (int)$horaire['Categorie']['id']
                : null;
        }

        // Pagination: 50 / 100 / 200 / 500 / Tous — default 50
        // export_fragment=1 → full dataset as HTML table only (for Excel/PDF, no page reload)
        $export_fragment = !empty($_REQUEST['export_fragment']);
        list($per_page, $page, $forceAll) = $this->_resolvePagination($export_fragment);

        // ============ Users ============
        $conditions = [
            'User.archive'               => 1,
            'User.departement_id NOT IN' => [129, 1],
            'User.societe_id'            => 1,
            'User.chantier_id'           => 1,
        ];
        if ($filter_societe)   $conditions['User.societe_id']    = $filter_societe;
        if ($filter_chantier)  $conditions['User.chantier_id']   = $filter_chantier;
        if ($filter_section)   $conditions['User.section_id']    = $filter_section;
        if ($filter_dept)      $conditions['User.departement_id'] = $filter_dept;
        if ($filter_poste)     $conditions['User.poste_id']      = $filter_poste;
        if ($filter_categorie) $conditions['User.categorie_id']  = $filter_categorie;

        $users = $this->User->find('all', [
            'fields' => [
                'User.id',
                'User.name',
                'User.mat',
                'User.nom',
                'User.prenom',
                'User.mat_client',
                'User.CIN',
                'User.categorie',
                'User.Emploi_occupe',
                'User.departement_id',
                'User.section_id',
                'User.chantier_id',
                'User.societe_id',
                'User.archive'
            ],
            'conditions' => $conditions,
            'contain' => [
                'Departement' => ['fields' => ['id', 'name', 'section_id']],
                'Poste'       => ['fields' => ['id', 'poste']],
                'Section'     => ['fields' => ['id', 'name']],
                'Societe'     => ['fields' => ['id', 'nom']],
                'Chantier'    => ['fields' => ['id', 'nom', 'societe_id']],
            ],
            'recursive' => 0
        ]);

        $departements = $this->Departement->find('list', [
            'fields'    => ['id', 'name'],
            'recursive' => -1
        ]);

        // ============ Typerh ============
        $typerhs = $this->Typerh->find('all', [
            'fields'    => ['Typerh.code', 'Typerh.name', 'Typerh.color', 'Typerh.rapport'],
            'recursive' => -1
        ]);
        $TYPE_COLORS       = [];
        $TYPERH_FOR_REPORT = [];
        foreach ($typerhs as $t) {
            $code = strtoupper(trim((string)$t['Typerh']['code']));
            if ($code !== '')
                $TYPE_COLORS[$code] = $t['Typerh']['color'];
            if ((int)$t['Typerh']['rapport'] === 1)
                $TYPERH_FOR_REPORT[] = $t['Typerh'];
        }

        // Skeleton + sort, then paginate BEFORE loading heavy data
        $usersView = [];
        foreach ($users as $u) {
            $uid = (int)$u['User']['id'];
            $usersView[$uid] = [
                'User'        => $u['User'],
                'Departement' => isset($u['Departement']) ? $u['Departement'] : [],
                'Poste'       => isset($u['Poste'])       ? $u['Poste']       : [],
                'Section'     => isset($u['Section'])     ? $u['Section']     : [],
                'Societe'     => isset($u['Societe'])     ? $u['Societe']     : [],
                'Chantier'    => isset($u['Chantier'])    ? $u['Chantier']    : [],
                'Etat'        => []
            ];
        }
        unset($users);

        $usersView = array_values($usersView);
        usort($usersView, function ($a, $b) {
            $societeA  = isset($a['Societe']['nom'])      ? strtoupper(trim($a['Societe']['nom']))      : 'ZZZZ';
            $societeB  = isset($b['Societe']['nom'])      ? strtoupper(trim($b['Societe']['nom']))      : 'ZZZZ';
            if ($societeA !== $societeB) return strcmp($societeA, $societeB);

            $chantierA = isset($a['Chantier']['nom'])     ? strtoupper(trim($a['Chantier']['nom']))     : 'ZZZZ';
            $chantierB = isset($b['Chantier']['nom'])     ? strtoupper(trim($b['Chantier']['nom']))     : 'ZZZZ';
            if ($chantierA !== $chantierB) return strcmp($chantierA, $chantierB);

            $sectionA  = isset($a['Section']['name'])     ? strtoupper(trim($a['Section']['name']))     : 'ZZZZ';
            $sectionB  = isset($b['Section']['name'])     ? strtoupper(trim($b['Section']['name']))     : 'ZZZZ';
            if ($sectionA !== $sectionB) return strcmp($sectionA, $sectionB);

            $deptA     = isset($a['Departement']['name']) ? strtoupper(trim($a['Departement']['name'])) : 'ZZZZ';
            $deptB     = isset($b['Departement']['name']) ? strtoupper(trim($b['Departement']['name'])) : 'ZZZZ';
            if ($deptA !== $deptB) return strcmp($deptA, $deptB);

            return strcmp(strtoupper($a['User']['name']), strtoupper($b['User']['name']));
        });

        $totalUsers = count($usersView);
        list($usersView, $page, $totalPages, $per_page) = $this->_slicePage($usersView, $per_page, $page, $forceAll);

        $userIds = [];
        foreach ($usersView as $u) {
            $userIds[] = (int)$u['User']['id'];
        }
        $idsSql = !empty($userIds) ? implode(',', array_map('intval', $userIds)) : '0';

        // ============ Calculs (page / export users only) ============
        if (!empty($userIds)) {
            $calculs = $this->Calcul->find('all', [
                'fields' => [
                    'Calcul.user_id',
                    'Calcul.type',
                    'Calcul.date',
                    'Calcul.manual',
                    'Calcul.heure_debut_planing',
                    'Calcul.heure_fin_planing',
                    'Calcul.heure_entree',
                    'Calcul.heure_sortie',
                    'Calcul.duree_minutes',
                    'Calcul.duree_heures_minutes',
                    'Calcul.def_entrer',
                    'Calcul.def_sortie',
                    'Calcul.def_entrer_retard',
                    'Calcul.def_sortie_enticipe',
                    'Calcul.heures_pratiques',
                    'Calcul.excess_hours',
                    'Calcul.heures_pratiques_str',
                    'Calcul.heures_sup'
                ],
                'conditions' => [
                    'Calcul.user_id' => $userIds,
                    'Calcul.date >=' => $date_debut,
                    'Calcul.date <=' => $date_fin
                ],
                'recursive' => -1,
                'order'     => ['Calcul.user_id', 'Calcul.date', 'Calcul.id']
            ]);

            $byUid = [];
            foreach ($usersView as $idx => $u) {
                $byUid[(int)$u['User']['id']] = $idx;
            }

            foreach ($calculs as $r) {
                $uid = (int)$r['Calcul']['user_id'];
                if (!isset($byUid[$uid])) continue;

                $d    = $r['Calcul']['date'];
                $type = strtoupper(trim((string)$r['Calcul']['type']));
                if ($type === 'NJ' || $type === '') $type = 'J';

                $usersView[$byUid[$uid]]['Etat'][$d][0] = [
                    'etat'                 => $type,
                    'type'                 => $type,
                    'date'                 => $d,
                    'manual'               => (int)$r['Calcul']['manual'],
                    'planing_in'           => $r['Calcul']['heure_debut_planing'],
                    'planing_out'          => $r['Calcul']['heure_fin_planing'],
                    'heure_entree'         => $r['Calcul']['heure_entree'],
                    'heure_sortie'         => $r['Calcul']['heure_sortie'],
                    'duree_minutes'        => $r['Calcul']['duree_minutes'],
                    'duree_heures_minutes' => $r['Calcul']['duree_heures_minutes'],
                    'def_entrer'           => $r['Calcul']['def_entrer'],
                    'def_sortie'           => $r['Calcul']['def_sortie'],
                    'def_entrer_retard'    => $r['Calcul']['def_entrer_retard'],
                    'def_sortie_enticipe'  => $r['Calcul']['def_sortie_enticipe'],
                    'heures_pratiques'     => $r['Calcul']['heures_pratiques'],
                    'excess_hours'         => $r['Calcul']['excess_hours'],
                    'heures_pratiques_str' => $r['Calcul']['heures_pratiques_str'],
                    'heures_sup'           => $r['Calcul']['heures_sup']
                ];
            }
            unset($calculs, $byUid);
        }

        // ============ Presence maps ============
        $dayPointages = [];
        $dayPlannings = [];
        $todayPointages = [];
        if (!empty($userIds)) {
            $db = $this->Calcul->getDataSource();
            $rows = $this->Calcul->query(
                "SELECT DISTINCT user_id, DATE(date) AS d FROM pointages
                 WHERE user_id IN ($idsSql)
                   AND archive = 1
                   AND date >= " . $db->value($date_debut . ' 00:00:00') . "
                   AND date <= " . $db->value($date_fin . ' 23:59:59')
            );
            foreach ($rows as $p) {
                $uid = isset($p['pointages']['user_id']) ? (int)$p['pointages']['user_id'] : (int)$p[0]['user_id'];
                $d   = isset($p[0]['d']) ? $p[0]['d'] : (isset($p['pointages']['d']) ? $p['pointages']['d'] : null);
                if ($uid && $d) $dayPointages[$uid][$d] = true;
            }
            unset($rows);

            $rows = $this->Calcul->query(
                "SELECT DISTINCT user_id, DATE(date) AS d FROM planing
                 WHERE user_id IN ($idsSql)
                   AND date >= " . $db->value($date_debut) . "
                   AND date <= " . $db->value($date_fin)
            );
            foreach ($rows as $p) {
                $uid = isset($p['planing']['user_id']) ? (int)$p['planing']['user_id'] : (int)$p[0]['user_id'];
                $d   = isset($p[0]['d']) ? $p[0]['d'] : (isset($p['planing']['d']) ? $p['planing']['d'] : null);
                if ($uid && $d) $dayPlannings[$uid][$d] = true;
            }
            unset($rows);

            $rows = $this->Calcul->query(
                "SELECT DISTINCT user_id FROM pointages
                 WHERE user_id IN ($idsSql)
                   AND DATE(date) = CURDATE()
                   AND archive = 1"
            );
            foreach ($rows as $p) {
                $uid = isset($p['pointages']['user_id']) ? (int)$p['pointages']['user_id'] : (int)$p[0]['user_id'];
                if ($uid) $todayPointages[$uid] = true;
            }
            unset($rows);
        }

        // ============ Heures_sup ============
        $heuresSupByUser = [];
        if (!empty($userIds)) {
            $this->loadModel('Heursup');
            $hsRows = $this->Heursup->find('all', [
                'fields' => ['Heursup.user_id', 'Heursup.heures'],
                'conditions' => [
                    'Heursup.user_id' => $userIds,
                    'Heursup.date_debut' => $date_debut,
                    'Heursup.date_fin' => $date_fin,
                ],
                'recursive' => -1
            ]);
            foreach ($hsRows as $hs) {
                $huid = (int)$hs['Heursup']['user_id'];
                if (!isset($heuresSupByUser[$huid])) {
                    $heuresSupByUser[$huid] = 0;
                }
                $heuresSupByUser[$huid] += (float)$hs['Heursup']['heures'];
            }
            unset($hsRows);
        }

        // ============ Dropdown options ============
        $societes    = $this->User->Societe->find('list',    ['fields' => ['id', 'nom']]);
        $chantiers   = $this->User->Chantier->find('list',   ['fields' => ['id', 'nom']]);
        $sections    = $this->User->Section->find('list',    ['fields' => ['id', 'name']]);
        $postes      = $this->User->Poste->find('list',      ['fields' => ['id', 'poste']]);
        $categories  = $this->User->Categorie->find('list',  [
            'fields'     => ['id', 'categorite'],
            'conditions' => ['Categorie.categorite NOT IN' => ['TP', 'T P', 'T.P']],
        ]);

        $title = "Rapport de pointage par heure du $date_debut au $date_fin";
        $perPageOptions = [50, 100, 200, 500, 'all'];
        $auto_export = '';
        $paginationItems = $this->_paginationItems($page, $totalPages);

        if ($export_fragment) {
            $this->layout = false;
        }

        $this->set(compact(
            'date_debut',
            'date_fin',
            'days',
            'title',
            'usersView',
            'departements',
            'typerhs',
            'TYPE_COLORS',
            'TYPERH_FOR_REPORT',
            'societes',
            'chantiers',
            'sections',
            'postes',
            'categories',
            'filter_societe',
            'filter_chantier',
            'filter_section',
            'filter_dept',
            'filter_poste',
            'filter_categorie',
            'todayPointages',
            'dayPointages',
            'dayPlannings',
            'heuresSupByUser',
            'per_page',
            'page',
            'totalPages',
            'totalUsers',
            'perPageOptions',
            'auto_export',
            'export_fragment',
            'paginationItems'
        ));
    }

    public function statwithhour2($date_debut = null, $date_fin = null)
    {
        if ($this->request->is('post') && !empty($this->request->data["daterange"])) {
            $dr = explode(" / ", $this->request->data["daterange"]);
            if (count($dr) === 2) {
                $date_debut = $dr[0];
                $date_fin = $dr[1];
            }
        }

        if (empty($date_debut) || empty($date_fin)) {
            $currentMonth = (int) date('m');
            $currentYear  = (int) date('Y');

            $nextMonth = $currentMonth + 1;
            $nextYear  = $currentYear;
            if ($nextMonth === 13) {
                $nextMonth = 1;
                $nextYear  = $currentYear + 1;
            }

            $date_debut = sprintf('%04d-%02d-21', $currentYear, $currentMonth);
            $date_fin   = sprintf('%04d-%02d-04', $nextYear, $nextMonth);
        }

        // ✅ Copy all statwithhour logic inline then render statwithhour2 view
        $this->statwithhour($date_debut, $date_fin);
        $this->render('statwithhour2'); // ✅ THIS is the fix — render statwithhour2 view
    }


    public function statwithhour3($date_debut = null, $date_fin = null)
    {
        $this->loadModel("User");
        $this->loadModel("Departement");
        $this->loadModel("Calcul");

        // ============ Période ============
        if ($this->request->is('post') && !empty($this->request->data["daterange"])) {
            $dr = explode(" / ", $this->request->data["daterange"]);
            if (count($dr) === 2) {
                $date_debut = $dr[0];
                $date_fin   = $dr[1];
            }
        }

        if (empty($date_debut) || empty($date_fin)) {
            $currentMonth = (int) date('m');
            $currentYear  = (int) date('Y');
            $prevMonth    = $currentMonth - 1;
            $prevYear     = $currentYear;
            if ($prevMonth === 0) {
                $prevMonth = 12;
                $prevYear = $currentYear - 1;
            }
            $date_debut = sprintf('%04d-%02d-21', $prevYear, $prevMonth);
            $date_fin   = sprintf('%04d-%02d-20', $currentYear, $currentMonth);
        }

        // ✅ Min repos parameter
        $min_repos = 4;
        if ($this->request->is('post') && !empty($this->request->data["min_repos"])) {
            $min_repos = (int)$this->request->data["min_repos"];
        }

        // ✅ Effective end = min(date_fin, today)
        $today          = date('Y-m-d');
        $effective_fin  = ($date_fin < $today) ? $date_fin : $today;
        $days           = (int)((strtotime($effective_fin) - strtotime($date_debut)) / 86400);

        // ============ Users ============
        $users = $this->User->find('all', [
            'fields' => [
                'User.id',
                'User.name',
                'User.mat',
                'User.mat_client',
                'User.departement_id',
                'User.section_id',
                'User.chantier_id',
                'User.societe_id',
                'User.archive'
            ],
            'conditions' => [
                'User.archive' => 1,
                'User.departement_id NOT IN' => [129, 1],
                'User.societe_id'  => 1,
                'User.chantier_id' => 1,
            ],
            'contain' => [
                'Departement' => ['fields' => ['id', 'name']],
                'Poste'       => ['fields' => ['id', 'poste']],
                'Section'     => ['fields' => ['id', 'name']],
                'Societe'     => ['fields' => ['id', 'nom']],
                'Chantier'    => ['fields' => ['id', 'nom']],
            ],
            'recursive' => 0
        ]);

        $userIds = Hash::extract($users, '{n}.User.id');

        // ============ Load ALL calculs at once ============
        $allCalculs = $this->Calcul->find('all', [
            'conditions' => [
                'Calcul.user_id' => $userIds,
                'Calcul.date >=' => $date_debut,
                'Calcul.date <=' => $effective_fin
            ],
            'fields'    => ['Calcul.user_id', 'Calcul.date'],
            'recursive' => -1
        ]);

        // Group by user_id → date
        $calculByUser = [];
        foreach ($allCalculs as $c) {
            $calculByUser[$c['Calcul']['user_id']][$c['Calcul']['date']] = 1;
        }

        // ============ Process each user ============
        $usersView = [];
        foreach ($users as $u) {
            $uid = (int)$u['User']['id'];

            $worked_days = 0;
            $rest_days   = 0;

            for ($i = 0; $i <= $days; $i++) {
                $date = date('Y-m-d', strtotime($date_debut . " +$i days"));
                if (isset($calculByUser[$uid][$date])) {
                    $worked_days++;
                } else {
                    $rest_days++;
                }
            }

            // ✅ Only show anomalies
            if ($rest_days < $min_repos) {
                $usersView[] = [
                    'User'        => $u['User'],
                    'Societe'     => isset($u['Societe'])     ? $u['Societe']     : [],
                    'Chantier'    => isset($u['Chantier'])    ? $u['Chantier']    : [],
                    'Section'     => isset($u['Section'])     ? $u['Section']     : [],
                    'Departement' => isset($u['Departement']) ? $u['Departement'] : [],
                    'Poste'       => isset($u['Poste'])       ? $u['Poste']       : [],
                    'worked_days' => $worked_days,
                    'rest_days'   => $rest_days,
                    'missing_repos' => $min_repos - $rest_days
                ];
            }
        }

        // ============ Sort by Société → Chantier → Section → Département → Nom ============
        usort($usersView, function ($a, $b) {
            $societeA = isset($a['Societe']['nom'])      ? strtoupper(trim($a['Societe']['nom']))      : 'ZZZZ';
            $societeB = isset($b['Societe']['nom'])      ? strtoupper(trim($b['Societe']['nom']))      : 'ZZZZ';
            if ($societeA !== $societeB) return strcmp($societeA, $societeB);

            $chantierA = isset($a['Chantier']['nom'])    ? strtoupper(trim($a['Chantier']['nom']))     : 'ZZZZ';
            $chantierB = isset($b['Chantier']['nom'])    ? strtoupper(trim($b['Chantier']['nom']))     : 'ZZZZ';
            if ($chantierA !== $chantierB) return strcmp($chantierA, $chantierB);

            $sectionA = isset($a['Section']['name'])     ? strtoupper(trim($a['Section']['name']))     : 'ZZZZ';
            $sectionB = isset($b['Section']['name'])     ? strtoupper(trim($b['Section']['name']))     : 'ZZZZ';
            if ($sectionA !== $sectionB) return strcmp($sectionA, $sectionB);

            $deptA = isset($a['Departement']['name'])    ? strtoupper(trim($a['Departement']['name'])) : 'ZZZZ';
            $deptB = isset($b['Departement']['name'])    ? strtoupper(trim($b['Departement']['name'])) : 'ZZZZ';
            if ($deptA !== $deptB) return strcmp($deptA, $deptB);

            return strcmp(strtoupper($a['User']['name']), strtoupper($b['User']['name']));
        });

        $title = "Rapport Anomalie Repos du $date_debut au $date_fin (jusqu'au $effective_fin) — Minimum $min_repos repos";

        $this->set(compact(
            'date_debut',
            'date_fin',
            'effective_fin',
            'days',
            'title',
            'min_repos',
            'usersView'
        ));
    }

    public function statanomalies($date_debut = null, $date_fin = null)
    {
        $this->loadModel("User");
        $this->loadModel("Pointage");
        $this->loadModel("Calcul");
        $this->loadModel("Departement");

        // ============ Période ============
        if ($this->request->is('post') && !empty($this->request->data["daterange"])) {
            $dr = explode(" / ", $this->request->data["daterange"]);
            if (count($dr) === 2) {
                $date_debut = $dr[0];
                $date_fin   = $dr[1];
            }
        }

        if (empty($date_debut) || empty($date_fin)) {
            $currentMonth = (int) date('m');
            $currentYear  = (int) date('Y');
            $prevMonth    = $currentMonth - 1;
            $prevYear     = $currentYear;
            if ($prevMonth === 0) {
                $prevMonth = 12;
                $prevYear = $currentYear - 1;
            }
            $date_debut = sprintf('%04d-%02d-21', $prevYear, $prevMonth);
            $date_fin   = sprintf('%04d-%02d-20', $currentYear, $currentMonth);
        }

        // ============ Users ============
        $users = $this->User->find('all', [
            'fields' => [
                'User.id',
                'User.name',
                'User.mat',
                'User.mat_client',
                'User.departement_id',
                'User.section_id',
                'User.chantier_id',
                'User.societe_id'
            ],
            'conditions' => [
                'User.archive'               => 1,
                'User.departement_id NOT IN' => [129, 1],
                'User.societe_id'            => 1,
                'User.chantier_id'           => 1,
            ],
            'contain' => [
                'Departement' => ['fields' => ['id', 'name']],
                'Poste'       => ['fields' => ['id', 'poste']],
                'Section'     => ['fields' => ['id', 'name']],
                'Societe'     => ['fields' => ['id', 'nom']],
                'Chantier'    => ['fields' => ['id', 'nom']],
            ],
            'recursive' => 0
        ]);

        $userIds = Hash::extract($users, '{n}.User.id');

        // ============ Load ALL pointages ============
        $allPointages = $this->Pointage->find('all', [
            'conditions' => [
                'Pointage.user_id' => $userIds,
                'Pointage.archive' => 1,
                'Pointage.date >=' => $date_debut,
                'Pointage.date <=' => $date_fin . ' 23:59:59'
            ],
            'fields'    => ['Pointage.user_id', 'Pointage.date', 'Pointage.etat', 'Pointage.ip'],
            'order'     => ['Pointage.user_id', 'Pointage.date ASC'],
            'recursive' => -1
        ]);

        // Group by user_id → date
        $ptgByUser = [];
        foreach ($allPointages as $p) {
            $uid  = (int)$p['Pointage']['user_id'];
            $date = date('Y-m-d', strtotime($p['Pointage']['date']));
            $ptgByUser[$uid][$date][] = $p['Pointage'];
        }

        // ============ Load ALL calculs ============
        $allCalculs = $this->Calcul->find('all', [
            'conditions' => [
                'Calcul.user_id' => $userIds,
                'Calcul.date >=' => $date_debut,
                'Calcul.date <=' => $date_fin
            ],
            'fields'    => ['Calcul.user_id', 'Calcul.date'],
            'recursive' => -1
        ]);

        // Group by user_id → date
        $calcByUser = [];
        foreach ($allCalculs as $c)
            $calcByUser[$c['Calcul']['user_id']][$c['Calcul']['date']] = 1;

        // ============ Build anomalies ============
        $usersById = [];
        foreach ($users as $u)
            $usersById[$u['User']['id']] = $u;

        $anomalies = [];
        foreach ($ptgByUser as $uid => $dates) {
            foreach ($dates as $date => $pointages) {
                // Anomalie = has pointages but NO calcul for that day
                if (!isset($calcByUser[$uid][$date])) {
                    $anomalies[] = [
                        'User'        => $usersById[$uid]['User'],
                        'Societe'     => isset($usersById[$uid]['Societe'])     ? $usersById[$uid]['Societe']     : [],
                        'Chantier'    => isset($usersById[$uid]['Chantier'])    ? $usersById[$uid]['Chantier']    : [],
                        'Section'     => isset($usersById[$uid]['Section'])     ? $usersById[$uid]['Section']     : [],
                        'Departement' => isset($usersById[$uid]['Departement']) ? $usersById[$uid]['Departement'] : [],
                        'Poste'       => isset($usersById[$uid]['Poste'])       ? $usersById[$uid]['Poste']       : [],
                        'date'        => $date,
                        'nb_pointages' => count($pointages),
                        'pointages'   => $pointages
                    ];
                }
            }
        }

        // Sort by date → user name
        usort($anomalies, function ($a, $b) {
            if ($a['date'] !== $b['date']) return strcmp($a['date'], $b['date']);
            return strcmp($a['User']['name'], $b['User']['name']);
        });

        $title = "Rapport Anomalie Pointage du $date_debut au $date_fin";
        $this->set(compact('date_debut', 'date_fin', 'title', 'anomalies'));
    }


    public function statpresence($date = null)
    {
        $this->loadModel("User");
        $this->loadModel("Pointage");
        $this->loadModel("Planing");
        $this->loadModel("Departement");

        // ============ Date + Filters ============
        if ($this->request->is('post')) {
            if (!empty($this->request->data["date"]))
                $date = $this->request->data["date"];
        }
        if (empty($date)) $date = date('Y-m-d');

        // ✅ Read directly from POST (raw HTML form, no data[] prefix)
        $filter_societe  = isset($_POST['societe_id'])    && $_POST['societe_id']    !== '' ? (int)$_POST['societe_id']    : null;
        $filter_chantier = isset($_POST['chantier_id'])   && $_POST['chantier_id']   !== '' ? (int)$_POST['chantier_id']   : null;
        $filter_section  = isset($_POST['section_id'])    && $_POST['section_id']    !== '' ? (int)$_POST['section_id']    : null;
        $filter_dept     = isset($_POST['departement_id']) && $_POST['departement_id'] !== '' ? (int)$_POST['departement_id'] : null;
        $filter_poste    = isset($_POST['poste_id'])      && $_POST['poste_id']      !== '' ? (int)$_POST['poste_id']      : null;
        $filter_shift    = isset($_POST['shift'])         && $_POST['shift']         !== '' ? $_POST['shift']              : null;
        $filter_statut   = isset($_POST['statut'])        && $_POST['statut']        !== '' ? $_POST['statut']             : null;
        $date            = isset($_POST['date'])          && $_POST['date']          !== '' ? $_POST['date']               : $date;

        $date_prev = date('Y-m-d', strtotime($date . ' -1 day'));
        $date_next = date('Y-m-d', strtotime($date . ' +1 day'));

        // ============ Users ============
        $conditions = [
            'User.archive'               => 1,
            'User.departement_id NOT IN' => [129, 1],
            'User.societe_id'            => 1,
            'User.chantier_id'           => 1,
        ];
        if ($filter_societe)  $conditions['User.societe_id']     = $filter_societe;
        if ($filter_chantier) $conditions['User.chantier_id']    = $filter_chantier;
        if ($filter_section)  $conditions['User.section_id']     = $filter_section;
        if ($filter_dept)     $conditions['User.departement_id'] = $filter_dept;
        if ($filter_poste)    $conditions['User.poste_id']       = $filter_poste;

        $users = $this->User->find('all', [
            'fields' => [
                'User.id',
                'User.name',
                'User.nom',
                'User.prenom',
                'User.mat',
                'User.mat_client',
                'User.departement_id',
                'User.section_id',
                'User.chantier_id',
                'User.societe_id',
                'User.poste_id'
            ],
            'conditions' => $conditions,
            'contain' => [
                'Departement' => ['fields' => ['id', 'name']],
                'Poste'       => ['fields' => ['id', 'poste']],
                'Section'     => ['fields' => ['id', 'name']],
                'Societe'     => ['fields' => ['id', 'nom']],
                'Chantier'    => ['fields' => ['id', 'nom']],
            ],
            'recursive' => 0
        ]);

        $userIds = Hash::extract($users, '{n}.User.id');

        // ============ Load pointages ============
        $allPointages = $this->Pointage->find('all', [
            'conditions' => [
                'Pointage.user_id' => $userIds,
                'Pointage.archive' => 1,
                'Pointage.date >=' => $date_prev . ' 17:00:00',
                'Pointage.date <=' => $date_next . ' 09:00:00'
            ],
            'fields'    => ['Pointage.user_id', 'Pointage.date', 'Pointage.etat', 'Pointage.ip'],
            'order'     => ['Pointage.user_id', 'Pointage.date ASC'],
            'recursive' => -1
        ]);

        // Planning type for the selected day (prefer over punch etat)
        $planTypeByUser = [];
        if (!empty($userIds)) {
            $dayPlanings = $this->Planing->find('all', [
                'fields' => ['Planing.user_id', 'Planing.type'],
                'conditions' => [
                    'Planing.user_id' => $userIds,
                    'Planing.date'    => $date,
                ],
                'recursive' => -1
            ]);
            foreach ($dayPlanings as $pl) {
                $puid = (int)$pl['Planing']['user_id'];
                $ptype = strtoupper(trim((string)$pl['Planing']['type']));
                if ($ptype === 'NJ') $ptype = 'J';
                if ($ptype === 'NUIT') $ptype = 'N';
                if ($ptype === 'J' || $ptype === 'N') {
                    $planTypeByUser[$puid] = $ptype;
                }
            }
            unset($dayPlanings);
        }

        $ptgByUser = [];
        foreach ($allPointages as $p) {
            $uid   = (int)$p['Pointage']['user_id'];
            $pdate = date('Y-m-d', strtotime($p['Pointage']['date']));
            $time  = date('H:i:s', strtotime($p['Pointage']['date']));
            $plan  = isset($planTypeByUser[$uid]) ? $planTypeByUser[$uid] : null;

            // Ignore device etat — windows + planning only

            // N exit: today 00:00→09:00 (not if planned J — morning is day entry)
            if ($pdate === $date && $time < '09:00:00' && $plan !== 'J') {
                if (!isset($ptgByUser[$uid]['sortie_n']))
                    $ptgByUser[$uid]['sortie_n'] = $p['Pointage'];
            }

            // J entry: today 05:00→13:00 (not early morning if planned N — that is night exit)
            if ($pdate === $date && $time >= '05:00:00' && $time < '13:00:00') {
                if (!($plan === 'N' && $time < '09:00:00')) {
                    if (!isset($ptgByUser[$uid]['entree_j']))
                        $ptgByUser[$uid]['entree_j'] = $p['Pointage'];
                }
            }

            // J exit: today 17:00→18:59
            if ($pdate === $date && $time >= '17:00:00' && $time < '19:00:00')
                $ptgByUser[$uid]['sortie_j'] = $p['Pointage'];

            // N entry: yesterday 17:00→23:59
            if ($pdate === $date_prev && $time >= '17:00:00')
                if (!isset($ptgByUser[$uid]['entree_n']))
                    $ptgByUser[$uid]['entree_n'] = $p['Pointage'];

            // N entry tonight: today 19:00→23:59
            if ($pdate === $date && $time >= '19:00:00')
                if (!isset($ptgByUser[$uid]['entree_n_today']))
                    $ptgByUser[$uid]['entree_n_today'] = $p['Pointage'];

            // Any pointage today (fallback)
            if ($pdate === $date)
                if (!isset($ptgByUser[$uid]['any_today']))
                    $ptgByUser[$uid]['any_today'] = $p['Pointage'];
        }

        // ============ Build presence ============
        $presents = $encours = $absents = [];

        foreach ($users as $u) {
            $uid = (int)$u['User']['id'];
            $ptg = isset($ptgByUser[$uid]) ? $ptgByUser[$uid] : [];
            $planShift = isset($planTypeByUser[$uid]) ? $planTypeByUser[$uid] : null;

            $shift = $entree = $sortie = $ptse = $ptss = null;
            $statut = 'absent';

            // Prefer night chain when planning is N
            $useNight = ($planShift === 'N')
                || (!isset($ptg['entree_j']) && (isset($ptg['entree_n']) || isset($ptg['entree_n_today'])));

            if (!$useNight && isset($ptg['entree_j'])) {
                $shift  = $planShift ? $planShift : 'J';
                $entree = date('H:i', strtotime($ptg['entree_j']['date']));
                $ptse   = $ptg['entree_j']['ip'];
                $statut = 'encours';
                if (isset($ptg['sortie_j'])) {
                    $sortie = date('H:i', strtotime($ptg['sortie_j']['date']));
                    $ptss   = $ptg['sortie_j']['ip'];
                    $statut = 'sorti';
                }
            } elseif (isset($ptg['entree_n'])) {
                $shift  = $planShift ? $planShift : 'N';
                $entree = date('H:i', strtotime($ptg['entree_n']['date']));
                $ptse   = $ptg['entree_n']['ip'];
                $statut = 'encours';
                if (isset($ptg['sortie_n'])) {
                    $sortie = date('H:i', strtotime($ptg['sortie_n']['date']));
                    $ptss   = $ptg['sortie_n']['ip'];
                    $statut = 'sorti';
                }
            } elseif (isset($ptg['entree_n_today'])) {
                $shift  = $planShift ? $planShift : 'N';
                $entree = date('H:i', strtotime($ptg['entree_n_today']['date']));
                $ptse   = $ptg['entree_n_today']['ip'];
                $statut = 'encours';
            } elseif (isset($ptg['entree_j'])) {
                $shift  = $planShift ? $planShift : 'J';
                $entree = date('H:i', strtotime($ptg['entree_j']['date']));
                $ptse   = $ptg['entree_j']['ip'];
                $statut = 'encours';
                if (isset($ptg['sortie_j'])) {
                    $sortie = date('H:i', strtotime($ptg['sortie_j']['date']));
                    $ptss   = $ptg['sortie_j']['ip'];
                    $statut = 'sorti';
                }
            } elseif (isset($ptg['any_today'])) {
                $shift  = $planShift ? $planShift : 'ND';
                $entree = date('H:i', strtotime($ptg['any_today']['date']));
                $ptse   = $ptg['any_today']['ip'];
                $statut = 'encours';
            }

            // ✅ Shift filter
            if ($filter_shift) {
                if ($statut === 'absent') continue;
                if ($shift !== $filter_shift) continue;
            }

            // ✅ Statut filter
            if ($filter_statut) {
                if ($filter_statut === 'present' && !in_array($statut, ['encours', 'sorti'], true)) {
                    continue;
                }
                if ($filter_statut === 'absent' && $statut !== 'absent') {
                    continue;
                }
                if ($filter_statut !== 'present' && $filter_statut !== 'absent' && $statut !== $filter_statut) {
                    continue;
                }
            }

            $row = [
                'User'             => $u['User'],
                'Societe'          => isset($u['Societe'])     ? $u['Societe']     : [],
                'Chantier'         => isset($u['Chantier'])    ? $u['Chantier']    : [],
                'Section'          => isset($u['Section'])     ? $u['Section']     : [],
                'Departement'      => isset($u['Departement']) ? $u['Departement'] : [],
                'Poste'            => isset($u['Poste'])       ? $u['Poste']       : [],
                'shift'            => $shift,
                'entree'           => $entree,
                'sortie'           => $sortie,
                'pointeuse_entree' => $ptse,
                'pointeuse_sortie' => $ptss,
                'statut'           => $statut
            ];

            if ($statut === 'sorti')       $presents[] = $row;
            elseif ($statut === 'encours') $encours[]  = $row;
            else                           $absents[]  = $row;
        }

        foreach (['presents', 'encours', 'absents'] as $g) {
            usort($$g, function ($a, $b) {
                return strcmp(strtoupper($a['User']['name']), strtoupper($b['User']['name']));
            });
        }

        $usersView = array_merge($encours, $presents, $absents);

        // Pagination: 50 / 100 / 200 / 500 / Tous — default 50
        $export_fragment = !empty($_REQUEST['export_fragment']);
        list($per_page, $page, $forceAll) = $this->_resolvePagination($export_fragment);
        $totalUsers = count($usersView);
        list($usersView, $page, $totalPages, $per_page) = $this->_slicePage($usersView, $per_page, $page, $forceAll);
        $perPageOptions = [50, 100, 200, 500, 'all'];
        $auto_export = '';
        $paginationItems = $this->_paginationItems($page, $totalPages);

        if ($export_fragment) {
            $this->layout = false;
        }

        // ============ Dropdown options ============
        $societes     = $this->User->Societe->find('list',     ['fields' => ['id', 'nom']]);
        $chantiers    = $this->User->Chantier->find('list',    ['fields' => ['id', 'nom']]);
        $sections     = $this->User->Section->find('list',     ['fields' => ['id', 'name']]);
        $departements = $this->User->Departement->find('list', ['fields' => ['id', 'name']]);
        $postes       = $this->User->Poste->find('list',       ['fields' => ['id', 'poste']]);

        $title         = "Rapport de Présence du " . date('d/m/Y', strtotime($date));
        $total_present = count($presents) + count($encours);
        $total_absent  = count($absents);

        $this->set(compact(
            'date',
            'title',
            'usersView',
            'total_present',
            'total_absent',
            'societes',
            'chantiers',
            'sections',
            'departements',
            'postes',
            'filter_societe',
            'filter_chantier',
            'filter_section',
            'filter_dept',
            'filter_poste',
            'filter_shift',
            'filter_statut',
            'per_page',
            'page',
            'totalPages',
            'totalUsers',
            'perPageOptions',
            'auto_export',
            'export_fragment',
            'paginationItems'
        ));
    }

    public function rapport_jour()
    {
        $this->loadModel('User');
        $this->loadModel('Calcul');

        // ============ Date + Filters ============
        $date = date('Y-m-d');

        if ($this->request->is('post')) {
            if (!empty($_POST['date']))
                $date = $_POST['date'];
        }

        $filter_societe  = isset($_POST['societe_id'])     && $_POST['societe_id']     !== '' ? (int)$_POST['societe_id']     : null;
        $filter_chantier = isset($_POST['chantier_id'])    && $_POST['chantier_id']    !== '' ? (int)$_POST['chantier_id']    : null;
        $filter_section  = isset($_POST['section_id'])     && $_POST['section_id']     !== '' ? (int)$_POST['section_id']     : null;
        $filter_dept     = isset($_POST['departement_id']) && $_POST['departement_id'] !== '' ? (int)$_POST['departement_id'] : null;
        $filter_poste    = isset($_POST['poste_id'])       && $_POST['poste_id']       !== '' ? (int)$_POST['poste_id']       : null;
        $filter_shift    = isset($_POST['shift'])          && $_POST['shift']          !== '' ? $_POST['shift']               : null;
        $filter_statut   = isset($_POST['statut'])         && $_POST['statut']         !== '' ? $_POST['statut']              : null;

        // ============ Users ============
        $conditions = [
            'User.archive'               => 1,
            'User.departement_id NOT IN' => [129, 1],
            'User.societe_id'            => 1,
            'User.chantier_id'           => 1,
        ];
        if ($filter_societe)  $conditions['User.societe_id']     = $filter_societe;
        if ($filter_chantier) $conditions['User.chantier_id']    = $filter_chantier;
        if ($filter_section)  $conditions['User.section_id']     = $filter_section;
        if ($filter_dept)     $conditions['User.departement_id'] = $filter_dept;
        if ($filter_poste)    $conditions['User.poste_id']       = $filter_poste;

        $users = $this->User->find('all', [
            'fields' => [
                'User.id',
                'User.name',
                'User.mat',
                'User.mat_client',
                'User.departement_id',
                'User.section_id',
                'User.chantier_id',
                'User.societe_id',
                'User.poste_id'
            ],
            'conditions' => $conditions,
            'contain' => [
                'Departement' => ['fields' => ['id', 'name']],
                'Poste'       => ['fields' => ['id', 'poste']],
                'Section'     => ['fields' => ['id', 'name']],
                'Societe'     => ['fields' => ['id', 'nom']],
                'Chantier'    => ['fields' => ['id', 'nom']],
            ],
            'recursive' => 0
        ]);

        $userIds = Hash::extract($users, '{n}.User.id');

        // ============ Load calculs for this date ============
        $allCalculs = [];
        if (!empty($userIds)) {
            $allCalculs = $this->Calcul->find('all', [
                'conditions' => [
                    'Calcul.user_id' => $userIds,
                    'Calcul.date'    => $date,
                    'Calcul.excess_hours >' => 0,

                ],
                'fields' => [
                    'Calcul.id',
                    'Calcul.user_id',
                    'Calcul.date',
                    'Calcul.type',
                    'Calcul.heures_pratiques',
                    'Calcul.heures_pratiques_str',
                    'Calcul.excess_hours',
                    'Calcul.valide',
                    'Calcul.heure_debut_planing',
                    'Calcul.heure_fin_planing',
                ],
                'recursive' => -1
            ]);
        }

        // Index by user_id
        $calculByUser = [];
        foreach ($allCalculs as $c) {
            $calculByUser[(int)$c['Calcul']['user_id']] = $c['Calcul'];
        }

        // ============ Build rows ============
        $valides = $nonvalides = $absents = [];

        foreach ($users as $u) {
            $uid    = (int)$u['User']['id'];
            $calcul = isset($calculByUser[$uid]) ? $calculByUser[$uid] : null;

            $statut      = 'absent';
            $shift       = null;
            $hp_str      = null;
            $excess      = null;
            $valide      = null;
            $calcul_id   = null;
            $planing_in  = null;
            $planing_out = null;

            if ($calcul) {
                $type = strtoupper(trim((string)$calcul['type']));
                if ($type === 'NJ') $type = 'J';
                $shift       = $type;
                $hp_str      = $calcul['heures_pratiques_str'] ?? '00:00';
                $excess      = (int)($calcul['excess_hours']   ?? 0);
                $valide      = (int)($calcul['valide']         ?? 0);
                $calcul_id   = $calcul['id'];
                $planing_in  = $calcul['heure_debut_planing']  ?? null;
                $planing_out = $calcul['heure_fin_planing']    ?? null;
                $statut      = $valide ? 'valide' : 'nonvalide';
            }

            // Shift filter
            if ($filter_shift) {
                if ($statut === 'absent') continue;
                if ($shift !== $filter_shift) continue;
            }

            // Statut filter
            if ($filter_statut && $statut !== $filter_statut) continue;

            $row = [
                'User'        => $u['User'],
                'Societe'     => $u['Societe']     ?? [],
                'Chantier'    => $u['Chantier']    ?? [],
                'Section'     => $u['Section']     ?? [],
                'Departement' => $u['Departement'] ?? [],
                'Poste'       => $u['Poste']       ?? [],
                'shift'       => $shift,
                'hp_str'      => $hp_str,
                'excess'      => $excess,
                'valide'      => $valide,
                'calcul_id'   => $calcul_id,
                'planing_in'  => $planing_in,
                'planing_out' => $planing_out,
                'statut'      => $statut,
            ];

            if ($statut === 'valide')        $valides[]    = $row;
            elseif ($statut === 'nonvalide') $nonvalides[] = $row;
            else                             $absents[]    = $row;
        }

        foreach (['valides', 'nonvalides', 'absents'] as $g) {
            usort($$g, function ($a, $b) {
                return strcmp(strtoupper($a['User']['name']), strtoupper($b['User']['name']));
            });
        }

        // Non validés d'abord, puis validés, puis absents
        $usersView = array_merge($nonvalides, $valides, $absents);

        // ============ Dropdown options ============
        $societes     = $this->User->Societe->find('list',     ['fields' => ['id', 'nom']]);
        $chantiers    = $this->User->Chantier->find('list',    ['fields' => ['id', 'nom']]);
        $sections     = $this->User->Section->find('list',     ['fields' => ['id', 'name']]);
        $departements = $this->User->Departement->find('list', ['fields' => ['id', 'name']]);
        $postes       = $this->User->Poste->find('list',       ['fields' => ['id', 'poste']]);

        $title            = "Rapport Heures Sup du " . date('d/m/Y', strtotime($date));
        $total_valide     = count($valides);
        $total_nonvalide  = count($nonvalides);
        $total_absent     = count($absents);

        $this->set(compact(
            'date',
            'title',
            'usersView',
            'total_valide',
            'total_nonvalide',
            'total_absent',
            'societes',
            'chantiers',
            'sections',
            'departements',
            'postes',
            'filter_societe',
            'filter_chantier',
            'filter_section',
            'filter_dept',
            'filter_poste',
            'filter_shift',
            'filter_statut'
        ));
    }

    /**
     * Build page list like: 1, 2, 3, …, 34
     * @return array mixed ints and '...'
     */
    private function _paginationItems($page, $totalPages)
    {
        $totalPages = (int)$totalPages;
        $page = (int)$page;
        if ($totalPages <= 1) {
            return [1];
        }
        $show = [];
        $show[1] = true;
        $show[$totalPages] = true;
        for ($i = $page - 1; $i <= $page + 1; $i++) {
            if ($i >= 1 && $i <= $totalPages) {
                $show[$i] = true;
            }
        }
        if ($page <= 3) {
            $show[2] = true;
            $show[3] = true;
            $show[4] = true;
        }
        if ($page >= $totalPages - 2) {
            $show[$totalPages - 1] = true;
            $show[$totalPages - 2] = true;
            $show[$totalPages - 3] = true;
        }
        ksort($show);
        $items = [];
        $prev = 0;
        foreach (array_keys($show) as $p) {
            if ($p < 1 || $p > $totalPages) {
                continue;
            }
            if ($prev && $p > $prev + 1) {
                $items[] = '...';
            }
            $items[] = $p;
            $prev = $p;
        }
        return $items;
    }

    /**
     * @return array [per_page (int|'all'), page (int), forceAll (bool)]
     */
    private function _resolvePagination($forceAll = false)
    {
        $raw = isset($_REQUEST['per_page']) ? $_REQUEST['per_page'] : 50;
        if ($raw === 'all' || $raw === 'Tous' || $raw === 'TOUS') {
            $per_page = 'all';
        } else {
            $per_page = (int)$raw;
            if (!in_array($per_page, [50, 100, 200, 500], true)) {
                $per_page = 50;
            }
        }
        $page = isset($_REQUEST['page']) ? max(1, (int)$_REQUEST['page']) : 1;
        if ($forceAll) {
            $per_page = 'all';
            $page = 1;
        }
        return [$per_page, $page, ($per_page === 'all')];
    }

    /**
     * @return array [sliced rows, page, totalPages, per_page]
     */
    private function _slicePage(array $rows, $per_page, $page, $forceAll = false)
    {
        $total = count($rows);
        if ($forceAll || $per_page === 'all') {
            return [$rows, 1, 1, 'all'];
        }
        $per = (int)$per_page;
        if ($per < 1) {
            $per = 50;
        }
        $totalPages = max(1, (int)ceil($total / $per));
        $page = min(max(1, (int)$page), $totalPages);
        $offset = ($page - 1) * $per;
        return [array_slice($rows, $offset, $per), $page, $totalPages, $per];
    }
}
