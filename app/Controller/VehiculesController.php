<?php
App::uses('AppController', 'Controller');

class VehiculesController extends AppController
{

    /**
     * Commentaire FR : Modèles utilisés
     */
    public $uses = array('Vehicule', 'User');

    /**
     * Commentaire FR : Components
     */
    public $components = array('Session', 'Security', 'RequestHandler', 'Paginator');

    /**
     * Commentaire FR : Helpers (optionnel)
     */
    public $helpers = array('Html', 'Form', 'Time');

    public function beforeFilter()
    {
        parent::beforeFilter();

        /**
         * Commentaire FR : Éviter les erreurs "blackhole" sur les actions POST
         * - On déverrouille add/edit/delete si nécessaire
         */
        $this->Security->unlockedActions = array('add', 'edit', 'delete');

        // Commentaire FR : Optionnel selon votre configuration CSRF
        $this->Security->csrfUseOnce = false;

        /**
         * Commentaire FR : Si vous utilisez AuthComponent, vous pouvez gérer ici
         * Exemple :
         * $this->Auth->allow('index', 'view');
         */
    }

    /**
     * Commentaire FR : Liste des véhicules + recherche simple
     */
    public function index()
    {

        // Commentaire FR : Recherche via query string ?q=...
        $q = '';
        if (!empty($this->request->query['q'])) {
            $q = trim($this->request->query['q']);
        }
        $this->set('q', $q);

        $conditions = array();

        if ($q !== '') {
            $conditions['OR'] = array(
                'Vehicule.matricule LIKE' => '%' . $q . '%',
                'Vehicule.marque LIKE'    => '%' . $q . '%',
                'Vehicule.modele LIKE'    => '%' . $q . '%',
                'Vehicule.couleur LIKE'   => '%' . $q . '%',
                'Vehicule.type LIKE'      => '%' . $q . '%',
            );
        }

        // Commentaire FR : Configuration pagination
        $this->Paginator->settings = array(
            'Vehicule' => array(
                'conditions' => $conditions,
                'order'      => array('Vehicule.id' => 'DESC'),
                'limit'      => 20,
                'recursive'  => 0
            )
        );
             $title = 'Liste des véhicules';

        $vehicules = $this->Paginator->paginate('Vehicule');
        $this->set(compact('vehicules','title'));
    }

    /**
     * Commentaire FR : Afficher un véhicule
     */
    public function view($id = null)
    {

        if (!$id || !$this->Vehicule->exists($id)) {
            throw new NotFoundException('Véhicule introuvable.');
        }

        $vehicule = $this->Vehicule->find('first', array(
            'conditions' => array('Vehicule.id' => (int)$id),
            'recursive' => 0
        ));

        $this->set(compact('vehicule'));
    }

    /**
     * Commentaire FR : Ajouter un véhicule
     */
    public function add()
    {

        $usersData = $this->User->find('all', array(
            'fields' => array('User.id', 'User.prenom', 'User.nom'),
            'order'  => array('User.nom' => 'ASC'),
            'limit'  => 2000
        ));

        $users = array();
        foreach ($usersData as $user) {
            $users[$user['User']['id']] = $user['User']['prenom'] . ' ' . $user['User']['nom'];
        }
        $this->set('users', $users);

        if ($this->request->is('post')) {

            // Commentaire FR : Normaliser matricule
            if (!empty($this->request->data['Vehicule']['matricule'])) {
                $this->request->data['Vehicule']['matricule'] = strtoupper(trim($this->request->data['Vehicule']['matricule']));
            }

            // Commentaire FR : Checkbox active (si non envoyée => 0)
            if (!isset($this->request->data['Vehicule']['active'])) {
                $this->request->data['Vehicule']['active'] = 1;
            }

            // Commentaire FR : Sécurité - champs autorisés
            $allowed = array('user_id', 'matricule', 'marque', 'modele', 'couleur', 'type', 'active');
            $clean = array('Vehicule' => array());
            foreach ($allowed as $f) {
                if (isset($this->request->data['Vehicule'][$f])) {
                    $clean['Vehicule'][$f] = $this->request->data['Vehicule'][$f];
                }
            }

            $this->Vehicule->create();

            if ($this->Vehicule->save($clean)) {
                $this->Session->setFlash(
                    'Le véhicule a été ajouté avec succès.',
                    'default',
                    array('class' => 'alert alert-success')
                );
                return $this->redirect(array('action' => 'index'));
            }

            // Commentaire FR : Afficher erreurs validation
            $this->Session->setFlash(
                'Erreur : impossible d\'enregistrer le véhicule. Veuillez vérifier les champs.',
                'default',
                array('class' => 'alert alert-danger')
            );
            $this->set('validationErrors', $this->Vehicule->validationErrors);
        }
    }

