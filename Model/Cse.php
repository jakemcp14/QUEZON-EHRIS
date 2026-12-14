<?php

class Cse extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'TypeOfAllowance' => array(

      'foreignKey' => 'type_id'

    ),

  );

  public function getAllCse($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        Cse.*

      FROM

        cses as Cse

      WHERE

        Cse.visible = true  AND

        (

          Cse.name       LIKE  '%$search%'

        )

      ORDER BY 

        Cse.id ASC
        
    ) as Cse ";

  }

  public function countAllCse($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        Cse.id

      FROM

        cses as Cse

      WHERE

        Cse.visible = true  AND

        (

          Cse.name       LIKE  '%$search%'

        )
        
    ) as Cse ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCse($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCse($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}