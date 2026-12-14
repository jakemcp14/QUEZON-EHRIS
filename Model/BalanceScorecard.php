<?php

class BalanceScorecard extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'BalanceScorecardFinancial' => array(

      'foreignKey' => 'bsc_id'
      
    ),

    'BalanceScorecardInternal' => array(

      'foreignKey' => 'bsc_id'
      
    ),

    'BalanceScorecardLearning' => array(

      'foreignKey' => 'bsc_id'
      
    ),

    'BalanceScorecardCustomer' => array(

      'foreignKey' => 'bsc_id'
      
    ),

  );

  public function getAllBsc($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        BalanceScorecard.*

      FROM

        balance_scorecards as BalanceScorecard 

      WHERE

        BalanceScorecard.visible = true $date AND

        (

          BalanceScorecard.code LIKE '%$search%' OR

          BalanceScorecard.lce LIKE '%$search%' OR

          BalanceScorecard.startDate LIKE '%$search%' OR 

          BalanceScorecard.endDate LIKE '%$search%' OR 

          BalanceScorecard.date LIKE '%$search%' OR 

          BalanceScorecard.remarks LIKE '%$search%'

        )

      ORDER BY

        BalanceScorecard.code DESC

    ";

  }

  public function countAllBsc($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        balance_scorecards as BalanceScorecard 

      WHERE

        BalanceScorecard.visible = true $date AND

        (

          BalanceScorecard.code LIKE '%$search%' OR

          BalanceScorecard.lce LIKE '%$search%' OR

          BalanceScorecard.startDate LIKE '%$search%' OR 

          BalanceScorecard.endDate LIKE '%$search%' OR 

          BalanceScorecard.date LIKE '%$search%' OR 

          BalanceScorecard.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllBsc($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllBsc($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}