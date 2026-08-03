<?php
App::uses('AppController', 'Controller');

class BusesController extends AppController
{

    public function index()
    {
        $this->Bus->recursive = -1;
        $buses = $this->Bus->find('all');

        foreach ($buses as &$bus) {
            $bus['Bus']['nb_users'] = $this->Bus->User->find('count', [
                'conditions' => ['User.bus_id' => $bus['Bus']['id']]
            ]);
        }

        $this->set(compact('buses'));
    }

    public function add()
    {
        if ($this->request->is('post')) {
            $this->Bus->create();
            if ($this->Bus->save($this->request->data)) {
                $this->Session->setFlash(__('Le bus a été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("Le bus n'a pas pu être sauvé. S'il vous plaît essayer à nouveau."));
            }
        }
    }

    public function edit($id = null)
    {
        if (!$this->Bus->exists($id)) {
            throw new NotFoundException(__('Invalid bus'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->Bus->save($this->request->data)) {
                $this->Session->setFlash(__('Le bus a été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("Le bus n'a pas pu être sauvé. S'il vous plaît essayer à nouveau."));
            }
        } else {
            $options = array('conditions' => array('Bus.id' => $id));
            $this->request->data = $this->Bus->find('first', $options);
        }
    }

    public function delete($id = null)
    {
        $this->Bus->id = $id;
        if (!$this->Bus->exists()) {
            throw new NotFoundException(__('Invalid bus'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Bus->delete()) {
            $this->Session->setFlash(__('Le bus a été supprimé'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('Le bus n\'a pas pu être supprimé'));
        return $this->redirect(array('action' => 'index'));
    }
}
