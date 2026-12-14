<?php

class PayType extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'TypeOfAllowance' => array(

      'foreignKey' => 'type_id'

    ),

  );

  public function getAllPayType($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        PayType.*,

        (CASE WHEN PayType.name = 'ALLOWANCE' THEN TypeOfAllowance.name ELSE  (CASE WHEN PayType.name = 'BONUS' THEN TypeOfBonus.name ELSE TypeOfIncentive.name END) END) as type

      FROM

        pay_types as PayType LEFT JOIN 

        (

          SELECT

            TypeOfAllowance.*

          FROM

            type_of_allowances as TypeOfAllowance

          WHERE 

            TypeOfAllowance.visible = true

        ) as TypeOfAllowance ON TypeOfAllowance.id = PayType.type_id LEFT JOIN 

        (

          SELECT

            TypeOfIncentive.*

          FROM

            type_of_incentives as TypeOfIncentive

          WHERE 

            TypeOfIncentive.visible = true

        ) as TypeOfIncentive ON TypeOfIncentive.id = PayType.type_id LEFT JOIN 

        (

          SELECT

            TypeOfBonus.*

          FROM

            type_of_bonuses as TypeOfBonus

          WHERE 

            TypeOfBonus.visible = true

        ) as TypeOfBonus ON TypeOfBonus.id = PayType.type_id 

      WHERE

        PayType.visible = true  AND

        (

          PayType.name       LIKE  '%$search%' OR

          TypeOfAllowance.name       LIKE  '%$search%'OR

          TypeOfIncentive.name       LIKE  '%$search%'

        )

      ORDER BY 

        PayType.id ASC
        
    ) as PayType ";

  }

  public function countAllPayType($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        PayType.id

      FROM

        pay_types as PayType LEFT JOIN 

        (

          SELECT

            TypeOfAllowance.*

          FROM

            type_of_allowances as TypeOfAllowance

          WHERE 

            TypeOfAllowance.visible = true

        ) as TypeOfAllowance ON TypeOfAllowance.id = PayType.type_id LEFT JOIN 

        (

          SELECT

            TypeOfIncentive.*

          FROM

            type_of_incentives as TypeOfIncentive

          WHERE 

            TypeOfIncentive.visible = true

        ) as TypeOfIncentive ON TypeOfIncentive.id = PayType.type_id LEFT JOIN 

        (

          SELECT

            TypeOfBonus.*

          FROM

            type_of_bonuses as TypeOfBonus

          WHERE 

            TypeOfBonus.visible = true

        ) as TypeOfBonus ON TypeOfBonus.id = PayType.type_id 

      WHERE

        PayType.visible = true  AND

        (

          PayType.name       LIKE  '%$search%' OR

          TypeOfAllowance.name       LIKE  '%$search%'OR

          TypeOfIncentive.name       LIKE  '%$search%'

        )
        
    ) as PayType ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllPayType($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllPayType($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}