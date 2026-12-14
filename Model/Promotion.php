<?php
class Promotion extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'
 
    ),

  );

  public function getAllPromotion($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "

      SELECT

        Promotion.*

      FROM

        promotions as Promotion LEFT JOIN

        employees as Employee ON Employee.id = Promotion.employee_id

      WHERE

        Promotion.visible = true $condition $status $position_id $office_id AND

        Employee.visible = true AND

        (

          Promotion.code LIKE '%$search%' OR

          Promotion.employee_name LIKE '%$search%' OR

          Promotion.position_name LIKE '%$search%'

        )
     
      ORDER BY

        Promotion.code DESC
    ";

  }

  public function countAllPromotion($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    $condition = @$conditions['date'];

    $status = @$conditions['status'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "

      SELECT

        count(*) as total

      FROM

        promotions as Promotion LEFT JOIN

        employees as Employee ON Employee.id = Promotion.employee_id

      WHERE

        Promotion.visible = true $condition $status $position_id $office_id AND

        Employee.visible = true AND

        (

          Promotion.code LIKE '%$search%' OR

          Promotion.employee_name LIKE '%$search%' OR

          Promotion.position_name LIKE '%$search%'

        )
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPromotion($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPromotion($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}