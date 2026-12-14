<?php

class LeaveStation extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public function getAllLeaveStation($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $employeeId = @$conditions['employeeId'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        LeaveStation.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        leave_stations as LeaveStation LEFT JOIN

        employees as Employee ON Employee.id = LeaveStation.employee_id LEFT JOIN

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

        LeaveStation.visible = true $condition $status $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          LeaveStation.ref_no LIKE '%$search%'
        )

      ORDER BY

        LeaveStation.ref_no DESC

    ";

  }

  public function countAllLeaveStation($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $employeeId = @$conditions['employeeId'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        count(*) as total

      FROM

        leave_stations as LeaveStation LEFT JOIN

        employees as Employee ON Employee.id = LeaveStation.employee_id LEFT JOIN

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

        LeaveStation.visible = true $condition $status $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          LeaveStation.ref_no LIKE '%$search%'
        )

      ORDER BY

        LeaveStation.ref_no DESC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeaveStation($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeaveStation($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}