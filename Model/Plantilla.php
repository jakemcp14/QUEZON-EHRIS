<?php
class Plantilla extends AppModel {

  public $actsAs = array('Containable');

    public $belongsTo = array(

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'
 
    ),

    'PlantillaDivision' => array(

      'foreignKey' => 'divisionId'
 
    ),

    'PlantillaItem' => array(
      
      'foreignKey' => 'PlantillaItemId'
 
    ),

    'PlantillaPosition' => array(
      
      'foreignKey' => 'PlantillaPositionId'
 
    ),

    'PlantillaSection' => array(
      
      'foreignKey' => 'sectionId'
 
    ),

    'PlantillaSalarySchedule' => array(
      
      'foreignKey' => 'PlantillaSalaryScheduleId'
 
    )

  );

  public function getAllPlantillas($conditions=array()) {

    $condition = @$conditions['date'];

    $office = @$conditions['office_id'];         

    $search = addslashes(@$conditions['search']);

    return "SELECT

        Plantilla.*

      FROM

        plantillas as Plantilla LEFT JOIN 

        employees as Employee on Employee.id = Plantilla.employee_id LEFT JOIN 

        plantilla_offices as PlantillaOffice on PlantillaOffice.id = Employee.officeId

      WHERE

        Plantilla.visible = true $condition $office AND

       (Plantilla.reference LIKE '%$search%')
     
      ORDER BY

        Plantilla.item_new_number ASC
    ";

  }

  public function countAllPlantillas($conditions=array()) {

    $condition = @$conditions['date'];

    $office = @$conditions['office_id'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        plantillas as Plantilla LEFT JOIN 

        employees as Employee on Employee.id = Plantilla.employee_id LEFT JOIN 

        plantilla_offices as PlantillaOffice on PlantillaOffice.id = Employee.officeId
  
      WHERE

        Plantilla.visible = true $condition $office AND

       (Plantilla.reference LIKE '%$search%') 
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPlantillas($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPlantillas($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}