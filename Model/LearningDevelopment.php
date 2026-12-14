<?php

class LearningDevelopment extends AppModel {

  public $actsAs = array('Containable');

  public function getAllLearningDevelopment($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    return "SELECT

        LearningDevelopment.* 

      FROM

        learning_developments as LearningDevelopment

      WHERE

        LearningDevelopment.visible = true AND

        (LearningDevelopment.reference LIKE '%$search%')

      ORDER BY

        LearningDevelopment.reference ASC

    ";

  }

  public function countAllLearningDevelopment($conditions=array()) {

    $search = addslashes(@$conditions['search']);

    return "SELECT

        count(*) as total

      FROM

        learning_developments as LearningDevelopment

      WHERE

        LearningDevelopment.visible = true AND

        (LearningDevelopment.reference LIKE '%$search%')

        ORDER BY

        LearningDevelopment.reference ASC

    ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLearningDevelopment($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLearningDevelopment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
  
}