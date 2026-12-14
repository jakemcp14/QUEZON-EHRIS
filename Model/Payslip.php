<?php

class Payslip extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

  );

  public $hasMany = array(

    'PayslipMonth' => array(

      'foreignKey' => 'payslip_id'

    ),

  );
  
  public function getAllData($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $roles = @$conditions['roles'];

    return "SELECT

        Payslip.*,

        PlantillaPosition.name,

        PlantillaOffice.name,

        Employee.designation

      FROM

        payslips as Payslip LEFT JOIN

        employees as Employee ON Employee.id = Payslip.employee_id LEFT JOIN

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

        Payslip.visible = true $condition $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          Payslip.control_no LIKE '%$search%' OR

          Payslip.employee_name LIKE '%$search%' OR 

          Payslip.emp_num LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          Payslip.purpose LIKE '%$search%' OR

          Payslip.destination LIKE '%$search%'

        )

      GROUP BY

        Payslip.id

      ORDER BY

        Payslip.control_no DESC

    ";

  }

  public function countAllData($conditions=array()) {

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $roles = @$conditions['roles'];

    return "SELECT count(*) as total FROM(

      SELECT

        Payslip.id

      FROM

        payslips as Payslip LEFT JOIN

        employees as Employee ON Employee.id = Payslip.employee_id LEFT JOIN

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

        Payslip.visible = true $condition $status $employeeId $position_id $office_id $roles AND

        Employee.visible = true AND

        (

          Payslip.control_no LIKE '%$search%' OR

          Payslip.employee_name LIKE '%$search%' OR 

          Payslip.emp_num LIKE '%$search%' OR

          PlantillaPosition.name LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          Payslip.purpose LIKE '%$search%' OR

          Payslip.destination LIKE '%$search%'

        )

      GROUP BY

        Payslip.id

    ) as Payslip ";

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

