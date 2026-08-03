<?php
App::uses('AppController', 'Controller');
class UsersController extends AppController
{


    public $components = ['Paginator'];

    function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow('login', "logout","get_bus_by_userid");
        $this->Auth->authError = __('Vous devez être connecté.');
        $this->Auth->loginError = __('Nom d\'utilisateur ou mot de passe invalide, réessayez');
    }

    function editpass()
    {
        if ($this->request->is('post') || $this->request->is('put')) {
            $this->User->id = AuthComponent::user("id");
            $d = array();
            $d["User"]["password"] = $this->request->data["User"]["password"];
            $this->User->save($d);
            $this->Session->setFlash(__('La user à été enregistré'));
            return $this->redirect(array('action' => 'view', $id));
        }
    }

    function get_user_from_excel()
    {
        $update = $neww = 0;
        if ($this->request->is('post')) {
            $data = $this->request->data["User"]["file"];
            $file = $data['tmp_name'];
            $date = date('H-i-s');
            $image = '';

            if (!empty($file)) {
                $ext = explode(".", $data['name']);
                $ext = $ext[count($ext) - 1];
                $image = $date . '' . rand() . ".$ext";
                move_uploaded_file($file, "files/" . $image);
            }

            require_once 'SimpleXLSX.php';
            $this->User->recursive = -1;
            $users = $this->User->find('all');

            if ($xlsx = SimpleXLSX::parse(WWW_ROOT . "files/$image")) {
                $jj = 0;
                // ✅ Load postes once (IMPORTANT)
                $postes = $this->User->Poste->find('list', [
                    'fields' => ['poste', 'id']
                ]);
                foreach ($xlsx->rows() as $data) {
                    $jj++;
                    if ($jj == 1) continue; // skip header

                    // Skip empty rows
                    //if (empty(trim($data[1]))) continue;
                    if (empty(trim($data[2])) && empty(trim($data[3]))) continue;


                    // ---- [0] Société ----
                    $societes = $this->User->Societe->find('list', [
                        'fields' => ['nom', 'id']
                    ]);
                    $societeNom = trim($data[0]);
                    if (!empty($societeNom)) {
                        if (!isset($societes[$societeNom])) {
                            $this->User->Societe->create();
                            $this->User->Societe->save(['Societe' => ['nom' => $societeNom]]);
                            $societe_id = $this->User->Societe->id;
                        } else {
                            $societe_id = $societes[$societeNom];
                        }
                    } else {
                        $societe_id = null;
                    }

                    // ---- [8] Chantier ----
                    $chantiers = $this->User->Chantier->find('list', [
                        'fields' => ['nom', 'id']
                    ]);
                    $chantierNom = trim($data[8]);
                    if (!empty($chantierNom)) {
                        if (!isset($chantiers[$chantierNom])) {
                            $this->User->Chantier->create();
                            $this->User->Chantier->save([
                                'Chantier' => [
                                    'nom'       => $chantierNom,
                                    'societe_id' => $societe_id
                                ]
                            ]);
                            $chantier_id = $this->User->Chantier->id;
                        } else {
                            $chantier_id = $chantiers[$chantierNom];
                        }
                    } else {
                        $chantier_id = null;
                    }

                    // ---- [9] Section ----
                    $sections = $this->User->Section->find('list', [
                        'fields' => ['name', 'id']
                    ]);
                    $sectionNom = trim($data[9]);
                    if (!empty($sectionNom)) {
                        if (!isset($sections[$sectionNom])) {
                            $this->User->Section->create();
                            $this->User->Section->save([
                                'Section' => ['name' => $sectionNom],
                                'Chantier' => ['Chantier' => [$chantier_id]] // ✅ link to chantier via HABTM
                            ]);
                            $section_id = $this->User->Section->id;
                        } else {
                            $section_id = $sections[$sectionNom];
                        }
                    } else {
                        $section_id = null;
                    }

                    // ---- [10] Département (Service) ----
                    $dps = $this->User->Departement->find('list', [
                        'fields' => ['name', 'id']
                    ]);
                    $departement = trim($data[10]);
                    if (!empty($departement)) {
                        if (!isset($dps[$departement])) {
                            $this->User->Departement->create();
                            $this->User->Departement->save([
                                'Departement' => [
                                    'name'       => $departement,
                                    'section_id' => $section_id  // ✅ link to section
                                ]
                            ]);
                            $dpss = $this->User->Departement->id;
                        } else {
                            $dpss = $dps[$departement];
                        }
                    } else {
                        $dpss = null;
                    }

                    // ---- Dates ----
                    $date_naissance = trim($data[6]);
                    if (!empty($date_naissance)) {
                        $date_naissance = date('Y-m-d', strtotime($date_naissance));
                    }

                    $date_emboche = trim($data[7]);
                    if (!empty($date_emboche)) {
                        $date_emboche = date('Y-m-d', strtotime($date_emboche));
                    }

                    // ---- User data ----
                    $d = [];
                    $d["User"]["mat_client"]        = trim($data[1]);  // MATRICULE
                    $d["User"]["mat"]               = trim($data[14]);  // MATRICULE POINTEUSE
                    $d["User"]["resp1"]     = trim($data[15]);  // RESP 1
                    $d["User"]["resp2"]     = trim($data[16]);  // RESP 2
                    $d["User"]["base_vie"]  = trim($data[17]);  // BASE VIE (oui/non)
                    $d["User"]["transport"] = trim($data[18]);  // TRANSPORT
                    $d["User"]["loyer"]     = trim($data[19]);
                    $d["User"]["prenom"]            = trim($data[3]);  // PRENOM
                    $d["User"]["nom"]              = trim($data[2]);  // NOM
                    $d["User"]["name"] = trim(
                        $d["User"]["nom"] . ' ' .
                            $d["User"]["mat_client"] . ' ' .
                            $d["User"]["prenom"]
                    );
                    // $d["User"]["categorie"]         = trim($data[4]);  // CATEGORIE

                    // ---- [4] Categorie ----
                    $categories = $this->User->Categorie->find('list', [
                        'fields' => ['categorite', 'id']
                    ]);
                    $categorieNom = trim($data[4]);
                    if (!empty($categorieNom)) {
                        if (!isset($categories[$categorieNom])) {
                            $this->User->Categorie->create();
                            $this->User->Categorie->save(['Categorie' => ['categorite' => $categorieNom]]);
                            $categorie_id = $this->User->Categorie->id;
                        } else {
                            $categorie_id = $categories[$categorieNom];
                        }
                    } else {
                        $categorie_id = null;
                    }
                    $d["User"]["categorie_id"] = $categorie_id;



                    $d["User"]["type_contrat"]      = trim($data[5]);  // Type de contrat
                    $d["User"]["date_naissance"]    = $date_naissance; // DATE NAISSANCE
                    $d["User"]["date_emboche"]      = $date_emboche;   // DATE emboche
                    $posteNom = strtoupper(trim($data[11]));

                    if (!empty($posteNom)) {
                        if (!isset($postes[$posteNom])) {
                            // create new poste if not exists
                            $this->User->Poste->create();
                            $this->User->Poste->save([
                                'Poste' => ['poste' => $posteNom]
                            ]);
                            $poste_id = $this->User->Poste->id;

                            // add it to array to avoid duplicate inserts
                            $postes[$posteNom] = $poste_id;
                        } else {
                            $poste_id = $postes[$posteNom];
                        }
                    } else {
                        $poste_id = null;
                    }

                    $d["User"]['poste_id'] = $poste_id;
                    $d["User"]["CIN"]               = trim($data[12]); // CIN
                    $d["User"]["CNSS"]              = trim($data[13]); // CNSS
                    $d["User"]["societe_id"]        = $societe_id;
                    $d["User"]["chantier_id"]       = $chantier_id;
                    $d["User"]["section_id"]        = $section_id;
                    $d["User"]["departement_id"]    = $dpss;
                    //$d["User"]["name"] = trim($data[2] . ' ' . $data[3]); // CIN as username
                    //$d["User"]["password"]          = trim($data[12]); // CIN as password
                    $d["User"]["supervisor"]        = 1141;
                    $d["User"]["archive"]           = 1;
                    $d["User"]["photo"] = $d["User"]["mat"] . '.jpeg';
                    $kain = 0;
                    foreach ($users as $user) {
                        // ✅ Only match on mat_client if it's not empty
                        if (!empty($d["User"]["mat_client"]) && $d["User"]["mat_client"] == $user["User"]["mat_client"]) {
                            $this->User->id = $user["User"]["id"];
                            $kain = 1;
                            $update++;
                            break;
                        }
                    }
                    if ($kain == 0) {
                        $neww++;
                        $this->User->create();
                    }

                    $this->User->save($d);
                }
            }
        }

        $this->Session->setFlash("Total : " . ($update + $neww) . " — Ajouts : $neww — Mises à jour : $update");
        return $this->redirect($this->referer());
    }

    function system_getuser($id)
    {

        $this->User->recursive = -1;
        return $this->User->findById($id);
    }

    function reset_pointage_user($user_id)
    {
        $this->loadModel("Pointage");

        // Step 1: Get all pointages for this user, sorted by date ASC
        $pointages = $this->Pointage->find('all', array(
            'conditions' => array(
                'Pointage.user_id' => $user_id
            ),
            'order' => array('Pointage.date ASC'),
            'fields' => array('Pointage.id', 'Pointage.etat', 'Pointage.archive')
        ));

        // Step 2: Initialize variables
        $etat = 1; // first one should be 1

        // Step 3: Loop through each pointage
        foreach ($pointages as $p) {

            // Skip if archive = 0
            if ($p['Pointage']['archive'] == 0) {
                continue;
            }

            $id = $p['Pointage']['id'];

            // Save only the 'etat' field
            $this->Pointage->id = $id;
            $this->Pointage->saveField('etat', $etat);

            // Toggle between 1 and 0 for next record
            $etat = ($etat == 1) ? 0 : 1;
        }

        $this->Session->setFlash("Réinitialisation des pointages effectuée pour l'utilisateur. $user_id", 'Flash/success', array('class' => 'success'));
        return $this->redirect($this->referer());
    }

    public function download_badge()
    {
        if ($this->request->is('post')) {

            $userId = $this->request->data['User']['user_id'];
            $badgeType = $this->request->data['User']['badge_type'];

            $user = $this->User->findById($userId);
            if (!$user) {
                $this->Flash->error('Utilisateur introuvable.');
                return $this->redirect($this->referer());
            }

            $badges = [
                'anep' => [
                    'image' => '/img/badges/anep.png',
                    'class' => 'img-anep',
                    'title' => 'ANEP'
                ],
                'geocoding' => [
                    'image' => '/img/badges/geocoding.png',
                    'class' => 'geocoding-logo',
                    'title' => 'GEOCODING'
                ],
                'sgtm_sans_matricule' => [
                    'image' => '/img/badges/SGTM.png',
                    'class' => 'sgtm-logo-base',
                    'title' => 'SGTM'
                ],
                'sgtm_avec_matricule' => [
                    'image' => '/img/badges/SGTM.png',
                    'class' => 'sgtm-logo-base',
                    'title' => 'SGTM'
                ],
                'sgtmv1_sans_matricule' => [
                    'image' => '/img/badges/SGTM.png',
                    'class' => 'sgtm-logo-base',
                    'title' => 'SGTM'
                ],
                'sgtmv1_avec_matricule' => [
                    'image' => '/img/badges/SGTM.png',
                    'class' => 'sgtm-logo-base',
                    'title' => 'SGTM'
                ],
                'lpee' => [
                    'image' => '/img/badges/LPEE.png',
                    'class' => 'lpee-logo',
                    'title' => 'LPEE'
                ],
                'maffeis' => [
                    'image' => '/img/badges/MAFFEIS_engineering.png',
                    'class' => 'maffeis-logo',
                    'title' => 'MAFFEIS'
                ],
                'me_engineers' => [
                    'image' => '/img/badges/me_engineers.png',
                    'class' => 'me-engineers-logo',
                    'title' => 'ME ENGINEERS'
                ],
                'oualalou' => [
                    'image' => '/img/badges/OUALALOU_CHOI.png',
                    'class' => 'OUALALOU-logo',
                    'title' => 'OUALALOU + CHOI'
                ],
                'populous' => [
                    'image' => '/img/badges/POPULOUS.png',
                    'class' => 'populous-logo',
                    'title' => 'POPULOUS'
                ],
                'rlb' => [
                    'image' => '/img/badges/RLB.png',
                    'class' => 'rlb-logo',
                    'title' => 'RLB'
                ],
                'socotec' => [
                    'image' => '/img/badges/Socotec.png',
                    'class' => 'socotec-logo',
                    'title' => 'SOCOTEC'
                ],
                'sonarges' => [
                    'image' => '/img/badges/Sonarges.png',
                    'class' => 'sonarges-logo',
                    'title' => 'SONARGES'
                ],
                'tgcc_avec_matricule' => [
                    'image' => '/img/badges/TGCC.png',
                    'class' => 'tgcc-logo',
                    'title' => 'TGCC'
                ],
                'tgcc_sans_matricule' => [
                    'image' => '/img/badges/TGCC.png',
                    'class' => 'tgcc-logo',
                    'title' => 'TGCC'
                ]
            ];

            if (!isset($badges[$badgeType])) {
                $this->Flash->error('Type de badge invalide.');
                return $this->redirect($this->referer());
            }

            $badgeImage = $badges[$badgeType]['image'];
            $badgeClass = $badges[$badgeType]['class'];
            $badgeTitle = $badges[$badgeType]['title'];

            /* Matricule visibility */
            $showMatricule = in_array($badgeType, [
                'sgtm_avec_matricule',
                'tgcc_avec_matricule',
                'sgtmv1_avec_matricule'
            ]);

            $this->set(compact(
                'user',
                'badgeImage',
                'badgeClass',
                'badgeTitle',
                'badgeType',
                'showMatricule'
            ));

            // Set layout for rendering
            $this->layout = false;

            // Determine which view to render
            if (
                in_array($badgeType, [
                    'sgtmv1_avec_matricule',
                    'sgtmv1_sans_matricule'
                ])
            ) {
                $viewFile = 'badge_sgtm';
            } else {
                $viewFile = 'badge_template';
            }

            // Render the view to HTML
            $html = $this->render($viewFile);

            // Load mPDF library directly from src
            require_once(APP . 'Vendor' . DS . 'mpdf' . DS . 'mpdf' . DS . 'src' . DS . 'Mpdf.php');

            // Determine PDF dimensions based on matricule
            $pdfFormat = [86, 54]; // width x height in mm


            // Create mPDF instance with custom badge size
            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => [86, 54], // width x height
                'margin_left' => 0,
                'margin_right' => 0,
                'margin_top' => 0,
                'margin_bottom' => 0,
                'default_font' => 'dejavusans'
            ]);


            // Set PDF properties
            $mpdf->SetTitle('Badge - ' . $user['User']['nom'] . ' ' . $user['User']['prenom']);
            $mpdf->SetAuthor('Web gs2');
            $mpdf->SetCreator('mPDF');
            $mpdf->shrink_tables_to_fit = 1;
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->showImageErrors = true;

            // Write HTML to PDF
            $mpdf->WriteHTML($html);

            // Generate filename
            $filename = 'badge_' . $badgeType . '_' . $user['User']['nom'] . '_' . $user['User']['prenom'] . '.pdf';
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);

            // Output PDF as download
            $mpdf->Output($filename, 'D');

            // Exit to prevent CakePHP from sending additional output
            exit;
        }
    }

    public function download_carte_bus($userId = null)
    {
        $user = $this->User->findById($userId);
        if (!$user) {
            $this->Flash->error('Utilisateur introuvable.');
            return $this->redirect($this->referer());
        }

        $qrData = urlencode($user['User']['mat_client']);
        $qrPng = @file_get_contents("https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=$qrData");
        $qrDataUri = $qrPng !== false
            ? 'data:image/png;base64,' . base64_encode($qrPng)
            : '';

        $this->set(compact('user', 'qrDataUri'));

        $this->layout = false;
        $html = $this->render('carte_bus');

        require_once(APP . 'Vendor' . DS . 'mpdf' . DS . 'mpdf' . DS . 'src' . DS . 'Mpdf.php');

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [86, 54],
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'default_font' => 'dejavusans'
        ]);

        $mpdf->SetTitle('Carte bus - ' . $user['User']['nom'] . ' ' . $user['User']['prenom']);
        $mpdf->SetAuthor('Web gs2');
        $mpdf->SetCreator('mPDF');
        $mpdf->shrink_tables_to_fit = 1;
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->showImageErrors = true;

        $mpdf->WriteHTML($html);

        $filename = 'carte_bus_' . $user['User']['nom'] . '_' . $user['User']['prenom'] . '.pdf';
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);

        $mpdf->Output($filename, 'D');
        exit;
    }

    public function download_carte_bus_bulk()
    {
        $ids = array_filter(array_map('intval', explode(',', (string) $this->request->data('User.ids'))));
        if (empty($ids)) {
            $this->Flash->error('Aucun utilisateur sélectionné.');
            return $this->redirect($this->referer());
        }

        $users = $this->User->find('all', [
            'conditions' => ['User.id' => $ids],
            'recursive' => -1
        ]);

        foreach ($users as &$u) {
            $qrData = urlencode($u['User']['mat_client']);
            $qrPng = @file_get_contents("https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=$qrData");
            $u['qrDataUri'] = $qrPng !== false
                ? 'data:image/png;base64,' . base64_encode($qrPng)
                : '';
        }
        unset($u);

        $this->set(compact('users'));

        $this->layout = false;
        $html = $this->render('carte_bus_bulk');

        require_once(APP . 'Vendor' . DS . 'mpdf' . DS . 'mpdf' . DS . 'src' . DS . 'Mpdf.php');

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [86, 54],
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'default_font' => 'dejavusans'
        ]);

        $mpdf->SetTitle('Cartes bus');
        $mpdf->SetAuthor('Web gs2');
        $mpdf->SetCreator('mPDF');
        $mpdf->shrink_tables_to_fit = 1;
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->showImageErrors = true;

        $mpdf->WriteHTML($html);

        $mpdf->Output('cartes_bus.pdf', 'D');
        exit;
    }

    function login()
    {
        if (AuthComponent::user("type"))
            $this->redirect(array("controller" => "users", 'action' => 'index'));

        $titre = __('Connexion');
        $this->set(compact('titre'));

        if ($this->request->is('post')) {
            if ($this->Auth->login()) {

                if (AuthComponent::user("archive") == -1 && AuthComponent::user("type") != "Admin") {
                    $this->Session->setFlash("Erreur compte bloqué");
                    $this->redirect(array('action' => 'logout'));
                }

                $this->loadModel("Droit");
                $this->Droit->recursive = -1;
                $droits = $this->Droit->find('list', array('conditions' => array('Droit.user_id' => AuthComponent::user('id'))));
                $this->Session->write('droits', $droits);

                $param = $this->requestAction("/parms/system_get_param");
                $this->Session->setFlash("Bonjour");

                // Redirect based on user type and username
                if (AuthComponent::user("type") == "Employee") {
                    $this->redirect(array("controller" => "users", 'action' => 'logout'));
                } elseif (AuthComponent::user("type") == "Admin-visiteur") {
                    // Redirect user "said" to visiteurs page
                    $this->redirect(array("controller" => "parametres", 'action' => 'visiteurs'));
                } else {
                    // Default redirect for other users
                    $this->redirect(array("controller" => "users", 'action' => 'index'));
                }
            } else {
                $this->Session->setFlash(__('Identifiant ou mot de passe incorrect'));
            }
        }
        $this->layout = 'login';
    }

    function logout()
    {
        $this->Auth->logout();
        $this->Cookie->destroy();
        $this->redirect(array('action' => 'login'));
    }

    public function index()
    {
        $this->User->recursive = 0;

        // ✅ REPLACE WITH
        if ($this->request->is('post') && !empty($this->request->data['User']['reset'])) {
            $this->Session->delete('users_search');
            $this->Session->delete('users_filter');      // ✅ ADD THIS
            $this->Session->delete('users_search_sql');  // ✅ ADD THIS
            $this->redirect(['action' => 'index']);
        }

        // SAVE NEW SEARCH TO SESSION
        if ($this->request->is('post') && isset($this->request->data['User']['search'])) {
            $this->Session->write('users_search', trim($this->request->data['User']['search']));
        }

        // READ SEARCH FROM SESSION
        $searchTerm = $this->Session->read('users_search');

        // BUILD SEARCH SQL
        $searchSql = "";
        if (!empty($searchTerm)) {
            $t = str_replace("'", "''", $searchTerm);
            $searchSql = " and (
            User.nom LIKE '%$t%'
            OR User.prenom LIKE '%$t%'
            OR CONCAT(User.nom, ' ', User.prenom) LIKE '%$t%'
            OR User.mat LIKE '%$t%'
            OR User.mat_client LIKE '%$t%'
            OR User.CIN LIKE '%$t%'
        )";
        }

        // FILTER
        $filterConditions = "User.archive=1 and User.departement_id not in (129,1)";

        if ($this->request->is('post') && !isset($this->request->data['User']['search'])) {
            // NEW FILTER — build and save to session
            $d = $this->request->data['User'];

            if (!empty($d['societe_id']) && $d['societe_id'] != "0")
                $filterConditions .= " and User.societe_id = '" . (int)$d['societe_id'] . "'";

            if (!empty($d['chantier_id']) && $d['chantier_id'] != "0")
                $filterConditions .= " and User.chantier_id = '" . (int)$d['chantier_id'] . "'";

            if (!empty($d['section_id']) && $d['section_id'] != "0")
                $filterConditions .= " and User.section_id = '" . (int)$d['section_id'] . "'";

            if (!empty($d['departement_id']) && $d['departement_id'] != "0")
                $filterConditions .= " and User.departement_id = '" . (int)$d['departement_id'] . "'";

            if (!empty($d['poste_id']) && $d['poste_id'] != "0")
                $filterConditions .= " and User.poste_id = '" . (int)$d['poste_id'] . "'";

            if (!empty($d['type_contrat']) && $d['type_contrat'] != "0")
                $filterConditions .= " and LOWER(User.type_contrat) = '" . strtolower(str_replace("'", "''", $d['type_contrat'])) . "'";

            if (!empty($d['resp1']) && $d['resp1'] != "0")
                $filterConditions .= " and User.resp1 = '" . str_replace("'", "''", $d['resp1']) . "'";

            if (!empty($d['resp2']) && $d['resp2'] != "0")
                $filterConditions .= " and User.resp2 = '" . str_replace("'", "''", $d['resp2']) . "'";

            if (!empty($d['base_vie']) && $d['base_vie'] != "0")
                $filterConditions .= " and LOWER(User.base_vie) = '" . strtolower(str_replace("'", "''", $d['base_vie'])) . "'";

            if (!empty($d['transport']) && $d['transport'] != "0")
                $filterConditions .= " and LOWER(User.transport) = '" . strtolower(str_replace("'", "''", $d['transport'])) . "'";

            if (!empty($d['loyer']) && $d['loyer'] != "0")
                $filterConditions .= " and LOWER(User.loyer) = '" . strtolower(str_replace("'", "''", $d['loyer'])) . "'";

            $this->Session->write('users_filter', $filterConditions); // ✅ save only on POST

        } else {
            // GET (pagination) — restore from session
            $saved = $this->Session->read('users_filter');
            if (!empty($saved)) {
                $filterConditions = $saved; // ✅ restore, don't overwrite
            }
        }

        // Always apply user type restriction
        if (AuthComponent::user("type") != "Admin" && AuthComponent::user("type") != "Admin-visiteur")
            $filterConditions .= " and User.type='Employee'";

        $this->Session->write('users_search_sql', $searchSql);

        // PAGINATE
        $this->Paginator->settings = array(
            'conditions' => array("$filterConditions $searchSql"),
            'limit'      => 50,
            'order'      => array('User.id' => 'DESC')
        );
        $users = $this->Paginator->paginate('User');

        // DROPDOWN OPTIONS
        $this->User->recursive = -1;

        $societes = $this->User->Societe->find('list', ['fields' => ['id', 'nom']]);
        $societes[0] = "Choisissez";
        ksort($societes);

        $chantiers = $this->User->Chantier->find('list', ['fields' => ['id', 'nom']]);
        $chantiers[0] = "Choisissez";
        ksort($chantiers);

        $sections = $this->User->Section->find('list', ['fields' => ['id', 'name']]);
        $sections[0] = "Choisissez";
        ksort($sections);

        $departements = $this->User->Departement->find('list', ['fields' => ['id', 'name']]);
        $departements[0] = "Choisissez";
        ksort($departements);

        $postes = $this->User->Poste->find('list', ['fields' => ['id', 'poste']]);
        $postes[0] = "Choisissez";
        ksort($postes);

        $rawUsers = $this->User->find('all', [
            'fields'     => ['User.type_contrat', 'User.resp1', 'User.resp2', 'User.base_vie', 'User.transport', 'User.loyer'],
            'conditions' => ['User.archive' => 1]
        ]);

        $type_contrat = $resp1 = $resp2 = $base_vie = $transport = $loyer = ["0" => "Choisissez"];
        foreach ($rawUsers as $u) {
            $u = $u['User'];
            if (!empty($u['type_contrat'])) $type_contrat[$u['type_contrat']] = $u['type_contrat'];
            if (!empty($u['resp1']))        $resp1[$u['resp1']]               = $u['resp1'];
            if (!empty($u['resp2']))        $resp2[$u['resp2']]               = $u['resp2'];
            if (!empty($u['base_vie']))     $base_vie[$u['base_vie']]         = $u['base_vie'];
            if (!empty($u['transport']))    $transport[$u['transport']]       = $u['transport'];
            if (!empty($u['loyer']))        $loyer[$u['loyer']]               = $u['loyer'];
        }
        ksort($type_contrat);
        ksort($resp1);
        ksort($resp2);

        $supervisors = $this->User->find('list', array(
            "conditions" => array("User.type" => "Supervisor", "User.archive" => 1)
        ));

        // SEND TO VIEW
        $this->set(compact(
            'users',
            'searchTerm',
            'societes',
            'chantiers',
            'sections',
            'departements',
            'postes',
            'type_contrat',
            'resp1',
            'resp2',
            'base_vie',
            'transport',
            'loyer',
            'supervisors'
        ));
    }

    public function export()
    {
        $this->autoRender = false;

        $format = !empty($this->request->query['format'])
            ? $this->request->query['format']
            : 'excel';

        // READ CONDITIONS FROM SESSION
        $filterConditions = $this->Session->read('users_filter');
        $searchSql        = $this->Session->read('users_search_sql');

        if (empty($filterConditions)) {
            $filterConditions = "User.archive=1 and User.departement_id not in (129,1)";

            if (
                AuthComponent::user("type") != "Admin" &&
                AuthComponent::user("type") != "Admin-visiteur"
            ) {
                $filterConditions .= " and User.type='Employee'";
            }
        }

        // CONVERT ORM CONDITIONS TO RAW SQL
        $where = str_replace('User.', 'u.', $filterConditions);

        if (!empty($searchSql)) {
            $where .= str_replace('User.', 'u.', $searchSql);
        }

        // GET DATA
        $users = $this->User->query("
                SELECT
                    COALESCE(NULLIF(s.nom, ''), '-')                              AS societe,
                    COALESCE(NULLIF(u.mat_client, ''), '-')                       AS matricule_paie,
                    COALESCE(NULLIF(u.nom, ''), '-')                              AS nom,
                    COALESCE(NULLIF(u.prenom, ''), '-')                           AS prenom,
                    COALESCE(NULLIF(u.type_contrat, ''), '-')                     AS tp,
                    COALESCE(NULLIF(cat.categorite, ''), '-')                     AS nature_c,
                    COALESCE(DATE_FORMAT(u.date_naissance,'%d/%m/%Y'), '-')       AS date_naissance,
                    COALESCE(DATE_FORMAT(u.date_emboche,'%d/%m/%Y'), '-')         AS date_entree,
                    COALESCE(NULLIF(ch.nom, ''), '-')                             AS chantier,
                    COALESCE(NULLIF(sec.name, ''), '-')                           AS section,
                    COALESCE(NULLIF(d.name, ''), '-')                             AS service,
                    COALESCE(NULLIF(p.poste, ''), '-')                            AS fonction,
                    COALESCE(NULLIF(u.CIN, ''), '-')                              AS cin,
                    COALESCE(NULLIF(u.cnss, ''), '-')                             AS cnss,
                    COALESCE(NULLIF(u.mat, ''), '-')                              AS matricule_pointeuse,
                    COALESCE(NULLIF(u.resp1, ''), '-')                            AS resp1,
                    COALESCE(NULLIF(u.resp2, ''), '-')                            AS resp2,
                    CASE
                        WHEN LOWER(TRIM(u.base_vie)) IN ('oui','yes','1')
                            THEN 'Oui'
                        ELSE 'Non'
                    END                                                           AS base_vie,
                    COALESCE(NULLIF(u.transport, ''), '-')                        AS transport,
                    COALESCE(NULLIF(u.loyer, ''), '-')                            AS loyer

                FROM users u

                LEFT JOIN societes s
                    ON s.id = u.societe_id

                LEFT JOIN chantiers ch
                    ON ch.id = u.chantier_id

                LEFT JOIN sections sec
                    ON sec.id = u.section_id

                LEFT JOIN departements d
                    ON d.id = u.departement_id

                LEFT JOIN postes p
                    ON p.id = u.poste_id

                LEFT JOIN categories cat
                    ON cat.id = u.categorie_id

                WHERE $where

                ORDER BY u.id DESC
            ");

        // HEADERS
        $headers = array(
            'SOCIETE',
            'MATRICULE PAIE',
            'NOM',
            'PRENOM',
            'T P',
            'NATURE C',
            'DATE NAIS',
            'DATE ENTREE',
            'CHANTIER',
            'SECTION',
            'SERVICE',
            'FONCTION',
            'CIN',
            'CNSS',
            'MATRICULE POINTEUSE',
            'RESP 1',
            'RESP 2',
            'BASE VIE (OUI/NON)',
            'TRANSPORT',
            'LOYER'
        );

        // BUILD ROWS
        $rows = array();

        foreach ($users as $u) {

            $row = $u[0];

            $rows[] = array(
                $row['societe'],
                $row['matricule_paie'],
                $row['nom'],
                $row['prenom'],
                $row['tp'],
                $row['nature_c'],
                $row['date_naissance'],
                $row['date_entree'],
                $row['chantier'],
                $row['section'],
                $row['service'],
                $row['fonction'],
                $row['cin'],
                $row['cnss'],
                $row['matricule_pointeuse'],
                $row['resp1'],
                $row['resp2'],
                $row['base_vie'],
                $row['transport'],
                $row['loyer']
            );
        }

        // ========================= XML =========================
        if ($format === 'xml') {

            header('Content-Type: application/xml; charset=UTF-8');
            header('Content-Disposition: attachment; filename="employes.xml"');

            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= "\n<employes>\n";

            foreach ($rows as $row) {

                $xml .= "  <employe>\n";

                foreach ($headers as $i => $col) {

                    $tag = preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($col));

                    $xml .= "    <{$tag}>"
                        . htmlspecialchars($row[$i], ENT_XML1, 'UTF-8')
                        . "</{$tag}>\n";
                }

                $xml .= "  </employe>\n";
            }

            $xml .= "</employes>";

            echo $xml;
        }

        // ========================= PDF =========================
        elseif ($format === 'pdf') {

            header('Content-Type: text/html; charset=UTF-8');

            echo '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">

            <title>Liste des Employés</title>

            <style>

                *{
                    margin:0;
                    padding:0;
                    box-sizing:border-box;
                }

                body{
                    font-family:Arial,sans-serif;
                    font-size:8px;
                    padding:10px;
                }

                h2{
                    text-align:center;
                    margin-bottom:10px;
                    font-size:14px;
                }

                table{
                    width:100%;
                    border-collapse:collapse;
                }

                th{
                    background:#343a40;
                    color:#fff;
                    border:1px solid #999;
                    padding:4px;
                    font-size:8px;
                    text-align:left;
                }

                td{
                    border:1px solid #ccc;
                    padding:3px;
                    font-size:8px;
                }

                tr:nth-child(even) td{
                    background:#f2f2f2;
                }

                @media print {

                    body{
                        padding:0;
                    }

                    @page{
                        size:A4 landscape;
                        margin:8mm;
                    }
                }

            </style>

        </head>

        <body>

        <h2>Liste des Employés</h2>

        <table>

            <thead>

                <tr>';

            foreach ($headers as $h) {
                echo '<th>' . htmlspecialchars($h) . '</th>';
            }

            echo '
                </tr>

            </thead>

            <tbody>';

            foreach ($rows as $row) {

                echo '<tr>';

                foreach ($row as $cell) {

                    echo '<td>' . htmlspecialchars((string)$cell) . '</td>';
                }

                echo '</tr>';
            }

            echo '
            </tbody>

        </table>

        <script>
            window.onload = function () {
                window.focus();
                window.print();
            };
        </script>

        </body>
        </html>';

            exit;
        }

        // ========================= CSV / EXCEL =========================
        else {

            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="employes.csv"');

            // UTF-8 BOM
            echo "\xEF\xBB\xBF";

            $out = fopen('php://output', 'w');

            // HEADERS
            fputcsv($out, $headers, ';');

            // ROWS
            foreach ($rows as $row) {
                fputcsv($out, $row, ';');
            }

            fclose($out);
        }

        exit;
    }

    public function index2()
    {
        $this->User->recursive = 0;

        $search = "";
        if (!empty($this->request->query['search'])) {
            $searchTerm = $this->request->query['search'];
            $searchTerm = str_replace("'", "''", $searchTerm);

            $search = " and (User.nom LIKE '%$searchTerm%' OR User.prenom LIKE '%$searchTerm%' OR CONCAT(User.nom, ' ', User.prenom) LIKE '%$searchTerm%' OR User.mat LIKE '%$searchTerm%' OR User.mat_client LIKE '%$searchTerm%' OR Poste.poste LIKE '%$searchTerm%' OR Section.section LIKE '%$searchTerm%' OR Departement.name LIKE '%$searchTerm%')";

            //     // Reset to page 1 when searching
            //     unset($this->request->params['named']['page']);
            //     unset($this->request->query['page']);
        }
        // pour ne pas afficher les admins dans certains départements
        $departement_id = " and User.departement_id not in (129,1) ";

        if ($this->request->is('post')) {

            $genre = $situ = $contrat = $emploi = $type = $departement_id = " ";

            if ($this->request->data["User"]['genre'] != "0")
                $genre = " and LOWER(User.genre) = '" . strtolower($this->request->data["User"]['genre']) . "'";

            if ($this->request->data["User"]['situation_familiale'] != "0")
                $situ = " and LOWER(User.situation_familiale) = '" . strtolower($this->request->data["User"]['situation_familiale']) . "'";

            if ($this->request->data["User"]['type_contrat'] != "0")
                $contrat = " and LOWER(User.type_contrat) = '" . strtolower($this->request->data["User"]['type_contrat']) . "'";

            if ($this->request->data["User"]['Emploi_occupe'] != "0")
                $emploi = " and LOWER(User.Emploi_occupe) = '" . strtolower($this->request->data["User"]['Emploi_occupe']) . "'";

            if ($this->request->data["User"]['type'] != "0")
                $type = " and LOWER(User.type) = '" . strtolower($this->request->data["User"]['type']) . "'";

            if ($this->request->data["User"]['departement_id'] != "0")
                $departement_id = " and User.departement_id = '" . $this->request->data["User"]['departement_id'] . "'";

            if (AuthComponent::user("type") == "Admin")
                $super = " and 1=1 ";
            else
                $super = " and User.type='Employee'";

            // ✅ PAGINATION WITH FILTER
            $this->Paginator->settings = array(
                'conditions' => array(
                    "User.archive" => 1,
                    "1=1 $genre $situ $contrat $emploi $type $departement_id $super $search"
                ),
                'limit' => 50,
                'order' => array('User.id' => 'DESC')
            );

            $users = $this->Paginator->paginate('User');
        } else {

            // ✅ PAGINATION WITHOUT FILTER
            if (AuthComponent::user("type") == "Admin" || AuthComponent::user("type") == "Admin-visiteur") {

                $this->Paginator->settings = array(
                    'conditions' => array("User.archive=1 $departement_id $search"),
                    'limit' => 50,
                    'order' => array('User.id' => 'DESC')
                );
            } else {

                $this->Paginator->settings = array(
                    'conditions' => array(
                        "User.archive=1 $departement_id $search",
                        "User.type" => "Employee"
                    ),
                    'limit' => 50,
                    'order' => array('User.id' => 'DESC')
                );
            }

            $users = $this->Paginator->paginate('User');
        }

        // =============================
        // SELECT OPTIONS
        // =============================

        $this->User->recursive = -1;
        $uss = $this->User->find("all");

        $genre = $situ = $type_contrat = $Emploi_occupe = array("0" => "Choisissez");

        foreach ($uss as $t) {
            $genre[$t["User"]["genre"]] = $t["User"]["genre"];
            $situ[$t["User"]["situation_familiale"]] = $t["User"]["situation_familiale"];
            $type_contrat[$t["User"]["type_contrat"]] = $t["User"]["type_contrat"];
            $Emploi_occupe[$t["User"]["Emploi_occupe"]] = $t["User"]["Emploi_occupe"];
        }

        ksort($genre);
        ksort($situ);
        ksort($type_contrat);
        ksort($Emploi_occupe);

        $departements = $this->User->Departement->find('list');
        $departements[0] = "Choisissez";
        ksort($departements);

        $supervisors = $this->User->find('list', array(
            "conditions" => array("User.type" => "Supervisor", "User.archive" => 1)
        ));

        $this->set(compact(
            'departements',
            'supervisors',
            'users',
            'Emploi_occupe',
            'situ',
            'genre',
            'type_contrat'
        ));
    }
    public function view($id = null, $date_debut = "", $date_fin = null, $return = 0)
    {



        if (!$this->User->exists($id) || $id == null || AuthComponent::user("type") == "Employee") {
            $id = AuthComponent::user("id");
        }
        if ($date_debut == null) {
            if (!isset($_GET["date"])) {
                $currentMonth = (int) date('m');
                $currentYear = (int) date('Y');

                $prevMonth = $currentMonth - 1;
                $prevYear = $currentYear;
                if ($prevMonth === 0) {
                    $prevMonth = 12;
                    $prevYear = $currentYear - 1;
                }

                $date_debut = sprintf('%04d-%02d-21', $prevYear, $prevMonth);
                $date_fin = sprintf('%04d-%02d-20', $currentYear, $currentMonth);
            } else {
                $raw = trim($_GET["date"]);

                // Format: dd/mm/yyyy/dd/mm/yyyy  (range)
                if (preg_match('#^(\d{2}/\d{2}/\d{4}) - (\d{2}/\d{2}/\d{4})$#', $raw, $m)) {
                    // Convert dd/mm/yyyy → yyyy-mm-dd
                    $parseDateFr = function ($s) {
                        $p = explode('/', $s);
                        return $p[2] . '-' . $p[1] . '-' . $p[0];
                    };
                    $date_debut = $parseDateFr($m[1]);
                    $date_fin = $parseDateFr($m[2]);

                    // Format: dd/mm/yyyy  (single date)
                } elseif (preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $raw, $m)) {
                    $date_debut = $m[3] . '-' . $m[2] . '-' . $m[1];
                    $date_fin = $date_debut;

                    // Fallback: already yyyy-mm-dd or anything else
                } else {
                    $date_debut = $raw;
                    $date_fin = $raw;
                }
            }
        }
        $user = $this->system_get_pointage($id, $date_debut, $date_fin);
        // BACH MANTBARZATCH
        //debug($user);exit();
        //car la fonction envoi la listes des users et vue que je suis dans view
        //danc j'ai besoin d'un seul user c pour sa zet hadak ligne tht
        $user = $user[0];



        // --- VIEW-ONLY: khalli M+N (aw S2+S1) bjouj f nafs nhar ---
        //  - jbar l-jours li fihom jouj shifts
        //  - force etat = 'P' l-jouj
        //  - 7yed men M/S2 ay punch 21h..23h w7etthom f N/S1 (b9aw f nafs nhar)
        if (!empty($user['Etat']) && is_array($user['Etat'])) {

            foreach ($user['Etat'] as $d => &$rows) {
                if (!is_array($rows) || count($rows) < 2)
                    continue;

                // rtb l-rows b 7ssab planing_in باش يبان M قبل N
                usort($rows, function ($a, $b) {
                    return strcmp($a['planing_in'] ?? '00:00', $b['planing_in'] ?? '00:00');
                });

                // index by type
                $idx = [];
                foreach ($rows as $k => $r) {
                    $t = strtoupper($r['type'] ?? $r['etat'] ?? '');
                    if ($t !== '')
                        $idx[$t] = $k;
                }

                $pairs = [['M', 'N'], ['S2', 'S1']];
                foreach ($pairs as $pair) {
                    list($L, $R) = $pair;
                    if (!isset($idx[$L]) || !isset($idx[$R]))
                        continue;

                    // --- 1) Etat = P l-jouj
                    $rows[$idx[$L]]['etat'] = 'P';
                    $rows[$idx[$R]]['etat'] = 'P';

                    // --- 2) n9sm "dates": li >=21h n7arrouhom mn LEFT l RIGHT
                    $split = function ($s) {
                        return array_values(array_filter(array_map('trim', explode('||', (string) $s)), 'strlen'));
                    };
                    $join = function ($a) {
                        return implode('||', $a);
                    };

                    $leftDates = $split($rows[$idx[$L]]['dates'] ?? '');
                    $rightDates = $split($rows[$idx[$R]]['dates'] ?? '');
                    $leftEtats = $split($rows[$idx[$L]]['dates_etat'] ?? '');
                    $rightEtats = $split($rows[$idx[$R]]['dates_etat'] ?? '');

                    $keepL = [];
                    $toR = [];
                    $keepLEtat = [];
                    $toREtat = [];
                    foreach ($leftDates as $di => $t) {
                        $h = (int) substr($t, 0, 2);
                        $e = isset($leftEtats[$di]) ? $leftEtats[$di] : '';
                        if ($h >= 21 || $h === 0) { // 21h-23h (w 00h edge)
                            $toR[] = $t;
                            $toREtat[] = $e;
                        } else {
                            $keepL[] = $t;
                            $keepLEtat[] = $e;
                        }
                    }
                    if (!empty($toR)) {
                        $rows[$idx[$L]]['dates'] = $join($keepL);
                        $rows[$idx[$R]]['dates'] = $join(array_merge($toR, $rightDates));
                        $rows[$idx[$L]]['dates_etat'] = $join($keepLEtat);
                        $rows[$idx[$R]]['dates_etat'] = $join(array_merge($toREtat, $rightEtats));
                    }

                    // ghi pair wa7ed f nhar
                    break;
                }
            }
            unset($rows);
        }


        // === Recompute IN/OUT and lates (make N/S1 IN = 23:xx) ===
        $__toSec = function ($t) {
            if ($t === '' || $t === null)
                return null;
            $p = explode(':', $t);
            return (int) ($p[0] ?? 0) * 3600 + (int) ($p[1] ?? 0) * 60 + (int) ($p[2] ?? 0);
        };
        $__norm = function ($t) {
            return ($t && strlen($t) === 5) ? ($t . ':00') : ($t ?: '');
        };
        $__diffMin = function ($a, $b) use ($__toSec) {
            $sa = $__toSec($a);
            $sb = $__toSec($b);
            if ($sa === null || $sb === null)
                return '';
            return (int) round(($sa - $sb) / 60);
        };

        if (!empty($user['Etat']) && is_array($user['Etat'])) {
            foreach ($user['Etat'] as $d => &$rows) {
                if (!is_array($rows))
                    continue;

                foreach ($rows as &$r) {
                    // split 'dates' -> array of punches
                    $dates = array_values(array_filter(array_map('trim', explode('||', (string) ($r['dates'] ?? '')))));
                    if (!$dates)
                        continue;

                    $type = strtoupper($r['type'] ?? $r['etat'] ?? '');

                    // IN: for N/S1 pick first punch >= 21:00 (usually 23:xx). Otherwise first punch.
                    $in = $dates[0];
                    if (in_array($type, ['N', 'S1'], true)) {
                        foreach ($dates as $t) {
                            $h = (int) substr($t, 0, 2);
                            // N entry is between 17:00 and 23:59
                            if ($h >= 17) {
                                $in = $t;
                                break;
                            }
                        }
                    }

                    // OUT: last punch
                    $out = end($dates);

                    $r['in'] = $in;
                    $r['out'] = $out;

                    // lateness recalculation
                    $pi = $__norm($r['planing_in'] ?? '');
                    $po = $__norm($r['planing_out'] ?? '');
                    $r['late_in'] = $pi !== '' ? $__diffMin($r['in'], $pi) : '';
                    $r['late_out'] = $po !== '' ? $__diffMin($po, $r['out']) : '';
                }
                unset($r);
            }
            unset($rows);
        }


        if ($user["User"]["supervisor"] != AuthComponent::user("id") && $user["User"]["id"] != AuthComponent::user("id") && AuthComponent::user("type") == "supervisor") {
            $this->Session->setFlash("Error navigation");
            return $this->redirect(array('action' => 'view'));
        }
        $this->User->Departement->recursive = -1;
        $d = $this->User->Departement->findById($user["User"]["departement_id"]);
        $user["Departement"] = $d['Departement'];
        $d = explode("-", $date_debut);
        $dd = "$d[2]-$d[1]-$d[0]";
        $d = explode("-", $date_fin);
        $f = "$d[2]-$d[1]-$d[0]";
        $title = "Nom : " . $user["User"]["name"] . " du $dd à $f";
        $this->loadModel("Pointeus");
        $pointeusess = $this->Pointeus->find("all");
        $type = array("0" => "Sortie", "1" => "Entrer", "1" => "Entrer", "-1" => "Dynamique");
        $pointeuses = array();
        foreach ($pointeusess as $p) {
            $pointeuses[$p["Pointeus"]["id"]] = $p["Pointeus"]["name"] . " " . $type[$p["Pointeus"]["type"]];
        }
        $remarques = $this->requestAction("/remarques/get_user/" . $user["User"]["id"] . "/$date_debut/$date_fin");
        if (isset($user['Etat']) && is_array($user['Etat'])) {
            ksort($user['Etat']); // Sort by keys (dates) in ascending order
        }

        // debug($user);
        $this->set(compact("remarques", 'user', 'title', "date_debut", "date_fin", "pointeuses"));
        $this->loadModel('Pointage');
    }

    private function __norm_time($t)
    {
        // Accepte: 'H:i' ou 'H:i:s'
        $t = trim((string) $t);
        if ($t === '')
            return null;
        if (!preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $t))
            return null;
        // Compléter les secondes si absentes
        if (strlen($t) === 5)
            $t .= ':00';
        // Forcer HH sur 2 chiffres
        $parts = explode(':', $t);
        $hh = str_pad((string) intval($parts[0]), 2, '0', STR_PAD_LEFT);
        return $hh . ':' . $parts[1] . ':' . $parts[2];
    }

    function system_get_diff_hour($heure_in, $heure_out, $onlymin = 0)
    {
        // --- Normalisation et garde-fous ---
        $heure_in = $this->__norm_time($heure_in);
        $heure_out = $this->__norm_time($heure_out);

        // Si l'une des heures est invalide -> renvoyer 0 (minutes) ou "00:00"
        if ($heure_in === null || $heure_out === null) {
            return $onlymin ? 0 : "00:00";
        }

        // Extraire heures entières en sécurité (évite les notices de soustraction)
        $heurin = (int) substr($heure_in, 0, 2);
        $heureout = (int) substr($heure_out, 0, 2);

        // Déterminer si la sortie est le lendemain (écart > 4h)
        $demain = $heurin - $heureout;
        $d = ($demain > 4) ? 14 : 13;

        // Calcul précis avec strtotime (dates fixes pour l'écart)
        $from_time = strtotime("2008-12-13 $heure_in");
        $to_time = strtotime("2008-12-$d $heure_out");

        // Si parsing a échoué par sécurité
        if ($from_time === false || $to_time === false) {
            return $onlymin ? 0 : "00:00";
        }

        $delta = $to_time - $from_time;

        if ($onlymin != 0) {
            // Minutes arrondies à l'entier supérieur
            return (int) ceil($delta / 60);
        }

        // Formattage HH:MM (peut être négatif si ordre inversé, on garde le signe sur les minutes)
        $heures = (int) round(abs($delta) / 3600, 0);
        $minutes = (int) ceil((abs($delta) % 3600) / 60);

        $sign = ($delta < 0) ? "-" : "";
        $heures = str_pad((string) $heures, 2, '0', STR_PAD_LEFT);
        $minutes = str_pad((string) $minutes, 2, '0', STR_PAD_LEFT);

        return "$sign $heures:$minutes";
    }

    public function checkMatClient()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        $mat_client = trim($this->request->data('mat_client'));

        if (empty($mat_client)) {
            echo json_encode(['exists' => false]);
            return;
        }

        $existing = $this->User->find('first', [
            'conditions' => ['User.mat_client' => $mat_client],
            'fields'     => ['User.nom', 'User.prenom'],
            'recursive'  => -1
        ]);

        if (!empty($existing)) {
            echo json_encode([
                'exists' => true,
                'name'   => $existing['User']['nom'] . ' ' . $existing['User']['prenom']
            ]);
        } else {
            echo json_encode(['exists' => false]);
        }
    }

    public function add()
    {
        $postes = $this->User->Poste->find('list');
        $sections = $this->User->Section->find('list');
        $categories = $this->User->Categorie->find('list');
        $buses = $this->User->Bus->find('list');

        $maxMat = $this->User->find('first', [
            'fields' => ['MAX(CAST(User.mat AS UNSIGNED)) AS max_mat'],
            'recursive' => -1
        ]);

        $nextMat = ((int) $maxMat[0]['max_mat'] >= 100)
            ? ((int) $maxMat[0]['max_mat'] + 1)
            : 100;

        if ($this->request->is('post')) {
            if (!empty($this->request->data['User']['badge'])) {
                $this->request->data['User']['badge'] = (int) $this->request->data['User']['badge'];
            }
            $this->User->create();
            $this->loadModel('Level');


            $this->request->data["User"]["name"] =
                $this->request->data["User"]["nom"] . " " .
                $this->request->data["User"]["prenom"];

            if (empty($this->request->data['User']['username'])) {
                $this->request->data['User']['username'] =
                    $this->request->data['User']['name'];
            }

            if (empty($this->request->data['User']['password'])) {
                $this->request->data['User']['password'] =
                    $this->request->data['User']['name'];
            }

            if (!empty($this->request->data['User']['photo']['name'])) {

                $file = $this->request->data['User']['photo'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = $this->request->data['User']['mat'] . '.' . $ext;
                $destination = WWW_ROOT . 'photos' . DS . $filename;

                move_uploaded_file($file['tmp_name'], $destination);
                $this->request->data['User']['photo'] = $filename;
            } else {
                unset($this->request->data['User']['photo']);
            }


            if (
                empty($this->request->data['User']['date_fin_emboche']) &&
                !empty($this->request->data['User']['date_emboche'])
            ) {
                $this->request->data['User']['date_fin_emboche'] =
                    date(
                        'Y-m-d',
                        strtotime($this->request->data['User']['date_emboche'] . ' +100 years')
                    );
            }

            if (!empty($this->request->data['User']['bus_id']) && !$this->busHasAvailableSeat($this->request->data['User']['bus_id'])) {
                $this->Session->setFlash(__('Ce bus a atteint sa capacité maximale.'), 'default', ['class' => 'alert alert-danger']);
                $departements = $this->User->Departement->find('list', ['conditions' => ['Departement.id NOT IN' => [1]]]);
                $supervisors = $this->User->find('list', ['conditions' => ['User.type' => 'Supervisor', 'User.archive' => 1]]);
                $levels = $this->User->Level->find('list');
                $societes = $this->User->Societe->find('list');
                $this->set(compact('postes', 'sections', 'categories', 'departements', 'supervisors', 'levels', 'nextMat', 'societes', 'buses'));
                return;
            }

            if ($this->User->save($this->request->data)) {

                $level = $this->Level->find('first', [
                    'conditions' => ['Level.id' => $this->request->data['User']['id_level']],
                    'fields' => ['Level.id_level'],
                    'recursive' => -1
                ]);

                $zkLevelId = !empty($level['Level']['id_level'])
                    ? $level['Level']['id_level']
                    : null;

                $photoUrl = null;
                if (!empty($this->request->data['User']['photo'])) {
                    $photoUrl = Router::url('/', true) . 'photos/' . $this->request->data['User']['photo'];
                }

                // BEFORE building the $payload array, add this:

                // Ensure dates exist
                if (empty($this->request->data['User']['date_emboche'])) {
                    $this->request->data['User']['date_emboche'] = date('Y-m-d'); // Use today's date as default
                }

                if (empty($this->request->data['User']['date_fin_emboche'])) {
                    $this->request->data['User']['date_fin_emboche'] =
                        date('Y-m-d', strtotime($this->request->data['User']['date_emboche'] . ' +100 years'));
                }

                // Log the dates to verify
                CakeLog::write('debug', 'Date emboche: ' . $this->request->data['User']['date_emboche']);
                CakeLog::write('debug', 'Date fin emboche: ' . $this->request->data['User']['date_fin_emboche']);

                // Then build your payload
                $payload = [
                    "pin" => (string) $this->request->data['User']['mat'],
                    "name" => $this->request->data['User']['prenom'],
                    "lastName" => $this->request->data['User']['nom'],
                    "cardNo" => (string) $this->request->data['User']['badge'],
                    "photo" => $photoUrl,
                    "accLevelId" => $zkLevelId,
                    "accStartTime" => $this->request->data['User']['date_emboche'] . " 00:00:00",
                    "accEndTime" => $this->request->data['User']['date_fin_emboche'] . " 23:59:59"
                ];

                CakeLog::write('zk_payload', json_encode($payload));

                $ch = curl_init("http://197.253.131.190/zkproxy/addUser.php");
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json",
                    "Content-Length: " . strlen(json_encode($payload))
                ]);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

                $zkResponse = curl_exec($ch);

                if ($zkResponse === false) {
                    CakeLog::write('zkbio_error', curl_error($ch));
                } else {
                    CakeLog::write('zkbio_response', $zkResponse);
                }

                curl_close($ch);

                $this->Session->setFlash(
                    __("L'utilisateur a été enregistré et synchronisé avec la pointeuse"),
                    'default',
                    [],
                    'success'
                );

                return $this->redirect(['action' => 'index']);
            }

            $this->Session->setFlash(
                __("L'utilisateur n'a pas pu être enregistré. Veuillez réessayer."),
                'default',
                [],
                'error'
            );
        }
        $departements = $this->User->Departement->find('list', [
            'conditions' => [
                'Departement.id NOT IN' => [1]
            ]
        ]);



        $supervisors = $this->User->find('list', [
            'conditions' => ['User.type' => 'Supervisor', 'User.archive' => 1]
        ]);

        $levels = $this->User->Level->find('list');
        $societes = $this->User->Societe->find('list');

        $this->set(compact(
            'postes',
            'sections',
            'categories',
            'departements',
            'supervisors',
            'levels',
            'nextMat',
            'societes',
            'buses'
        ));
    }

    private function busHasAvailableSeat($busId, $excludeUserId = null)
    {
        $this->loadModel('Bus');
        $bus = $this->Bus->findById($busId);
        if (empty($bus)) {
            return true;
        }
        $conditions = ['User.bus_id' => $busId];
        if (!empty($excludeUserId)) {
            $conditions['User.id !='] = $excludeUserId;
        }
        $nbUsers = $this->User->find('count', ['conditions' => $conditions]);
        return $nbUsers < $bus['Bus']['nb_max'];
    }

    function addpointage()
    {
        if ($this->request->is('post')) {
            $this->loadModel("Pointage");
            $this->loadModel("Pointeus");
            $this->loadModel("Remarque");
            $this->loadModel("Planing");
            $this->Pointage->create();
            $type_dynamique = "";
            try {
                $pointeuse = $this->Pointeus->findById($this->request->data["User"]["pointeuse_id"]);

                $this->Planing->deleteAll([
                    'Planing.user_id' => $this->request->data["User"]["user_id"],
                    'Planing.date >=' => date('Y-m-d', strtotime($this->request->data["User"]["date"])),
                    'Planing.refplanning_id IS NOT NULL'
                ], false);


                //machi dynamique soit entrer oula sortie
                if ($pointeuse["Pointeus"]["type"] != -1) {
                    $this->request->data["User"]["etat"] = $pointeuse["Pointeus"]["type"];
                    $this->request->data["User"]["pointeus_id"] = $this->request->data["User"]["pointeuse_id"];
                    $this->Pointage->save($this->request->data["User"]);
                    $this->Session->setFlash("Pointage inséré");
                } else {
                    $this->Pointage->recursive = -1;
                    $pointage = $this->Pointage->find("first", [
                        "fields" => ["Pointage.id", "Pointage.etat"],
                        "conditions" => [
                            "Pointage.user_id" => $this->request->data["User"]["user_id"],
                            "Pointage.archive" => 1,
                            "Pointage.date <" => $this->request->data["User"]["date"]
                        ],
                        "order" => ["Pointage.date" => "DESC"]
                    ]);
                    //hadi ila makanch chi pointage 9bel taykoun entrer par defaut tandir lih passé sortie
                    // debug($pointage); exit();
                    if (empty($pointage))
                        $currentEtat = 0;
                    else
                        $currentEtat = $pointage['Pointage']['etat'];

                    $etat = 0;
                    if ($currentEtat == 0)
                        $etat = 1;

                    $this->request->data["User"]["etat"] = $etat;
                    $this->request->data["User"]["pointeus_id"] = $this->request->data["User"]["pointeuse_id"];
                    $this->Pointage->save($this->request->data["User"]);


                    $pointeuses = $this->Pointeus->find("all", ["conditions" => ["Pointeus.type" => -1]]);
                    //debug($pointeuses);//exit();
                    $ids = [];
                    foreach ($pointeuses as $k => $v)
                        $ids[] = $v['Pointeus']['id'];
                    $pointages = $this->Pointage->find(
                        "all",
                        [
                            "conditions" => [
                                "Pointage.user_id" => $this->request->data["User"]["user_id"],
                                "Pointage.date >'" . $this->request->data["User"]["date"] . "'",
                                "Pointage.archive" => 1,
                            ],
                            "order" => ["Pointage.date asc"]
                        ]
                    );
                    // debug($pointages);
                    foreach ($pointages as $pointage) {

                        // debug($ids);
                        // debug($pointage['Pointage']['pointeuse_id']);
                        // if (!in_array($pointage['Pointage']['pointeuse_id'], $ids)) {
                        //     break;
                        // }
                        $id = $pointage['Pointage']['id'];
                        $currentEtat = $pointage['Pointage']['etat'];
                        $etat = 0;
                        if ($currentEtat == 0)
                            $etat = 1;
                        // Sauvegarder
                        $this->Pointage->id = $id;
                        // debug($pointage['Pointage']['date']);
                        // debug($etat);

                        $this->Pointage->saveField('etat', $etat);
                    }
                    // exit();
                    $type_dynamique = " Attention type dynamique il changer tout les types dynamique en dessu";
                }
            } catch (Exception $e) {
                $this->Session->setFlash("Pointage existe déja");
            }
            $this->Remarque->create();
            $r = array();
            $r["user_id"] = $this->request->data["User"]["user_id"];
            $r["add_id"] = AuthComponent::user("id");
            $date = explode(" ", $this->request->data["User"]["date"]);
            $r["date_pointage"] = $date[0];
            $heure = explode(":", $date[1]);
            $heure = "$heure[0]:$heure[1]";
            $com = $this->request->data["User"]["com"];
            if ($com == "")
                $com = "Oubli de pointage";
            $r["com"] = "Pointage de $heure ajouter par " . AuthComponent::user("name") . ". Commentaire : $com";

            $this->Remarque->save($r);
            //exit();
            $this->redirect($this->referer());
        }
    }

    function deletepointage($user_id, $date)
    {
        $date = str_replace("_", ":", $date);
        $this->loadModel("Pointage");
        $p = $this->Pointage->find("first", array("conditions" => array("Pointage.user_id" => $user_id, "Pointage.date" => $date)));
        if (!empty($p)) {
            $this->Pointage->id = $p["Pointage"]["id"];
            //$this->Pointage->delete();
            $this->Pointage->savefield("archive", 0);
        } else {
            //had blan dial nuit car dial demain s'afcihe aujourdhui mli tatbghi tmsha tu ne la trouve pas
            $date = date('Y-m-d H:i:s', strtotime("+1 day", strtotime($date)));
            $p = $this->Pointage->find("first", array("conditions" => array("Pointage.user_id" => $user_id, "Pointage.date" => $date)));
            if (!empty($p)) {
                $this->Pointage->id = $p["Pointage"]["id"];
                //$this->Pointage->delete();
                $this->Pointage->savefield("archive", 0);
            }
        }
        $this->Session->setFlash("Modification enregistré");
        $this->loadModel("Remarque");

        $this->Remarque->create();
        $r = array();
        $r["user_id"] = $user_id;
        $r["add_id"] = AuthComponent::user("id");
        $date = explode(" ", $p["Pointage"]["date"]);
        $r["date_pointage"] = $date[0];
        $heure = explode(":", $date[1]);
        $heure = "$heure[0]:$heure[1]";
        $r["com"] = "Pointage de $heure supprimer par " . AuthComponent::user("name");
        $this->Remarque->save($r);


        //mise a jour des pointages dynamique quant je archive un pointage on change les etats des pointages dynamique qui suivent
        $this->Pointage->recursive = -1;

        $pointages = $this->Pointage->find(
            "all",
            [
                "conditions" => [
                    "Pointage.user_id" => $user_id,
                    "Pointage.date >'" . $p["Pointage"]["date"] . "'",
                    "Pointage.archive" => 1
                ],
                "order" => ["Pointage.date asc"]
            ]
        );
        //debug($pointages);exit();
        //je recupere l'etat dial le pointage archivé et mise a jour les etats des pointages dynamique qui suivent entrer sortie
        $p = $this->Pointage->find(
            "first",
            ["conditions" => ["Pointage.user_id" => $user_id, "Pointage.date <" => $p["Pointage"]["date"]], "order" => ["Pointage.date DESC"]]
        );
        $currentEtat = $p["Pointage"]["etat"];

        foreach ($pointages as $pointage) {

            if ($currentEtat == 0)
                $currentEtat = 1;
            else
                $currentEtat = 0;

            $this->Pointage->id = $pointage['Pointage']['id'];
            $this->Pointage->saveField('etat', $currentEtat);
            //echo "id=".$pointage['Pointage']['id']."  etat ancien:".$pointage['Pointage']['etat']."  etat_lighadi twli=$currentEtat   date et heure : ".$pointage['Pointage']['date']."<br>";

        }

        $this->redirect($this->referer());
    }

    public function edit($id = null)
    {
        if (!$this->User->exists($id) || $id == null || AuthComponent::user("type") != "Admin") {
            $id = AuthComponent::user("id");
        }

        if ($this->request->is(['post', 'put'])) {
            if (!empty($this->request->data['User']['badge'])) {
                $this->request->data['User']['badge'] = (int) $this->request->data['User']['badge'];
            }
            $this->loadModel('Level');

            // password optional
            if (empty($this->request->data['User']['password'])) {
                unset($this->request->data['User']['password']);
            }

            /***********************
             * PREPARE USER DATA
             ***********************/
            $this->request->data["User"]["name"] =
                $this->request->data["User"]["nom"] . " " .
                $this->request->data["User"]["prenom"];

            if (empty($this->request->data['User']['username'])) {
                $this->request->data['User']['username'] =
                    $this->request->data['User']['name'];
            }

            /***********************
             * PHOTO UPDATE
             ***********************/
            $photoUpdated = false;
            if (!empty($this->request->data['User']['photo']['name'])) {
                $file = $this->request->data['User']['photo'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $filename = $this->request->data['User']['mat'] . '.' . $ext;
                $destination = WWW_ROOT . 'photos' . DS . $filename;

                move_uploaded_file($file['tmp_name'], $destination);
                $this->request->data['User']['photo'] = $filename;
                $photoUpdated = true;
            } else {
                unset($this->request->data['User']['photo']);
            }


            // Ensure dates exist - add this BEFORE the existing code
            if (empty($this->request->data['User']['date_emboche'])) {
                $this->request->data['User']['date_emboche'] = date('Y-m-d');
            }

            if (
                empty($this->request->data['User']['date_fin_emboche']) &&
                !empty($this->request->data['User']['date_emboche'])
            ) {
                $this->request->data['User']['date_fin_emboche'] =
                    date(
                        'Y-m-d',
                        strtotime($this->request->data['User']['date_emboche'] . ' +100 years')
                    );
            }

            if (!empty($this->request->data['User']['bus_id']) && !$this->busHasAvailableSeat($this->request->data['User']['bus_id'], $id)) {
                $this->Session->setFlash(__('Ce bus a atteint sa capacité maximale.'), 'default', ['class' => 'alert alert-danger']);
                $this->request->data['User']['id'] = $id;
                $postes = $this->User->Poste->find('list');
                $sections = $this->User->Section->find('list');
                $categories = $this->User->Categorie->find('list');
                $departements = $this->User->Departement->find('list');
                $levels = $this->User->Level->find('list');
                $supervisors = $this->User->find('list', ['conditions' => ['User.type' => 'Supervisor', 'User.archive' => 1]]);
                $societes = $this->User->Societe->find('list');
                $buses = $this->User->Bus->find('list');
                $this->set(compact('postes', 'sections', 'categories', 'departements', 'supervisors', 'levels', 'societes', 'buses'));
                return;
            }

            $this->User->id = $id;

            if ($this->User->save($this->request->data)) {

                /***********************
                 * SYNC WITH ZKBIO
                 ***********************/
                try {
                    // Get ZK Level ID
                    $level = $this->Level->find('first', [
                        'conditions' => ['Level.id' => $this->request->data['User']['id_level']],
                        'fields' => ['Level.id_level'],
                        'recursive' => -1
                    ]);

                    $zkLevelId = !empty($level['Level']['id_level'])
                        ? $level['Level']['id_level']
                        : null;

                    // Build photo URL (only if photo was updated or exists)
                    $photoUrl = null;
                    if ($photoUpdated && !empty($this->request->data['User']['photo'])) {
                        $photoUrl = Router::url('/', true) . 'photos/' . $this->request->data['User']['photo'];
                    } elseif (!empty($this->request->data['User']['photo'])) {
                        // Use existing photo
                        $photoUrl = Router::url('/', true) . 'photos/' . $this->request->data['User']['photo'];
                    }

                    $start = date('Y-m-d 00:00:00', strtotime($this->request->data['User']['date_emboche']));
                    $end = date('Y-m-d 23:59:59', strtotime($this->request->data['User']['date_fin_emboche']));

                    $payload = [
                        "pin" => (string) $this->request->data['User']['mat'],
                        "name" => $this->request->data['User']['prenom'],
                        "lastName" => $this->request->data['User']['nom'],
                        "cardNo" => (string) $this->request->data['User']['badge'],
                        "photo" => $photoUrl,
                        "accLevelId" => $zkLevelId,
                        "accStartTime" => $start,
                        "accEndTime" => $end
                    ];


                    CakeLog::write('zk_edit_payload', json_encode($payload));

                    // Send to ZK proxy
                    $ch = curl_init("http://197.253.131.190/zkproxy/addUser.php");
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        "Content-Type: application/json",
                        "Content-Length: " . strlen(json_encode($payload))
                    ]);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

                    $zkResponse = curl_exec($ch);

                    if ($zkResponse === false) {
                        CakeLog::write('zkbio_edit_error', curl_error($ch));
                        $this->Session->setFlash(
                            __("L'utilisateur a été modifié mais la synchronisation avec la pointeuse a échoué"),
                            'default',
                            [],
                            'warning'
                        );
                    } else {
                        CakeLog::write('zkbio_edit_response', $zkResponse);

                        $zkResult = json_decode($zkResponse, true);

                        if (isset($zkResult['status']) && $zkResult['status'] == 'SUCCESS') {
                            $this->Session->setFlash(
                                __("L'utilisateur a été modifié et synchronisé avec la pointeuse"),
                                'default',
                                [],
                                'success'
                            );
                        } else {
                            $this->Session->setFlash(
                                __("L'utilisateur a été modifié mais la synchronisation a échoué (vérifiez les logs)"),
                                'default',
                                [],
                                'warning'
                            );
                        }
                    }

                    curl_close($ch);
                } catch (Exception $e) {
                    CakeLog::write('zkbio_edit_exception', $e->getMessage());
                    $this->Session->setFlash(
                        __("L'utilisateur a été modifié mais une erreur s'est produite lors de la synchronisation"),
                        'default',
                        [],
                        'warning'
                    );
                }

                return $this->redirect(['action' => 'index']);
            } else {
                $this->Session->setFlash(
                    __('Erreur lors de la modification'),
                    'default',
                    [],
                    'error'
                );
            }
        }

        $this->request->data = $this->User->find('first', [
            'conditions' => ['User.id' => $id]
        ]);

        $postes = $this->User->Poste->find('list');
        $sections = $this->User->Section->find('list');
        $categories = $this->User->Categorie->find('list');
        $departements = $this->User->Departement->find('list');
        $levels = $this->User->Level->find('list');

        $supervisors = $this->User->find('list', [
            'conditions' => ['User.type' => 'Supervisor', 'User.archive' => 1]
        ]);
        $societes = $this->User->Societe->find('list');
        $buses = $this->User->Bus->find('list');

        // ✅ Load chantiers for the user's current societe
        $this->loadModel('Chantier');
        $currentSocieteId = !empty($this->request->data['User']['societe_id'])
            ? $this->request->data['User']['societe_id']
            : null;

        $chantiers = [];
        if (!empty($currentSocieteId)) {
            $chantiers = $this->Chantier->find('list', [
                'conditions' => ['Chantier.societe_id' => $currentSocieteId],
                'recursive' => -1
            ]);
        }

        $this->set(compact(
            'postes',
            'sections',
            'categories',
            'departements',
            'supervisors',
            'levels',
            'societes',
            'chantiers',
            'buses'
        ));
    }

    public function getChantiersBySociete($societe_id = null)
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        $this->loadModel('Chantier');
        $chantiers = $this->Chantier->find('list', [
            'conditions' => ['Chantier.societe_id' => (int)$societe_id],
            'recursive' => -1
        ]);

        echo json_encode($chantiers);
    }

    public function delete($id = null)
    {
        $this->User->id = $id;
        if (!$this->User->exists()) {
            throw new NotFoundException(__('Invalid user'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->User->delete()) {
            $this->Session->setFlash(__('La User à été supprimer'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('User was not deleted'));
        return $this->redirect(array('action' => 'index'));
    }

    function archive($id = 0, $archive = 0)
    {
        if (AuthComponent::user("type") != "Admin") {
            $this->Session->setFlash("Erreur de navigation !!");
            return $this->redirect(array('action' => 'view'));
        }
        if ($id != 0) {
            $this->User->id = $id;
            $this->User->savefield("archive", $archive);
            $this->Session->setFlash("Modification effectuée");
            return $this->redirect(array('action' => 'archive'));
        }
        $this->User->recursive = -1;
        $users = $this->User->find("all", array("conditions" => array("User.archive!=1")));
        $departements = $this->User->Departement->find('list');
        $this->set(compact('departements', "users"));
    }
    public function archiveFromExcel()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        if (AuthComponent::user("type") != "Admin") {
            echo json_encode(['success' => false, 'message' => 'Accès refusé']);
            return;
        }

        $archive = isset($_POST['archive']) ? (int)$_POST['archive'] : 1;
        $file    = isset($_FILES['excel_file']) ? $_FILES['excel_file'] : null;

        if (empty($file) || $file['error'] !== 0) {
            echo json_encode(['success' => false, 'message' => 'Fichier manquant']);
            return;
        }

        require_once 'SimpleXLSX.php';

        $tmp     = $file['tmp_name'];
        $updated = 0;

        if ($xlsx = SimpleXLSX::parse($tmp)) {
            $jj = 0;
            foreach ($xlsx->rows() as $row) {
                $jj++;
                if ($jj == 1) continue;

                $matricule = trim($row[0]);
                if (empty($matricule)) continue;

                $user = $this->User->find('first', [
                    'conditions' => [

                        'User.mat_client' => $matricule

                    ]
                ]);

                if (empty($user)) continue;

                $this->User->id = $user['User']['id'];
                $this->User->saveField('archive', $archive);
                $updated++;
            }
        }

        echo json_encode(['success' => true, 'updated' => $updated]);
    }

    private function getDateAffichagePointage($date_pointage, $heure_pointage, $etat, $type_shift)
    {
        // correction sortie S ب
        if (
            ($type_shift == 'S' || $type_shift == 'S3') &&
            $etat == 0 &&
            $heure_pointage >= '00:00:00' &&
            $heure_pointage <= '03:00:00'
        ) {
            return date('Y-m-d', strtotime($date_pointage . ' -1 day'));
        }
        return $date_pointage;
    }

    function system_get_heure_travail($dates, $break = 0, $hasheure_sup = null, $entree = null, $sorti = null)
    {
        $min = 0;
        $dates = explode("||", $dates);
        //cette parti pour abf si le gas entre a 7:20 sachant que la date d'entree est 07:30 le system
        // tayhseb 07:30 o galia sat si le gas depasse 7:36 il faut ajouter 10 min de pénalité
        //Exemple sat dkhal vers 07:20 le systeme va compté 07:30 si entré a 07:40 le systme compte 07:50
        if ($hasheure_sup == "Non") {

            if ($entree > $dates[0])
                $dates[0] = $entree;
            /* else
              {
              $retard = $this->system_get_diff_hour($entree, $dates[0], 1);

              if($retard >6)
              {
              $dates[0] = date('h:i:s',strtotime("+10 minutes", strtotime($dates[0])));
              }
              } */
            if ($sorti < $dates[count($dates) - 1])
                $dates[count($dates) - 1] = $sorti;
        }
        if (count($dates) % 2 == 0) {
            for ($di = 0; $di < count($dates); $di = $di + 2) {
                $m = $this->system_get_diff_hour($dates[$di], $dates[$di + 1], 1);
                @$min = $min + $m;
            }
            $min = $min - $break;
        }

        if ($min > 3600)
            $min = 0;
        return $min;
    }

    function crew($date_debut = null, $date_fin = null)
    {
        if ($this->request->is('post')) {
            $date_fin = explode("/", $this->request->data["date"]);
            if (count($date_fin) == 2) {
                $date_debut = $date_fin[0];
                $date_fin = $date_fin[1];
            }
        }
        if ($date_debut == null) {
            $date_fin = date("Y-m-t");
            $date_debut = date('Y-m-01');
        }
        if (AuthComponent::user("type") == "Admin") {
            $users = $this->User->find("list", array("conditions" => array("User.archive" => 1)));
        } else
            $users = $this->User->find("list", array("conditions" => array("User.supervisor" => AuthComponent::user("id"), "User.archive" => 1)));

        $ids = 0;
        foreach ($users as $k => $v)
            $ids = "$ids,$k";
        $users = $this->system_get_pointage($ids, $date_debut, $date_fin);
        //debug($users);exit();
        $title = "Rapport de l'equipe de $date_debut à $date_fin";
        $this->set(compact("users", "date_debut", "date_fin", "title"));
    }

    function system_det_ids_employee_for_supervisor($id = null)
    {
        if ($id == null)
            $id = AuthComponent::user("id");
        $users = $this->User->find("list", array("conditions" => array("User.supervisor" => $id, "User.archive" => 1)));
        $ids = AuthComponent::user("id");
        foreach ($users as $k => $v)
            $ids = "$ids,$k";
        return $ids;
    }

    function system_set_jour_feries($users)
    {
        $jourferiers = $this->requestAction("dayoffs/getall/");
        foreach ($users as $k => $user) {
            foreach ($user["Etat"] as $date => $etat) {
                $etat = $etat[0];
                foreach ($jourferiers as $jour) {
                    if ($date == $jour["Dayoff"]["date"]) {
                        if ($etat["etat"] == "P" || $etat["etat"] == "RT")
                            $users[$k]["Etat"][$date][0]["etat"] = "JFP";
                        elseif ($etat["etat"] == "A" || $etat["etat"] == "R")
                            $users[$k]["Etat"][$date][0]["etat"] = "JF";
                        break;
                    }
                }
            }
        }
        return $users;
    }

    function system_get_pointage($user_id = null, $date_debut = "", $date_fin = "")
    {
        // ============ Generate plannings first ============
        $this->requestAction("refplannings/system_mise_ajour_planing");

        $this->loadModel("Parm");
        $param = $this->Parm->find("first");
        $param = $param["Parm"];

        $this->User->recursive = -1;
        $this->loadModel("Pointage");
        $this->Pointage->recursive = -1;
        $this->loadModel("Planing");
        $this->loadModel("Pointeus");
        $this->Planing->recursive = -1;
        $this->loadModel("Refplanning");

        $refplannings = $this->Refplanning->find("all");
        $pointeuses   = $this->Pointeus->find("list");
        $users        = $this->User->find('all', array('conditions' => array("User.id in($user_id)")));

        // ============ Load pointages (2 days before → 2 days after) ============
        $date_debut_load = date('Y-m-d', strtotime($date_debut . ' -2 days'));
        $date_fin_load   = date('Y-m-d', strtotime($date_fin   . ' +2 days'));

        $allPointages = $this->Pointage->find("all", array(
            'conditions' => array(
                "Pointage.user_id in($user_id)",
                "DATE(Pointage.date) between '$date_debut_load' and '$date_fin_load' and Pointage.archive=1 order by Pointage.date asc"
            )
        ));

        // ============ Build shifts — ignore etat for pairing, but keep etat for display colors ============
        $DEDUP_SECONDS = 180;
        $MAX_NIGHT_GAP = 16 * 3600;
        $rawByUser = [];
        foreach ($allPointages as $p) {
            $uid = (int)$p['Pointage']['user_id'];
            $rawByUser[$uid][] = [
                'datetime' => $p['Pointage']['date'],
                'etat'     => (int)$p['Pointage']['etat'],
                'ip'       => $p['Pointage']['ip'] ?? ''
            ];
        }

        // shiftsByUser[uid][date] = ['in','out','dates','dates_etat']
        $shiftsByUser = [];

        foreach ($rawByUser as $uid => $pointages) {
            $clean  = [];
            $lastTs = null;
            foreach ($pointages as $ptg) {
                $ts = strtotime($ptg['datetime']);
                if ($lastTs !== null && ($ts - $lastTs) < $DEDUP_SECONDS)
                    continue;
                $clean[] = [
                    'datetime' => $ptg['datetime'],
                    'ts'       => $ts,
                    'date'     => date('Y-m-d', $ts),
                    'time'     => date('H:i:s', $ts),
                    'etat'     => $ptg['etat']
                ];
                $lastTs = $ts;
            }

            $byDate = [];
            foreach ($clean as $pt)
                $byDate[$pt['date']][] = $pt;

            $leftovers = [];
            ksort($byDate);
            foreach ($byDate as $date => $pts) {
                $i = 0;
                $n = count($pts);
                while ($i + 1 < $n) {
                    $in  = $pts[$i];
                    $out = $pts[$i + 1];
                    $shiftsByUser[$uid][$in['date']] = [
                        'in'         => $in['time'],
                        'out'        => $out['time'],
                        'dates'      => $in['time'] . '||' . $out['time'],
                        'dates_etat' => $in['etat'] . '||' . $out['etat']
                    ];
                    $i += 2;
                }
                if ($i < $n)
                    $leftovers[] = $pts[$i];
            }

            $i = 0;
            $n = count($leftovers);
            while ($i < $n) {
                $a = $leftovers[$i];
                if ($i + 1 < $n) {
                    $b = $leftovers[$i + 1];
                    $gap = $b['ts'] - $a['ts'];
                    $isNightPair = ($a['time'] >= '17:00:00' && $b['time'] < '12:00:00' && $gap > 0 && $gap <= $MAX_NIGHT_GAP);
                    if ($isNightPair) {
                        if (!isset($shiftsByUser[$uid][$a['date']])) {
                            $shiftsByUser[$uid][$a['date']] = [
                                'in'         => $a['time'],
                                'out'        => $b['time'],
                                'dates'      => $a['time'] . '||' . $b['time'],
                                'dates_etat' => $a['etat'] . '||' . $b['etat']
                            ];
                        }
                        $i += 2;
                        continue;
                    }
                }
                if (!isset($shiftsByUser[$uid][$a['date']])) {
                    $shiftsByUser[$uid][$a['date']] = [
                        'in'         => $a['time'],
                        'out'        => '',
                        'dates'      => $a['time'],
                        'dates_etat' => (string)$a['etat']
                    ];
                }
                $i++;
            }
        }

        // ============ Load plannings ============
        $planings = $this->Planing->find("all", array(
            'conditions' => array(
                "Planing.user_id in($user_id)",
                "DATE(Planing.date) between '$date_debut' and '$date_fin' order by Planing.date asc"
            )
        ));

        // Holiday types
        $holiday = array();
        $this->loadModel("Typerh");
        $typerh = $this->Typerh->find("all");
        foreach ($typerh as $v) {
            $holiday[] = $v["Typerh"]["code"];
        }

        $j = 0;
        foreach ($users as $user) {
            $uid = (int)$user['User']['id'];

            foreach ($planings as $planing) {
                $planing = $planing["Planing"];
                if ($planing["user_id"] != $uid) continue;

                $etat = array();
                $etat["out"]          = "";
                $etat["late_out"]     = "";
                $etat["in"]           = "";
                $etat["etat"]         = "";
                $etat["late_in"]      = "";
                $etat["dates"]        = "";
                $etat["dates_etat"]   = "";
                $etat["datesdisplay"] = "";
                $etat["zone"]         = "";
                $etat["type"]         = $planing["type"];

                // Holiday check
                if (in_array($planing["type"], $holiday)) {
                    $etat["etat"] = $planing["type"];
                }

                // Get refplanning
                $refplaning = array();
                $refplaning["debut_entree"]  = 0;
                $refplaning["fin_entree"]    = 0;
                $refplaning["marge_retard"]  = 0;
                $refplaning["debut_sorti"]   = 0;
                $refplaning["fin_sorti"]     = 0;
                $refplaning["break"]         = 0;
                $refplaning["start_hour"]    = "00:00";
                $refplaning["endhour"]       = "00:00";
                $etat["refplanning_id"]      = "";

                foreach ($refplannings as $r) {
                    if ($r["Refplanning"]["id"] == $planing["refplanning_id"]) {
                        $refplaning             = $r["Refplanning"];
                        $etat["refplanning_id"] = $refplaning["id"];
                        break;
                    }
                }

                $planning_date = $planing["date"];

                // ============ Get entry/exit from sequence-based shifts ============
                if (isset($shiftsByUser[$uid][$planning_date])) {
                    $shift = $shiftsByUser[$uid][$planning_date];

                    $entry_time = $shift['in'];
                    $exit_time  = $shift['out'];
                    $dates_str  = $shift['dates'];

                    if (!empty($entry_time)) {
                        $etat["in"]         = $entry_time;
                        $etat["dates"]      = $dates_str;
                        $etat["dates_etat"] = isset($shift['dates_etat']) ? $shift['dates_etat'] : '';

                        // Calculate late_in
                        $diff_in        = $this->system_get_diff_hour($planing["heure_debut1"], $entry_time, 1);
                        $etat["late_in"] = $diff_in;

                        $absent = $refplaning["marge_retard"] + $refplaning["fin_entree"];
                        if ($diff_in >= $refplaning["debut_entree"] && $diff_in <= $refplaning["fin_entree"]) {
                            $etat["etat"] = "P";
                        } elseif ($diff_in <= $absent && $diff_in >= $refplaning["fin_entree"]) {
                            $etat["etat"] = "RT";
                        } else {
                            $etat["etat"] = "P"; // present but outside tolerance
                        }
                    }

                    if (!empty($exit_time)) {
                        $etat["out"]     = $exit_time;
                        $diff_out        = $this->system_get_diff_hour($planing["heure_fin1"], $exit_time, 1);
                        $etat["late_out"] = $diff_out;
                    }
                }

                if (isset($etat["refplanning_id"]) && $etat["etat"] == "") {
                    $etat["etat"] = "A";
                }

                $etat["heure_travail"]           = $this->system_get_heure_travail($etat["dates"], $refplaning["break"], $user["User"]["heure_sup"], $refplaning["start_hour"], $refplaning["endhour"]);
                $etat["heure_travail_theorique"]  = $this->system_get_heure_travail($planing["heure_debut1"] . "||" . $planing["heure_fin1"], $refplaning["break"]);
                $etat["planing_in"]               = $planing["heure_debut1"];
                $etat["planing_out"]              = $planing["heure_fin1"];

                $users[$j]["Etat"][$planning_date][] = $etat;
            }
            $j++;
        }

        // ============ Days without planning → R ============
        $users = $this->system_get_pointage_without_planing($users, $allPointages, $date_debut, $date_fin);
        $users = $this->system_set_jour_feries($users);

        // ============ Compute stats ============
        $data = array();
        $data["retard_in"]  = 0;
        $data["retard_out"] = 0;
        $data["total"]      = 0;
        $i = 0;

        foreach ($users as $user) {
            $datauser = array();
            $datauser["retard_in"]              = 0;
            $datauser["retard_out"]             = 0;
            $datauser["total"]                  = 0;
            $datauser["totalpresent"]           = 0;
            $datauser["heure_travail"]          = 0;
            $datauser["heure_travail_theorique"] = 0;
            $datauser["etat"]["RT"]             = 0;
            $datauser["etat"]["P"]              = 0;
            $datauser["etat"]["JFP"]            = 0;
            $datauser["etat"]["JF"]             = 0;

            $allplanings = array("R" => "R", "C" => "C", "MA" => "MA", "AT" => "AT", "A" => "A", "MP" => "MP");
            foreach ($allplanings as $k => $v)
                $datauser["etat"][$v] = 0;

            if (isset($user["Etat"])) {
                foreach ($user["Etat"] as $date => $etats) {
                    foreach ($etats as $etat) {
                        $datauser["heure_travail"]           += $etat["heure_travail"];
                        $datauser["heure_travail_theorique"] += $etat["heure_travail_theorique"];

                        $data["total"]++;
                        if (!isset($data["etat"][$etat["etat"]]))
                            $data["etat"][$etat["etat"]] = 0;
                        $data["etat"][$etat["etat"]]++;

                        if ($etat["late_in"] > 0)
                            $data["retard_in"] += $etat["late_in"];
                        if ($etat["late_out"] < 0)
                            $data["retard_out"] += $etat["late_out"];

                        $off = array("R", "C", "AB", "A", "MA", "AT", "MP");
                        if (!in_array($etat["etat"], $off))
                            $datauser["totalpresent"]++;

                        $datauser["total"]++;
                        if (!isset($datauser["etat"][$etat["etat"]]))
                            $datauser["etat"][$etat["etat"]] = 0;
                        $datauser["etat"][$etat["etat"]]++;

                        if ($etat["late_in"] > 0)
                            @$datauser["retard_in"] += $etat["late_in"];
                        if ($etat["late_out"] < 0)
                            @$datauser["retard_out"] += $etat["late_out"];
                    }
                }
            }

            if ($datauser["total"] == 0)      $datauser["total"]      = 1;
            if ($datauser["totalpresent"] == 0) $datauser["totalpresent"] = 1;

            $users[$i]["datauser"] = $datauser;
            $i++;
        }

        return $users;
    }

    function system_get_pointage_without_planing($users, $pointages, $date_debutt, $date_fin)
    {
        $start = strtotime($date_debutt);
        $end = strtotime($date_fin);
        $days_between = ceil(abs($end - $start) / 86400);

        foreach ($users as $k => $user) {
            $date_debut = $date_debutt;
            for ($i = 0; $i <= $days_between; $i++) {
                if (isset($user['Etat'][$date_debut])) {
                    $date_debut = date('Y-m-d', strtotime($date_debut . " + 1 days"));
                    continue;
                }
                $etat = array();
                $etat["out"] = "";
                $etat["late_out"] = "";
                $etat["in"] = "";
                $etat["etat"] = "R";
                $etat["late_in"] = "";
                $etat["dates"] = "";
                $etat["datesdisplay"] = "";
                $etat["zone"] = "";
                $in = 0;
                //echo "waloo $date_debut :: $jourferier <br>";
                foreach ($pointages as $pointage) {
                    $pointage = $pointage["Pointage"];
                    $date = explode(" ", $pointage["date"]);
                    if ($date[0] == $date_debut && $user["User"]["id"] == $pointage["user_id"]) {
                        $etat["dates"] = $etat["dates"] . "||" . $date[1];
                        $etat["datesdisplay"] = $etat["datesdisplay"] . "||" . $date[1] . "." . $pointage["etat"];
                        $in++;
                        if ($in == 1)
                            $etat["in"] = $date[1];
                        else
                            $etat["out"] = $date[1];
                    }
                }
                if ($etat["in"] != "" && $etat["out"] != "") {
                    $etat["etat"] = "P";
                } elseif ($etat["in"] != "" || $etat["out"] != "") {
                    $etat["etat"] = "RT";
                }

                $etat["dates"] = trim($etat["dates"], "||");
                $etat["datesdisplay"] = trim($etat["datesdisplay"], "||");
                $etat["heure_travail"] = $this->system_get_heure_travail($etat["dates"]);
                $etat["heure_travail_theorique"] = 0;
                $etat["planing_in"] = "";
                $etat["planing_out"] = "";
                $users[$k]["Etat"][$date_debut][] = $etat;
                $date_debut = date('Y-m-d', strtotime($date_debut . " + 1 days"));
            }
        }
        return $users;
    }



    //// bogoss
    public function upload_image()
    {
        // ── Dossier destination photos ────────────────────────────
        $photosDir = WWW_ROOT . 'photos' . DS;

        // ── Résultats ─────────────────────────────────────────────
        $results  = [];
        $stats    = ['success' => 0, 'skipped' => 0, 'error' => 0, 'zk_ok' => 0, 'zk_fail' => 0];
        $uploaded = false;

        if ($this->request->is('post')) {

            $excelFile = $this->request->data['User']['excel'];
            $zipFile   = $this->request->data['User']['zip'];

            // ── Vérifications ────────────────────────────────────
            if (empty($excelFile['tmp_name']) || empty($zipFile['tmp_name'])) {
                $this->Session->setFlash('Veuillez sélectionner un fichier Excel et un fichier ZIP.', 'default', [], 'error');
                return;
            }

            // ── 1. Sauvegarder Excel temporairement ──────────────
            $date  = date('H-i-s');
            $ext   = pathinfo($excelFile['name'], PATHINFO_EXTENSION);
            $image = $date . rand() . ".$ext";
            move_uploaded_file($excelFile['tmp_name'], "files/" . $image);

            // ── 2. Lire Excel avec SimpleXLSX ────────────────────
            require_once 'SimpleXLSX.php';

            $mapping = ['cin' => [], 'mat_paie' => []];

            if ($xlsx = SimpleXLSX::parse(WWW_ROOT . "files/$image")) {
                $jj = 0;
                foreach ($xlsx->rows() as $row) {
                    $jj++;
                    if ($jj == 1) continue;

                    $matPaie  = trim($row[1]  ?? '');
                    $nom      = trim($row[2]  ?? '');
                    $prenom   = trim($row[3]  ?? '');
                    $cin      = strtoupper(trim($row[12] ?? ''));
                    $matPoint = trim($row[14] ?? '');

                    if (empty($matPoint)) continue;

                    $entry = [
                        'mat_pointeuse' => $matPoint,
                        'mat_client'    => $matPaie,
                        'nom'           => $nom,
                        'prenom'        => $prenom,
                    ];

                    if (!empty($cin))     $mapping['cin'][$cin]           = $entry;
                    if (!empty($matPaie)) $mapping['mat_paie'][$matPaie] = $entry;
                }
            }

            @unlink(WWW_ROOT . "files/$image");

            if (empty($mapping['cin']) && empty($mapping['mat_paie'])) {
                $this->Session->setFlash('Impossible de lire le fichier Excel ou fichier vide.', 'default', [], 'error');
                return;
            }

            // ── 3. Extraire le ZIP ────────────────────────────────
            $tmpDir = TMP . 'photos_upload_' . time() . DS;
            mkdir($tmpDir, 0755, true);

            $zip = new ZipArchive();
            if ($zip->open($zipFile['tmp_name']) !== true) {
                $this->Session->setFlash('Impossible d\'ouvrir le fichier ZIP.', 'default', [], 'error');
                $this->_rmdirRecursive($tmpDir);
                return;
            }
            $zip->extractTo($tmpDir);
            $zip->close();

            // ── 4. Lister toutes les photos extraites ─────────────
            $photoFiles = [];
            $extensions = ['jpg', 'jpeg', 'png', 'webp'];
            $iterator   = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($tmpDir, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if (in_array(strtolower($file->getExtension()), $extensions)) {
                    $photoFiles[] = $file->getPathname();
                }
            }

            // ── Level par défaut : "Maître" (comme add()) ────────
            $this->loadModel('Level');
            $defaultLevel = $this->Level->find('first', [
                'conditions' => ['Level.name' => 'Maître'],
                'fields'     => ['Level.id_level'],
                'recursive'  => -1,
            ]);
            // Fallback : premier niveau disponible si "Maître" introuvable
            if (empty($defaultLevel['Level']['id_level'])) {
                $defaultLevel = $this->Level->find('first', [
                    'fields'    => ['Level.id_level'],
                    'recursive' => -1,
                    'order'     => ['Level.id ASC'],
                ]);
            }
            $defaultAccLevelId = !empty($defaultLevel['Level']['id_level'])
                ? $defaultLevel['Level']['id_level']
                : null;

            // ── 5. Traiter chaque photo ───────────────────────────
            foreach ($photoFiles as $photoPath) {

                $filename  = pathinfo($photoPath, PATHINFO_FILENAME);
                $extension = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));

                $result = [
                    'original'      => basename($photoPath),
                    'mat_pointeuse' => '',
                    'nom'           => '',
                    'status'        => '',
                    'db'            => '',
                    'zk'            => '',
                    'message'       => '',
                ];

                $match = null;
                $filenameUpper = strtoupper($filename);

                if (isset($mapping['cin'][$filenameUpper])) {
                    $match = $mapping['cin'][$filenameUpper];
                } elseif (isset($mapping['mat_paie'][$filename])) {
                    $match = $mapping['mat_paie'][$filename];
                }

                if (!$match) {
                    $result['status']  = 'skipped';
                    $result['message'] = 'Non trouvé dans Excel (CIN et MAT PAIE inconnus)';
                    $results[]         = $result;
                    $stats['skipped']++;
                    continue;
                }

                $matPointeuse            = (string)$match['mat_pointeuse'];
                $result['mat_pointeuse'] = $matPointeuse;
                $result['nom']           = $match['nom'] . ' ' . $match['prenom'];

                $newFilename = $matPointeuse . '.' . $extension;
                $destination = $photosDir . $newFilename;

                if (!copy($photoPath, $destination)) {
                    $result['status']  = 'error';
                    $result['message'] = 'Impossible de copier la photo vers webroot/photos';
                    $results[]         = $result;
                    $stats['error']++;
                    continue;
                }

                // ── Mettre à jour MySQL ───────────────────────────
                $this->User->recursive = -1;
                $user = $this->User->find('first', [
                    'conditions' => ['User.mat' => $matPointeuse],
                    'fields'     => ['User.id', 'User.mat', 'User.photo'],
                ]);

                if ($user) {
                    $this->User->id = $user['User']['id'];
                    $this->User->save([
                        'User' => [
                            'id'     => $user['User']['id'],
                            'photo'  => $newFilename,
                            'nom'    => $match['nom'],
                            'prenom' => $match['prenom'],
                        ]
                    ], false);
                    $result['db'] = 'Mis à jour';
                } else {
                    $result['db'] = 'Utilisateur non trouvé en DB';
                }

                // ── Encoder photo en base64 ───────────────────────
                $base64    = null;
                $imageData = file_get_contents($destination);

                if ($imageData) {
                    $img = @imagecreatefromstring($imageData);
                    if ($img !== false) {
                        $w       = imagesx($img);
                        $h       = imagesy($img);
                        $resized = imagecreatetruecolor($w, $h);
                        $white   = imagecolorallocate($resized, 255, 255, 255);
                        imagefill($resized, 0, 0, $white);
                        imagecopyresampled($resized, $img, 0, 0, 0, 0, $w, $h, $w, $h);
                        ob_start();
                        imagejpeg($resized, null, 85);
                        $base64 = base64_encode(ob_get_clean());
                        imagedestroy($img);
                        imagedestroy($resized);
                    }
                }

                // ── Pousser vers ZKBio ────────────────────────────
                // ✅ Même structure que add() : name + lastName + accLevelId + photo
                $zkPayload = [
                    'pin'         => $matPointeuse,
                    'name'        => trim($match['mat_client'] . ' ' . $match['prenom']), // ✅ mat_client + prenom
                    'lastName'    => $match['nom'],       // ✅ nom
                    'accLevelId'  => $defaultAccLevelId,  // ✅ niveau par défaut
                    'personPhoto' => $base64 ?? '',       // ✅ '' si photo non encodable
                ];

                $ch = curl_init("http://197.253.131.190/zkproxy/updatePhoto.php");
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json",
                    "Content-Length: " . strlen(json_encode($zkPayload))
                ]);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($zkPayload));
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);

                $zkResponse = curl_exec($ch);
                curl_close($ch);

                $zkResult = json_decode($zkResponse, true);

                if (isset($zkResult['status']) && $zkResult['status'] === 'completed') {
                    $result['zk'] = 'OK';
                    $stats['zk_ok']++;
                } else {
                    $result['zk'] = 'Erreur : ' . json_encode($zkResult);
                    $stats['zk_fail']++;
                }

                $result['status'] = 'success';
                $results[]        = $result;
                $stats['success']++;
            }

            $this->_rmdirRecursive($tmpDir);
            $uploaded = true;
        }

        $this->set(compact('results', 'stats', 'uploaded'));
    }

    /* =============================================================
   HELPER : Supprimer un dossier récursivement
   ============================================================= */
    private function _rmdirRecursive($dir)
    {
        if (!is_dir($dir)) return;
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DS . $file;
            is_dir($path) ? $this->_rmdirRecursive($path) : unlink($path);
        }
        rmdir($dir);
    }
    //// bogoss


    // get_bus_by_userid
    public function get_bus_by_userid($matricule = null)
    {
        $this->autoRender = false;
        if ($matricule === null) {
            echo json_encode(['success' => false, 'message' => 'User ID is required']);
            return;
        }
        // find user by matricule and get bus info
        // find by mat_client 
        $user = $this->User->find('first', [
            'conditions' => ['User.mat_client' => $matricule],
            'fields' => ['User.id', 'User.bus_id'],
            'recursive' => -1
        ]);
        $bus = $this->User->Bus->find('first', [
            'conditions' => ['Bus.id' => $user['User']['bus_id']],
            'fields' => ['Bus.id', 'Bus.nom', 'Bus.matricule'],
            'recursive' => -1
        ]);

        if ($bus) {
            echo json_encode(['success' => true, 'bus' => $bus['Bus']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No bus found for this user']);
        }
    }
}
