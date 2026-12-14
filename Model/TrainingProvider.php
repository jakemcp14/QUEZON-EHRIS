<?php

class TrainingProvider extends AppModel {



  public $actsAs = array('Containable');

  public $hasOne = array(

    'TrainingRecomendation' => array(

      'foreignKey'     => 'TrainingProviderId'

    )

  );

  public $hasMany = array(

    'TrainingProviderSub' => array(

      'foreignKey' => 'training_provider_id'

    ),

  );


  public function getAllTrainingProvider($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        TrainingProvider.*

      FROM

        training_providers as TrainingProvider

      WHERE

        TrainingProvider.visible = true $condition AND

        (

          TrainingProvider.code LIKE '%$search%' OR

          TrainingProvider.name LIKE '%$search%' OR

          TrainingProvider.address LIKE '%$search%' OR 

          TrainingProvider.website LIKE '%$search%' OR 

          TrainingProvider.date LIKE '%$search%' OR 

          TrainingProvider.remarks LIKE '%$search%'

        )

      ORDER BY

        TrainingProvider.code DESC

    ";

  }

  public function countAllTrainingProvider($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        training_providers as TrainingProvider

      WHERE

        TrainingProvider.visible = true $condition AND

        (

          TrainingProvider.code LIKE '%$search%' OR

          TrainingProvider.name LIKE '%$search%' OR

          TrainingProvider.address LIKE '%$search%' OR 

          TrainingProvider.website LIKE '%$search%' OR 

          TrainingProvider.date LIKE '%$search%' OR 

          TrainingProvider.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTrainingProvider($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTrainingProvider($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}