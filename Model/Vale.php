<?php
class Vale extends AppModel {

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

    'ValePayment'  =>  array(

      'foreignKey' => 'vale_id'

    )

  );   
  
  public function getAllVale($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Vale.id,

        Vale.amount,

        Vale.date,

        ValePayment.payAmount,

        Employee.full_name,

        Labor.full_name

      FROM

        vales as Vale LEFT JOIN 

        (

          SELECT 

            ValePayment.vale_id,

            SUM(IFNULL(ValePayment.payAmount,0)) as payAmount 

          FROM 

            vale_payments as ValePayment 

          WHERE 

            ValePayment.visible = true 

          GROUP BY ValePayment.vale_id

        ) as ValePayment on ValePayment.vale_id = Vale.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = Vale.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = Vale.labor_id

      WHERE

        Vale.visible = true $date  AND

        (

          IFNULL(Employee.full_name,'') LIKE  '%$search%' OR

          IFNULL(Labor.full_name,'') LIKE  '%$search%'

        )

      ORDER by

        Vale.date ASC
        
    ";

  }

  public function countAllVale($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        vales as Vale LEFT JOIN 

        (

          SELECT 

            ValePayment.vale_id,

            SUM(IFNULL(ValePayment.payAmount,0)) as payAmount 

          FROM 

            vale_payments as ValePayment 

          WHERE 

            ValePayment.visible = true 

          GROUP BY ValePayment.vale_id

        ) as ValePayment on ValePayment.vale_id = Vale.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = Vale.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = Vale.labor_id

      WHERE

        Vale.visible = true $date  AND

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

    $sql .= $this->getAllVale($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllVale($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}