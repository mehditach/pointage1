<?php
App::uses('AppModel', 'Model');
/**
 * User Model
 *
 * @property Departement $Departement
 * @property Planing $Planing
 * @property Pointage $Pointage
 */
class User extends AppModel
{
    public $actsAs = ['Containable'];
    /**
     * Display field
     *
     * @var string
     */
    public $displayField = 'name';

    public function beforeSave($options = array())
    {
        if (isset($this->data[$this->alias]['password'])) {
            $this->data[$this->alias]['password'] = AuthComponent::password($this->data[$this->alias]['password']);
        }
        return true;
    }

	// The Associations below have been created with all possible keys, those that are not needed can be removed

    /**
     * belongsTo associations
     *
     * @var array
     */
    public $belongsTo = [
        'Departement' => [
            'className' => 'Departement',
            'foreignKey' => 'departement_id'
        ],
        'Level' => [
            'className' => 'Level',
            'foreignKey' => 'id_level'
        ],
        'Poste' => [
            'className' => 'Poste',
            'foreignKey' => 'poste_id'
        ],
        'Section' => [
            'className' => 'Section',
            'foreignKey' => 'section_id'
        ],
        'Categorie' => [
            'className' => 'Categorie',
            'foreignKey' => 'categorie_id'
        ],
        'Societe' => [
            'className' => 'Societe',
            'foreignKey' => 'societe_id'
        ],
        'Chantier' => [
            'className' => 'Chantier',
            'foreignKey' => 'chantier_id'
        ],
        'Bus' => [
            'className' => 'Bus',
            'foreignKey' => 'bus_id'
        ]
    ];

    /**
     * hasMany associations
     *
     * @var array
     */
}
