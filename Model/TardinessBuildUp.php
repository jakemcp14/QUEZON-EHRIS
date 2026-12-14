<?php
class TardinessBuildUp extends AppModel {

  public $actsAs = array('Containable');

  public function getAllTardinessBuildUp($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        TardinessBuildUp.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        tardiness_build_ups as TardinessBuildUp LEFT JOIN

        employees as Employee ON Employee.id = TardinessBuildUp.employee_id LEFT JOIN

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

        TardinessBuildUp.visible = true $condition $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          TardinessBuildUp.code LIKE '%$search%'
        )

      ORDER BY

        TardinessBuildUp.code DESC

    ";

  }

  public function countAllTardinessBuildUp($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $employeeId = @$conditions['employeeId'];

    return "SELECT

        count(*) as total

      FROM

        tardiness_build_ups as TardinessBuildUp LEFT JOIN

        employees as Employee ON Employee.id = TardinessBuildUp.employee_id LEFT JOIN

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

        TardinessBuildUp.visible = true $condition $employeeId $position_id $office_id AND

        Employee.visible = true AND

        (

          TardinessBuildUp.code LIKE '%$search%'
        )

      ORDER BY

        TardinessBuildUp.code DESC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTardinessBuildUp($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTardinessBuildUp($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}