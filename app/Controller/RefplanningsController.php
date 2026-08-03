<?php

App::uses('AppController', 'Controller');


/**
 * Refplannings Controller
 *
 * @property Refplanning $Refplanning
 * @property PaginatorComponent $Paginator
 */
class RefplanningsController extends AppController
{

    /**
     * Components
     *
     * @var array
     */
    public $components = array('Paginator');

    /**
     * index method
     *
     * @return void
     */
    public function index()
    {
        $this->Refplanning->recursive = 0;
        $refs = $this->Refplanning->find("all");
        $i = 0;
        foreach ($refs as $r) {
            $d = $r["Refplanning"];
            $refs[$i]["Refplanning"]["debut_entree"] = $this->add_minute($d["start_hour"], $d["debut_entree"]);
            $refs[$i]["Refplanning"]["fin_entree"] = $this->add_minute($d["start_hour"], $d["fin_entree"]);
            $refs[$i]["Refplanning"]["debut_sorti"] = $this->add_minute($d["endhour"], $d["debut_sorti"]);
            $refs[$i]["Refplanning"]["fin_sorti"] = $this->add_minute($d["endhour"], $d["fin_sorti"]);
            $i++;
        }

        $this->set('refplannings', $refs);
    }



    /**
     * add method
     *
     * @return void
     */
    public function add()
    {
        if ($this->request->is('post')) {
            $this->Refplanning->create();
            $d = $this->request->data["Refplanning"];
            $d["debut_entree"] = $this->system_get_diff_hour($d["start_hour"], $d["debut_entree"]);
            $d["fin_entree"] = $this->system_get_diff_hour($d["start_hour"], $d["fin_entree"]);
            $d["debut_sorti"] = $this->system_get_diff_hour($d["endhour"], $d["debut_sorti"]);
            $d["fin_sorti"] = $this->system_get_diff_hour($d["endhour"], $d["fin_sorti"]);
            if ($this->Refplanning->save($d)) {
                $this->Session->setFlash(__('La refplanning à été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("La refplanning  n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
            }
        }
    }

    public function edit($id = null)
    {
        if (!$this->Refplanning->exists($id)) {
            throw new NotFoundException(__('Invalid Code planning'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            $d = $this->request->data["Refplanning"];
            $d["debut_entree"] = $this->system_get_diff_hour($d["start_hour"], $d["debut_entree"]);
            $d["fin_entree"] = $this->system_get_diff_hour($d["start_hour"], $d["fin_entree"]);
            $d["debut_sorti"] = $this->system_get_diff_hour($d["endhour"], $d["debut_sorti"]);
            $d["fin_sorti"] = $this->system_get_diff_hour($d["endhour"], $d["fin_sorti"]);

            if ($this->Refplanning->save($d)) {
                $this->Session->setFlash(__('The Code planning à été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The Code planning could not be saved. Please, try again.'));
            }
        } else {
            $data = $this->Refplanning->find('first', array('conditions' => array('Refplanning.id' => $id)));
            $d = $data["Refplanning"];
            $data["Refplanning"]["debut_entree"] = $this->add_minute($d["start_hour"], $d["debut_entree"]);
            $data["Refplanning"]["fin_entree"] = $this->add_minute($d["start_hour"], $d["fin_entree"]);
            $data["Refplanning"]["debut_sorti"] = $this->add_minute($d["endhour"], $d["debut_sorti"]);
            $data["Refplanning"]["fin_sorti"] = $this->add_minute($d["endhour"], $d["fin_sorti"]);
            $this->request->data = $data;
        }
    }

    /**
     * delete method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function delete($id = null)
    {
        $this->Refplanning->id = $id;
        if (!$this->Refplanning->exists()) {
            throw new NotFoundException(__('Invalid refplanning'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Refplanning->delete()) {
            $this->Session->setFlash(__('La Refplanning à été supprimer'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('Refplanning was not deleted'));
        return $this->redirect(array('action' => 'index'));
    }


    function system_get_diff_hour($heure_in, $heure_out)
    {
        $from_time = strtotime("1997-04-26 $heure_in");
        $to_time   = strtotime("1997-04-26 $heure_out");
        return ceil(($to_time - $from_time) / 60);
    }


    function add_minute($heure_in, $min)
    {
        $heure_in = $heure_in . ":00";
        $endTime = strtotime("$min minutes", strtotime($heure_in));
        return date('H:i', $endTime);
    }




    //13/10/2022 permet de faire 3*8 qui veux dire que RH peu ne pas planifié les employées et c le system qui doir detecté quel shift doit atrubué l sat
    //cette fonction est appeler dans users/system_get_pointage 477


    // Auto-génère un planning dès qu'un pointage existe (tous users, sans plage de dates).
   // etat ignoré. Priorité: paires le même jour (J), puis soir→matin suivant (N).
   // Doublons < 3 min ignorés. J si entrée < 17:00, N sinon.
   public function system_mise_ajour_planing($user_id = null, $date_debut = "", $date_fin = "")
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $this->loadModel("User");
        $this->loadModel("Pointage");
        $this->loadModel("Planing");
        $this->loadModel("Refplanning");
        $this->loadModel("Planingdeprt");

        // ============ Load ALL active users ============
        $conditions = ["User.archive" => 1];
        if ($user_id != null && $user_id !== '' && $user_id !== 'null')
            $conditions["User.id"] = $user_id;

        $utilisateurs = $this->User->find('all', [
            'conditions' => $conditions,
            'fields'     => ['User.id', 'User.departement_id'],
            'recursive'  => -1
        ]);
        if (empty($utilisateurs)) return "Aucun utilisateur";

        $userIds = Hash::extract($utilisateurs, '{n}.User.id');

        // ============ Load ALL archived pointages (no date range) ============
        $allPointages = $this->Pointage->find('all', [
            'conditions' => [
                'Pointage.user_id' => $userIds,
                'Pointage.archive' => 1
            ],
            'fields'    => ['Pointage.user_id', 'Pointage.date'],
            'order'     => ['Pointage.user_id ASC', 'Pointage.date ASC'],
            'recursive' => -1
        ]);

        $DEDUP_SECONDS = 180;
        $MAX_NIGHT_GAP = 16 * 3600;

        $rawByUser = [];
        foreach ($allPointages as $p) {
            $uid = (int)$p['Pointage']['user_id'];
            $rawByUser[$uid][] = $p['Pointage']['date'];
        }
        unset($allPointages);

        $shiftsByUser = [];
        foreach ($rawByUser as $uid => $datetimes) {
            // Dedup punches within 3 minutes
            $clean = [];
            $lastTs = null;
            foreach ($datetimes as $datetime) {
                $ts = strtotime($datetime);
                if ($lastTs !== null && ($ts - $lastTs) < $DEDUP_SECONDS)
                    continue;
                $clean[] = ['datetime' => $datetime, 'ts' => $ts, 'date' => substr($datetime, 0, 10), 'time' => substr($datetime, 11, 8)];
                $lastTs = $ts;
            }

            // Group by calendar date
            $byDate = [];
            foreach ($clean as $pt)
                $byDate[$pt['date']][] = $pt;

            $shifts = [];
            $leftovers = [];

            // Pass 1: same-day pairs (day shifts)
            ksort($byDate);
            foreach ($byDate as $date => $pts) {
                $i = 0;
                $n = count($pts);
                while ($i + 1 < $n) {
                    $in  = $pts[$i];
                    $out = $pts[$i + 1];
                    $type = ($in['time'] >= '17:00:00') ? 'N' : 'J';
                    $shifts[] = ['type' => $type, 'date' => $in['date'], 'entry_time' => $in['time']];
                    $i += 2;
                }
                if ($i < $n)
                    $leftovers[] = $pts[$i];
            }

            // Pass 2: leftover evening → next morning = night shift
            $i = 0;
            $n = count($leftovers);
            while ($i < $n) {
                $a = $leftovers[$i];
                if ($i + 1 < $n) {
                    $b = $leftovers[$i + 1];
                    $gap = $b['ts'] - $a['ts'];
                    $isNightPair = ($a['time'] >= '17:00:00' && $b['time'] < '12:00:00' && $gap > 0 && $gap <= $MAX_NIGHT_GAP);
                    if ($isNightPair) {
                        $shifts[] = ['type' => 'N', 'date' => $a['date'], 'entry_time' => $a['time']];
                        $i += 2;
                        continue;
                    }
                }
                // Orphan punch → open shift (IN without OUT)
                $type = ($a['time'] >= '17:00:00') ? 'N' : 'J';
                $shifts[] = ['type' => $type, 'date' => $a['date'], 'entry_time' => $a['time']];
                $i++;
            }

            $shiftsByUser[$uid] = $shifts;
        }
        unset($rawByUser);

        // ============ Load ALL existing plannings (no date range) ============
        $allPlanings = $this->Planing->find('all', [
            'conditions' => ['Planing.user_id' => $userIds],
            'fields'     => ['Planing.user_id', 'Planing.date', 'Planing.type'],
            'recursive'  => -1
        ]);

        $planByUser = [];
        foreach ($allPlanings as $p) {
            $uid  = (int)$p['Planing']['user_id'];
            $date = substr($p['Planing']['date'], 0, 10);
            $planByUser[$uid][$date] = $p['Planing']['type'];
        }
        unset($allPlanings);

        // ============ Load ALL refplannings by dept ============
        $allRefs = $this->Refplanning->find('all', ['recursive' => -1]);
        $refById = [];
        foreach ($allRefs as $ref)
            $refById[(int)$ref['Refplanning']['id']] = $ref['Refplanning'];
        unset($allRefs);

        $allRefLinks = $this->Planingdeprt->find('all', ['recursive' => -1]);
        $refByDept = [];
        foreach ($allRefLinks as $link)
            $refByDept[(int)$link['Planingdeprt']['departement_id']][] = (int)$link['Planingdeprt']['refplanning_id'];
        unset($allRefLinks);

        // ============ Create missing plannings ============
        foreach ($utilisateurs as $u) {
            $uid    = (int)$u['User']['id'];
            $dep_id = (int)$u['User']['departement_id'];

            $refs_dep = [];
            if (isset($refByDept[$dep_id])) {
                foreach ($refByDept[$dep_id] as $rid)
                    if (isset($refById[$rid]))
                        $refs_dep[] = $refById[$rid];
            }
            if (empty($refs_dep))
                $refs_dep = array_values($refById);

            $shifts = isset($shiftsByUser[$uid]) ? $shiftsByUser[$uid] : [];

            foreach ($shifts as $shift) {
                $date_shift = $shift['date'];
                $type_shift = $shift['type'];

                if (isset($planByUser[$uid][$date_shift])) continue;

                if ($type_shift === 'N') {
                    $created = false;
                    foreach ($refs_dep as $r) {
                        if ($this->isNightRef($r)) {
                            $this->creer_planning_jour($uid, $date_shift, $r);
                            $planByUser[$uid][$date_shift] = 'N';
                            $created = true;
                            break;
                        }
                    }
                    if (!$created && !empty($refs_dep)) {
                        $this->creer_planning_jour($uid, $date_shift, $refs_dep[0]);
                        $planByUser[$uid][$date_shift] = 'N';
                    }
                } else {
                    $created = false;
                    foreach ($refs_dep as $r) {
                        if (!$this->isNightRef($r) && $this->heure_correspond_planning_jour($shift['entry_time'], $r)) {
                            $this->creer_planning_jour($uid, $date_shift, $r);
                            $planByUser[$uid][$date_shift] = 'J';
                            $created = true;
                            break;
                        }
                    }
                    if (!$created) {
                        foreach ($refs_dep as $r) {
                            if (!$this->isNightRef($r)) {
                                $this->creer_planning_jour($uid, $date_shift, $r);
                                $planByUser[$uid][$date_shift] = 'J';
                                $created = true;
                                break;
                            }
                        }
                    }
                }
            }
        }

        return "Mise à jour planning terminée";
    }

    // Vérifie si un pointage 00:00..08:00 correspond à un shift de nuit (pour la VEILLE)
    private function pointage_nuit_correspond($heure_pointage, $ref)
    {
        $pt = $this->convertir_heure_minutes($heure_pointage);
        if ($pt < 0 || $pt > 480) return false;          // fenêtre 00:00..08:00
        if (!$this->isNightRef($ref)) return false;      // doit être un ref de nuit

        // Décalage vs heure de début, en gérant le passage minuit (ajout 24h)
        $debut = $this->convertir_heure_minutes($ref["start_hour"]);
        $ecart = ($pt + 1440) - $debut;

        // Fenêtre d'entrée autorisée
        return ($ecart >= $ref["debut_entree"] && $ecart <= ($ref["fin_entree"] + $ref["marge_retard"]));
    }

    // Vérifie si un pointage du JOUR matche le refplanning (jour ou début nuit)
    private function heure_correspond_planning_jour($heure_pointage, $ref)
    {
        $pt = $this->convertir_heure_minutes($heure_pointage);
        $debut = $this->convertir_heure_minutes($ref["start_hour"]);

        if ($this->isNightRef($ref)) {
            // Début de nuit accepté entre 18:00 et 23:59
            if ($pt < 1080 || $pt > 1439) return false;
            $ecart = $pt - $debut;
            return ($ecart >= $ref["debut_entree"] && $ecart <= ($ref["fin_entree"] + $ref["marge_retard"]));
        }

        // Shift normal (matin/après-midi)
        $ecart = $pt - $debut;
        return ($ecart >= $ref["debut_entree"] && $ecart <= ($ref["fin_entree"] + $ref["marge_retard"]));
    }

    // Détermine si un refplanning est de NUIT (logique horaire + code)
    private function isNightRef($ref)
    {
        $sh = $this->convertir_heure_minutes($ref['start_hour']);
        $eh = $this->convertir_heure_minutes($ref['endhour']);
        $code = strtoupper(trim($ref['code']));
        // Nuit si: début >= 18:00, ou fin < début (passe minuit), ou code explicite
        return ($sh >= 18 * 60) || ($eh < $sh) || in_array($code, ['N', 'NUIT']);
    }

    // Fonction pour convertir heure en minutes depuis minuit
    private function convertir_heure_minutes($heure)
    {
        $parts = explode(':', $heure);
        return ((int)$parts[0]) * 60 + ((int)$parts[1]);
    }

    private function creer_planning_nuit($user_id, $date_hier, $ref)
    {
        $exists = $this->Planing->find('count', [
            'conditions' => ['Planing.user_id' => $user_id, 'DATE(Planing.date)' => $date_hier],
            'recursive'  => -1
        ]);
        if ($exists > 0) return;

        $this->Planing->create();
        $this->Planing->save([
            "Planing" => [
                "user_id"        => $user_id,
                "date"           => $date_hier,
                "heure_debut1"   => $ref["start_hour"],
                "heure_fin1"     => $ref["endhour"],
                "type"           => $ref["code"],
                "refplanning_id" => $ref["id"],
                "automatique"    => 1
            ]
        ]);
    }

    private function creer_planning_jour($user_id, $date, $ref)
    {
        $exists = $this->Planing->find('count', [
            'conditions' => ['Planing.user_id' => $user_id, 'DATE(Planing.date)' => $date],
            'recursive'  => -1
        ]);
        if ($exists > 0) return;

        $this->Planing->create();
        $this->Planing->save([
            "Planing" => [
                "user_id"        => $user_id,
                "date"           => $date,
                "heure_debut1"   => $ref["start_hour"],
                "heure_fin1"     => $ref["endhour"],
                "type"           => $ref["code"],
                "refplanning_id" => $ref["id"],
                "automatique"    => 1
            ]
        ]);
    }



    //hadi sa marche ila kan kola departement 3andha unplaning deferent mais homa 9rab like departement administratif entrer a 08:00 et departement prod entrer a 07:00 ----------fais le 01/12/2022 
    // Retourne les Refplannings liés à un département via planingdeprts (sécurisé)
    function getrefplannings($departement_id)
    {
        $this->loadModel("Planingdeprt");
        $this->Planingdeprt->recursive = -1;

        // Récupérer les liaisons du département
        $links = $this->Planingdeprt->find('all', [
            'conditions' => ['Planingdeprt.departement_id' => (int)$departement_id],
            'fields'     => ['Planingdeprt.refplanning_id'],
            'recursive'  => -1
        ]);
        if (empty($links)) return [];

        // Extraire IDs
        $ids = array_map(function ($r) {
            return (int)$r['Planingdeprt']['refplanning_id'];
        }, $links);

        // Charger les refplannings concernés
        return $this->Refplanning->find('all', [
            'conditions' => ['Refplanning.id' => $ids],
            'order'      => ['Refplanning.id ASC'],
            'recursive'  => -1
        ]);
    }
}
