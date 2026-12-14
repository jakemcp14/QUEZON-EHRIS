<?php 

class TrainingRecomendationSubProvider extends AppModel {

  

  public $recursive = -1;

  public $actsAs = array('Containable');

  

  public $belongsTo = array(

    'TrainingRecomendationSubProvider' => array(

      'foreignKey' => 'TrainingRecomendationSubProviderId'

    ),

    'TrainingRecomendation' => array(

      'foreignKey' => 'TrainingRecomendationId'

    ),

  );

}

