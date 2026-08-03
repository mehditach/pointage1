<?php
App::uses('AppModel', 'Model');
/**
 * Heursup Model
 *
 * @property Planing $Planing
 */
class Heursup extends AppModel {

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';


	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'Refplanning' => array(
			'className' => 'Refplanning',
			'foreignKey' => 'refplanning_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
}
