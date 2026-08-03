<?php
App::uses('AppModel', 'Model');

class VehiculeLog extends AppModel {

    // Commentaire FR : Nom du modèle
    public $name = 'VehiculeLog';

    // Commentaire FR : Table réelle
    public $useTable = 'vehicule_logs';

    // Commentaire FR : Relation optionnelle
    public $belongsTo = array(
        'Vehicule' => array(
            'className' => 'Vehicule',
            'foreignKey' => 'vehicule_id'
        )
    );

    // Commentaire FR : Pas de validation (endpoint rapide)
    public $validate = array();
}
