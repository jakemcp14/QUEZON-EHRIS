<?php 
class ValesController extends AppController {
  
  public $uses  = array('CashAdvance','Vale','Meal','ValePayment');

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

      $conditions['date'] = " AND DATE(Vale.date) = '$search_date'"; 

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Vale.date) >= '$start' AND DATE(Vale.date) <= '$end'";

    } 

    $this->paginate = array('Vale'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Vale');  

    $total = $this->Vale->query("

      SELECT

        SUM(Vale.amount) as total_amount,

        SUM(ValePayment.payAmount) as total_deduct,

        SUM(Vale.amount) - sum(ValePayment.payAmount) as total_balance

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

          GROUP BY 

            ValePayment.vale_id

        ) as ValePayment on ValePayment.vale_id = Vale.id

      WHERE 

        Vale.visible = true
          
    "); 

    $grand_total['amount'] = $total[0][0]['total_amount'];

    $grand_total['deduct'] = $total[0][0]['total_deduct'];

    $grand_total['balance'] = $total[0][0]['total_balance'];

    $advances = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data) {

        $deduct = 0;

        $deduct += $data['ValePayment']['payAmount'];

        $advances[] = array(

          'id'        => $data['Vale']['id'],

          'employee'  => !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'],

          'amount'    => $data['Vale']['amount'],

          'deduct'  => $data['ValePayment']['payAmount'],

          'balance'   => $data['Vale']['amount'] - $deduct,

          'date'      => date('m/d/Y',strtotime($data['Vale']['date'])),

        );
      
      }

    }

    $response = array(

      'ok'        =>true,

      'msg'       => 'Index',

      'total'     => $grand_total,

      'data'      => $advances,

      'paginator' => $this->request->params['paging']['Vale']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

    return $response['data'];
      
  }
    
  public function add(){

    $data = $this->request->data;
  
    if ($this->Vale->save($this->request->data['Vale'])) {

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vale', 'Add');

    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not Saved!',

        'data'=>  $this->request->data,

      );        
      
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $data = $this->Vale->find('first', array(

      'contain' => array(

        'ValePayment' => array(

          'conditions' => array(

            'ValePayment.visible' => true,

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

        'Vale.visible' => true,

        'Vale.id' => $id

      )

    ));

    $data['Vale']['employee'] = !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'];

    $data['Vale']['totalPaid'] = 0;

    if(!empty($data['ValePayment'])){

      foreach($data['ValePayment'] as $payment){

        $data['Vale']['totalPaid'] += $payment['payAmount'];

      }

    }

    $data['Vale']['date'] = isset($data['Vale']['date']) ? fdate($data['Vale']['date'],'m/d/Y') : null;

    $data['Vale']['balance'] = (float)($data['Vale']['amount']) - (float)($data['Vale']['totalPaid']);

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

    $this->request->data['Vale']['date'] = date('Y-m-d', strtotime($this->request->data['Vale']['date']));

    if ($this->Vale->save($this->request->data['Vale'])) {

    
      $response = array(

        'ok'  => true,

        'msg' => 'Updated!',

        'data' =>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vale', 'Edit'); 

    } else{

      $response = array(

        'ok'  =>false,

        'msg'=>'not Updated!',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'
      
    ));
    
  }  
  
  public function api_delete($id = null){

    if($this->Vale->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vale', 'Delete'); 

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


  public function api_ValePayment() {

    $this->request->data['ValePayment']['vale_id'] = $this->request->data['vale_id'];

    $this->request->data['ValePayment']['payAmount'] = $this->request->data['payAmount'];

    $this->request->data['ValePayment']['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'].'-16' : $this->request->data['payMonth'].'-01';

    $this->request->data['ValePayment']['payPeriod'] = $this->request->data['payPeriod'];

    $this->request->data['ValePayment']['date_paid'] = $this->request->data['date_paid'];

    if ($this->ValePayment->save($this->request->data['ValePayment'])) {

      $response = array(

        'ok'  => true,

        'msg' =>'Vale Payment Added!',

        'data' => $this->request->data,

        'date' => $this->request->data['payMonth'].'-01'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vale Payment', 'Add');

    } else{

      $response = array(

        'ok'  =>false,

        'msg'=>'Cannot Pay!',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

      
    ));

  }

  public function api_ValePaymentDelete($id = null){

    if($this->ValePayment->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Payment Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vale Payment', 'Delete');  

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

    $data = $this->request->data;  

    if ($this->Vale->save($data)) {

      $advanceId = $this->Vale->getLastInsertId();

      $pay['vale_id'] = $advanceId;

      $pay['payAmount'] = $data['payAmount'];

      $pay['payMonth'] = $data['payPeriod'] == 'second' ? $data['payMonth'].'-16' : $data['payMonth'].'-01';

      $pay['payPeriod'] = $data['payPeriod'];

      $pay['date_paid'] = $data['date_paid'];

      $this->Vale->ValePayment->save($pay); 

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Vale', 'Add-Pay');

    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not Saved!',

        'data'=>  $this->request->data,

      );        
      
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}