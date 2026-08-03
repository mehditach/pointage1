<?php
App::uses('AppModel', 'Model');
/**
 * Pointage Model
 *
 * @property User $User
 */
class Pointage extends AppModel {


	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'User' => array(
			'className' => 'User',
			'foreignKey' => 'user_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
        
        
        public $validate = array(
        'email' => array(
            'rule' => array('isUnique', array('user_id','date'), false),
            'message' => 'This username & date combination has already been used.'
        )
    );
}
