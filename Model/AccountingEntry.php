<?php

App::uses('AppModel', 'Model');

class AccountingEntry extends AppModel {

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

        AccountingEntry.*,

        PayrollGeneration.code

      FROM

        accounting_entries as AccountingEntry LEFT JOIN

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

        ) as PayrollGeneration ON AccountingEntry.pay_gen_id = PayrollGeneration.id

      WHERE

        AccountingEntry.visible = true $date AND

        (

          PayrollGeneration.code LIKE '%$search%' OR

          AccountingEntry.code LIKE '%$search%' OR

          AccountingEntry.date LIKE '%$search%' OR

          AccountingEntry.amount LIKE '%$search%' OR

          AccountingEntry.explanation LIKE '%$search%' OR

          AccountingEntry.type_of_remmitance LIKE '%$search%' OR

          AccountingEntry.name LIKE '%$search%'

        )

      GROUP BY

        AccountingEntry.id

      ORDER BY

        AccountingEntry.date DESC,

        AccountingEntry.id DESC

    ";

  }

  public function countAllAccount($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "

      SELECT count(*) as total FROM(

        SELECT

          AccountingEntry.id

        FROM

          accounting_entries as AccountingEntry LEFT JOIN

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

          ) as PayrollGeneration ON AccountingEntry.pay_gen_id = PayrollGeneration.id

        WHERE

          AccountingEntry.visible = true $date AND

          (

            PayrollGeneration.code LIKE '%$search%' OR

            AccountingEntry.code LIKE '%$search%' OR

            AccountingEntry.date LIKE '%$search%' OR

            AccountingEntry.amount LIKE '%$search%' OR

            AccountingEntry.explanation LIKE '%$search%' OR

          AccountingEntry.type_of_remmitance LIKE '%$search%' OR

            AccountingEntry.name LIKE '%$search%'

          )

        GROUP BY

          AccountingEntry.id

    ) as AccountingEntry ";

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

