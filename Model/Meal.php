<?php
class Meal extends AppModel {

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

    'MealPayment'  =>  array(

      'foreignKey' => 'meal_id'

    )

  );  

   public function getAllMeal($conditions=array()){

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        Meal.id,

        Meal.amount,

        Meal.date,

        Meal.type,

        MealPayment.payAmount,

        Employee.full_name,

        Labor.full_name

      FROM

        meals as Meal LEFT JOIN 

        (

          SELECT 

            MealPayment.meal_id,

            SUM(IFNULL(MealPayment.payAmount,0)) as payAmount 

          FROM 

            meal_payments as MealPayment 

          WHERE 

            MealPayment.visible = true 

          GROUP BY MealPayment.meal_id

        ) as MealPayment on MealPayment.meal_id = Meal.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = Meal.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = Meal.labor_id

      WHERE

        Meal.visible = true $date  AND

        (

          IFNULL(Employee.full_name,'') LIKE  '%$search%' OR

          IFNULL(Labor.full_name,'') LIKE  '%$search%'

        )

      ORDER by

        Meal.date ASC
        
    ";

  }

  public function countAllMeal($conditions = array()) {

    $date = @$conditions['date'];

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        meals as Meal LEFT JOIN 

        (

          SELECT 

            MealPayment.meal_id,

            SUM(IFNULL(MealPayment.payAmount,0)) as payAmount 

          FROM 

            meal_payments as MealPayment 

          WHERE 

            MealPayment.visible = true 

          GROUP BY MealPayment.meal_id

        ) as MealPayment on MealPayment.meal_id = Meal.id LEFT JOIN

        (

          SELECT 

            Employee.id,

            CONCAT(Employee.lastName, ' , ', Employee.firstName,'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name

          FROM

            employees as Employee

          WHERE

            Employee.visible = true
        
        )as Employee ON Employee.id = Meal.employee_id LEFT JOIN

        (

          SELECT 

            Labor.id,

            CONCAT(Labor.lastName, ' , ', Labor.firstName,'', IFNULL(CONCAT(' ',Labor.middleName), '')) as full_name

          FROM

            labors as Labor

          WHERE

            Labor.visible = true
        
        )as Labor ON Labor.id = Meal.labor_id

      WHERE

        Meal.visible = true $date  AND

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

    $sql .= $this->getAllMeal($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllMeal($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}