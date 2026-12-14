<?php

class Bonus extends AppModel
{

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Employee' => array(

      'foreignKey' => 'employee_id'

    )

  );

  public $hasMany = array(

    'BonusSub' => array(

      'foreignKey' => 'bonus_id'

    ),

  );

  public function getAllBonus($conditions = array())
  {
    $search = strtolower(@$conditions['search']);
    $date = @$conditions['date'];
    $type_id = @$conditions['type_id'];

    // Add type_id condition
    $typeCondition = '';
    if (!empty($type_id)) {
      $typeCondition = " AND BonusSub.type_id = '$type_id'";
    }

    return "
      SELECT
        Bonus.*,
        Employee.employeeNumber,
        CONCAT(Employee.lastName, ', ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,
        IFNULL(BonusSub.bonus,0) as bonus
      FROM
        bonuses as Bonus LEFT JOIN
        employees as Employee ON Bonus.employee_id = Employee.id LEFT JOIN
        (
          SELECT
            BonusSub.bonus_id,
            IFNULL(SUM(BonusSub.amount) + SUM(BonusSub.card_provider),0) as bonus
          FROM
            bonus_subs as BonusSub
          WHERE
            BonusSub.visible = true $typeCondition
          GROUP BY
            BonusSub.bonus_id
        ) as BonusSub ON BonusSub.bonus_id = Bonus.id
      WHERE
        Bonus.visible = true $date AND
        Employee.visible = true AND
        " . (!empty($type_id) ? "EXISTS (
          SELECT 1 FROM bonus_subs as BS 
          WHERE BS.bonus_id = Bonus.id 
          AND BS.visible = true 
          AND BS.type_id = '$type_id'
        ) AND" : "") . "
        (
          Bonus.code LIKE '%$search%' OR
          Employee.employeeNumber LIKE '%$search%' OR
          Bonus.employee_name LIKE '%$search%' OR 
          Bonus.date LIKE '%$search%' OR 
          Bonus.remarks LIKE '%$search%'
        )
      ORDER BY
        Bonus.id DESC
    ";
  }

  public function countAllBonus($conditions = array())
  {
    $date = @$conditions['date'];
    $search = strtolower(@$conditions['search']);
    $type_id = @$conditions['type_id'];

    return "
      SELECT
        count(*) as total
      FROM
        bonuses as Bonus LEFT JOIN
        employees as Employee ON Bonus.employee_id = Employee.id
      WHERE
        Bonus.visible = true $date AND
        Employee.visible = true AND
        " . (!empty($type_id) ? "EXISTS (
          SELECT 1 FROM bonus_subs as BS 
          WHERE BS.bonus_id = Bonus.id 
          AND BS.visible = true 
          AND BS.type_id = '$type_id'
        ) AND" : "") . "
        (
          Bonus.code LIKE '%$search%' OR
          Employee.employeeNumber LIKE '%$search%' OR
          Bonus.employee_name LIKE '%$search%' OR 
          Bonus.date LIKE '%$search%' OR 
          Bonus.remarks LIKE '%$search%'
        )
    ";
  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array())
  {

    $recursive = -1;

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllBonus($extra['extra']['conditions']);

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $result = $this->query($sql);

    return $result;
  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array())
  {

    $sql = '';

    $sql .= $this->countAllBonus($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $result = $this->query($sql);

    return $result[0][0]['total'];
  }
}
