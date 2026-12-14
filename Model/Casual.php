<?php

class Casual extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'CasualImage' => array(

      'foreignKey' => 'casual_id'

    ),

  );

  public function getAllCasual($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        Casual.*

      FROM
 
        casuals as Casual LEFT JOIN 

        employees as Employee ON Employee.id = Casual.employee_id

      WHERE

        Casual.visible = true $date $position_id $office_id AND

        Employee.visible = true AND

        (

          Casual.ref_no LIKE '%$search%' OR

          Casual.first_name LIKE '%$search%' OR

          Casual.last_name LIKE '%$search%' OR

          Casual.middle_name LIKE '%$search%' OR

          Casual.position_name LIKE '%$search%'

        )

      ORDER BY

        Casual.ref_no DESC

    ";

  }

  public function countAllCasual($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT

        count(*) as total

      FROM
 
        casuals as Casual LEFT JOIN 

        employees as Employee ON Employee.id = Casual.employee_id

      WHERE

        Casual.visible = true $date $position_id $office_id AND

        Employee.visible = true AND

        (

          Casual.ref_no LIKE '%$search%' OR

          Casual.first_name LIKE '%$search%' OR

          Casual.last_name LIKE '%$search%' OR

          Casual.middle_name LIKE '%$search%' OR

          Casual.position_name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCasual($extra['extra']['conditions']);

  

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCasual($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}