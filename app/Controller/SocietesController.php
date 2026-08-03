<?php
App::uses('AppController', 'Controller');

class SocietesController extends AppController {

    public function index() {
        $this->Societe->recursive = 0;
        $this->set('societes', $this->Societe->find('all'));
    }

    public function add() {
        if ($this->request->is('post')) {
            $this->Societe->create();
            if ($this->Societe->save($this->request->data)) {
                $this->Session->setFlash(__('La société a été enregistrée'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("La société n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
            }
        }
    }

    public function edit($id = null) {
        if (!$this->Societe->exists($id)) {
            throw new NotFoundException(__('Invalid société'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->Societe->save($this->request->data)) {
                $this->Session->setFlash(__('La société a été enregistrée'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("La société n'a pas pu être sauvée. S'il vous plaît essayer à nouveau."));
            }
        } else {
            $options = array('conditions' => array('Societe.id' => $id));
            $this->request->data = $this->Societe->find('first', $options);
        }
    }

    public function delete($id = null) {
        $this->Societe->id = $id;
        if (!$this->Societe->exists()) {
            throw new NotFoundException(__('Invalid société'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Societe->delete()) {
            $this->Session->setFlash(__('La société a été supprimée'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('La société n\'a pas pu être supprimée'));
        return $this->redirect(array('action' => 'index'));
    }
}