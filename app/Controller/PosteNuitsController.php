<?php
App::uses('AppController', 'Controller');

class PosteNuitsController extends AppController
{
    public $uses = array('PosteNuit', 'Planing', 'User', 'Refplanning', 'Planingdeprt');

    public function index()
    {
        $this->PosteNuit->recursive = 0;

        $date = !empty($this->request->query['date'])
            ? $this->request->query['date']
            : date('Y-m-d');

        $posteNuits = $this->PosteNuit->find('all', [
            'conditions' => ['DATE(PosteNuit.date_nuit)' => $date],
            'order' => ['PosteNuit.date_nuit' => 'DESC']
        ]);

        $users = $this->User->find('list', [
            'conditions' => ['User.archive' => 1],
            'order' => 'User.name ASC'
        ]);

        $this->set(compact('posteNuits', 'users', 'date'));
    }

    public function add()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        if (!$this->request->is('post')) {
            echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
            return;
        }

        $name      = $this->request->data('name');
        $date_nuit = $this->request->data('date_nuit');
        $user_ids  = $this->request->data('user_ids');

        if (empty($date_nuit) || empty($user_ids)) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }

        $inserted = 0;
        foreach ($user_ids as $user_id) {
            $uid = (int)$user_id;

            // ✅ Save poste_nuit
            $this->PosteNuit->create();
            $this->PosteNuit->save([
                'name'      => $name,
                'date_nuit' => $date_nuit,
                'user_id'   => $uid
            ]);

            // ✅ Create/overwrite planning N for this user+date
            $this->_createPlanningNuit($uid, $date_nuit);
            $inserted++;
        }

        echo json_encode(['success' => true, 'inserted' => $inserted]);
    }

    public function delete($id)
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        $posteNuit = $this->PosteNuit->findById($id);
        if (empty($posteNuit)) {
            echo json_encode(['success' => false, 'message' => 'Introuvable']);
            return;
        }

        $this->PosteNuit->delete($id);

        echo json_encode(['success' => true]);
    }

    public function addFromExcel()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        if (!$this->request->is('post')) {
            echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
            return;
        }

        $name      = $this->request->data('name');
        $date_nuit = $this->request->data('date_nuit');
        $file      = isset($_FILES['excel_file']) ? $_FILES['excel_file'] : null;

        if (empty($date_nuit) || empty($file)) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }

        require_once 'SimpleXLSX.php';

        $inserted = 0;
        if ($xlsx = SimpleXLSX::parse($file['tmp_name'])) {
            $jj = 0;
            foreach ($xlsx->rows() as $row) {
                $jj++;
                if ($jj == 1) continue;

                $matricule = trim($row[0]);
                if (empty($matricule)) continue;

                $user = $this->User->find('first', [
                    'conditions' => ['User.mat_client' => $matricule, 'User.archive' => 1]
                ]);
                if (empty($user)) continue;

                $uid = (int)$user['User']['id'];

                $this->PosteNuit->create();
                $this->PosteNuit->save([
                    'name'      => $name,
                    'date_nuit' => $date_nuit,
                    'user_id'   => $uid
                ]);

                $this->_createPlanningNuit($uid, $date_nuit);
                $inserted++;
            }
        }

        echo json_encode(['success' => true, 'inserted' => $inserted]);
    }

    // ✅ Create/overwrite planning N
    private function _createPlanningNuit($user_id, $date)
    {
        // Get refplanning N for this user's department
        $user = $this->User->find('first', [
            'conditions' => ['User.id' => $user_id],
            'fields'     => ['User.departement_id'],
            'recursive'  => -1
        ]);
        if (empty($user)) return;

        $dep_id = (int)$user['User']['departement_id'];

        // Get N refplanning for this department
        $links = $this->Planingdeprt->find('all', [
            'conditions' => ['Planingdeprt.departement_id' => $dep_id],
            'recursive'  => -1
        ]);

        $refN = null;
        foreach ($links as $link) {
            $ref = $this->Refplanning->findById($link['Planingdeprt']['refplanning_id']);
            if (!empty($ref) && strtoupper($ref['Refplanning']['code']) === 'N') {
                $refN = $ref['Refplanning'];
                break;
            }
        }

        if (empty($refN)) return;

        // ✅ Delete existing planning for this date (overwrite)
        $this->Planing->deleteAll([
            'Planing.user_id' => $user_id,
            'DATE(Planing.date)' => $date
        ], false);

        // ✅ Create new N planning
        $this->Planing->create();
        $this->Planing->save([
            'Planing' => [
                'user_id'        => $user_id,
                'date'           => $date,
                'heure_debut1'   => $refN['start_hour'],
                'heure_fin1'     => $refN['endhour'],
                'type'           => 'N',
                'refplanning_id' => $refN['id'],
                'automatique'    => 0
            ]
        ]);
    }
}
