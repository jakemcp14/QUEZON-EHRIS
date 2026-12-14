<?php

class TypeOfAllowance extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllTypeOfAllowances($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        TypeOfAllowance.*

      FROM

        type_of_allowances as TypeOfAllowance

      WHERE

        TypeOfAllowance.visible = true  AND

        (

          TypeOfAllowance.name       LIKE  '%$search%'

        )

      ORDER BY 

        TypeOfAllowance.id ASC
        
    ";

  }

  public function countAllTypeOfAllowances($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        type_of_allowances as TypeOfAllowance

      WHERE

        TypeOfAllowance.visible = true  AND

        (

          TypeOfAllowance.name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTypeOfAllowances($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTypeOfAllowances($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}