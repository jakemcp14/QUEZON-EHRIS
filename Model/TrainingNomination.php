<?php

class TrainingNomination extends AppModel {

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

    ),

    'TrainingRecomendation' => array(

      'foreignKey'    => 'training_recommendation_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'Employee' => array(

      'foreignKey' => 'nominated_by_id'

    ),

  );

  public $hasMany = array(

    'TrainingNominationSub'  => array(

      'foreignKey'  => 'training_attendance_id'

    ),

    'TrainingNominationRequirement'  => array(

      'foreignKey'  => 'training_attendance_id'

    ),

  );

  public function getAllNomination($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingNomination.*,

        PlantillaOffice.name,

        Resource.resource_person_name,

        TrainingTitle.training_title,

        TrainingRecommendation.date_from,

        TrainingRecommendation.date_to,

        TrainingRecommendation.venue

      FROM

        training_nominations as TrainingNomination LEFT JOIN

        plantilla_offices as PlantillaOffice ON TrainingNomination.officeId = PlantillaOffice.id LEFT JOIN

        training_recomendations as TrainingRecommendation ON TrainingRecommendation.id = TrainingNomination.training_recommendation_id LEFT JOIN

        training_titles as TrainingTitle ON TrainingRecommendation.TrainingTitleId = TrainingTitle.id LEFT JOIN

        resources as Resource ON Resource.id = TrainingRecommendation.ResourceId

      WHERE

        PlantillaOffice.visible = true AND

        TrainingTitle.visible = true AND

        Resource.visible = true AND

        TrainingRecommendation.visible = true AND

        TrainingNomination.visible = true $condition AND

        (

          TrainingNomination.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR 

          TrainingRecommendation.venue LIKE '%$search%' OR 

          Resource.resource_person_name LIKE '%$search%' OR 

          TrainingTitle.training_title LIKE '%$search%' OR 

          TrainingNomination.training_title LIKE '%$search%'  OR

          TrainingNomination.training_facility LIKE '%$search%' 

        ) 

      GROUP BY

        TrainingNomination.id

      ORDER BY

        TrainingNomination.reference DESC

    ";

  }

  public function countAllNomination($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        TrainingNomination.id

      FROM

        training_nominations as TrainingNomination LEFT JOIN

        plantilla_offices as PlantillaOffice ON TrainingNomination.officeId = PlantillaOffice.id LEFT JOIN

        training_recomendations as TrainingRecommendation ON TrainingRecommendation.id = TrainingNomination.training_recommendation_id LEFT JOIN

        training_titles as TrainingTitle ON TrainingRecommendation.TrainingTitleId = TrainingTitle.id LEFT JOIN

        resources as Resource ON Resource.id = TrainingRecommendation.ResourceId

      WHERE

        PlantillaOffice.visible = true AND

        TrainingTitle.visible = true AND

        Resource.visible = true AND

        TrainingRecommendation.visible = true AND

        TrainingNomination.visible = true $condition AND
        
        (

          TrainingNomination.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR 

          TrainingRecommendation.venue LIKE '%$search%' OR 

          Resource.resource_person_name LIKE '%$search%' OR 

          TrainingTitle.training_title LIKE '%$search%' OR 

          TrainingNomination.training_title LIKE '%$search%'  OR

          TrainingNomination.training_facility LIKE '%$search%'  

        ) 

      GROUP BY

        TrainingNomination.id

    ) as TrainingNomination ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllNomination($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllNomination($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}