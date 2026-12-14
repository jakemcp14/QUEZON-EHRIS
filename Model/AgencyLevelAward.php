<?php
class AgencyLevelAward extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'AgencyLevelRewardImage' => array(

      'foreignKey' => 'agencylevelreward_id'

    ),

    'AgencyLevelAwardSub' => array(

      'foreignKey' => 'award_id'

    ),

    'AgencyLevelAwardRequirement' => array(

      'foreignKey' => 'award_id'

    ),

    'AgencyLevelAwardReward' => array(

      'foreignKey' => 'award_id'

    ),

    'AgencyLevelAwardNominationSub' => array(

      'foreignKey' => 'award_id'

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

  public function getAllAward($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        AgencyLevelAward.*

      FROM

        agency_level_awards as AgencyLevelAward

      WHERE

        AgencyLevelAward.visible = true $date AND

        (

          AgencyLevelAward.type LIKE '%$search%' OR

          AgencyLevelAward.code LIKE '%$search%' OR

          AgencyLevelAward.description LIKE '%$search%'
        
        )

      ORDER BY

        AgencyLevelAward.code DESC
    ";

  }

  public function countAllAward($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        agency_level_awards as AgencyLevelAward

      WHERE

        AgencyLevelAward.visible = true $date AND

        (

          AgencyLevelAward.type LIKE '%$search%' OR

          AgencyLevelAward.code LIKE '%$search%' OR

          AgencyLevelAward.description LIKE '%$search%'
        
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAward($extra['extra']['conditions']);
   
    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAward($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }
}