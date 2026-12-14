<?php

class TrainingActivity extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'TrainingRecomendation'  => array(

      'foreignKey'  => 'tr_id'

    )

  );

  public $hasMany = array(

    'TrainingActivitySub'  => array(

      'foreignKey'  => 'ta_id'

    )

  );

  public function getAllTraining($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT

        TrainingActivity.*,

        TrainingRecomendation.*,

        TrainingTitle.*

      FROM

        training_activities as TrainingActivity LEFT JOIN

        training_recomendations as TrainingRecomendation ON TrainingActivity.tr_id = TrainingRecomendation.id LEFT JOIN

        training_titles as TrainingTitle ON TrainingRecomendation.TrainingTitleId = TrainingTitle.id

      WHERE

        TrainingTitle.visible = true AND

        TrainingRecomendation.visible = true AND

        TrainingActivity.visible = true $condition AND

        (

          TrainingActivity.reference LIKE '%$search%' OR

          TrainingTitle.training_title LIKE '%$search%'

        )

      GROUP BY

        TrainingActivity.id

      ORDER BY

        TrainingActivity.reference DESC

    ";

  }

  public function countAllTraining($conditions=array()) {

    $condition = @$conditions['date'];

    $search = addslashes(@$conditions['search']);

    return "SELECT count(*) as total FROM(

      SELECT

        TrainingActivity.id

      FROM

        training_activities as TrainingActivity LEFT JOIN

        training_recomendations as TrainingRecomendation ON TrainingActivity.tr_id = TrainingRecomendation.id LEFT JOIN

        training_titles as TrainingTitle ON TrainingRecomendation.TrainingTitleId = TrainingTitle.id

      WHERE

        TrainingTitle.visible = true AND

        TrainingRecomendation.visible = true AND

        TrainingActivity.visible = true $condition AND

        (

          TrainingActivity.reference LIKE '%$search%' OR

          TrainingTitle.training_title LIKE '%$search%'

        )

      GROUP BY

        TrainingActivity.id

    ) as TrainingActivity ";

  }

    public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTraining($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTraining($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}