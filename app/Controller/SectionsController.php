<?php
App::uses('AppController', 'Controller');

class SectionsController extends AppController
{
    public function index()
    {
        $this->Section->recursive = 1;
        $sections = $this->Section->find('all');
        $chantiers = $this->Section->Chantier->find('list', [
            'fields' => ['id', 'nom']
        ]);
        $this->set(compact('sections', 'chantiers'));
    }

    public function add()
    {
        if ($this->request->is('post')) {
            $this->Section->create();
            if ($this->Section->save($this->request->data)) {
                $this->Session->setFlash(__('La section a été enregistrée'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("La section n'a pas pu être sauvée."));
            }
        }
        $chantiers = $this->Section->Chantier->find('list', [
            'fields' => ['id', 'nom']
        ]);
        $this->set(compact('chantiers'));
    }

    public function edit($id = null)
    {
        if (!$this->Section->exists($id)) {
            throw new NotFoundException(__('Invalid section'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->Section->save($this->request->data)) {
                $this->Session->setFlash(__('La section a été enregistrée'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("La section n'a pas pu être sauvée."));
            }
        } else {
            $this->request->data = $this->Section->find('first', [
                'conditions' => ['Section.id' => $id],
                'recursive'  => 1
            ]);
        }
        $chantiers = $this->Section->Chantier->find('list', [
            'fields' => ['id', 'nom']
        ]);
        $this->set(compact('chantiers'));
    }

    public function delete($id = null)
    {
        $this->Section->id = $id;
        if (!$this->Section->exists()) {
            throw new NotFoundException(__('Invalid section'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Section->delete()) {
            $this->Session->setFlash(__('La section a été supprimée'));
        } else {
            $this->Session->setFlash(__('La section n\'a pas pu être supprimée'));
        }
        return $this->redirect(array('action' => 'index'));
    }
}