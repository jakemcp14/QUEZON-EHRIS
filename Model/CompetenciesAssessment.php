<?php

class CompetenciesAssessment extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'CompetenciesAssessmentSub' => array(

      'foreignKey' => 'competencies_assessment_id'

    ),

    'CompetenciesAssessmentAnswer' => array(

      'foreignKey' => 'competencies_assessment_id'

    ),

  );

  public function getAllCompetenciesAssessment($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    $employeeId = @$conditions['employeeId'];

    return "

      SELECT

        CompetenciesAssessment.*

      FROM

        competencies_assessments as CompetenciesAssessment 

      WHERE

        CompetenciesAssessment.visible = true $date $employeeId $status AND

        (

          CompetenciesAssessment.emp_num LIKE '%$search%' OR 

          CompetenciesAssessment.employee_name LIKE '%$search%' OR 

          CompetenciesAssessment.position_name LIKE '%$search%' OR 

          CompetenciesAssessment.office_name LIKE '%$search%' OR 

          CompetenciesAssessment.control_no LIKE '%$search%' 

        )

      ORDER BY

        CompetenciesAssessment.id ASC

    ";

  }

  public function countAllCompetenciesAssessment($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $status = @$conditions['status'];
    
    $employeeId = @$conditions['employeeId'];

    return "

      SELECT

        count(*) as total

      FROM

        competencies_assessments as CompetenciesAssessment 

      WHERE

        CompetenciesAssessment.visible = true $date $employeeId $status AND

        (

          CompetenciesAssessment.emp_num LIKE '%$search%' OR 

          CompetenciesAssessment.employee_name LIKE '%$search%' OR 

          CompetenciesAssessment.position_name LIKE '%$search%' OR 

          CompetenciesAssessment.office_name LIKE '%$search%' OR 

          CompetenciesAssessment.control_no LIKE '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCompetenciesAssessment($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCompetenciesAssessment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}