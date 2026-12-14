<?php

class PublicationVacantPosition extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PlantillaPosition' => array(

      'foreignKey' => 'PlantillaPositionId'

    ),

    'PlantillaSalarySchedule' => array(

      'foreignKey'    => 'PlantillaSalaryScheduleId'

    ),

    'PlantillaItem' => array(

      'foreignKey'    => 'PlantillaItemId'

    ),

    'PlantillaOffice' => array(

    'foreignKey' => 'officeId'
 
    )

  );

  public $hasMany = array(

    'PublicationVacantPositionImage' => array(

      'foreignKey' => 'position_id'

    ),

  );

  public function getAllPublicationVacantPosition($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $online = @$conditions['online'];

    return"

      SELECT

        PublicationVacantPosition.*, 

        PlantillaPosition.*, 

        PlantillaSalarySchedule.*, 

        PlantillaItem.*,

        PlantillaOffice.*

      FROM

        publication_vacant_positions as PublicationVacantPosition LEFT JOIN

        plantilla_positions as PlantillaPosition ON PublicationVacantPosition.PlantillaPositionId = PlantillaPosition.id LEFT JOIN

        plantilla_salary_schedules as PlantillaSalarySchedule ON PublicationVacantPosition.PlantillaSalaryScheduleId = PlantillaSalarySchedule.id LEFT JOIN

        plantilla_items as PlantillaItem ON PublicationVacantPosition.PlantillaItemId = PlantillaItem.id   LEFT JOIN

        plantilla_offices as PlantillaOffice ON PublicationVacantPosition.officeId = PlantillaOffice.id

      WHERE

        PublicationVacantPosition.visible = true $condition $online AND

        (

          PublicationVacantPosition.salary LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaSalarySchedule.step LIKE '%$search%' OR

          PublicationVacantPosition.department LIKE '%$search%' OR

          PublicationVacantPosition.offices LIKE '%$search%' OR

          PublicationVacantPosition.created LIKE '%$search%'

        )

      ORDER BY

        PublicationVacantPosition.id DESC

    ";

  }

  public function countAllPublicationVacantPosition($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $online = @$conditions['online'];

    return "SELECT

        count(*) as total

      FROM

        publication_vacant_positions as PublicationVacantPosition LEFT JOIN

        plantilla_positions as PlantillaPosition ON PublicationVacantPosition.PlantillaPositionId = PlantillaPosition.id LEFT JOIN

        plantilla_salary_schedules as PlantillaSalarySchedule ON PublicationVacantPosition.PlantillaSalaryScheduleId = PlantillaSalarySchedule.id LEFT JOIN

        plantilla_items as PlantillaItem ON PublicationVacantPosition.PlantillaItemId = PlantillaItem.id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PublicationVacantPosition.officeId = PlantillaOffice.id

      WHERE

        PublicationVacantPosition.visible = true $condition $online AND

        (

          PublicationVacantPosition.salary LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaSalarySchedule.step LIKE '%$search%' OR

          PublicationVacantPosition.department LIKE '%$search%' OR

          PublicationVacantPosition.offices LIKE '%$search%' OR

          PublicationVacantPosition.created LIKE '%$search%'

        )

    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPublicationVacantPosition($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPublicationVacantPosition($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}