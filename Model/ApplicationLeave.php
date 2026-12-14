<?php

class ApplicationLeave extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public function getAllApplicationLeave($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        ApplicationLeave.*

      FROM

        application_leaves as ApplicationLeave 

      WHERE

        ApplicationLeave.visible = true $condition AND

        (ApplicationLeave.code LIKE '%$search%')

      ORDER BY

        ApplicationLeave.code ASC

    ";

  }

  public function countAllApplicationLeave($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        application_leaves as ApplicationLeave

      WHERE

        ApplicationLeave.visible = true $condition AND

        (ApplicationLeave.code LIKE '%$search%')

        ORDER BY

        ApplicationLeave.code ASC

    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllApplicationLeave($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllApplicationLeave($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}