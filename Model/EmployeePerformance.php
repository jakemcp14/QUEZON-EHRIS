<?php
class EmployeePerformance extends AppModel {

	public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

    'Labor' => array(

      'foreignKey' => 'labor_id'

    )

  );	

	public function getAllemployeeperformances($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        EmployeePerformance.*,

        Employee.full_name,

        Labor.full_name

      FROM

        employee_performances as EmployeePerformance LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = EmployeePerformance.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = EmployeePerformance.labor_id

      WHERE

        EmployeePerformance.visible = true $date AND

        (

          EmployeePerformance.code   LIKE '%$search%' OR

          Employee.full_name LIKE '%$search%' OR

          Labor.full_name LIKE '%$search%'

        )

      ORDER BY 

        EmployeePerformance.ID DESC
        
    ";

  }

  public function countAllemployeeperformances($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        count(*) as total

       FROM

        employee_performances as EmployeePerformance LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = EmployeePerformance.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = EmployeePerformance.labor_id

      WHERE

        EmployeePerformance.visible = true $date  AND

        (

          EmployeePerformance.code   LIKE '%$search%' OR

          Employee.full_name LIKE '%$search%' OR

          Labor.full_name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllemployeeperformances($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllemployeeperformances($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
  
}
