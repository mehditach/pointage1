<?php
App::uses('AppModel', 'Model');
/**
 * Tablehoraire Model
 *
 */
class Calcul extends AppModel {



	public $belongsTo = array(
		'User' => array(
			'className' => 'User',
			'foreignKey' => 'user_id',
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
