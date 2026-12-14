<?php
class Resource extends AppModel {

  public $actsAs = array('Containable');

  public $hasOne = array(

    'TrainingRecomendation' => array(

    'foreignKey'     => 'ResourceId'

    )

  );

  public function getAllResource($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        Resource.*

      FROM

        resources as Resource 

      WHERE

        Resource.visible = true $date AND

        (

          Resource.resource_person_name LIKE '%$search%' OR

          Resource.code LIKE '%$search%' OR

          Resource.date LIKE '%$search%' OR

          Resource.remarks LIKE '%$search%' OR

          Resource.position LIKE '%$search%' OR

          Resource.company LIKE '%$search%'
        
        )

      ORDER BY

        Resource.code DESC
    ";

  }

  public function countAllResource($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        resources as Resource 

      WHERE

        Resource.visible = true $date AND

        (

          Resource.resource_person_name LIKE '%$search%' OR

          Resource.code LIKE '%$search%' OR

          Resource.date LIKE '%$search%' OR

          Resource.remarks LIKE '%$search%' OR

          Resource.position LIKE '%$search%' OR

          Resource.company LIKE '%$search%'
        
        )

        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllResource($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllResource($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}