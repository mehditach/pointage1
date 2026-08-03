<?php
App::uses('AppModel', 'Model');

class Vehicule extends AppModel {

    /**
     * Commentaire FR : Nom du modèle
     */
    public $name = 'Vehicule';

    /**
     * Commentaire FR : Relation (optionnelle) vers Users
     */
    public $belongsTo = array(
        'User' => array(
            'className'  => 'User',
            'foreignKey' => 'user_id'
        )
    );

    /**
     * Commentaire FR : Règles de validation
     */
    public $validate = array(

        'matricule' => array(

            'notEmpty' => array(
                // Commentaire FR : Matricule obligatoire
                'rule' => 'notEmpty',
                'message' => 'Le matricule est obligatoire.'
            ),

            'maxLength' => array(
                // Commentaire FR : Longueur max
                'rule' => array('maxLength', 30),
                'message' => 'Le matricule est trop long (30 caractères maximum).'
            ),

            'format' => array(
                // Commentaire FR : Format autorisé
                'rule' => array('custom', '/^[A-Z0-9\- ]+$/i'),
                'message' => 'Format du matricule invalide (utilisez lettres, chiffres, espace ou "-").'
            ),

            'unique' => array(
                // Commentaire FR : Matricule unique
                'rule' => 'isUnique',
                'message' => 'Ce matricule existe déjà.'
            ),
        ),

        'user_id' => array(
            'numeric' => array(
                // Commentaire FR : user_id doit être numérique si renseigné
                'rule' => 'numeric',
                'message' => 'Utilisateur invalide.',
                'allowEmpty' => true,
                'required' => false
            )
        ),

        'active' => array(
            'boolean' => array(
                // Commentaire FR : active doit être 0/1
                'rule' => array('boolean'),
                'message' => 'Le champ "Actif" doit être un booléen (0 ou 1).'
            )
        )
    );

    /**
     * Commentaire FR : Normalisation avant validation
     */
    public function beforeValidate($options = array()) {

        // Commentaire FR : Normaliser le matricule (trim + uppercase)
        if (!empty($this->data[$this->alias]['matricule'])) {
            $this->data[$this->alias]['matricule'] = strtoupper(trim($this->data[$this->alias]['matricule']));
        }

        return true;
    }
}
