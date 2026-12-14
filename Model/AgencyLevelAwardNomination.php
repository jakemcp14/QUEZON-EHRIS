<?php

class AgencyLevelAwardNomination extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'AgencyLevelAward' => array(

      'foreignKey' => 'award_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'Employee' => array(

      'foreignKey' => 'nominated_by_id'

    ),

  );

  public $hasMany = array(

    'AgencyLevelAwardNominationSub'  => array(

      'foreignKey'  => 'nomination_id'

    ),

    'AgencyLevelAwardNominationRequirement'  => array(

      'foreignKey'  => 'nomination_id'

    ),

    'AgencyLevelAwardNominationReward'  => array(

      'foreignKey'  => 'nomination_id'

    ),

  );

  public function getAllNomination($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        AgencyLevelAwardNomination.*,

        AgencyLevelAward.type,

        AgencyLevelAward.date_from,

        AgencyLevelAward.date_to,

        PlantillaOffice.name

      FROM

        agency_level_award_nominations as AgencyLevelAwardNomination LEFT JOIN

        agency_level_awards as AgencyLevelAward ON AgencyLevelAward.id = AgencyLevelAwardNomination.award_id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = AgencyLevelAwardNomination.officeId 

      WHERE

        AgencyLevelAwardNomination.visible = true $date AND

        AgencyLevelAward.visible = true AND

        (

          AgencyLevelAwardNomination.reference LIKE '%$search%'

        ) 

      GROUP BY

        AgencyLevelAwardNomination.id

      ORDER BY

        AgencyLevelAwardNomination.reference DESC

    ";

  }

  public function countAllNomination($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        AgencyLevelAwardNomination.id

      FROM

        agency_level_award_nominations as AgencyLevelAwardNomination LEFT JOIN

        agency_level_awards as AgencyLevelAward ON AgencyLevelAward.id = AgencyLevelAwardNomination.award_id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = AgencyLevelAwardNomination.officeId 

      WHERE

        AgencyLevelAwardNomination.visible = true $date AND

        AgencyLevelAward.visible = true AND

        (

          AgencyLevelAwardNomination.reference LIKE '%$search%'

        )

      GROUP BY

        AgencyLevelAwardNomination.id

    ) as AgencyLevelAwardNomination ";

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