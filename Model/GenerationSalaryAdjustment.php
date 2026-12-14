<?php
class GenerationSalaryAdjustment extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'
 
    ),

  );

  public function getAllGenerationSalaryAdjustment($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $index = @$conditions['index'];

    return "

      SELECT

        GenerationSalaryAdjustment.*

      FROM

        generation_salary_adjustments as GenerationSalaryAdjustment LEFT JOIN

        employees as Employee ON Employee.id = GenerationSalaryAdjustment.employee_id

      WHERE

        GenerationSalaryAdjustment.visible = true $condition $status $position_id $office_id $index AND

        Employee.visible = true AND

        (

          GenerationSalaryAdjustment.code LIKE '%$search%' OR

          GenerationSalaryAdjustment.employee_name LIKE '%$search%' OR

          GenerationSalaryAdjustment.position LIKE '%$search%'

        )
     
      ORDER BY

        GenerationSalaryAdjustment.code DESC
    ";

  }

  public function countAllGenerationSalaryAdjustment($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    $index = @$conditions['index'];

    return "

      SELECT

        count(*) as total

      FROM

        generation_salary_adjustments as GenerationSalaryAdjustment LEFT JOIN

        employees as Employee ON Employee.id = GenerationSalaryAdjustment.employee_id

      WHERE

        GenerationSalaryAdjustment.visible = true $condition $status $position_id $office_id $index AND

        Employee.visible = true AND

        (

          GenerationSalaryAdjustment.code LIKE '%$search%' OR

          GenerationSalaryAdjustment.employee_name LIKE '%$search%' OR

          GenerationSalaryAdjustment.position LIKE '%$search%'

        )
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllGenerationSalaryAdjustment($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllGenerationSalaryAdjustment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}