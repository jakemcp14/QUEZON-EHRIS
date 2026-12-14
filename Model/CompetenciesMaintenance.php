<?php

class CompetenciesMaintenance extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'CompetenciesMaintenanceBehaviour' => array(

      'foreignKey' => 'competencies_maintenance_id'

    ),

  );

  public function getAllCompetencies($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        CompetenciesMaintenance.*

      FROM

        competencies_maintenances as CompetenciesMaintenance 

      WHERE

        CompetenciesMaintenance.visible = true $date AND

        (

          CompetenciesMaintenance.competency LIKE '%$search%' OR 

          CompetenciesMaintenance.basic LIKE '%$search%' OR 

          CompetenciesMaintenance.intermediate LIKE '%$search%' OR 

          CompetenciesMaintenance.advanced LIKE '%$search%' OR 

          CompetenciesMaintenance.superior LIKE '%$search%' OR 

          CompetenciesMaintenance.date LIKE '%$search%' OR 

          CompetenciesMaintenance.remarks LIKE '%$search%'

        )

      ORDER BY

        CompetenciesMaintenance.id DESC

    ";

  }

  public function countAllCompetencies($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        competencies_maintenances as CompetenciesMaintenance 

      WHERE

        CompetenciesMaintenance.visible = true $date AND

        (

          CompetenciesMaintenance.competency LIKE '%$search%' OR 

          CompetenciesMaintenance.basic LIKE '%$search%' OR 

          CompetenciesMaintenance.intermediate LIKE '%$search%' OR 

          CompetenciesMaintenance.advanced LIKE '%$search%' OR 

          CompetenciesMaintenance.superior LIKE '%$search%' OR 

          CompetenciesMaintenance.date LIKE '%$search%' OR 

          CompetenciesMaintenance.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCompetencies($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCompetencies($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}