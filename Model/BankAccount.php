<?php

class BankAccount extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'BankAccountImage' => array(

      'foreignKey' => 'bank_id'

    ),

  );

  public function getAllAccount($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $roles = isset ($conditions['roles']) ? $conditions['roles'] : null;

    return "

      SELECT

        BankAccount.*,

        Employee.employeeNumber,

        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

      FROM

        bank_accounts as BankAccount LEFT JOIN

        employees as Employee ON BankAccount.employee_id = Employee.id

      WHERE

        BankAccount.visible = true $date $roles AND

        Employee.visible = true AND

        (

          Employee.employeeNumber LIKE '%$search%' OR 

          BankAccount.employee_name LIKE '%$search%' OR 

          BankAccount.employeeNumber LIKE '%$search%' OR 

          BankAccount.account_number LIKE '%$search%' OR 

          BankAccount.date LIKE '%$search%' OR 

          BankAccount.remarks LIKE '%$search%'

        )

      ORDER BY

        full_name ASC

    ";

  }

  public function countAllAccount($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $roles = isset ($conditions['roles']) ? ($conditions['roles']) : null;

    return "

      SELECT

        count(*) as total

      FROM

        bank_accounts as BankAccount LEFT JOIN

        employees as Employee ON BankAccount.employee_id = Employee.id

      WHERE

        BankAccount.visible = true $date $roles AND

        Employee.visible = true AND

        (

          Employee.employeeNumber LIKE '%$search%' OR 

          BankAccount.employee_name LIKE '%$search%' OR 

          BankAccount.employeeNumber LIKE '%$search%' OR 

          BankAccount.account_number LIKE '%$search%' OR 

          BankAccount.date LIKE '%$search%' OR 

          BankAccount.remarks LIKE '%$search%'

        )
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccount($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccount($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}