<?php

class OtherIncomeRegistry extends AppModel {

  public $actsAs = array('Containable');

  public $useTable = 'other_income_registries';

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'OtherIncomeRegistrySub' => array(

      'foreignKey' => 'income_id'

    ),

  );

  public function __construct($id = false, $table = null, $ds = null) {
    parent::__construct($id, $table, $ds);

    try {
      $db = $this->getDataSource();
      $sources = (array)$db->listSources();
      if (!in_array($this->useTable, $sources)) {
        $prefix = '';
        if (!empty($db->config['prefix'])) {
          $prefix = $db->config['prefix'];
        }
        $prefixed = $prefix . $this->useTable;
        if (in_array($prefixed, $sources)) {
          $this->useTable = $prefixed;
        }
      }
    } catch (Exception $e) {
      // ignore - datasource not available at construction time in some environments
    }
  }

  public function getAllIncome($conditions=array()) {

    $search = strtolower(@$conditions['search']);

    $date = @$conditions['date'];

    return "

      SELECT

        OtherIncomeRegistry.*

      FROM

        other_income_registries as OtherIncomeRegistry 

      WHERE

        OtherIncomeRegistry.visible = true $date AND

        (

          OtherIncomeRegistry.code LIKE '%$search%' OR

          OtherIncomeRegistry.employeeNumber LIKE '%$search%' OR

          OtherIncomeRegistry.employee_name LIKE '%$search%' OR 

          OtherIncomeRegistry.date LIKE '%$search%' OR 

          OtherIncomeRegistry.remarks LIKE '%$search%'

        )

      ORDER BY

        OtherIncomeRegistry.id DESC

    ";

  }

  public function countAllIncome($conditions = array()) {

    $date = @$conditions['date'];

    $search = strtolower(@$conditions['search']);

    return "

      SELECT

        count(*) as total

      FROM

        other_income_registries as OtherIncomeRegistry 

      WHERE

        OtherIncomeRegistry.visible = true $date AND

        (

          OtherIncomeRegistry.code LIKE '%$search%' OR

          OtherIncomeRegistry.employeeNumber LIKE '%$search%' OR

          OtherIncomeRegistry.employee_name LIKE '%$search%' OR 

          OtherIncomeRegistry.date LIKE '%$search%' OR 

          OtherIncomeRegistry.remarks LIKE '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllIncome($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllIncome($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];

  }

}