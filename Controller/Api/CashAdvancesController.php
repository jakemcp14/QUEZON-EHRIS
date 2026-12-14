<?php 
class CashAdvancesController extends AppController {
	
  public $uses  = array('CashAdvance','Vale','Meal', 'CashAdvancePayment', 'Employee', 'Labor');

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

		  $conditions['date'] = " AND DATE(CashAdvance.date) = '$search_date'"; 

		}  

		//advance search

		if (isset($this->request->query['startDate'])) {

		  $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

		  $conditions['date'] = " AND DATE(CashAdvance.date) >= '$start' AND DATE(CashAdvance.date) <= '$end'";

		} 

    $this->paginate = array('CashAdvance'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CashAdvance');  

    $total = $this->CashAdvance->query("

      SELECT

        SUM(CashAdvance.amount) as total_amount,

        SUM(CashAdvancePayment.payAmount) as total_deduct,

        SUM(CashAdvance.amount) - sum(CashAdvancePayment.payAmount) as total_balance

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

          GROUP BY 

            CashAdvancePayment.cash_advanceId

        ) as CashAdvancePayment on CashAdvancePayment.cash_advanceId = CashAdvance.id

      WHERE 

        CashAdvance.visible = true
          
    "); 

    $grand_total['amount'] = $total[0][0]['total_amount'];

    $grand_total['deduct'] = $total[0][0]['total_deduct'];

    $grand_total['balance'] = $total[0][0]['total_balance'];

    $advances = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data) {

        $deduct = 0;

        $deduct += $data['CashAdvancePayment']['payAmount'];

        if($deduct>$data['CashAdvance']['amount']){

          $balance = $deduct - $data['CashAdvance']['amount'];

        }

        else{

          $balance = $data['CashAdvance']['amount'] - $deduct;

        }

        $advances[] = array(

          'id'        => $data['CashAdvance']['id'],

          'employee'  => !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'],

          'amount'    => $data['CashAdvance']['amount'],

          'deduct'  => $data['CashAdvancePayment']['payAmount'],

          'balance'   => $balance,

          'date'      => date('m/d/Y',strtotime($data['CashAdvance']['date'])),

          'type'    => $data['CashAdvance']['type'],

        );
      
      }

    }

    $response = array(

      'ok'        =>true,

      'msg'       => 'Index',

      'total'     => $grand_total,

      'data'      => $advances,

      'paginator' => $this->request->params['paging']['CashAdvance']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

    return $response['data'];

  }
    
  public function add(){

    $data = $this->request->data;

    if ($this->CashAdvance->save($this->request->data['CashAdvance'])) {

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

		// $data = $this->CashAdvance->findById($id);

    $data = $this->CashAdvance->find('first', array(

      'contain' => array(

        'Employee' => array('full_name'),

        'CashAdvancePayment' => array(

          'payAmount',

          'payMonth',

          'payPeriod'

        )

      ),

      'conditions' => array(

        'CashAdvance.id' => $id,

        'CashAdvance.visible' => true

      )

    ));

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

    $this->request->data['CashAdvance']['date'] = date('Y-m-d', strtotime($this->request->data['CashAdvance']['date']));

    if ($this->CashAdvance->save($this->request->data['CashAdvance'])) {

      $response = array(

        'ok'  =>true,

        'msg' => 'Updated!',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Cash Advance', 'Edit');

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
  
  public function delete($id = null){

    if($this->CashAdvance->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Cash Advance', 'Delete');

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

  public function api_CashAdvancePay(){

    $payments  = $this->request->data;

    $payments['cash_advanceId'] = $this->request->data['cash_advanceId'];

    $payments['payAmount'] = $this->request->data['payAmount'];

    $payments['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'].'-16' : $this->request->data['payMonth'].'-01';

    $payments['payPeriod'] = $this->request->data['payPeriod'];

    $payments['date_paid'] = $this->request->data['date_paid'];

    if ($this->CashAdvancePayment->save($payments)) {

      $response = array(

        'ok'  =>true,

        'msg'=>'Cash Advance Payment Added!',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Cash Advance Payment', 'Add');

    } else{

      $response = array(

        'ok'  => false,

        'msg' => 'Cannot Pay!',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

      
    ));

  }

  public function api_CashAdvancePayView($id = null){

    $data = $this->CashAdvance->find('first', array(

      'contain' => array(

        'CashAdvancePayment' => array(

          'conditions' => array(

            'CashAdvancePayment.visible' => true,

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

        'CashAdvance.visible' => true,

        'CashAdvance.id' => $id

      )

    ));

    $data['CashAdvance']['employee'] = !is_null($data['Employee']['full_name']) ? $data['Employee']['full_name'] : $data['Labor']['full_name'];

    $data['CashAdvance']['totalPaid'] = 0;

    if(!empty($data['CashAdvancePayment'])){

      foreach($data['CashAdvancePayment'] as $payment){

        $data['CashAdvance']['totalPaid'] += $payment['payAmount'];

      }

    }

    $data['CashAdvance']['date'] = isset($data['CashAdvance']['date']) ? fdate($data['CashAdvance']['date'],'m/d/Y') : null;

    $data['CashAdvance']['balance'] = (float)($data['CashAdvance']['amount']) - (float)($data['CashAdvance']['totalPaid']);

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_CashAdvancePayDelete($id = null){

    if($this->CashAdvancePayment->hide($id)){

      $response = array(

        'ok'  => true,

        'msg' => 'Payment Deleted!',

        'data'=> $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Cash Advance Payment', 'Delete');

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

    if ($this->CashAdvance->save($data)) {

      $advanceId = $this->CashAdvance->getLastInsertId();

      $pay['cash_advanceId'] = $advanceId;

      $pay['payAmount'] = $data['payAmount'];

      $pay['payMonth'] = $data['payPeriod'] == 'second' ? $data['payMonth'].'-16' : $data['payMonth'].'-01';

      $pay['payPeriod'] = $data['payPeriod'];

      $pay['date_paid'] = $data['date_paid'];

      $this->CashAdvance->CashAdvancePayment->save($pay); 

      $response = array(

        'ok'  =>  true,

        'msg' => 'Saved!',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Cash Advance', 'Add-Pay');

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