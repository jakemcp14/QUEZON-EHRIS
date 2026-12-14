<?php

class InvestmentProgram extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'InvestmentProgramSub' => array(

      'foreignKey' => 'pdip_id'

    ),

  );

  public function getAllPdip($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        InvestmentProgram.*

      FROM

        investment_programs as InvestmentProgram 

      WHERE

        InvestmentProgram.visible = true $date AND

        (

          InvestmentProgram.code LIKE '%$search%' OR

          InvestmentProgram.lce LIKE '%$search%' OR

          InvestmentProgram.startDate LIKE '%$search%' OR 

          InvestmentProgram.endDate LIKE '%$search%' OR 

          InvestmentProgram.date LIKE '%$search%' OR 

          InvestmentProgram.remarks LIKE '%$search%'

        )

      ORDER BY

        InvestmentProgram.code DESC

    ";

  }

  public function countAllPdip($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        investment_programs as InvestmentProgram 

      WHERE

        InvestmentProgram.visible = true $date AND

        (

          InvestmentProgram.code LIKE '%$search%' OR

          InvestmentProgram.lce LIKE '%$search%' OR

          InvestmentProgram.startDate LIKE '%$search%' OR 

          InvestmentProgram.endDate LIKE '%$search%' OR 

          InvestmentProgram.date LIKE '%$search%' OR 

          InvestmentProgram.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPdip($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPdip($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}