<?php

class ObasApplication extends AppModel {

  public $belongsTo = array(

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'
 
    )

  );

  public $actsAs = array('Containable');

  public function getAllObasApplication($conditions=array()) {

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        ObasApplication.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        obas_applications as ObasApplication LEFT JOIN

        employees as Employee ON Employee.id = ObasApplication.employee_id LEFT JOIN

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

        ObasApplication.visible = true $date $status $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          ObasApplication.reference LIKE '%$search%'
        )

      ORDER BY

        ObasApplication.reference DESC

    ";

  }

  public function countAllObasApplication($conditions=array()) {

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        count(*) as total

      FROM

        obas_applications as ObasApplication LEFT JOIN

        employees as Employee ON Employee.id = ObasApplication.employee_id LEFT JOIN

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

        ObasApplication.visible = true $date $status $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          ObasApplication.reference LIKE '%$search%'
        )

      ORDER BY

        ObasApplication.reference DESC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllObasApplication($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllObasApplication($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}

