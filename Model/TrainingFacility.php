<?php

class TrainingFacility extends AppModel {



  public $actsAs = array('Containable');

  public $hasOne = array(

    'TrainingRecomendation' => array(

    'foreignKey'     => 'TrainingFacilityId'

    )

  );

  public function getAllTrainingFacility($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingFacility.*

      FROM

        training_facilities as TrainingFacility

      WHERE

        TrainingFacility.visible = true $condition AND

        (

          TrainingFacility.training_facility LIKE '%$search%' OR

          TrainingFacility.code LIKE '%$search%' OR

          TrainingFacility.address LIKE '%$search%' OR

          TrainingFacility.email LIKE '%$search%' OR

          TrainingFacility.remarks LIKE '%$search%' 

        )

      ORDER BY

        TrainingFacility.code DESC

    ";

  }

  public function countAllTrainingFacility($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        training_facilities as TrainingFacility

      WHERE

        TrainingFacility.visible = true $condition AND

        (

          TrainingFacility.training_facility LIKE '%$search%' OR

          TrainingFacility.code LIKE '%$search%' OR

          TrainingFacility.address LIKE '%$search%' OR

          TrainingFacility.email LIKE '%$search%' OR

          TrainingFacility.remarks LIKE '%$search%' 

        )

    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTrainingFacility($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTrainingFacility($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}