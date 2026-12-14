<?php

class Shortlist extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PreliminaryEvaluation' => array(

      'foreignKey' => 'pe_id'

    ),

    'WalkInApplicant' => array(

      'foreignKey' => 'applicant_id'

    ),

  );

  public function getAllShortlist($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    return "

      SELECT

        ShortList.*

      FROM

        shortlists as ShortList 

      WHERE

        ShortList.visible = true $date $status AND

        (

          ShortList.reference LIKE '%$search%' OR 

          ShortList.date LIKE '%$search%' OR 

          ShortList.remarks LIKE '%$search%' OR 

          ShortList.applicant_name LIKE '%$search%' OR 

          ShortList.office_name LIKE '%$search%' OR 

          ShortList.position_name LIKE '%$search%'

        )

      ORDER BY

        ShortList.reference DESC

    ";

  }

  public function countAllShortlist($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $status = @$conditions['status'];

    return "

      SELECT

        count(*) as total

      FROM

        shortlists as ShortList 

      WHERE

        ShortList.visible = true $date $status AND

        (

          ShortList.reference LIKE '%$search%' OR 

          ShortList.date LIKE '%$search%' OR 

          ShortList.remarks LIKE '%$search%' OR 

          ShortList.applicant_name LIKE '%$search%' OR 

          ShortList.office_name LIKE '%$search%' OR 

          ShortList.position_name LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllShortlist($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllShortlist($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}