<?php

class NationalAwardBeneficiary extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey'    => 'nominated_by_id'

    ),

    'NationalAward' => array(

      'foreignKey'    => 'national_award_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

  );

  public $hasMany = array(

    'NationalAwardBeneficiarySub'  => array(

      'foreignKey'  => 'beneficiary_id'

    ),

  );

  public function getAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        NationalAwardBeneficiary.*,

        PlantillaOffice.name,

        NationalAward.type

      FROM

        national_award_beneficiaries as NationalAwardBeneficiary LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = NationalAwardBeneficiary.officeId LEFT JOIN

        national_awards as NationalAward ON NationalAward.id = NationalAwardBeneficiary.national_award_id

      WHERE

        NationalAwardBeneficiary.visible = true $date AND

        PlantillaOffice.visible = true AND

        NationalAward.visible = true AND

        (

          NationalAwardBeneficiary.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          NationalAward.type LIKE '%$search%'

        ) 

      GROUP BY

        NationalAwardBeneficiary.id

      ORDER BY

        NationalAwardBeneficiary.reference DESC

    ";

  }

  public function countAllData($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        NationalAwardBeneficiary.id

      FROM

        national_award_beneficiaries as NationalAwardBeneficiary LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = NationalAwardBeneficiary.officeId LEFT JOIN

        national_awards as NationalAward ON NationalAward.id = NationalAwardBeneficiary.national_award_id

      WHERE

        NationalAwardBeneficiary.visible = true $date AND

        PlantillaOffice.visible = true AND

        NationalAward.visible = true AND

        (

          NationalAwardBeneficiary.reference LIKE '%$search%' OR

          PlantillaOffice.name LIKE '%$search%' OR

          NationalAward.type LIKE '%$search%'

        ) 

      GROUP BY

        NationalAwardBeneficiary.id

    ) as NationalAwardBeneficiary ";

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