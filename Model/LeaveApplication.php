<?php

class LeaveApplication extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );
  
  public function getAllLeaveApplication($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $roles = isset($conditions['roles']) ? $conditions['roles'] : '';


    return "SELECT

        LeaveApplication.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        leave_applications as LeaveApplication LEFT JOIN

        employees as Employee ON Employee.id = LeaveApplication.employee_id LEFT JOIN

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

        LeaveApplication.visible = true $condition $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          LeaveApplication.reference LIKE '%$search%' OR 

          LeaveApplication.employee_name LIKE '%$search%' OR 

          LeaveApplication.emp_num LIKE '%$search%'
        )

      ORDER BY

        LeaveApplication.reference DESC

    ";

  }

  public function countAllLeaveApplication($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $roles = isset($conditions['roles']) ? $conditions['roles'] : '';


    return "SELECT

        count(*) as total

      FROM

        leave_applications as LeaveApplication LEFT JOIN

        employees as Employee ON Employee.id = LeaveApplication.employee_id LEFT JOIN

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

        LeaveApplication.visible = true $condition $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          LeaveApplication.reference LIKE '%$search%' OR 

          LeaveApplication.employee_name LIKE '%$search%' OR 

          LeaveApplication.emp_num LIKE '%$search%'
        )

      ORDER BY

        LeaveApplication.reference DESC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLeaveApplication($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLeaveApplication($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

