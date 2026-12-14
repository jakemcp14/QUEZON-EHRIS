<?php
class SelectionProcess extends AppModel {

  public $actsAs = array('Containable');

  public function getAllProcess($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        SelectionProcess.*

      FROM

        selection_processes as SelectionProcess 

      WHERE

        SelectionProcess.visible = true $date AND

        (

          SelectionProcess.step LIKE '%$search%' OR

          SelectionProcess.description LIKE '%$search%' OR

          SelectionProcess.date LIKE '%$search%' OR

          SelectionProcess.remarks LIKE '%$search%'
        
        )

      ORDER BY

        SelectionProcess.id ASC
    ";

  }

  public function countAllProcess($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        selection_processes as SelectionProcess 

      WHERE

        SelectionProcess.visible = true $date AND

        (

          SelectionProcess.step LIKE '%$search%' OR

          SelectionProcess.description LIKE '%$search%' OR

          SelectionProcess.date LIKE '%$search%' OR

          SelectionProcess.remarks LIKE '%$search%'
        
        )
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllProcess($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllProcess($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
  
}