<?php

class IdRequest extends AppModel {

	public $actsAs = array('Containable');

  public function getAllIdRequest($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $employeeNumberId = @$conditions['employeeNumberId'];

    $work_contact_noId = @$conditions['work_contact_noId'];

    $designationId = @$conditions['designationId'];

    return "SELECT

        IdRequest.*

      FROM

        id_requests as IdRequest

      WHERE

        IdRequest.visible = true $date $employeeId $employeeNumberId $work_contact_noId $designationId AND

        (

          IdRequest.name LIKE '%$search%' OR

          IdRequest.emp_num LIKE '%$search%' OR

          IdRequest.designation LIKE '%$search%'

        )     

      ORDER BY

        IdRequest.id ASC     

    ";

  }

  public function countAllIdRequest($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    $employeeId = @$conditions['employeeId'];

    $employeeNumberId = @$conditions['employeeNumberId'];

    $work_contact_noId = @$conditions['work_contact_noId'];

    $designationId = @$conditions['designationId'];

    return "SELECT

        count(*) as total

      FROM

        id_requests as IdRequest

      WHERE

        IdRequest.visible = true $date $employeeId $employeeNumberId $work_contact_noId $designationId AND

        (

          IdRequest.name LIKE '%$search%' OR

          IdRequest.emp_num LIKE '%$search%' OR

          IdRequest.designation LIKE '%$search%'
        )

      ORDER BY

        IdRequest.id ASC

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {



    $recursive = -1;


    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllIdRequest($extra['extra']['conditions']);
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllIdRequest($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}

