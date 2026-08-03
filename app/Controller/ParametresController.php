<?php
App::uses('AppController', 'Controller');
App::import('Controller', 'users');
App::uses('PlanningUpdater', 'Lib');
class ParametresController extends AppController
{


    public function index()
    {
        $this->loadModel('Reseau');

        $reseaux = $this->Reseau->find('all', array(
            'conditions' => array('Reseau.archive' => 1),
            'order' => array('Reseau.id' => 'DESC')
        ));

        // debug($reseaux);
        $this->set('reseaux', $reseaux);
    }
    public function add()
    {
        $this->loadModel('Reseau');

        // Allow only POST requests
        if ($this->request->is('post')) {

            // Create new row
            $this->Reseau->create();

            // Save data
            if ($this->Reseau->save($this->request->data)) {
                $this->Flash->success(__('Réseau ajouté avec succès'));
            } else {
                $this->Flash->error(__('Erreur lors de l’ajout du réseau'));
            }

            // Always redirect to index
            return $this->redirect(array('action' => 'index'));
        }

        // If someone opens /add directly
        return $this->redirect(array('action' => 'index'));
    }
    public function addvehicule()
    {
        $this->loadModel('Vehicule');

        // Allow only POST requests
        if ($this->request->is('post')) {

            // Create new row
            $this->Vehicule->create();
            if (!empty($this->request->data['Vehicule']['date'])) {
                $d = DateTime::createFromFormat(
                    'd/m/Y H:i:s',
                    $this->request->data['Vehicule']['date'] . ' ' . date('H:i:s')
                );

                if ($d) {
                    $this->request->data['Vehicule']['date'] = $d->format('Y-m-d H:i:s');
                }
            }



            // Save data
            if ($this->Vehicule->save($this->request->data)) {
                $this->Flash->success(__('Vehicule ajouté avec succès'));
            } else {
                $this->Flash->error(__('Erreur lors de l’ajout du Vehicule'));
            }

            // Always redirect to index
            return $this->redirect(array('action' => 'vehicules'));
        }

        // If someone opens /add directly
        return $this->redirect(array('action' => 'vehicules'));
    }
    public function deletereseau($id = null)
    {
        $this->loadModel('Reseau');

        if (!$id) {
            $this->Flash->error(__('ID invalide'));
            return $this->redirect(array('action' => 'index'));
        }

        $this->Reseau->id = $id;

        if ($this->Reseau->saveField('archive', 0)) {
            $this->Flash->success(__('Le réseau a été archivé'));
        } else {
            $this->Flash->error(__('Erreur lors de l’archivage'));
        }

        return $this->redirect(array('action' => 'index'));
    }
    public function deletecategorie($id = null)
    {
        $this->loadModel('Categorie');

        if (!$id || !$this->Categorie->exists($id)) {
            $this->Flash->error(__('Catégorie invalide'));
            return $this->redirect(['action' => 'categories']);
        }

        if ($this->Categorie->delete($id)) {
            $this->Flash->success(__('La catégorie a été supprimée'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression'));
        }

        return $this->redirect(['action' => 'categories']);
    }

    public function deleteposte($id = null)
    {
        $this->loadModel('Poste');

        if (!$id || !$this->Poste->exists($id)) {
            $this->Flash->error(__('Poste invalide'));
            return $this->redirect(['action' => 'postes']);
        }

        if ($this->Poste->delete($id)) {
            $this->Flash->success(__('Le poste a été supprimé'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression'));
        }

        return $this->redirect(['action' => 'postes']);
    }
    public function deletevisite($id = null)
    {
        $this->loadModel('Visiteur');

        if (!$id || !$this->Visiteur->exists($id)) {
            $this->Flash->error(__('Visiteur invalide'));
            return $this->redirect(['action' => 'visiteurs']);
        }

        if ($this->Visiteur->delete($id)) {
            $this->Flash->success(__('La visite a été supprimée'));
        } else {
            $this->Flash->error(__('Erreur lors de la suppression'));
        }

        return $this->redirect(['action' => 'visiteurs']);
    }

    public function device()
    {
        $this->loadModel('Device');

        $devices = $this->Device->find('all');

        // debug($devices);
        $this->set('devices', $devices);
    }
    public function sync_devices()
    {
        $this->autoRender = false;
        $this->loadModel('Device');

        $devicesUrl = "http://197.253.131.190/zkproxy/device.php";
        $doorsUrl   = "http://197.253.131.190/zkproxy/door.php";


        $devicesJson = @file_get_contents($devicesUrl);
        $doorsJson   = @file_get_contents($doorsUrl);

        if ($devicesJson === false || $doorsJson === false) {
            $this->Session->setFlash(
                'Erreur : impossible de contacter le serveur ZKBio',
                'default',
                [],
                'error'
            );
            return $this->redirect($this->referer());
        }

        $devices = json_decode($devicesJson, true);
        $doors   = json_decode($doorsJson, true);

        if (!isset($devices['data']) || !isset($doors['data'])) {
            $this->Session->setFlash(
                'Erreur : données ZKBio invalides',
                'default',
                [],
                'error'
            );
            return $this->redirect($this->referer());
        }

        $doorByDevice = [];

        foreach ($doors['data'] as $door) {
            // EXACT keys from your JSON
            $doorByDevice[$door['deviceId']] = [
                'door_id'   => $door['id'],
                'door_name' => $door['name']
            ];
        }


        $count = 0;

        foreach ($devices['data'] as $dev) {

            // Device without door → skip
            if (!isset($doorByDevice[$dev['id']])) {
                continue;
            }

            $data = [
                'id_device' => $dev['id'],
                'sn'        => $dev['sn'],
                'name'      => $dev['name'],
                'type'      => $dev['type'],
                'module'    => $dev['module'],
                'name_door' => $doorByDevice[$dev['id']]['door_name'],
                'id_door'   => $doorByDevice[$dev['id']]['door_id']
            ];

            $existing = $this->Device->find('first', [
                'conditions' => ['Device.id_device' => $dev['id']],
                'recursive'  => -1
            ]);

            if ($existing) {
                $this->Device->id = $existing['Device']['id'];
            } else {
                $this->Device->create();
            }

            if ($this->Device->save($data)) {
                $count++;
            }
        }


        $this->Session->setFlash(
            "Synchronisation réussie : $count devices synchronisés",
            'default',
            [],
            'success'
        );

        return $this->redirect($this->referer());
    }
    public function edit_etat()
    {
        $this->loadModel('Device');

        if ($this->request->is(['post', 'put'])) {

            $id   = $this->request->data['Device']['id'];
            $etat = $this->request->data['Device']['etat'];

            $this->Device->id = $id;

            if ($this->Device->saveField('etat', $etat)) {
                $this->Session->setFlash(
                    'État modifié avec succès',
                    'default',
                    [],
                    'success'
                );
            } else {
                $this->Session->setFlash(
                    'Erreur lors de la modification',
                    'default',
                    [],
                    'error'
                );
            }

            return $this->redirect($this->referer());
        }
    }
    public function level()
    {
        $this->loadModel('Level');

        $levels = $this->Level->find('all');

        $this->set('levels', $levels);
    }
    public function sync_levels()
    {
        $this->autoRender = false;
        $this->loadModel('Level');

        $levelsUrl = "http://197.253.131.190/zkproxy/acclevel.php";


        $levelsJson = @file_get_contents($levelsUrl);

        if ($levelsJson === false) {
            $this->Session->setFlash(
                'Erreur : impossible de contacter le serveur ZKBio',
                'default',
                [],
                'error'
            );
            return $this->redirect($this->referer());
        }

        $levels = json_decode($levelsJson, true);

        if (!isset($levels['data'])) {
            $this->Session->setFlash(
                'Erreur : données ZKBio invalides',
                'default',
                [],
                'error'
            );
            return $this->redirect($this->referer());
        }

        $count = 0;

        foreach ($levels['data'] as $lev) {

            $data = [
                'Id_level' => $lev['id'],
                'name'     => $lev['name'],
            ];

            $existing = $this->Level->find('first', [
                'conditions' => ['Level.id_level' => $lev['id']],
                'recursive'  => -1
            ]);

            if ($existing) {
                $this->Level->id = $existing['Level']['id'];
            } else {
                $this->Level->create();
            }

            if ($this->Level->save(['Level' => $data])) {
                $count++;
            }
        }


        $this->Session->setFlash(
            "Synchronisation réussie : $count levels synchronisés",
            'default',
            [],
            'success'
        );

        return $this->redirect($this->referer());
    }
    public function categories()
    {
        $this->loadModel('Categorie');

        $categories = $this->Categorie->find('all');

        $this->set('categories', $categories);
    }
    public function addcategorie()
    {
        $this->loadModel('Categorie');

        // Allow only POST requests
        if ($this->request->is('post')) {

            // Create new row
            $this->Categorie->create();

            // Save data
            if ($this->Categorie->save($this->request->data)) {
                $this->Flash->success(__('Categorie ajouté avec succès'));
            } else {
                $this->Flash->error(__('Erreur lors de l’ajout du Categorie'));
            }

            // Always redirect to index
            return $this->redirect(array('action' => 'categories'));
        }

        // If someone opens /add directly
        return $this->redirect(array('action' => 'categories'));
    }
    public function postes()
    {
        $this->loadModel('Poste');

        $postes = $this->Poste->find('all');

        $this->set('postes', $postes);
    }
    public function addposte()
    {
        $this->loadModel('Poste');

        // Allow only POST requests
        if ($this->request->is('post')) {

            // Create new row
            $this->Poste->create();

            // Save data
            if ($this->Poste->save($this->request->data)) {
                $this->Flash->success(__('Poste ajouté avec succès'));
            } else {
                $this->Flash->error(__('Erreur lors de l’ajout du Poste'));
            }

            // Always redirect to index
            return $this->redirect(array('action' => 'postes'));
        }

        // If someone opens /add directly
        return $this->redirect(array('action' => 'postes'));
    }
    // public function sections()
    // {
    //     $this->loadModel('Section');

    //     $sections = $this->Section->find('all');

    //     $this->set('sections', $sections);
    // }
    // public function addsection()
    // {
    //     $this->loadModel('Section');

    //     // Allow only POST requests
    //     if ($this->request->is('post')) {

    //         // Create new row
    //         $this->Section->create();

    //         // Save data
    //         if ($this->Section->save($this->request->data)) {
    //             $this->Flash->success(__('Section ajouté avec succès'));
    //         } else {
    //             $this->Flash->error(__('Erreur lors de l’ajout du Section'));
    //         }

    //         // Always redirect to index
    //         return $this->redirect(array('action' => 'sections'));
    //     }

    //     // If someone opens /add directly
    //     return $this->redirect(array('action' => 'sections'));
    // }
    // public function deletesection($id = null)
    // {
    //     $this->loadModel('Section');

    //     if (!$id || !$this->Section->exists($id)) {
    //         $this->Flash->error(__('Section invalide'));
    //         return $this->redirect(['action' => 'sections']);
    //     }

    //     if ($this->Section->delete($id)) {
    //         $this->Flash->success(__('La section a été supprimée'));
    //     } else {
    //         $this->Flash->error(__('Erreur lors de la suppression'));
    //     }

    //     return $this->redirect(['action' => 'sections']);
    // }
    public function visiteurs()
    {
        $this->loadModel('Visiteur');
        $this->loadModel('User');

        $today = date('Y-m-d');

        $visiteurs = $this->Visiteur->find('all', [
            'conditions' => [
                'Visiteur.date_entree <=' => $today,
                'Visiteur.date_fin >='    => $today
            ],
            'order' => ['Visiteur.date_entree' => 'ASC']
        ]);

        $title = "Rapport des visiteurs d'aujourd'hui";

        $usersDep10 = $this->User->find('list', [
            'conditions' => [
                'User.departement_id' => 10
            ],
            'fields' => ['User.id', 'User.name'],
            'order' => ['User.name' => 'ASC']
        ]);

        $this->set([
            'visiteurs'  => $visiteurs,
            'usersDep10' => $usersDep10,
            'title'      => $title
        ]);
    }

    public function searchVisiteurs()
    {
        $this->loadModel('Visiteur');
        $this->autoRender = false;

        if ($this->request->is('post')) {
            $cin = $this->request->data('cin');
            $nom = $this->request->data('nom');

            $conditions = [];

            if (!empty($cin)) {
                $conditions['Visiteur.cin LIKE'] = '%' . $cin . '%';
            }

            if (!empty($nom)) {
                $conditions['Visiteur.nom_complet LIKE'] = '%' . $nom . '%';
            }

            $visiteurs = $this->Visiteur->find('all', [
                'conditions' => $conditions,
                'recursive' => 0,
                'order' => ['Visiteur.date_entree' => 'DESC']
            ]);

            $usersDep10 = $this->User->find('list', [
                'conditions' => [
                    'User.departement_id' => 10
                ],
                'fields' => ['User.id', 'User.name'],
                'order' => ['User.name' => 'ASC']
            ]);

            $response = [
                'visiteurs' => $visiteurs,
                'usersDep10' => $usersDep10
            ];

            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    public function vehicules()
    {
        $this->loadModel('Vehicule');

        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd   = date('Y-m-d 23:59:59');

        $vehicules = $this->Vehicule->find('all', [
            'conditions' => [
                'Vehicule.date >=' => $todayStart,
                'Vehicule.date <=' => $todayEnd
            ]
        ]);



        $title = "Liste des véhicules d’aujourd’hui";
        // debug($vehicules);
        $this->set([
            'vehicules'   => $vehicules,
            'title'       => $title
        ]);
    }

    public function historiquevisiteurs()
    {
        $this->loadModel('User');
        $this->loadModel('Visiteur');
        $this->loadModel('Pointage');

        $usersDep10 = $this->User->find('list', [
            'conditions' => [
                'User.departement_id' => 10,
                'User.archive' => 1
            ],
            'fields' => ['User.id', 'User.name'],
            'order' => ['User.name' => 'ASC']
        ]);
        $visiteurs = $this->Visiteur->find('all', [
            'recursive' => 0
        ]);
        $pointages = $this->Pointage->find('all', [
            'conditions' => [
                'Pointage.user_id' => array_keys($usersDep10)
            ],
            'order' => ['Pointage.date' => 'ASC'],
            'recursive' => -1
        ]);
        $usersView = [];

        foreach ($usersDep10 as $uid => $name) {
            $usersView[$uid] = [
                'User' => [
                    'id' => $uid,
                    'name' => $name
                ],
                'Etat' => []
            ];
        }

        foreach ($pointages as $p) {

            $uid = $p['Pointage']['user_id'];
            $datetime = $p['Pointage']['date'];

            $usersView[$uid]['Etat'][$datetime][] = [
                'pointeuse_name' => $p['Pointage']['ip'],
                'date' => $datetime,
                'etat' => $p['Pointage']['etat']
            ];
        }

        $title = "Liste des historiques des visiteurs";
        $this->set(compact(
            'usersView',
            'usersDep10',
            'visiteurs',
            'title'
        ));
    }




    public function saveBadge()
    {
        $this->autoRender = false;
        $this->loadModel('Visiteur');

        if ($this->request->is('post')) {
            $this->Visiteur->id = $this->request->data['id'];
            $this->Visiteur->saveField('badge', $this->request->data['badge']);
        }
    }


    public function addvisite()
    {
        $this->loadModel('Visiteur');

        if ($this->request->is('post')) {

            // 🔧 Convert dates to MySQL format
            if (!empty($this->request->data['Visiteur']['date_entree'])) {
                $this->request->data['Visiteur']['date_entree'] =
                    date('Y-m-d', strtotime(str_replace('/', '-', $this->request->data['Visiteur']['date_entree'])));
            }

            if (!empty($this->request->data['Visiteur']['date_fin'])) {
                $this->request->data['Visiteur']['date_fin'] =
                    date('Y-m-d', strtotime(str_replace('/', '-', $this->request->data['Visiteur']['date_fin'])));
            }

            $this->Visiteur->create();

            if ($this->Visiteur->save($this->request->data)) {
                $this->Flash->success(__('Visiteur ajouté avec succès'));
            } else {
                $this->Flash->error(__('Erreur lors de l’ajout du visiteur'));
            }

            return $this->redirect(['action' => 'visiteurs']);
        }

        return $this->redirect(['action' => 'visiteurs']);
    }
}
