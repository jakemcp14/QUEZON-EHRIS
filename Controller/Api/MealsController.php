<?php 
class MealsController extends AppController {
  
  public $uses  = array('CashAdvance','Meal','MealPayment');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
      
    // conditions for viewing

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Meal.date) = '$search_date'"; 

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Meal.date) >= '$start' AND DATE(Meal.date) <= '$end'";

    } 

    $this->paginate = array('Meal'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Meal');  

    $total = $this->Meal->query("

      SELECT

        SUM(Meal.amount) as total_amount,

        SUM(MealPayment.payAmount) as total_deduct,

        SUM(Meal.amount) - sum(MealPayment.payAmount) as total_balance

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

          GROUP BY 

            MealPayment.meal_id

        ) as MealPayment on MealPayment.meal_id = Meal.id

      WHERE 

        Meal.visible = true
          
    "); 

    $grand_total['amount'] = $total[0][0]['total_amount'];

    $grand_total['deduct'] = $total[0][0]['total_deduct'];

    $grand_total['balance'] = $total[0][0]['total_balance'];

    $advances = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data) {

        $deduct = 0;

        $deduct += $data['MealPayment']['payAmount'];

        $advances[] = array(

          'id'        => $data['Meal']['id'],

          'employee'  => !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'],

          'amount'    => $data['Meal']['amount'],

          'deduct'  => $data['MealPayment']['payAmount'],

          'balance'   => $data['Meal']['amount'] - $deduct,

          'date'      => date('m/d/Y',strtotime($data['Meal']['date'])),

          'type'    => $data['Meal']['type'],

        );
      
      }

    }

    $response = array(

      'ok'        =>true,

      'msg'       => 'Index',

      'total'     => $grand_total,

      'data'      => $advances,

      'paginator' => $this->request->params['paging']['Meal']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

    return $response['data'];
      
  }
    
  public function add(){

    $data = $this->request->data;
     
    if ($this->Meal->save($this->request->data['Meal'])) {

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not Saved!',

        'data'=>  $this->request->data,

      );        
      
    }

    $this->set(array(

      'response'  =>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null) {
    
    $data = $this->Meal->find('first', array(

      'contain' => array(

        'MealPayment' => array(

          'conditions' => array(

            'MealPayment.visible' => true,

          ),

        ),

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          )

        ),

        'Labor'  =>  array(

          'conditions'  =>  array(

            'Labor.visible'  => true

          )

        ),              

      ),

      'conditions' => array(

        'Meal.visible' => true,

        'Meal.id' => $id

      )

    ));

    $data['Meal']['employee'] = !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'];

    $data['Meal']['totalPaid'] = 0;

    if(!empty($data['MealPayment'])){

      foreach($data['MealPayment'] as $payment){

        $data['Meal']['totalPaid'] += $payment['payAmount'];

      }

    }

    $data['Meal']['date'] = isset($data['Meal']['date']) ? fdate($data['Meal']['date'],'m/d/Y') : null;

    $data['Meal']['balance'] = (float)($data['Meal']['amount']) - (float)($data['Meal']['totalPaid']);

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  
  }
    
  public function edit($id = null){

    $this->request->data['Meal']['date'] = date('Y-m-d', strtotime($this->request->data['Meal']['date']));

    if ($this->Meal->save($this->request->data['Meal'])) {
    
      $response = array(

        'ok'  => true,

        'msg' => 'Updated!',

        'data' => $this->request->data,
      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Meal', 'Edit'); 

    } else{

      $response = array(

        'ok'  => false,

        'msg' => 'not Updated!',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' =>'response'
      
    ));
    
  }  

  public function api_delete($id = null){

    if($this->Meal->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Deleted!',

        'data'=> $id,

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not Deleted!',

        'data'=> $id,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'
      
    ));
    
  }  

  public function api_MealPayment(){

    $this->request->data['MealPayment']['meal_id'] = $this->request->data['meal_id'];

    $this->request->data['MealPayment']['payAmount'] = $this->request->data['payAmount'];

    $this->request->data['MealPayment']['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'].'-16' : $this->request->data['payMonth'].'-01';

    $this->request->data['MealPayment']['payPeriod'] = $this->request->data['payPeriod'];

    $this->request->data['MealPayment']['date_paid'] = $this->request->data['date_paid'];

    if ($this->MealPayment->save($this->request->data['MealPayment'])) {

      $response = array(

        'ok'  => true,

        'msg' => 'Meal Payment Added!',

        'data' => $this->request->data,

        'date' => $this->request->data['payMonth'].'-01'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Meal Payment', 'Add');

    } else{

      $response = array(

        'ok'  => false,

        'msg' => 'Cannot Pay!',

        'data' => $this->request->data,

      );

    }

    $this->set(array(
    
      'response'=>$response,
    
      '_serialize'=>'response'
      
    ));

  }

  public function api_MealPaymentDelete($id = null){

    if($this->MealPayment->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Payment Deleted!',

        'data'=> $id,

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not Deleted!',

        'data'=> $id,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'
      
    ));

  }    

  public function api_addAndPay() {

    $this->request->data['date'] = isset($this->request->data['date'])? date('Y/m/d', strtotime($this->request->data['date'])):null;

    $data = $this->request->data; 

    if ($this->Meal->save($data)) {

      $advanceId = $this->Meal->getLastInsertId();

      $pay['meal_id'] = $advanceId;

      $pay['payAmount'] = $data['payAmount'];

      $pay['payMonth'] = $data['payPeriod'] == 'second' ? $data['payMonth'].'-16' : $data['payMonth'].'-01';

      $pay['payPeriod'] = $data['payPeriod'];

      $pay['date_paid'] = $data['date_paid'];

      $this->Meal->MealPayment->save($pay); 

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not Saved!',

        'data'=>  $this->request->data,

      );        
      
    }

    $this->set(array(

      'response'  =>$response,

      '_serialize'=>'response'
      
    ));

  }

}