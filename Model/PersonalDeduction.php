<?php

class PersonalDeduction extends AppModel
{

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PersonalDeductionSub' => array(

      'foreignKey' => 'deduction_id'

    ),

  );

  public function getAllPersonalDeduction($conditions = array())
  {
    $condition = @$conditions['date'];
    $status_tab = @$conditions['status_tab'];
    $search = addslashes(@$conditions['search']);
//startsss
    return "SELECT
        PersonalDeduction.*,
        COALESCE(Employee.employeeNumber, PersonalDeduction.employee_number) as employeeNumber,
        COALESCE(
          CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')),
          PersonalDeduction.employee_name
        ) as full_name
      FROM
        personal_deductions as PersonalDeduction LEFT JOIN
        employees as Employee ON PersonalDeduction.employee_id = Employee.id
      WHERE
        PersonalDeduction.visible = true $condition $status_tab AND
        (Employee.visible = true OR Employee.id IS NULL) AND
        (
          Employee.employeeNumber LIKE '%$search%' OR
          PersonalDeduction.employee_number LIKE '%$search%' OR
          PersonalDeduction.employee_name LIKE '%$search%' OR
          PersonalDeduction.deduction LIKE '%$search%' OR
          PersonalDeduction.description LIKE '%$search%' 
        )
      ORDER BY
        PersonalDeduction.employee_number ASC
    ";
  }

  public function countAllPersonalDeduction($conditions = array())
  {
    $condition = @$conditions['date'];
    $status_tab = @$conditions['status_tab'];
    $search = addslashes(@$conditions['search']);

    return "SELECT
        count(*) as total
      FROM
        personal_deductions as PersonalDeduction LEFT JOIN
        employees as Employee ON PersonalDeduction.employee_id = Employee.id
      WHERE
        PersonalDeduction.visible = true $condition $status_tab AND
        (Employee.visible = true OR Employee.id IS NULL) AND
        (
          Employee.employeeNumber LIKE '%$search%' OR
          PersonalDeduction.employee_number LIKE '%$search%' OR
          PersonalDeduction.employee_name LIKE '%$search%' OR
          PersonalDeduction.deduction LIKE '%$search%' OR
          PersonalDeduction.description LIKE '%$search%' 
        )
    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPersonalDeduction($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllPersonalDeduction($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];
  }
}
