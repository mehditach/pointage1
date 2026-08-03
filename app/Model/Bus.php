<?php
App::uses('AppModel', 'Model');
class Bus extends AppModel
{
    public $displayField = 'nom';

    public $hasMany = [
        'User' => [
            'className' => 'User',
            'foreignKey' => 'bus_id'
        ]
    ];

    public function placesRestantes($busId)
    {
        $bus = $this->findById($busId);
        if (empty($bus)) {
            return 0;
        }
        $nbUsers = $this->User->find('count', [
            'conditions' => ['User.bus_id' => $busId]
        ]);
        return $bus['Bus']['nb_max'] - $nbUsers;
    }
}
