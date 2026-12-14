<?php

class PassSlip extends AppModel
{

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public function getAllPassSlip($conditions = array())
  {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $employeeId = @$conditions['employeeId'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $id = isset($conditions['id']) ? $conditions['id']: '';

    return "SELECT

        PassSlip.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        pass_slips as PassSlip LEFT JOIN

        employees as Employee ON Employee.id = PassSlip.employee_id LEFT JOIN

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

        PassSlip.visible = true $condition $status $employeeId $position_id $office_id $id AND

        Employee.visible = true AND

        (

          PassSlip.ref_no LIKE '%$search%'
        )

      ORDER BY

        PassSlip.ref_no DESC

    ";
  }

  public function countAllPassSlip($conditions = array())
  {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $employeeId = @$conditions['employeeId'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $id = @$conditions['id'];

    return "SELECT

        count(*) as total

      FROM

        pass_slips as PassSlip LEFT JOIN

        employees as Employee ON Employee.id = PassSlip.employee_id LEFT JOIN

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

        PassSlip.visible = true $condition $status $employeeId $position_id $office_id $id AND

        Employee.visible = true AND

        (

          PassSlip.ref_no LIKE '%$search%'
        )

      ORDER BY

        PassSlip.ref_no DESC

    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPassSlip($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllPassSlip($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];
  }
}
