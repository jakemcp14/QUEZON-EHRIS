<?php

class NationalAwardNomination extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'NationalAward' => array(

      'foreignKey' => 'national_award_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'officeId'

    ),

    'Employee' => array(

      'foreignKey' => 'nominated_by_id'

    ),

  );

  public $hasMany = array(

    'NationalAwardNominationSub'  => array(

      'foreignKey'  => 'nomination_id'

    ),

    'NationalAwardNominationRequirement'  => array(

      'foreignKey'  => 'nomination_id'

    ),

    'NationalAwardNominationReward'  => array(

      'foreignKey'  => 'nomination_id'

    ),

  );

  public function getAllNomination($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        NationalAwardNomination.*,

        NationalAward.type,

        NationalAward.date_from,

        NationalAward.date_to,

        PlantillaOffice.name

      FROM

        national_award_nominations as NationalAwardNomination LEFT JOIN

        national_awards as NationalAward ON NationalAward.id = NationalAwardNomination.national_award_id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = NationalAwardNomination.officeId 

      WHERE

        NationalAwardNomination.visible = true $date AND

        NationalAward.visible = true AND

        (

          NationalAwardNomination.reference LIKE '%$search%'

        ) 

      GROUP BY

        NationalAwardNomination.id

      ORDER BY

        NationalAwardNomination.reference DESC

    ";

  }

  public function countAllNomination($conditions=array()) {

    $date = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        NationalAwardNomination.id

      FROM

        national_award_nominations as NationalAwardNomination LEFT JOIN

        national_awards as NationalAward ON NationalAward.id = NationalAwardNomination.national_award_id LEFT JOIN

        plantilla_offices as PlantillaOffice ON PlantillaOffice.id = NationalAwardNomination.officeId 

      WHERE

        NationalAwardNomination.visible = true $date AND

        NationalAward.visible = true AND

        (

          NationalAwardNomination.reference LIKE '%$search%'

        ) 

      GROUP BY

        NationalAwardNomination.id

    ) as NationalAwardNomination ";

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