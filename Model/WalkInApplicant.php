<?php

class WalkInApplicant extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'WalkInApplicantImage' => array(

      'foreignKey' => 'application_id'

    ),

    'WalkInApplicantEmployer' => array(

      'foreignKey' => 'application_id'

    ),

    'WalkInApplicantLearning' => array(

      'foreignKey' => 'applicant_id'

    ),

    'WalkInApplicantService' => array(

      'foreignKey' => 'applicant_id'

    ),

  );

  public $hasOne = array(

    'WalkInApplicantPds'  =>  array(

      'foreignKey' => 'application_id'

    )

  );

  public function getAllApplicant($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        WalkInApplicant.*,

        CONCAT(WalkInApplicant.last_name, ', ', WalkInApplicant.first_name,'', IFNULL(CONCAT(' ',WalkInApplicant.middle_name), '')) as full_name

      FROM

        walk_in_applicants as WalkInApplicant 

      WHERE

        WalkInApplicant.visible = true $date AND

        (

          WalkInApplicant.reference LIKE '%$search%' OR 

          WalkInApplicant.date LIKE '%$search%' OR 

          WalkInApplicant.remarks LIKE '%$search%'

        )

      ORDER BY

        WalkInApplicant.reference DESC

    ";

  }

  public function countAllApplicant($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        walk_in_applicants as WalkInApplicant 

      WHERE

        WalkInApplicant.visible = true $date AND

        (

          WalkInApplicant.reference LIKE '%$search%' OR 

          WalkInApplicant.date LIKE '%$search%' OR 

          WalkInApplicant.remarks LIKE '%$search%'

        )

    ";

  }

  public $virtualFields = array(

    'full_name' => 'CONCAT(WalkInApplicant.last_name, " ", WalkInApplicant.first_name,IFNULL(CONCAT(" ",WalkInApplicant.middle_name),""))'

  );  

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllApplicant($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllApplicant($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}