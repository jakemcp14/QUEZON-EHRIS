<?php

class ShortlistedApplicant extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'SelectionProcess' => array(

      'foreignKey' => 'selection_process_id'

    ),

    'WalkInApplicant' => array(

      'foreignKey' => 'applicant_id'

    ),

  );

  public $virtualFields = array(

    'full_name' => 'CONCAT(ShortlistedApplicant.last_name, " ", ShortlistedApplicant.first_name,IFNULL(CONCAT(" ",ShortlistedApplicant.middle_name),""))',

    'proper_name' => 'CONCAT(ShortlistedApplicant.first_name," ",IFNULL(CONCAT(" ",ShortlistedApplicant.middle_name,"."),"")," ",ShortlistedApplicant.last_name)'

  ); 

  public function getAllShortlistedApplicant($conditions=array()) {

    $condition = @$conditions['date'];

    $selection_process_id = @$conditions['selection_process_id'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        ShortlistedApplicant.*,

        CONCAT(ShortlistedApplicant.last_name, ', ', ShortlistedApplicant.first_name,'', IFNULL(CONCAT(' ',ShortlistedApplicant.middle_name), '')) as full_name

      FROM

        shortlisted_applicants as ShortlistedApplicant 

      WHERE

        ShortlistedApplicant.visible = true $condition $selection_process_id AND

        (ShortlistedApplicant.id LIKE '%$search%')

      ORDER BY

        ShortlistedApplicant.id ASC

    ";

  }

  public function countAllShortlistedApplicant($conditions=array()) {

    $condition = @$conditions['date'];

    $selection_process_id = @$conditions['selection_process_id'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        shortlisted_applicants as ShortlistedApplicant 

      WHERE

        ShortlistedApplicant.visible = true $condition $selection_process_id AND

        (ShortlistedApplicant.id LIKE '%$search%')

      ORDER BY

        ShortlistedApplicant.id ASC

    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllShortlistedApplicant($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllShortlistedApplicant($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}