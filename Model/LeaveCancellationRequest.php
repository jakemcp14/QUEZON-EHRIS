<?php

class LeaveCancellationRequest extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public function getAllLeaveCancellationRequest($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $roles = isset($conditions['roles']) ? $conditions['roles']: '' ;

    return "SELECT

        LeaveCancellationRequest.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.*

      FROM

        leave_cancellation_requests as LeaveCancellationRequest LEFT JOIN

        employees as Employee ON Employee.id = LeaveCancellationRequest.employee_id LEFT JOIN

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

        LeaveCancellationRequest.visible = true $date $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          LeaveCancellationRequest.reference LIKE '%$search%'

        )

      ORDER BY

        LeaveCancellationRequest.reference DESC

    ";

  }

  public function countAllLeaveCancellationRequest($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $roles = @$conditions['roles'];

    return "SELECT

        count(*) as total

      FROM

        leave_cancellation_requests as LeaveCancellationRequest LEFT JOIN

        employees as Employee ON Employee.id = LeaveCancellationRequest.employee_id LEFT JOIN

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

        LeaveCancellationRequest.visible = true $date $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          LeaveCancellationRequest.reference LIKE '%$search%'

        )

      ORDER BY

        LeaveCancellationRequest.reference DESC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeaveCancellationRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeaveCancellationRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

