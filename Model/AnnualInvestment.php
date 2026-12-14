<?php

class AnnualInvestment extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'AnnualInvestmentSub' => array(

      'foreignKey' => 'aip_id'
      
    ),

  );

  public function getAllAip($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        AnnualInvestment.*

      FROM

        annual_investments as AnnualInvestment 

      WHERE

        AnnualInvestment.visible = true $date AND

        (

          AnnualInvestment.code LIKE '%$search%' OR

          AnnualInvestment.lce LIKE '%$search%' OR

          AnnualInvestment.startDate LIKE '%$search%' OR 

          AnnualInvestment.endDate LIKE '%$search%' OR 

          AnnualInvestment.date LIKE '%$search%' OR 

          AnnualInvestment.remarks LIKE '%$search%'

        )

      ORDER BY

        AnnualInvestment.code DESC

    ";

  }

  public function countAllAip($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        annual_investments as AnnualInvestment 

      WHERE

        AnnualInvestment.visible = true $date AND

        (

          AnnualInvestment.code LIKE '%$search%' OR

          AnnualInvestment.lce LIKE '%$search%' OR

          AnnualInvestment.startDate LIKE '%$search%' OR 

          AnnualInvestment.endDate LIKE '%$search%' OR 

          AnnualInvestment.date LIKE '%$search%' OR 

          AnnualInvestment.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAip($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAip($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}