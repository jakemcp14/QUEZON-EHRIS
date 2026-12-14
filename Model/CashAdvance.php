<?php
class CashAdvance extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(
    'Employee'  =>  array(
      'foreignKey' => 'employee_id'
    ),
    'Project'=> array (
      'foreignKey' => 'project_id'
    ),
    'Labor'  =>  array(
      'foreignKey' => 'labor_id'
    ),      
  );

   public $hasMany = array(
    'CashAdvancePayment'  =>  array(
      'foreignKey' => 'cash_advanceId'
    )
  );
   
  public function getAllCashAdvance($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        CashAdvance.id,

        CashAdvance.amount,

        CashAdvance.deduct,

        CashAdvance.date,

        CashAdvance.type,

        CashAdvancePayment.payAmount,

        Employee.full_name,

        Labor.full_name

      FROM

        cash_advances as CashAdvance LEFT JOIN 

        (

          SELECT 

            CashAdvancePayment.cash_advanceId,

            SUM(IFNULL(CashAdvancePayment.payAmount,0)) as payAmount 

          FROM 

            cash_advance_payments as CashAdvancePayment 

          WHERE 

            CashAdvancePayment.visible = true 

          GROUP BY CashAdvancePayment.cash_advanceId

        ) as CashAdvancePayment on CashAdvancePayment.cash_advanceId = CashAdvance.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = CashAdvance.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = CashAdvance.labor_id

      WHERE

        CashAdvance.visible = true $date  AND

        (

          IFNULL(Employee.full_name,'') LIKE  '%$search%' OR

          IFNULL(Labor.full_name,'') LIKE  '%$search%'

        )

      ORDER by

        CashAdvance.date ASC
        
    ";

  }

  public function countAllCashAdvance($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        cash_advances as CashAdvance LEFT JOIN 

        (

          SELECT 

            CashAdvancePayment.cash_advanceId,

            SUM(IFNULL(CashAdvancePayment.payAmount,0)) as payAmount 

          FROM 

            cash_advance_payments as CashAdvancePayment 

          WHERE 

            CashAdvancePayment.visible = true 

          GROUP BY CashAdvancePayment.cash_advanceId

        ) as CashAdvancePayment on CashAdvancePayment.cash_advanceId = CashAdvance.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = CashAdvance.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = CashAdvance.labor_id

      WHERE

        CashAdvance.visible = true $date AND

        (

          IFNULL(Employee.full_name,'') LIKE  '%$search%' OR

          IFNULL(Labor.full_name,'') LIKE  '%$search%'

        )
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCashAdvance($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCashAdvance($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}