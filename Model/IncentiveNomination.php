<?php

class IncentiveNomination extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Incentive' => array(

      'foreignKey' => 'incentive_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'Employee' => array(

      'foreignKey' => 'nominated_by_id'

    ),

  );

  public $hasMany = array(

    'IncentiveNominationSub'  => array(

      'foreignKey'  => 'nomination_id'

    ),

    'IncentiveNominationRequirement'  => array(

      'foreignKey'  => 'incentive_id'

    ),

    'IncentiveNominationReward'  => array(

      'foreignKey'  => 'incentive_id'

    ),

  );

  public function getAllNomination($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        IncentiveNomination.*,

        Incentive.type,

        Incentive.date_from,

        Incentive.date_to,

        PlantillaOffice.name

      FROM

        incentive_nominations as IncentiveNomination LEFT JOIN

        incentives as Incentive ON Incentive.id = IncentiveNomination.incentive_id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = IncentiveNomination.officeId 

      WHERE

        IncentiveNomination.visible = true $date AND

        Incentive.visible = true AND

        (

          IncentiveNomination.reference LIKE '%$search%'

        ) 

      GROUP BY

        IncentiveNomination.id

      ORDER BY

        IncentiveNomination.reference DESC

    ";

  }

  public function countAllNomination($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        IncentiveNomination.id

      FROM

        incentive_nominations as IncentiveNomination LEFT JOIN

        incentives as Incentive ON Incentive.id = IncentiveNomination.incentive_id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = IncentiveNomination.officeId 

      WHERE

        IncentiveNomination.visible = true $date AND

        Incentive.visible = true AND

        (

          IncentiveNomination.reference LIKE '%$search%'

        ) 

      GROUP BY

        IncentiveNomination.id

    ) as IncentiveNomination ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllNomination($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllNomination($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}