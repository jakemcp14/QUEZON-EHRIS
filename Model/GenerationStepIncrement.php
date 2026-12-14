<?php
class GenerationStepIncrement extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'
 
    ),

  );

  public function getAllGenerationStepIncrement($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "

      SELECT

        GenerationStepIncrement.*

      FROM

        generation_step_increments as GenerationStepIncrement LEFT JOIN

        employees as Employee ON Employee.id = GenerationStepIncrement.employee_id

      WHERE

        GenerationStepIncrement.visible = true $condition $status $position_id $office_id AND

        Employee.visible = true AND

        (

          GenerationStepIncrement.code LIKE '%$search%' OR

          GenerationStepIncrement.employee_name LIKE '%$search%' OR

          GenerationStepIncrement.position LIKE '%$search%'

        )
     
      ORDER BY

        GenerationStepIncrement.code DESC
    ";

  }

  public function countAllGenerationStepIncrement($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "

      SELECT

        count(*) as total

      FROM

        generation_step_increments as GenerationStepIncrement LEFT JOIN

        employees as Employee ON Employee.id = GenerationStepIncrement.employee_id

      WHERE

        GenerationStepIncrement.visible = true $condition $status $position_id $office_id AND

        Employee.visible = true AND

        (

          GenerationStepIncrement.code LIKE '%$search%' OR

          GenerationStepIncrement.employee_name LIKE '%$search%' OR

          GenerationStepIncrement.position LIKE '%$search%'

        )
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllGenerationStepIncrement($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllGenerationStepIncrement($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}