<?php
class Incentive extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'IncentiveImage' => array(

      'foreignKey' => 'incentiveImage_id'

    ),

    'IncentiveSub' => array(

      'foreignKey' => 'incentive_id'

    ),

    'IncentiveRequirement' => array(

      'foreignKey' => 'incentive_id'

    ),

    'IncentiveReward' => array(

      'foreignKey' => 'incentive_id'

    ),

    'IncentiveNominationSub' => array(

      'foreignKey' => 'incentive_id'

    ),

  );

  public $belongsTo = array(

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'Employee' => array(

      'foreignKey' => 'nominated_by_id'

    ),

  );

  public function getAllIncentive($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        Incentive.*

      FROM

        incentives as Incentive

      WHERE

        Incentive.visible = true $date AND

        (

          Incentive.type LIKE '%$search%' OR

          Incentive.code LIKE '%$search%' OR

          Incentive.description LIKE '%$search%'
        
        )

      ORDER BY

        Incentive.code DESC
    ";

  }

  public function countAllIncentive($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        incentives as Incentive

      WHERE

        Incentive.visible = true $date AND

        (

          Incentive.type LIKE '%$search%' OR

          Incentive.code LIKE '%$search%' OR

          Incentive.description LIKE '%$search%'
        
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllIncentive($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllIncentive($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}