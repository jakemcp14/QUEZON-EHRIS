<?php

class PostingDar extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'PostingDarSub' => array(

      'foreignKey' => 'posting_dar_id'

    ),

  );

  public function getAllPost($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PostingDar.*

      FROM

        posting_dars as PostingDar 

      WHERE

        PostingDar.visible = true $date AND

        (

          PostingDar.code LIKE '%$search%' OR

          PostingDar.name LIKE '%$search%' OR

          PostingDar.position_name LIKE '%$search%' OR

          PostingDar.startDate LIKE '%$search%' OR 

          PostingDar.endDate LIKE '%$search%' OR 

          PostingDar.date LIKE '%$search%' OR 

          PostingDar.remarks LIKE '%$search%'

        )

      ORDER BY

        PostingDar.code DESC

    ";

  }

  public function countAllPost($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        posting_dars as PostingDar 

      WHERE

        PostingDar.visible = true $date AND

        (

          PostingDar.code LIKE '%$search%' OR

          PostingDar.name LIKE '%$search%' OR

          PostingDar.position_name LIKE '%$search%' OR

          PostingDar.startDate LIKE '%$search%' OR 

          PostingDar.endDate LIKE '%$search%' OR 

          PostingDar.date LIKE '%$search%' OR 

          PostingDar.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPost($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPost($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}