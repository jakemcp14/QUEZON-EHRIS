<?php

class TrainingAttendance extends AppModel {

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

  );

  public $hasMany = array(

    'TrainingAttendanceSub'  => array(

      'foreignKey'  => 'training_attendance_id'

    ),

  );

  public function getAllAttendance($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingAttendance.*,

        PlantillaOffice.name

      FROM

        training_attendances as TrainingAttendance LEFT JOIN

        plantilla_offices as PlantillaOffice ON TrainingAttendance.officeId = PlantillaOffice.id

      WHERE

        PlantillaOffice.visible = true AND

        TrainingAttendance.visible = true $condition AND

        (

          TrainingAttendance.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR 

          TrainingAttendance.venue LIKE '%$search%' OR 

          TrainingAttendance.resource_person LIKE '%$search%' OR 

          TrainingAttendance.training_title LIKE '%$search%' OR 

          TrainingAttendance.training_title LIKE '%$search%'  OR

          TrainingAttendance.training_facility LIKE '%$search%' 

        ) 

      GROUP BY

        TrainingAttendance.id

      ORDER BY

        TrainingAttendance.reference DESC

    ";

  }

  public function countAllAttendance($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        TrainingAttendance.id

      FROM

        training_attendances as TrainingAttendance LEFT JOIN

        plantilla_offices as PlantillaOffice ON TrainingAttendance.officeId = PlantillaOffice.id

      WHERE

        PlantillaOffice.visible = true AND

        TrainingAttendance.visible = true $condition AND

        (

          TrainingAttendance.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR 

          TrainingAttendance.venue LIKE '%$search%' OR 

          TrainingAttendance.resource_person LIKE '%$search%' OR 

          TrainingAttendance.training_title LIKE '%$search%' OR 

          TrainingAttendance.training_title LIKE '%$search%'  OR

          TrainingAttendance.training_facility LIKE '%$search%' 

        ) 

      GROUP BY

        TrainingAttendance.id

    ) as TrainingAttendance ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAttendance($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAttendance($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}