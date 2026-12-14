<?php 

class TrainingRecomendationSubEployee extends AppModel {

  

  public $recursive = -1;

  public $actsAs = array('Containable');

  

  public $belongsTo = array(

    'TrainingRecomendationSubEployee' => array(

      'foreignKey' => 'trainingRecomendationId'

    ),

    'TrainingRecomendation' => array(

      'foreignKey' => 'trainingRecomendationId'

    ),

  );

}

