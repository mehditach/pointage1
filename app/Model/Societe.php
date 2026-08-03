<?php
App::uses('AppModel', 'Model');
class Societe extends AppModel {
    public $displayField = 'nom';
    public $hasMany = array(
        'Chantier' => array(
            'className' => 'Chantier',
            'foreignKey' => 'societe_id',
            'dependent' => false
        )
    );
}