<?php

class ApprovalApplicant extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    ),

    'WalkInApplicant' => array(

      'foreignKey' => 'applicant_id'

    )

  );

  public $hasMany = array(

    'OnlineJobApplicantImage' => array(

      'foreignKey' => 'application_id'

    ),

    'OnlineJobApplicantEmployer' => array(

      'foreignKey' => 'application_id'

    ),

  );

  public $hasOne = array(

    'OnlineJobApplicantPds'  =>  array(

      'foreignKey' => 'application_id'

    )

  );

  public function getAllApplicant($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        ApprovalApplicant.*,

        IFNULL(WalkInApplicant.full_name,'') as employee_name

      FROM

        approval_applicants as ApprovalApplicant LEFT JOIN

        (

          SELECT

            WalkInApplicant.*,

            CONCAT(WalkInApplicant.last_name, ', ', WalkInApplicant.first_name,'', IFNULL(CONCAT(' ',WalkInApplicant.middle_name), '')) as full_name

          FROM

            walk_in_applicants as WalkInApplicant 

          WHERE

            WalkInApplicant.visible = true

        )as WalkInApplicant ON WalkInApplicant.id = ApprovalApplicant.applicant_id

      WHERE

        ApprovalApplicant.visible = true $date AND

        (

          ApprovalApplicant.reference LIKE '%$search%' OR 

          ApprovalApplicant.date LIKE '%$search%' OR 

          ApprovalApplicant.remarks LIKE '%$search%'

        )

      ORDER BY

        ApprovalApplicant.reference DESC

    ";

  }

  public function countAllApplicant($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        approval_applicants as ApprovalApplicant 

      WHERE

        ApprovalApplicant.visible = true $date AND

        (

          ApprovalApplicant.reference LIKE '%$search%' OR 

          ApprovalApplicant.date LIKE '%$search%' OR 

          ApprovalApplicant.remarks LIKE '%$search%'

        )
        
    ";

  }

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