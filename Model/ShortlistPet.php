<?php

class ShortlistPet extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PreliminaryEvaluation' => array(

      'foreignKey' => 'pe_id'

    ),

    'WalkInApplicant' => array(

      'foreignKey' => 'applicant_id'

    ),

  );

  public function getAllSpet($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $status = @$conditions['status'];

    return "

      SELECT

        ShortlistPet.*,

        PreliminaryEvaluation.*,

        WalkInApplicant.*

      FROM

        shortlist_pets as ShortlistPet LEFT JOIN

        (

          SELECT

            PreliminaryEvaluation.id,

            PreliminaryEvaluation.reference,

            PreliminaryEvaluation.position_name,

            PreliminaryEvaluation.item_num,

            PreliminaryEvaluation.salary_grade,

            PreliminaryEvaluation.office_name

          FROM

            preliminary_evaluations as PreliminaryEvaluation

          WHERE

            PreliminaryEvaluation.visible = true

        ) as PreliminaryEvaluation ON PreliminaryEvaluation.id = ShortlistPet.pe_id LEFT JOIN

        (

          SELECT

            WalkInApplicant.id,

            CONCAT(WalkInApplicant.last_name, ', ', WalkInApplicant.first_name,'', IFNULL(CONCAT(' ',WalkInApplicant.middle_name), '')) as full_name

          FROM

            walk_in_applicants as WalkInApplicant

          WHERE

            WalkInApplicant.visible = true

        ) as WalkInApplicant ON WalkInApplicant.id = ShortlistPet.applicant_id

      WHERE

        ShortlistPet.visible = true $date $status AND

        (

          ShortlistPet.reference LIKE '%$search%' OR 

          ShortlistPet.date LIKE '%$search%' OR 

          ShortlistPet.remarks LIKE '%$search%'

        )

      ORDER BY

        ShortlistPet.reference DESC

    ";

  }

  public function countAllSpet($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    $status = @$conditions['status'];

    return "

      SELECT

        count(*) as total

      FROM

        shortlist_pets as ShortlistPet 

      WHERE

        ShortlistPet.visible = true $date $status AND

        (

          ShortlistPet.reference LIKE '%$search%' OR 

          ShortlistPet.date LIKE '%$search%' OR 

          ShortlistPet.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSpet($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSpet($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}