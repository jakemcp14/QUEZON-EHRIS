<?php

class AgencyLevelAwardBeneficiary extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey'    => 'nominated_by_id'

    ),

    'AgencyLevelAward' => array(

      'foreignKey'    => 'agency_level_award_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

  );

  public $hasMany = array(

    'AgencyLevelAwardBeneficiarySub'  => array(

      'foreignKey'  => 'beneficiary_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        AgencyLevelAwardBeneficiary.*,

        PlantillaOffice.name,

        AgencyLevelAward.type

      FROM

        agency_level_award_beneficiaries as AgencyLevelAwardBeneficiary LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = AgencyLevelAwardBeneficiary.officeId LEFT JOIN

        agency_level_awards as AgencyLevelAward ON AgencyLevelAward.id = AgencyLevelAwardBeneficiary.agency_level_award_id

      WHERE

        AgencyLevelAwardBeneficiary.visible = true $date AND

        PlantillaOffice.visible = true AND

        AgencyLevelAward.visible = true AND

        (

          AgencyLevelAwardBeneficiary.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          AgencyLevelAward.type LIKE '%$search%'

        ) 

      GROUP BY

        AgencyLevelAwardBeneficiary.id

      ORDER BY

        AgencyLevelAwardBeneficiary.reference DESC

    ";

  }

  public function countAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        AgencyLevelAwardBeneficiary.id

      FROM

        agency_level_award_beneficiaries as AgencyLevelAwardBeneficiary LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = AgencyLevelAwardBeneficiary.officeId LEFT JOIN

        agency_level_awards as AgencyLevelAward ON AgencyLevelAward.id = AgencyLevelAwardBeneficiary.agency_level_award_id

      WHERE

        AgencyLevelAwardBeneficiary.visible = true $date AND

        PlantillaOffice.visible = true AND

        AgencyLevelAward.visible = true AND

        (

          AgencyLevelAwardBeneficiary.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          AgencyLevelAward.type LIKE '%$search%'

        ) 

      GROUP BY

        AgencyLevelAwardBeneficiary.id

    ) as AgencyLevelAwardBeneficiary ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllData($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllData($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}