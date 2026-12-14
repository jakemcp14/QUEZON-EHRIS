<?php
class NationalAward extends AppModel {

  public $actsAs = array('Containable');

  public $hasMany = array(

    'NationalAwardImage' => array(

      'foreignKey' => 'nationalaward_id'

    ),

    'NationalAwardRequirement' => array(

      'foreignKey' => 'award_id'

    ),

    'NationalAwardNominationSub' => array(

      'foreignKey' => 'award_id'

    ),

    'NationalAwardReward' => array(

      'foreignKey' => 'award_id'

    ),

  );

  public function getAllAward($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        NationalAward.*

      FROM

        national_awards as NationalAward 

      WHERE

        NationalAward.visible = true $date AND

        (

          NationalAward.type LIKE '%$search%' OR

          NationalAward.code LIKE '%$search%' OR

          NationalAward.description LIKE '%$search%'
        
        )

      ORDER BY

        NationalAward.code DESC
    ";

  }

  public function countAllAward($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        national_awards as NationalAward 

      WHERE

        NationalAward.visible = true $date AND

        (

          NationalAward.type LIKE '%$search%' OR

          NationalAward.code LIKE '%$search%' OR

          NationalAward.description LIKE '%$search%'
        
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