<?php

class PreliminaryEvaluation extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'PreliminaryEvaluationApplicant' => array(

      'foreignKey' => 'pe_id'

    ),

  );

  public function getAllPe($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        PreliminaryEvaluation.*,

        PublicationVacantPosition.*

      FROM

        preliminary_evaluations as PreliminaryEvaluation LEFT JOIN

        (

          SELECT

            PublicationVacantPosition.*,

            PlantillaPosition.name

          FROM

            publication_vacant_positions as PublicationVacantPosition LEFT JOIN

            plantilla_positions as PlantillaPosition ON PlantillaPosition.id = PublicationVacantPosition.PlantillaPositionId

          WHERE

            PublicationVacantPosition.visible = true AND

            PlantillaPosition.visible = true

        ) as PublicationVacantPosition ON PublicationVacantPosition.id = PreliminaryEvaluation.position_id

      WHERE

        PreliminaryEvaluation.visible = true $date AND

        (

          PreliminaryEvaluation.reference LIKE '%$search%' OR 

          PreliminaryEvaluation.date LIKE '%$search%' OR 

          PreliminaryEvaluation.remarks LIKE '%$search%'

        )

      GROUP BY

        PreliminaryEvaluation.id

      ORDER BY

        PreliminaryEvaluation.reference DESC

    ";

  }

  public function countAllPe($conditions = array()) {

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

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPe($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPe($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}