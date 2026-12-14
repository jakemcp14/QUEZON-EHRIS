<?php

class TrainingRecomendation extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'TrainingTitle' => array(

      'foreignKey' => 'TrainingTitleId'

    ),

    'TrainingFacility' => array(

      'foreignKey'    => 'TrainingFacilityId'

    ),

    'Resource' => array(

      'foreignKey'    => 'ResourceId'

    ),

    'TrainingProvider' => array(

      'foreignKey'    => 'TrainingProviderId'

    )

  );

  public $hasMany = array(

    'TrainingRecomendationSubEmployee'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

    'TrainingRecomendationSubProvider'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

    'TrainingRecomendationSubAdministrator'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

    'TrainingRecomendationSubSecretariat'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

    'TrainingRecomendationSubBudget'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

    'TrainingRecomendationSubActivity'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

    'TrainingNominationSub'  => array(

      'foreignKey'  => 'recommendation_id'

    ),

    'TrainingRecomendationRequirement'  => array(

      'foreignKey'  => 'TrainingRecomendationId'

    ),

  );

  public function getAllTrainingRecomendation($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingRecomendation.*, 

        TrainingTitle.*, 

        Resource.*

      FROM

        training_recomendations as TrainingRecomendation LEFT JOIN

        training_titles as TrainingTitle ON TrainingRecomendation.TrainingTitleId = TrainingTitle.id LEFT JOIN

        resources as Resource ON TrainingRecomendation.ResourceId = Resource.id

      WHERE

        TrainingRecomendation.visible = true $condition AND

        TrainingTitle.visible = true AND

        Resource.visible = true AND
        

        (

          TrainingRecomendation.reference LIKE '%$search%' OR

          TrainingTitle.training_title LIKE '%$search%' OR 

          Resource.resource_person_name LIKE '%$search%' OR 

          TrainingRecomendation.venue LIKE '%$search%' OR 

          TrainingTitle.training_type LIKE '%$search%'OR 

          TrainingTitle.training_sub_type LIKE '%$search%' OR 

          TrainingTitle.training_sub_type_other LIKE '%$search%'

        )

      GROUP BY

        TrainingRecomendation.id

      ORDER BY

        TrainingRecomendation.reference DESC

    ";

  }

  public function countAllTrainingRecomendation($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        TrainingRecomendation.id

      FROM

        training_recomendations as TrainingRecomendation LEFT JOIN

        training_titles as TrainingTitle ON TrainingRecomendation.TrainingTitleId = TrainingTitle.id LEFT JOIN

        resources as Resource ON TrainingRecomendation.ResourceId = Resource.id

      WHERE

        TrainingRecomendation.visible = true $condition AND

        TrainingTitle.visible = true AND

        Resource.visible = true AND
        
        (

          TrainingRecomendation.reference LIKE '%$search%' OR

          TrainingTitle.training_title LIKE '%$search%' OR 

          Resource.resource_person_name LIKE '%$search%' OR 

          TrainingRecomendation.venue LIKE '%$search%' OR 

          TrainingTitle.training_type LIKE '%$search%'OR 

          TrainingTitle.training_sub_type LIKE '%$search%' OR 

          TrainingTitle.training_sub_type_other LIKE '%$search%'

        )

      GROUP BY

        TrainingRecomendation.id

    ) as TrainingRecomendation ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTrainingRecomendation($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTrainingRecomendation($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}