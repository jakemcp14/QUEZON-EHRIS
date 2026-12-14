<?php

class Trainer extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllTrainer($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Trainer.*

      FROM

        trainers as Trainer

      WHERE

        Trainer.visible = true  AND

        (

          Trainer.name       LIKE  '%$search%'

        )

      ORDER BY 

        Trainer.id ASC
        
    ";

  }

  public function countAllTrainer($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        trainers as Trainer

      WHERE

        Trainer.visible = true  AND

        (

          Trainer.name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTrainer($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTrainer($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}