<?php
class Store extends AppModel {

   public $actsAs = array('Containable');

   public $belongsTo = array(

    'Employee'  =>  array(

      'foreignKey' => 'employee_id'

    ),

    'Labor'  =>  array(

      'foreignKey' => 'labor_id'

    ),    

  );

  public $hasMany = array(

    'StorePayment'  =>  array(

      'foreignKey' => 'store_id'

    )

  );   
   
  public function getAllStore($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Store.id,

        Store.amount,

        Store.date,

        Store.type,

        StorePayment.payAmount,

        Employee.full_name,

        Labor.full_name

      FROM

        stores as Store LEFT JOIN 

        (

          SELECT 

            StorePayment.store_id,

            SUM(IFNULL(StorePayment.payAmount,0)) as payAmount 

          FROM 

            store_payments as StorePayment 

          WHERE 

            StorePayment.visible = true 

          GROUP BY StorePayment.store_id

        ) as StorePayment on StorePayment.store_id = Store.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = Store.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = Store.labor_id

      WHERE

        Store.visible = true $date  AND

        (

          IFNULL(Employee.full_name,'') LIKE  '%$search%' OR

          IFNULL(Labor.full_name,'') LIKE  '%$search%'

        )

      ORDER by

        Store.date ASC
        
    ";

  }

  public function countAllStore($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        stores as Store LEFT JOIN 

        (

          SELECT 

            StorePayment.store_id,

            SUM(IFNULL(StorePayment.payAmount,0)) as payAmount 

          FROM 

            store_payments as StorePayment 

          WHERE 

            StorePayment.visible = true 

          GROUP BY StorePayment.store_id

        ) as StorePayment on StorePayment.store_id = Store.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = Store.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = Store.labor_id

      WHERE

        Store.visible = true $date  AND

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

    $sql .= $this->getAllStore($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStore($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}