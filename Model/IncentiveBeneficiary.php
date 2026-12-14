<?php

class IncentiveBeneficiary extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey'    => 'nominated_by_id'

    ),

    'IncentiveNomination' => array(

      'foreignKey'    => 'nomination_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

  );

  public $hasMany = array(

    'IncentiveBeneficiarySub'  => array(

      'foreignKey'  => 'beneficiary_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        IncentiveBeneficiary.*,

        PlantillaOffice.name,

        Incentive.type

      FROM

        incentive_beneficiaries as IncentiveBeneficiary LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = IncentiveBeneficiary.officeId LEFT JOIN

        incentives as Incentive ON Incentive.id = IncentiveBeneficiary.nomination_id

      WHERE

        IncentiveBeneficiary.visible = true $date AND

        PlantillaOffice.visible = true AND

        Incentive.visible = true AND

        (

          IncentiveBeneficiary.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          Incentive.type LIKE '%$search%'

        ) 

      GROUP BY

        IncentiveBeneficiary.id

      ORDER BY

        IncentiveBeneficiary.reference DESC

    ";

  }

  public function countAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        IncentiveBeneficiary.id

      FROM

        incentive_beneficiaries as IncentiveBeneficiary LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = IncentiveBeneficiary.officeId LEFT JOIN

        incentives as Incentive ON Incentive.id = IncentiveBeneficiary.nomination_id

      WHERE

        IncentiveBeneficiary.visible = true $date AND

        PlantillaOffice.visible = true AND

        Incentive.visible = true AND

        (

          IncentiveBeneficiary.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          Incentive.type LIKE '%$search%'

        ) 

      GROUP BY

        IncentiveBeneficiary.id

    ) as IncentiveBeneficiary ";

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