    /**
     * Commentaire FR : Modifier un véhicule
     */
    public function edit($id = null)
    {

        if (!$id || !$this->Vehicule->exists($id)) {
            throw new NotFoundException('Véhicule introuvable.');
        }

         $usersData = $this->User->find('all', array(
            'fields' => array('User.id', 'User.prenom', 'User.nom'),
            'order'  => array('User.nom' => 'ASC'),
            'limit'  => 2000
        ));

        $users = array();
        foreach ($usersData as $user) {
            $users[$user['User']['id']] = $user['User']['prenom'] . ' ' . $user['User']['nom'];
        }
        $this->set('users', $users);

        if ($this->request->is('post') || $this->request->is('put')) {

            // Commentaire FR : Normaliser matricule
            if (!empty($this->request->data['Vehicule']['matricule'])) {
                $this->request->data['Vehicule']['matricule'] = strtoupper(trim($this->request->data['Vehicule']['matricule']));
            }

            // Commentaire FR : Checkbox active (si non envoyée => 0)
            if (!isset($this->request->data['Vehicule']['active'])) {
                $this->request->data['Vehicule']['active'] = 1;
            }

            // Commentaire FR : Sécurité - champs autorisés
            $allowed = array('user_id', 'matricule', 'marque', 'modele', 'couleur', 'type', 'active');
            $clean = array('Vehicule' => array('id' => (int)$id));
            foreach ($allowed as $f) {
                if (isset($this->request->data['Vehicule'][$f])) {
                    $clean['Vehicule'][$f] = $this->request->data['Vehicule'][$f];
                }
            }

            if ($this->Vehicule->save($clean)) {
                $this->Session->setFlash(
                    'Le véhicule a été modifié avec succès.',
                    'default',
                    array('class' => 'alert alert-success')
                );
                return $this->redirect(array('action' => 'index'));
            }

            $this->Session->setFlash(
                'Erreur : impossible de modifier le véhicule. Veuillez vérifier les champs.',
                'default',
                array('class' => 'alert alert-danger')
            );
            $this->set('validationErrors', $this->Vehicule->validationErrors);
        } else {

            // Commentaire FR : Charger les données initiales
            $this->request->data = $this->Vehicule->find('first', array(
                'conditions' => array('Vehicule.id' => (int)$id),
                'recursive'  => -1
            ));
        }
    }

    /**
     * Commentaire FR : Supprimer un véhicule
     */
    public function delete($id = null)
    {

        // Commentaire FR : Forcer la méthode POST/DELETE
        $this->request->allowMethod('post', 'delete');

        if (!$id || !$this->Vehicule->exists($id)) {
            throw new NotFoundException('Véhicule introuvable.');
        }

        if ($this->Vehicule->delete((int)$id)) {
            $this->Session->setFlash(
                'Le véhicule a été supprimé avec succès.',
                'default',
                array('class' => 'alert alert-success')
            );
        } else {
            $this->Session->setFlash(
                'Erreur : suppression impossible.',
                'default',
                array('class' => 'alert alert-danger')
            );
        }

        return $this->redirect(array('action' => 'index'));
    }



