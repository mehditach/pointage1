<?php
App::uses('AppModel', 'Model');
/**
 * Planingdeprt Model
 *
 * @property Departement $Departement
 * @property Planing $Planing
 */
class Planingdeprt extends AppModel {


	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'Departement' => array(
			'className' => 'Departement',
			'foreignKey' => 'departement_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Refplanning' => array(
			'className' => 'Refplanning',
			'foreignKey' => 'refplanning_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
}
