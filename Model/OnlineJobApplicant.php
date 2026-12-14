<?php

class OnlineJobApplicant extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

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

        OnlineJobApplicant.*,

        CONCAT(OnlineJobApplicant.last_name, ', ', OnlineJobApplicant.first_name,'', IFNULL(CONCAT(' ',OnlineJobApplicant.middle_name), '')) as full_name

      FROM

        online_job_applicants as OnlineJobApplicant 

      WHERE

        OnlineJobApplicant.visible = true $date AND

        (

          OnlineJobApplicant.reference LIKE '%$search%' OR 

          OnlineJobApplicant.date LIKE '%$search%' OR 

          OnlineJobApplicant.remarks LIKE '%$search%'

        )

      ORDER BY

        OnlineJobApplicant.reference DESC

    ";

  }

  public function countAllApplicant($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        online_job_applicants as OnlineJobApplicant 

      WHERE

        OnlineJobApplicant.visible = true $date AND

        (

          OnlineJobApplicant.reference LIKE '%$search%' OR 

          OnlineJobApplicant.date LIKE '%$search%' OR 

          OnlineJobApplicant.remarks LIKE '%$search%'

        )
        
    ";

  }

  public $virtualFields = array(

    'full_name' => 'CONCAT(OnlineJobApplicant.last_name, " ", OnlineJobApplicant.first_name,IFNULL(CONCAT(" ",OnlineJobApplicant.middle_name),""))'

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