<?php

class TrainingTitle extends AppModel {

  public $actsAs = array('Containable');

  public $hasOne = array(

    'TrainingRecomendation' => array(

      'foreignKey'     => 'TrainingTitleId'

    )

  );

  public function getAllTrainingTitle($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingTitle.*

      FROM

        training_titles as TrainingTitle

      WHERE

        TrainingTitle.visible = true $condition AND

        (

          TrainingTitle.code LIKE '%$search%' OR

          TrainingTitle.training_title LIKE '%$search%' OR

          TrainingTitle.date LIKE '%$search%' OR

          TrainingTitle.remarks LIKE '%$search%' OR

          TrainingTitle.training_type LIKE '%$search%' OR

          TrainingTitle.training_sub_type LIKE '%$search%' 

        )

      ORDER BY

        TrainingTitle.code DESC

    ";

  }

  public function countAllTrainingTitle($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        training_titles as TrainingTitle

      WHERE

        TrainingTitle.visible = true $condition AND

        (

          TrainingTitle.code LIKE '%$search%' OR

          TrainingTitle.training_title LIKE '%$search%' OR

          TrainingTitle.date LIKE '%$search%' OR

          TrainingTitle.remarks LIKE '%$search%' OR

          TrainingTitle.training_type LIKE '%$search%' OR

          TrainingTitle.training_sub_type LIKE '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTrainingTitle($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTrainingTitle($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}