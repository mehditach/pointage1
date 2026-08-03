<?php
App::uses('AppController', 'Controller');
class AutorisationsController extends AppController
{

    public function index()
    {
        $this->loadModel('User');

        $today = date('Y-m-d');

        $autorisations = $this->Autorisation->find('all', [
            'conditions' => [
                'DATE(Autorisation.date)' => $today
            ]
        ]);

        $title = "Liste des personnes autorisées d’aujourd’hui";
        $this->set(compact('autorisations', 'title'));

    }


    public function index2()
    {
        $today = date('Y-m-d');

        $autorisations = $this->Autorisation->find('all');

        $title = "Liste des personnes autorisées";
        $this->set(compact('autorisations', 'title'));
    }

    public function add()
    {

        if ($this->request->is('post')) {

            $this->Autorisation->create();

            if ($this->Autorisation->save($this->request->data)) {
                $this->Flash->success(__('Autorisation ajouté avec succès'));
            } else {
                $this->Flash->error(__('Erreur lors de l’ajout du Autorisation'));
            }
            return $this->redirect(array('action' => 'index'));
        }

        return $this->redirect(array('action' => 'index'));
    }



}
