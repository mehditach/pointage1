<?php
App::uses('AppModel', 'Model');
class Chantier extends AppModel {
    public $displayField = 'nom';

    public $belongsTo = array(
        'Societe' => array(
            'className'  => 'Societe',
            'foreignKey' => 'societe_id'
        )
    );

    public $hasAndBelongsToMany = array(
        'Section' => array(
            'className'             => 'Section',
            'joinTable'             => 'chantiers_sections',
            'foreignKey'            => 'chantier_id',
            'associationForeignKey' => 'section_id'
        )
    );
}