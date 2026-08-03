<?php

App::uses('AppController', 'Controller');

/**
 * Departements Controller
 *
 * @property Departement $Departement
 * @property PaginatorComponent $Paginator
 */
class DepartementsController extends AppController
{


    /**
     * index method
     *
     * @return void
     */
    public function index()
    {
        $this->Departement->recursive = 1;
        $this->set('departements', $this->Departement->find("all"));
        $this->loadModel("Refplanning");
        $this->loadModel("Section");
        $refplannings = $this->Refplanning->find("list");
        $sections = $this->Section->find('list', ['fields' => ['id', 'name']]);
        $this->set(compact('refplannings', 'sections'));
    }

    /**
     * view method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function view($id = null, $date_debut = null, $date_fin = null)
    {
        if (!$this->Departement->exists($id)) {
            throw new NotFoundException(__('Invalid departement'));
        }
        if (!isset($_GET["date"])) {
            $date_fin = date("Y-m-d");
            $date_debut = date('Y-m-01');
        } else {
            $date = explode("/", $_GET["date"]);
            if (count($date) > 1) {
                $date_debut = $date[0];
                $date_fin = $date[1];
            } else {
                $date_debut = $date[0];
                $date_fin = $date_debut;
            }
        }
        $departement = $this->Departement->find('first', array('conditions' => array('Departement.id' => $id)));
        $ids = 0;
        foreach ($departement["User"] as $user)
            $ids = $ids . "," . $user["id"];
        $users = $this->requestAction("/users/system_get_pointage/$ids/$date_debut/$date_fin");
        $data = array();
        $data["retard_in"] = 0;
        $data["retard_out"] = 0;
        $data["total"] = 1;
        //debug($users);exit();
        foreach ($users as $user) {
            if (isset($user["Etat"])) {
                foreach ($user["Etat"] as $date => $etats) {
                    foreach ($etats as $etat) {
                        $data["total"] = $data["total"] + 1;
                        if (!isset($data["etat"][$etat["etat"]]))
                            $data["etat"][$etat["etat"]] = 0;
                        $data["etat"][$etat["etat"]] = $data["etat"][$etat["etat"]] + 1;
                        if ($etat["late_in"] < 0)
                            $data["retard_in"] = $data["retard_in"] + $etat["late_in"];
                        if ($etat["late_out"] > 0)
                            $data["retard_out"] = $data["retard_out"] + $etat["late_out"];
                    }
                }
            }
        }

        $this->set(compact('departement', "users", "data", "date_debut", "date_fin"));
    }

    /**
     * add method
     *
     * @return void
     */
    public function add()
    {
        if ($this->request->is('post')) {
            $this->Departement->create();
            if ($this->Departement->save($this->request->data)) {
                $this->Session->setFlash(__('La departement à été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__("La departement n'a pas pu être sauvée."));
            }
        }
        $this->loadModel("Section");
        $sections = $this->Section->find('list', ['fields' => ['id', 'name']]);
        $this->set(compact('sections'));
    }

    /**
     * edit method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function edit($id = null)
    {
        if (!$this->Departement->exists($id)) {
            throw new NotFoundException(__('Invalid departement'));
        }

        if ($this->request->is('post') || $this->request->is('put')) {
            $this->loadModel("Planingdeprt");
            $planingdeprts = $this->Planingdeprt->findAllByDepartementId($this->request->data["Departement"]["id"]);
            foreach ($planingdeprts as $v) {
                $this->Planingdeprt->id = $v["Planingdeprt"]["id"];
                $this->Planingdeprt->delete();
            }

            foreach ($this->request->data["Departement"]["planing"] as $k => $v) {
                $d = array();
                $d["Planingdeprt"]["departement_id"] = $this->request->data["Departement"]["id"];
                $d["Planingdeprt"]["refplanning_id"] = $v;
                $this->Planingdeprt->create();
                $this->Planingdeprt->save($d);
            }

            if ($this->Departement->save($this->request->data)) {
                $this->Session->setFlash(__('La departement à été enregistré'));
                return $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The departement could not be saved. Please, try again.'));
            }
        } else {
            $options = array('conditions' => array('Departement.id' => $id));
            $this->request->data = $this->Departement->find('first', $options);

            // Load existing planning relationships
            $this->loadModel("Planingdeprt");
            $existingPlannings = $this->Planingdeprt->findAllByDepartementId($id);
            $selectedPlannings = array();
            foreach ($existingPlannings as $planning) {
                $selectedPlannings[] = $planning['Planingdeprt']['refplanning_id'];
            }

            // Set the selected plannings in form data
            $this->request->data['Departement']['planing'] = $selectedPlannings;
        }

        $this->loadModel("Refplanning");
        $this->loadModel("Section");
        $refplannings = $this->Refplanning->find("list");
        $sections = $this->Section->find('list', ['fields' => ['id', 'name']]);
        $this->set(compact('refplannings', 'sections'));
    }

    /**
     * delete method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function delete($id = null)
    {
        $this->Departement->id = $id;
        if (!$this->Departement->exists()) {
            throw new NotFoundException(__('Invalid departement'));
        }
        $this->request->onlyAllow('post', 'delete');
        if ($this->Departement->delete()) {
            $this->Session->setFlash(__('La Departement à été supprimer'));
            return $this->redirect(array('action' => 'index'));
        }
        $this->Session->setFlash(__('Departement was not deleted'));
        return $this->redirect(array('action' => 'index'));
    }
}
