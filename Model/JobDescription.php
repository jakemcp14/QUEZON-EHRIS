<?php

class JobDescription extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PlantillaPosition' => array(

      'foreignKey' => 'position_id'

    ),

    'PlantillaOffice' => array(

      'foreignKey' => 'position_id'

    )

  );

  public $hasMany = array(

    'JobDescriptionSub' => array(

      'foreignKey' => 'job_description_id'

    ),

  );

  public function getAllJob($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "

      SELECT

        JobDescription.*,

        PlantillaPosition.name,

        PlantillaOffice.name as organizational_unit

      FROM

        job_descriptions as JobDescription LEFT JOIN

        plantilla_positions as PlantillaPosition ON JobDescription.position_id = PlantillaPosition.id LEFT JOIN

        (

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE 

            PlantillaOffice.visible = true

        ) as PlantillaOffice ON PlantillaOffice.id = JobDescription.organizational_unit_id LEFT JOIN

        (

          SELECT

            JobDescriptionSub.*

          FROM

            job_description_subs as JobDescriptionSub

          WHERE 

            JobDescriptionSub.visible = true

        ) as JobDescriptionSub ON JobDescriptionSub.job_description_id = JobDescription.id

      WHERE

        PlantillaPosition.visible = true AND
        
        JobDescription.visible = true $date $position_id $office_id AND

        (

          JobDescription.reference LIKE '%$search%' OR 

          JobDescription.date LIKE '%$search%' OR 

          JobDescriptionSub.job_description LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR 

          PlantillaOffice.name LIKE '%$search%' 

        )

      GROUP BY

        JobDescription.id

      ORDER BY

        JobDescription.reference ASC

    ";

  }

  public function countAllJob($conditions = array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    $position_id = @$conditions['position_id'];

    $office_id = @$conditions['office_id'];

    return "SELECT count(*) as total FROM(

      SELECT

        JobDescription.id

      FROM

        job_descriptions as JobDescription LEFT JOIN

        plantilla_positions as PlantillaPosition ON JobDescription.position_id = PlantillaPosition.id LEFT JOIN

        (

          SELECT

            PlantillaOffice.*

          FROM

            plantilla_offices as PlantillaOffice

          WHERE 

            PlantillaOffice.visible = true

        ) as PlantillaOffice ON PlantillaOffice.id = JobDescription.organizational_unit_id LEFT JOIN

        (

          SELECT

            JobDescriptionSub.*

          FROM

            job_description_subs as JobDescriptionSub

          WHERE 

            JobDescriptionSub.visible = true

        ) as JobDescriptionSub ON JobDescriptionSub.job_description_id = JobDescription.id

      WHERE

        PlantillaPosition.visible = true AND
        
        JobDescription.visible = true $date $position_id $office_id AND

        (

          JobDescription.reference LIKE '%$search%' OR 

          JobDescription.date LIKE '%$search%' OR 

          JobDescriptionSub.job_description LIKE '%$search%' OR 

          PlantillaPosition.name LIKE '%$search%' OR 

          PlantillaOffice.name LIKE '%$search%' 

        )

      GROUP BY

        JobDescription.id

      ORDER BY

        JobDescription.id DESC

    ) as JobDescription ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllJob($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllJob($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}