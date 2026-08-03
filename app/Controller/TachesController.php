<?php
App::uses('AppController', 'Controller');

class TachesController extends AppController
{
    public $uses = array('Tache', 'Calcul', 'User');

    public function index()
    {
        $this->Tache->recursive = 0;

        $date = !empty($this->request->query['date'])
            ? $this->request->query['date']
            : date('Y-m-d');

        $taches = $this->Tache->find('all', [
            'conditions' => ['DATE(Tache.date_tache)' => $date],
            'order' => ['Tache.date_tache' => 'DESC']
        ]);

        $users = $this->User->find('list', [
            'conditions' => ['User.archive' => 1],
            'order' => 'User.name ASC'
        ]);

        $this->set(compact('taches', 'users', 'date'));
    }

    // ✅ Add tache to one or multiple users
    public function add()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        if (!$this->request->is('post')) {
            echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
            return;
        }

        $name       = $this->request->data('name');
        $date_tache = $this->request->data('date_tache');
        $user_ids   = $this->request->data('user_ids'); // array of user ids

        if (empty($name) || empty($date_tache) || empty($user_ids)) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }

        foreach ($user_ids as $user_id) {
            // ✅ Save tache
            $this->Tache->create();
            $this->Tache->save([
                'name'       => $name,
                'date_tache' => $date_tache,
                'user_id'    => (int)$user_id
            ]);

            // ✅ Update calcul tache = 1 for this user+date
            $this->Calcul->updateAll(
                ['Calcul.tache' => 1],
                [
                    'Calcul.user_id' => (int)$user_id,
                    'Calcul.date'    => $date_tache
                ]
            );
        }

        echo json_encode(['success' => true]);
    }

    // ✅ Delete tache and reset calcul tache = 0
    public function delete($id)
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        $tache = $this->Tache->findById($id);
        if (empty($tache)) {
            echo json_encode(['success' => false, 'message' => 'Tâche introuvable']);
            return;
        }

        $user_id    = $tache['Tache']['user_id'];
        $date_tache = $tache['Tache']['date_tache'];

        // ✅ Delete tache
        $this->Tache->delete($id);

        // ✅ Check if other taches exist for same user+date
        $remaining = $this->Tache->find('count', [
            'conditions' => [
                'Tache.user_id'    => $user_id,
                'Tache.date_tache' => $date_tache
            ]
        ]);

        // ✅ Only reset tache=0 if no other taches remain for that day
        if ($remaining === 0) {
            $this->Calcul->updateAll(
                ['Calcul.tache' => 0],
                [
                    'Calcul.user_id' => $user_id,
                    'Calcul.date'    => $date_tache
                ]
            );
        }

        echo json_encode(['success' => true]);
    }

    // ✅ Add tache from Excel file
    public function addFromExcel()
    {
        $this->autoRender = false;
        $this->response->type('application/json');

        if (!$this->request->is('post')) {
            echo json_encode(['success' => false, 'message' => 'Méthode invalide']);
            return;
        }

        $name       = $this->request->data('name');
        $date_tache = $this->request->data('date_tache');
        $file       = isset($_FILES['excel_file']) ? $_FILES['excel_file'] : null;

        if (empty($name) || empty($date_tache) || empty($file)) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            return;
        }

        require_once 'SimpleXLSX.php';

        $tmp = $file['tmp_name'];
        $inserted = 0;

        if ($xlsx = SimpleXLSX::parse($tmp)) {
            $jj = 0;
            foreach ($xlsx->rows() as $row) {
                $jj++;
                if ($jj == 1) continue; // skip header

                $matricule = trim($row[0]);
                if (empty($matricule)) continue;

                // ✅ Find user by matricule (mat or mat_client)
                $user = $this->User->find('first', [
                    'conditions' => [
                        'User.mat_client' => $matricule,
                        'User.archive' => 1
                    ]
                ]);

                if (empty($user)) continue;

                $user_id = $user['User']['id'];

                $this->Tache->create();
                $this->Tache->save([
                    'name'       => $name,
                    'date_tache' => $date_tache,
                    'user_id'    => (int)$user_id
                ]);

                $this->Calcul->updateAll(
                    ['Calcul.tache' => 1],
                    [
                        'Calcul.user_id' => (int)$user_id,
                        'Calcul.date'    => $date_tache
                    ]
                );

                $inserted++;
            }
        }

        echo json_encode(['success' => true, 'inserted' => $inserted]);
    }
}
