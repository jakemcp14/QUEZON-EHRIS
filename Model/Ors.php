<?php

App::uses('AppModel', 'Model');

class Ors extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'PayrollRequest' => array(

      'foreignKey' => 'pay_gen_id'

    ),

    'PayrollRecord' => array(

      'foreignKey' => 'payroll_record_id'

    )

  );

  public $hasMany = array(

    'AccountingEntrySub'

  );

  public function get($conditions = array(),$sub_conditions = array(),$find='first') {

    $data = $this->find($find,array(

      'contain' => array(

        'AccountingEntrySub' => array('conditions' => $sub_conditions)

      ),

      'conditions' => $conditions

    ));

    return @$data;

  }
  
  public function getAllAccount($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        Ors.*,

        PayrollGeneration.code

      FROM

        ors as Ors LEFT JOIN

        (

          SELECT

            PayrollGeneration.id,

            PayrollRecord.code

          FROM

            payroll_requests as PayrollGeneration LEFT JOIN

            payroll_records as PayrollRecord ON PayrollGeneration.payroll_record_id = PayrollRecord.id

          WHERE

            PayrollRecord.visible = true AND

            PayrollGeneration.visible = true

        ) as PayrollGeneration ON Ors.pay_gen_id = PayrollGeneration.id

      WHERE

        Ors.visible = true $date AND

        (

          PayrollGeneration.code LIKE '%$search%' OR

          Ors.code LIKE '%$search%' OR

          Ors.date LIKE '%$search%' OR

          Ors.amount LIKE '%$search%' OR

          Ors.explanation LIKE '%$search%' OR

          Ors.type_of_remmitance LIKE '%$search%' OR

          Ors.name LIKE '%$search%'

        )

      GROUP BY

        Ors.id

      ORDER BY

        Ors.date DESC,

        Ors.id DESC

    ";

  }

  public function countAllAccount($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT count(*) as total FROM(

      SELECT

        Ors.id

      FROM

        ors as Ors LEFT JOIN

      (

        SELECT

          PayrollGeneration.id,

          PayrollRecord.code

        FROM

          payroll_requests as PayrollGeneration LEFT JOIN

          payroll_records as PayrollRecord ON PayrollGeneration.payroll_record_id = PayrollRecord.id

        WHERE

          PayrollRecord.visible = true AND

          PayrollGeneration.visible = true

      ) as PayrollGeneration ON Ors.pay_gen_id = PayrollGeneration.id

    WHERE

      Ors.visible = true $date AND

      (

        PayrollGeneration.code LIKE '%$search%' OR

        Ors.code LIKE '%$search%' OR

        Ors.date LIKE '%$search%' OR

        Ors.amount LIKE '%$search%' OR

        Ors.explanation LIKE '%$search%' OR

        Ors.type_of_remmitance LIKE '%$search%' OR

        Ors.name LIKE '%$search%'

      )

      GROUP BY

        Ors.id

    ) as Ors ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccount($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccount($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }


}

