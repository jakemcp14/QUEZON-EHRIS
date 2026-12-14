<?php

class Allowance extends AppModel
{

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'AllowanceSub' => array(

      'foreignKey' => 'allowance_id'

    ),

  );

  public function getAllAllowance($conditions = array())
  {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $type_id = @$conditions['type_id'];

    // Build type filter condition
    $typeFilter = '';
    if (!empty($type_id)) {
      $typeFilter = " AND EXISTS (
        SELECT 1 FROM allowance_subs AS AllowanceSub 
        WHERE AllowanceSub.allowance_id = Allowance.id 
        AND AllowanceSub.visible = true 
        AND AllowanceSub.type_id = '$type_id'
      )";
    }

    if (@$conditions['order'] == 'employeeNumberAsc') {

      $order = "ORDER BY Employee.employeeNumber ASC";
    } elseif (@$conditions['order'] == 'employeeNumberDesc') {

      $order = "ORDER BY Employee.employeeNumber DESC";
    } elseif (@$conditions['order'] == 'employeeNameAsc') {

      $order = "ORDER BY Employee.lastName ASC";
    } elseif (@$conditions['order'] == 'employeeNameDesc') {

      $order = "ORDER BY Employee.lastName DESC";
    } elseif (@$conditions['order'] == 'codeAsc') {

      $order = "ORDER BY Allowance.code ASC";
    } elseif (@$conditions['order'] == 'codeDesc') {

      $order = "ORDER BY Allowance.code DESC";
    } elseif (@$conditions['order'] == 'dateAsc') {

      $order = "ORDER BY Allowance.date ASC";
    } elseif (@$conditions['order'] == 'dateDesc') {

      $order = "ORDER BY Allowance.date DESC";
    } else {

      $order = "ORDER BY Employee.employeeNumber ASC";
    }

    return "

      SELECT

        Allowance.*,

        Employee.employeeNumber,
        
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM

        allowances as Allowance LEFT JOIN

        employees as Employee ON Allowance.employee_id = Employee.id

      WHERE

        Allowance.visible = true $date $typeFilter AND

        Employee.visible = true AND

        (

          Allowance.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          Allowance.employee_name LIKE '%$search%' OR 

          Allowance.date LIKE '%$search%' OR 

          Allowance.remarks LIKE '%$search%'

        )

      $order

    ";
  }

  public function countAllAllowance($conditions = array())
  {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $type_id = @$conditions['type_id'];

    // Build type filter condition
    $typeFilter = '';
    if (!empty($type_id)) {
      $typeFilter = " AND EXISTS (
        SELECT 1 FROM allowance_subs AS AllowanceSub 
        WHERE AllowanceSub.allowance_id = Allowance.id 
        AND AllowanceSub.visible = true 
        AND AllowanceSub.type_id = '$type_id'
      )";
    }

    return "

      SELECT

        count(*) as total

      FROM

        allowances as Allowance LEFT JOIN

        employees as Employee ON Allowance.employee_id = Employee.id

      WHERE

        Allowance.visible = true $date $typeFilter AND

        Employee.visible = true AND

        (

          Allowance.code LIKE '%$search%' OR

          Employee.employeeNumber LIKE '%$search%' OR

          Allowance.employee_name LIKE '%$search%' OR 

          Allowance.date LIKE '%$search%' OR 

          Allowance.remarks LIKE '%$search%'

        )

    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAllowance($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllAllowance($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];
  }
}
