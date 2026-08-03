<?php
App::uses('AppModel', 'Model');
class Section extends AppModel {
    public $displayField = 'name';

    public $hasAndBelongsToMany = array(
        'Chantier' => array(
            'className'             => 'Chantier',
            'joinTable'             => 'chantiers_sections',
            'foreignKey'            => 'section_id',
            'associationForeignKey' => 'chantier_id'
        )
    );

    public $hasMany = array(
        'Departement' => array(
            'className'  => 'Departement',
            'foreignKey' => 'section_id',
            'dependent'  => false
        )
    );
}