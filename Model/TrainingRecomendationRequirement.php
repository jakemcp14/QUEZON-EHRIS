<?php

class TrainingRecomendationRequirement extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'TrainingRecomendationImage' => array(

      'foreignKey' => 'requirement_id'

    ),

  );

}

?>