    public function lpr_receive()
    {

        // Commentaire FR : Pas de vue, pas de layout (endpoint API)
        $this->autoRender = false;
        $this->layout = false;

        // Commentaire FR : Désactiver la sécurité pour cet endpoint (CSRF / blackhole)
        if (isset($this->Security) && $this->Security) {
            $this->Security->unlockedActions = array('lpr_receive');
            $this->Security->csrfUseOnce = false;
        }

        // Commentaire FR : Forcer le content-type réponse
        $this->response->type('text');

        // -----------------------------
        // 1) Récupération des paramètres (GET)
        // -----------------------------
        $plate = !empty($this->request->query['plate']) ? trim($this->request->query['plate']) : '';
        $dt    = !empty($this->request->query['dt']) ? trim($this->request->query['dt']) : '';
        $conf  = isset($this->request->query['conf']) ? trim($this->request->query['conf']) : '';
        $cam   = !empty($this->request->query['cam']) ? trim($this->request->query['cam']) : '';
        $res   = !empty($this->request->query['res']) ? trim($this->request->query['res']) : '';

        // -----------------------------
        // 2) Lecture du body JSON (POST)
        // -----------------------------
        $raw = file_get_contents('php://input');

        if (!empty($raw)) {
            $json = json_decode($raw, true);
            if (is_array($json)) {
                // Commentaire FR : Map JSON -> variables si GET غير موجود
                if ($plate === '' && !empty($json['plate'])) {
                    $plate = trim($json['plate']);
                }
                if ($dt === '' && !empty($json['datetime'])) {
                    $dt = trim($json['datetime']);
                }
                if ($conf === '' && isset($json['confidence'])) {
                    $conf = trim((string)$json['confidence']);
                }
                if ($cam === '' && !empty($json['camera_id'])) {
                    $cam = trim($json['camera_id']);
                }
                if ($res === '' && !empty($json['result_id'])) {
                    $res = trim($json['result_id']);
                }
            }
        }

        // -----------------------------
        // 3) Normalisation et validation minimale
        // -----------------------------
        $plate = strtoupper(trim($plate));

        if ($plate === '') {
            $this->response->statusCode(400);
            echo "NO_PLATE";
            return;
        }

        // Commentaire FR : date_event fallback
        $dateEvent = ($dt !== '') ? $dt : date('Y-m-d H:i:s');

        // Commentaire FR : Confidence (int ou null)
        $confInt = ($conf !== '' && is_numeric($conf)) ? (int)$conf : null;

        // -----------------------------
        // 4) Log de réception (debug)
        // -----------------------------
        $line = date('Y-m-d H:i:s') . " | PLATE={$plate} | DT={$dateEvent} | CONF={$conf} | CAM={$cam} | RES={$res}\n";
        file_put_contents(APP . 'tmp' . DS . 'logs' . DS . 'lpr_log.txt', $line, FILE_APPEND);

        // -----------------------------
        // 5) Rechercher ou créer le véhicule
        // -----------------------------
        // Commentaire FR : Assurer que le model Vehicule est chargé
        $this->loadModel('Vehicule');

        $veh = $this->Vehicule->find('first', array(
            'conditions' => array('Vehicule.matricule' => $plate),
            'recursive' => -1
        ));

        if (empty($veh)) {
            // Commentaire FR : Créer automatiquement le véhicule si inexistant
            $this->Vehicule->create();
            $this->Vehicule->save(array(
                'Vehicule' => array(
                    'matricule' => $plate,
                    'active' => 1,
                    'created' => date('Y-m-d H:i:s'),
                    'modified' => date('Y-m-d H:i:s')
                )
            ), array('validate' => false, 'callbacks' => false));

            $vehiculeId = (int)$this->Vehicule->id;
        } else {
            $vehiculeId = (int)$veh['Vehicule']['id'];
        }

        // -----------------------------
        // 6) Enregistrer dans vehicule_logs
        // -----------------------------
        $this->loadModel('VehiculeLog');

        // Commentaire FR : Sécuriser raw (ne pas stocker énorme)
        $rawSafe = (!empty($raw)) ? substr($raw, 0, 2000) : null;

        $dataLog = array(
            'VehiculeLog' => array(
                'vehicule_id' => $vehiculeId,
                'plate'       => $plate,
                'date_event'  => $dateEvent,
                'confidence'  => $confInt,
                'camera_id'   => ($cam !== '' ? $cam : null),
                'result_id'   => ($res !== '' ? $res : null),
                'raw'         => $rawSafe,
                'created'     => date('Y-m-d H:i:s'),
                'modified'    => date('Y-m-d H:i:s')
            )
        );

        $this->VehiculeLog->create();

        $ok = $this->VehiculeLog->save($dataLog, array(
            'validate'  => false,
            'callbacks' => false
        ));

        if (!$ok) {
            // Commentaire FR : Log erreurs DB / validation
            $ds = $this->VehiculeLog->getDataSource();
            $sqlError = method_exists($ds, 'lastError') ? $ds->lastError() : '';

            $debug  = "---- " . date('Y-m-d H:i:s') . " ----\n";
            $debug .= "DATA: " . print_r($dataLog, true) . "\n";
            $debug .= "VALIDATION: " . print_r($this->VehiculeLog->validationErrors, true) . "\n";
            $debug .= "SQL_ERROR: " . $sqlError . "\n\n";

            file_put_contents(APP . 'tmp' . DS . 'logs' . DS . 'lpr_db_error.txt', $debug, FILE_APPEND);
        }

        // -----------------------------
        // 7) Réponse à la caméra
        // -----------------------------
        $this->response->statusCode(200);
        echo "OK";
    }
}
