<?php
class MagnacartaRegistration extends AppModel {

  public $actsAs = array('Containable');

    public $belongsTo = array(

    'PlantillaOffice' => array(

    'foreignKey' => 'officeId'
 
    ),

    'PlantillaItem' => array(
      
    'foreignKey' => 'PlantillaItemId'
 
    ),

    'PlantillaPosition' => array(
      
    'foreignKey' => 'PlantillaPositionId'
 
    ),

    'PlantillaSalarySchedule' => array(
      
    'foreignKey' => 'PlantillaSalaryScheduleId'
 
    )

  );

  public $hasMany = array(

    'MagnacartaRegistrationImage' => array(

      'foreignKey' => 'magnacarta_id'

    ),

  );

  public function getAllMagnacartaRegistration($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        MagnacartaRegistration.*, PlantillaOffice.*, PlantillaItem.*, PlantillaPosition.*, PlantillaSalarySchedule.*

      FROM

      magnacarta_registrations as MagnacartaRegistration

      LEFT JOIN

      plantilla_offices as PlantillaOffice ON MagnacartaRegistration.officeId = PlantillaOffice.id

      LEFT JOIN

      plantilla_items as PlantillaItem ON MagnacartaRegistration.PlantillaItemId = PlantillaItem.id

      LEFT JOIN

      plantilla_positions as PlantillaPosition ON MagnacartaRegistration.PlantillaPositionId = PlantillaPosition.id

      LEFT JOIN

      plantilla_salary_schedules as PlantillaSalarySchedule ON MagnacartaRegistration.PlantillaSalaryScheduleId = PlantillaSalarySchedule.id

      WHERE

        MagnacartaRegistration.visible = true $condition AND

       (MagnacartaRegistration.code LIKE '%$search%')
     
      ORDER BY

        MagnacartaRegistration.id DESC
    ";

  }

  public function countAllMagnacartaRegistration($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

      magnacarta_registrations as MagnacartaRegistration

      LEFT JOIN

      plantilla_offices as PlantillaOffice ON MagnacartaRegistration.officeId = PlantillaOffice.id

      LEFT JOIN

      plantilla_items as PlantillaItem ON MagnacartaRegistration.PlantillaItemId = PlantillaItem.id

      LEFT JOIN

      plantilla_positions as PlantillaPosition ON MagnacartaRegistration.PlantillaPositionId = PlantillaPosition.id

      LEFT JOIN

      plantilla_salary_schedules as PlantillaSalarySchedule ON MagnacartaRegistration.PlantillaSalaryScheduleId = PlantillaSalarySchedule.id

       
      WHERE

         MagnacartaRegistration.visible = true $condition AND

        (MagnacartaRegistration.code LIKE '%$search%')
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllMagnacartaRegistration($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllMagnacartaRegistration($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
  
}