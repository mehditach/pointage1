<?php
App::uses('AppController', 'Controller');

class ChantiersController extends AppController
{

    public function index()
    {
        $this->Chantier->recursive = 1;
        $chantiers = $this->Chantier->find('all');
        $societes = $this->Chantier->Societe->find('list');
        $this->set(compact('chantiers', 'societes'));
    }

    public function add()
    {
        if ($this->request->is('post')) {
            $this->Chantier->create();
            if ($this->Chantier->save($this->request->data)) {
                $this->Session->setFlash(__('Le chantier a été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("Le chantier n'a pas pu être sauvé. S'il vous plaît essayer à nouveau."));
            }
        }
        $societes = $this->Chantier->Societe->find('list');
        $this->set(compact('societes'));
    }

    public function edit($id = null)
    {
        if (!$this->Chantier->exists($id)) {
            throw new NotFoundException(__('Invalid chantier'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->Chantier->save($this->request->data)) {
                $this->Session->setFlash(__('Le chantier a été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("Le chantier n'a pas pu être sauvé. S'il vous plaît essayer à nouveau."));
            }
        } else {
            $options = array('conditions' => array('Chantier.id' => $id));
            $this->request->data = $this->Chantier->find('first', $options);
        }
        $societes = $this->Chantier->Societe->find('list');
        $this->set(compact('societes'));
    }

    public function delete($id = null)
    {
        $this->Chantier->id = $id;
        if (!$this->Chantier->exists()) {
            throw new NotFoundException(__('Invalid chantier'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Chantier->delete()) {
            $this->Session->setFlash(__('Le chantier a été supprimé'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('Le chantier n\'a pas pu être supprimé'));
        return $this->redirect(array('action' => 'index'));
    }

    public function getBysSociete($societe_id = null)
    {
        $this->autoRender = false;
        $chantiers = $this->Chantier->find('list', [
            'conditions' => ['Chantier.societe_id' => $societe_id]
        ]);
        echo json_encode($chantiers);
    }
}
