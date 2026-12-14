<?php 
class StoresController extends AppController {
  
  public $uses  = array('CashAdvance','Store','Meal','StorePayment','Store');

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

      $conditions['date'] = " AND DATE(Store.date) = '$search_date'"; 

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Store.date) >= '$start' AND DATE(Store.date) <= '$end'";

    } 

    $this->paginate = array('Store'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Store');  

    $total = $this->Store->query("

      SELECT

        SUM(Store.amount) as total_amount,

        SUM(StorePayment.payAmount) as total_deduct,

        SUM(Store.amount) - sum(StorePayment.payAmount) as total_balance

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

          GROUP BY 

            StorePayment.store_id

        ) as StorePayment on StorePayment.store_id = Store.id

      WHERE 

        Store.visible = true
          
    "); 

    $grand_total['amount'] = $total[0][0]['total_amount'];

    $grand_total['deduct'] = $total[0][0]['total_deduct'];

    $grand_total['balance'] = $total[0][0]['total_balance'];

    $stores = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data) {

        $deduct = 0;

        $deduct += $data['StorePayment']['payAmount'];

        $stores[] = array(

          'id'        => $data['Store']['id'],

          'employee'  => !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'],

          'amount'    => $data['Store']['amount'],

          'deduct'  => $data['StorePayment']['payAmount'],

          'balance'   => $data['Store']['amount'] - $deduct,

          'date'      => date('m/d/Y',strtotime($data['Store']['date'])),

          'type'    => $data['Store']['type'],

        );
      
      }

    }

    $response = array(

      'ok'        =>true,

      'msg'       => 'Index',

      'total'     => $grand_total,

      'data'      => $stores,

      'paginator' => $this->request->params['paging']['Store']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

    return $response['data'];
      
  }
    
  public function add(){

    $data = $this->request->data;

    if ($this->Store->save($this->request->data['Store'])) {

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Store', 'Add');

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
    
    $data = $this->Store->find('first', array(

      'contain' => array(

        'StorePayment' => array(

          'conditions' => array(

            'StorePayment.visible' => true,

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

        'Store.visible' => true,

        'Store.id' => $id

      )

    ));

    $data['Store']['employee'] = !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'];

    $data['Store']['totalPaid'] = 0;

    if(!empty($data['StorePayment'])){

      foreach($data['StorePayment'] as $payment){

        $data['Store']['totalPaid'] += $payment['payAmount'];

      }

    }

    $data['Store']['date'] = isset($data['Store']['date']) ? fdate($data['Store']['date'],'m/d/Y') : null;

    $data['Store']['balance'] = (float)($data['Store']['amount']) - (float)($data['Store']['totalPaid']);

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

    $this->request->data['Store']['date'] = date('Y-m-d', strtotime($this->request->data['Store']['date']));

    if ($this->Store->save($this->request->data['Store'])) {

      $response = array(

        'ok'  => true,

        'msg' => 'Updated!',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Store', 'Edit'); 

    } else{

      $response = array(

        'ok'  => false,
 
        'msg' => 'not Updated!',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'
      
    ));
    
  }  

  public function api_delete($id = null){

    if($this->Store->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Store', 'Delete'); 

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

  public function api_StorePayment(){

    $this->request->data['StorePayment']['store_id'] = $this->request->data['store_id'];

    $this->request->data['StorePayment']['payAmount'] = $this->request->data['payAmount'];

    $this->request->data['StorePayment']['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'].'-16' : $this->request->data['payMonth'].'-01';

    $this->request->data['StorePayment']['payPeriod'] = $this->request->data['payPeriod'];

    $this->request->data['StorePayment']['date_paid'] = $this->request->data['date_paid'];

    if ($this->StorePayment->save($this->request->data['StorePayment'])) {

      $response = array(

        'ok'  => true,

        'msg' => 'Store Payment Added!',

        'data' => $this->request->data,

        'date' => $this->request->data['payMonth'].'-01'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Store Payment', 'Add');

    } else{

      $response = array(

        'ok'  =>false,

        'msg'=>'Cannot Pay!',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

      
    ));

  }

  public function api_StorePaymentDelete($id = null){

    if($this->StorePayment->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Payment Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Store Payment', 'Delete');  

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

    if ($this->Store->save($data)) {

      $advanceId = $this->Store->getLastInsertId();

      $pay['store_id'] = $advanceId;

      $pay['payAmount'] = $data['payAmount'];

      $pay['payMonth'] = $data['payPeriod'] == 'second' ? $data['payMonth'].'-16' : $data['payMonth'].'-01';

      $pay['payPeriod'] = $data['payPeriod'];

      $pay['date_paid'] = $data['date_paid'];

      $this->Store->StorePayment->save($pay); 

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Store', 'Add-Pay');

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