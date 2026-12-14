<?php
class PerformanceManagement extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employeesId'

    )

  );

	public $hasMany = array(

	);

  public function getAllPerformanceManagement($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        PerformanceManagement.*, 

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM

        performance_managements as PerformanceManagement LEFT JOIN 

        employees as Employee ON Employee.id = PerformanceManagement.employeesId

      WHERE

        PerformanceManagement.visible = true $condition AND

        (

        PerformanceManagement.code LIKE '%$search%' OR

        CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

        CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

        CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

        PerformanceManagement.staff LIKE '%$search%' OR

        PerformanceManagement.memo LIKE '%$search%'

        )

      ORDER BY

        PerformanceManagement.id ASC

    ";

  }

  public function countAllPerformanceManagement($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        performance_managements as PerformanceManagement LEFT JOIN 

        employees as Employee ON Employee.id = PerformanceManagement.employeesId

      WHERE

        PerformanceManagement.visible = true $condition AND

        (

        PerformanceManagement.code LIKE '%$search%' OR

        CONCAT(Employee.lastName, ' ', Employee.firstName,'', IFNULL(CONCAT(', ',Employee.middleName), '')) LIKE '%$search%' OR 

        CONCAT(Employee.firstName, ' ', Employee.lastName)  LIKE '%$search%' OR

        CONCAT(Employee.lastName, ' ', Employee.firstName)  LIKE '%$search%' OR

        PerformanceManagement.staff LIKE '%$search%' OR

        PerformanceManagement.memo LIKE '%$search%' 

        )

 
        ORDER BY

        PerformanceManagement.code ASC

    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPerformanceManagement($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPerformanceManagement($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
  
}
