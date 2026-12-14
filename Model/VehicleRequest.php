<?php

class VehicleRequest extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );
  
  public function getAllData($conditions=array()) {

  $condition   = isset($conditions['date']) ? $conditions['date'] : '';
$status      = isset($conditions['status']) ? $conditions['status'] : '';
$search      = isset($conditions['search']) ? addslashes($conditions['search']) : '';
$employeeId  = isset($conditions['employeeId']) ? $conditions['employeeId'] : '';
$position_id = isset($conditions['position_id']) ? $conditions['position_id'] : '';
$office_id   = isset($conditions['office_id']) ? $conditions['office_id'] : '';
$roles       = isset($conditions['roles']) ? $conditions['roles'] : '';



    return "SELECT

        VehicleRequest.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        vehicle_requests as VehicleRequest LEFT JOIN

        employees as Employee ON Employee.id = VehicleRequest.employee_id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        VehicleRequest.visible = true $condition $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          VehicleRequest.control_no LIKE '%$search%' OR

          VehicleRequest.employee_name LIKE '%$search%' OR 

          VehicleRequest.emp_num LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          VehicleRequest.purpose LIKE '%$search%' OR

          VehicleRequest.destination LIKE '%$search%'

        )

      GROUP BY

        VehicleRequest.id

      ORDER BY

        VehicleRequest.control_no DESC

    ";

  }

  public function countAllData($conditions=array()) {

  $condition   = isset($conditions['date']) ? $conditions['date'] : '';
$status      = isset($conditions['status']) ? $conditions['status'] : '';
$search      = isset($conditions['search']) ? addslashes($conditions['search']) : '';
$employeeId  = isset($conditions['employeeId']) ? $conditions['employeeId'] : '';
$position_id = isset($conditions['position_id']) ? $conditions['position_id'] : '';
$office_id   = isset($conditions['office_id']) ? $conditions['office_id'] : '';
$roles       = isset($conditions['roles']) ? $conditions['roles'] : '';


    return "SELECT count(*) as total FROM(

      SELECT

        VehicleRequest.id

      FROM

        vehicle_requests as VehicleRequest LEFT JOIN

        employees as Employee ON Employee.id = VehicleRequest.employee_id LEFT JOIN

        ( 

          SELECT

            PlantillaPosition.*

          FROM

            plantilla_positions as PlantillaPosition

          WHERE

            PlantillaPosition.visible = true
 
        ) as PlantillaPosition ON PlantillaPosition.id = Employee.PlantillaPositionId LEFT JOIN

        ( 

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE

            PlantillaOffice.visible = true
 
        ) as PlantillaOffice ON PlantillaOffice.id = Employee.officeId

      WHERE

        VehicleRequest.visible = true $condition $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          VehicleRequest.control_no LIKE '%$search%' OR

          VehicleRequest.employee_name LIKE '%$search%' OR 

          VehicleRequest.emp_num LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          VehicleRequest.purpose LIKE '%$search%' OR

          VehicleRequest.destination LIKE '%$search%'

        )

      GROUP BY

        VehicleRequest.id

    ) as VehicleRequest ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {


    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllData($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllData($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

