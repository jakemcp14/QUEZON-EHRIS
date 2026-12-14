<?php
App::uses('AppModel', 'Model');

class FundCluster extends AppModel {

	public $actsAs = array('Containable');

	public function getAllFundclusters($conditions=array()) {

    $search = @$conditions['search'];

    return "SELECT

        FundCluster.*

      FROM

        fund_clusters as FundCluster 

      WHERE

        FundCluster.visible = true AND

        (

          FundCluster.name    LIKE  '%$search%'

        )

      GROUP BY 

        FundCluster.name

      ORDER BY

        FundCluster.name ASC
        
    ";

  }

  public function countAllFundclusters($conditions=array()) {

    $search = @$conditions['search'];

    return "SELECT

       count(*) as total

      FROM

        fund_clusters as FundCluster 

      WHERE

        FundCluster.visible = true AND

        (

          FundCluster.name    LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllFundclusters($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllFundclusters($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }
}