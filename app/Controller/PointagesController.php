<?php

App::uses('AppController', 'Controller');

/**
 * Pointages Controller
 *
 * @property Pointage $Pointage
 * @property PaginatorComponent $Paginator
 */
class PointagesController extends AppController
{

    function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow('addfile', 'timer', "deletedoublons");
    }

    function timer()
    {
        echo 2;
        exit();
    }



    public function addpointagemanuel()
    {
        $this->Auth->allow();

        if ($this->request->is('post')) {
            $data = $this->request->data['Pointage'];



            // CORRECTION : Extraire correctement les user_id du tableau imbriqué
            $userIds = array();

            if (isset($data['user_id']) && is_array($data['user_id'])) {
                foreach ($data['user_id'] as $key => $value) {
                    if (is_array($value) && isset($value[0])) {
                        // Cas: array(0 => '1952')
                        $userIds[] = $value[0];
                    } elseif (!empty($value) && $value !== '') {
                        // Cas: valeur simple
                        $userIds[] = $value;
                    }
                }
            }

            // Filtrer les valeurs vides
            $userIds = array_filter($userIds);


            // Si aucun user_id valide, arrêter
            if (empty($userIds)) {
                $this->Flash->error(__('Aucun utilisateur sélectionné.'));
                return $this->redirect($this->referer());
            }

            $etat = $data['etat'];
            $time = $data['time'];
            $addBy = $data['add_by'];
            $datesInput = explode(',', $data['date']);

            $savedCount = 0;

            foreach ($userIds as $userId) {
                foreach ($datesInput as $dateStr) {
                    $dateStr = trim($dateStr);
                    if (!empty($dateStr)) {
                        // Conversion de la date
                        $dateSql = date("Y-m-d", strtotime(str_replace('/', '-', $dateStr))) . ' ' . $time;
                        $this->Pointage->create();
                        $saveData = array(
                            'user_id' => $userId,
                            'date' => $dateSql,
                            'add_by' => $addBy,
                            'ip' => null,
                            'pointeuse_id' => null,
                            'etat' => $etat,
                            'archive' => 1
                        );

                        if ($this->Pointage->save($saveData)) {
                            $savedCount++;
                        } else {
                            debug('❌ Erreur sauvegarde: ' . print_r($this->Pointage->validationErrors, true));
                        }
                    }
                }
            }

            if ($savedCount > 0) {
                $this->Flash->success(__('Pointages ajoutés avec succès.'));
            } else {
                $this->Flash->error(__('Aucun pointage n\'a été sauvegardé.'));
            }

            return $this->redirect($this->referer());
        }
    }





    public function addfile()
    {
        ini_set('memory_limit', '-1');
        set_time_limit(250);

        if (!$this->request->is('post')) {
            $this->response->statusCode(405);
            echo "Method Not Allowed";
            exit;
        }

        $raw = isset($this->request->data['Pointage']['data'])
            ? (string) $this->request->data['Pointage']['data']
            : '';

        if ($raw === '' && !empty($this->request->data['Pointage']['file']['tmp_name'])) {
            $tmp = $this->request->data['Pointage']['file']['tmp_name'];
            $raw = @file_get_contents($tmp) ?: '';
        }

        if ($raw === '' && !empty($this->request->data['Pointage']['data_b64'])) {
            $raw = base64_decode($this->request->data['Pointage']['data_b64'], true) ?: '';
        }

        if ($raw === '') {
            $this->response->statusCode(400);
            echo "Aucune donnée reçue (data/file/data_b64 manquants).";
            exit;
        }

        $users = [];
        $userss = $this->Pointage->User->find("list", ["fields" => ["mat", "id"]]);
        foreach ($userss as $mat => $uid) {
            $users[ltrim((string) $mat, '0')] = $uid;
        }

        $lines = preg_split("/\r\n|\n|\r/", $raw);
        if (!$lines)
            $lines = [];

        if (isset($lines[0]) && stripos($lines[0], 'pin;date;ip') !== false) {
            array_shift($lines);
        }

        // ✅ IP classification
        $entree_ips   = ['sortie base vie 1-1', 'sortie base vie 2-1', 'sortie base vie 3-1', 'porte principale in-1','entre principal 1-1','entre principal 2-1','entre principal 3-1','entre principal 4-1','entre principal 5-1'];
        $sortie_ips   = ['entre base vie 1-1', 'entre base vie 2-1', 'entre base vie 3-1', 'porte principale out-1' ,'sortie principal 1-1','sortie principal 2-1','sortie principal 3-1','sortie principal 4-1','sortie principal 5-1'];
        $dynamique_ips = ['192.168.192.113-1', 'base vie in out-1', 'parking vip-1','porte principale-1','vip-1','vip parking-1'];

        $inserted = 0;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '')
                continue;

            $parts = explode(';', $line);
            if (count($parts) < 3)
                continue;

            $pin     = trim($parts[0]);
            $dateStr = trim($parts[1]);
            $ip      = trim($parts[2]);

            if ($pin === '' || $dateStr === '' || $ip === '')
                continue;

            $pin_norm = ltrim($pin, '0');

            if (!isset($users[$pin_norm]))
                continue;

            // ✅ Detect etat from ip name
            $ip_lower = strtolower($ip);
            $etat     = -1; // default dynamique

            foreach ($entree_ips as $keyword) {
                if (strpos($ip_lower, $keyword) !== false) {
                    $etat = 1;
                    break;
                }
            }
            if ($etat === -1) {
                foreach ($sortie_ips as $keyword) {
                    if (strpos($ip_lower, $keyword) !== false) {
                        $etat = 0;
                        break;
                    }
                }
            }
            if ($etat === -1) {
                foreach ($dynamique_ips as $keyword) {
                    if (strpos($ip_lower, $keyword) !== false) {
                        $etat = -1;
                        break;
                    }
                }
            }

            $pointage = [
                "user_id" => $users[$pin_norm],
                "date"    => date("Y-m-d H:i:s", strtotime($dateStr)),
                "ip"      => $ip,
                "etat"    => $etat
            ];

            $this->Pointage->create();
            try {
                if ($this->Pointage->save($pointage)) {
                    $inserted++;
                }
            } catch (Exception $ex) {
            }
        }

        if (method_exists($this, 'deletedoublons')) {
            $this->deletedoublons();
        }

        echo "OK ($inserted insérés)";
        exit;
    }







    function system_get_pointage_reeltime($user_id = null)
    {
        $this->loadModel("User");
        $param = $this->Session->read('param');
        $this->User->recursive = -1;
        $this->loadModel("Planing");
        debug($this->Pointage->find("all"));
        exit();
        $this->Pointage->recursive = -1;
        $this->Planing->recursive = -1;
        $date_debut = $date_fin = date("Y-m-d");

        $users = $this->User->find('all', array('conditions' => array("User.id in($user_id)")));
        $pointages = $this->Pointage->find("all", array(
            'conditions' => array(
                "Pointage.user_id in($user_id)",
                "DATE(Pointage.date) between '$date_debut' and '$date_fin'"
            )
        ));
        $planings = $this->Planing->find("all", array(
            'conditions' => array(
                "Planing.user_id in($user_id)",
                "Planing.date between '$date_debut' and '$date_fin'"
            )
        ));
        $j = 0;
        foreach ($users as $user) {
            foreach ($planings as $planing) {

                $planing = $planing["Planing"];
                if ($planing["user_id"] != $user["User"]["id"])
                    continue;
                $etat = array();
                $etat["out"] = "";
                $etat["late_out"] = "";
                $etat["in"] = "";
                $etat["etat"] = "ABSENT";
                $etat["late_in"] = "";
                //Holiday OR off
                if ($planing["type"] == "OFF" || $planing["type"] == "HOLIDAYS" || $planing["type"] == "ABSENT") {
                    $etat["etat"] = $planing["type"];
                }
                foreach ($pointages as $pointage) {

                    $pointage = $pointage["Pointage"];
                    if ($pointage["user_id"] != $user["User"]["id"])
                        continue;
                    $date = explode(" ", $pointage["date"]);
                    if ($planing["date"] == $date[0]) {
                        //entrer
                        $diff = $this->system_get_diff_hour($date[1], $planing["heure_debut1"], 1);
                        if ($diff >= $param["in_avant"] && $diff <= $param["in_apres"]) {
                            $etat["in"] = $date[1];
                            $etat["etat"] = "Present";
                            $etat["late_in"] = $diff;
                        } elseif ($diff <= $param["in_retard"] && $diff >= $param["absent"]) {
                            $etat["in"] = $date[1];
                            $etat["late_in"] = $diff;
                            $etat["etat"] = "Retard";
                        }
                    }
                }
                $etat["planing_in"] = $planing["heure_debut1"];
                $users[$j]["Etat"] = $etat;
            }
            $j++;
        }
        return $users;
    }

    function system_get_diff_hour($heure_in, $heure_out, $onlymin = 0)
    {
        $from_time = strtotime("2008-12-13 $heure_in");
        $to_time = strtotime("2008-12-13 $heure_out");
        if ($onlymin != 0)
            return ($to_time - $from_time) / 60;

        $heure = round(abs(($to_time - $from_time) / 3600), 0);
        $min = (($to_time - $from_time) % 3600) / 60;
        $i = "";
        if ($min < 0) {
            $min = $min * -1;
            $i = "-";
        }
        if ($heure < 10)
            $heure = "0$heure";
        if ($min < 10)
            $min = "0$min";

        $data = "$i $heure:$min";

        return $data;
    }




    function deletedoublons()
    {
        $this->loadModel("User");
        $users = $this->User->find("list");
        foreach ($users as $k => $v) {
            $ps = $this->Pointage->find("all", array("conditions" => array("Pointage.user_id" => $k, 'Pointage.archive' => 1)));
            $d = date("1970-m-d H:i:s");
            foreach ($ps as $p) {
                $def = strtotime($p["Pointage"]["date"]) - strtotime($d);
                if ($def < 3600) {
                    $this->Pointage->id = $p["Pointage"]["id"];
                    $this->Pointage->delete();
                } else
                    $d = $p["Pointage"]["date"];
            }
        }
        $this->loadModel("Pointeus");
        $pointages = $this->Pointage->find("all", array("conditions" => array("Pointage.pointeuse_id is null")));
        $pointeuses = $this->Pointeus->find("all");
        foreach ($pointages as $p) {
            foreach ($pointeuses as $pt) {
                if (trim($pt["Pointeus"]["ip"]) == trim($p["Pointage"]["ip"])) {
                    $d = array();
                    $d["Pointage"]["pointeuse_id"] = $pt["Pointeus"]["id"];

                    // Only set etat for fixed devices (0 or 1), never for dynamic (-1)
                    if ($pt["Pointeus"]["type"] == 0 || $pt["Pointeus"]["type"] == 1) {
                        $d["Pointage"]["etat"] = $pt["Pointeus"]["type"];
                    }

                    $this->Pointage->id = $p["Pointage"]["id"];
                    $this->Pointage->save($d);
                    break;
                }
            }
        }
        return 0;
    }
}
