<?php

class WorkSuspensionManagement extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public function getAll($conditions = array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        WorkSuspensionManagement.*
        
      FROM

        work_suspension_managements as WorkSuspensionManagement

      WHERE

        WorkSuspensionManagement.visible = true $date AND

        (

          WorkSuspensionManagement.code LIKE  '%$search%' OR

          WorkSuspensionManagement.description LIKE  '%$search%'

        )

      ORDER BY 

        WorkSuspensionManagement.date ASC
        
    ";

  }

  public function countAll($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        count(*) as total

      FROM

        work_suspension_managements as WorkSuspensionManagement

      WHERE

        WorkSuspensionManagement.visible = true $date AND

        (

          WorkSuspensionManagement.code LIKE  '%$search%' OR

          WorkSuspensionManagement.description LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAll($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAll($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}