<?php 
class AdvancesController extends AppController {
	
    public $uses  = array('CashAdvance','Vale','Meal','Store');

    public function beforeFilter() {
     
      parent::beforeFilter();
     
      $this->RequestHandler->ext = 'json';
  }
  
  public function index() {}
    
  public function add(){

    $data = $this->request->data;

    // CashAdvance

    if (!empty($data['CashAdvance'])) {

      $advance = $data['CashAdvance'];

      if(isset($advance['amount'])){

        if ($advance['amount'] > 0) {

          $advance['date'] = isset($advance['date'])? date('Y-m-d', strtotime($advance['date'])):null;

          $this->CashAdvance->create();

          $this->CashAdvance->save(array(

            'employee_id' => @$data['employee_id'],

            'labor_id'    => @$data['labor_id'],

            'amount'      => $advance['amount'],

            'deduct'      => $advance['deduct'],

            'type'        => 1,

            'date'        => $advance['date']

          ));

        }

      }

    }

    // Vale

    if (!empty($data['Vale'])) {

      $vale = $data['Vale'];

      if(isset($vale['amount'])){

        if ($vale['amount'] > 0) {

          $vale['date'] = isset($vale['date'])? date('Y-m-d', strtotime($vale['date'])):null;

          $this->Vale->create();

          $this->Vale->save(array(

            'employee_id' => @$data['employee_id'],

            'labor_id'    => @$data['labor_id'],

            'amount'      => $vale['amount'],

            'deduct'      => $vale['deduct'],

            'type'        => 1,

            'date'        => $vale['date']

          ));

        }

      }

    }

    // Vale 2

    if (!empty($data['Vale2'])) {

      $vale2 = $data['Vale2'];

      if(isset($vale2['amount'])){

        if ($vale2['amount'] > 0) {

          $vale2['date'] = isset($vale2['date'])? date('Y-m-d', strtotime($vale2['date'])):null;

          $this->Vale->create();

          $this->Vale->save(array(

            'employee_id' => @$data['employee_id'],

            'labor_id'    => @$data['labor_id'],

            'amount'      => $vale2['amount'],

            'deduct'      => $vale2['deduct'],

            'type'        => 1,

            'date'        => $vale2['date']

          ));

        }

      }

    }

    // Meal
    if (!empty($data['Meal'])) {

      $meal = $data['Meal'];

      if(isset($meal['amount'])){

        if ($meal['amount'] > 0) {

          $meal['date'] = isset($meal['date'])? date('Y-m-d', strtotime($meal['date'])):null;

          $this->Meal->create();

          $this->Meal->save(array(

            'employee_id' => @$data['employee_id'],

            'labor_id'    => @$data['labor_id'],

            'amount'      => $meal['amount'],

            'deduct'      => $meal['deduct'],

            'type'        => 1,

            'date'        => $meal['date']

          ));

        }

      }

    } 

        // Store
    if (!empty($data['Store'])) {

      $store = $data['Store'];

      if(isset($store['amount'])){

        if ($store['amount'] > 0) {

          $store['date'] = isset($store['date'])? date('Y-m-d', strtotime($store['date'])):null;

          $this->Store->create();

          $this->Store->save(array(

            'employee_id' => @$data['employee_id'],

            'labor_id'    => @$data['labor_id'],

            'amount'      => $store['amount'],

            'deduct'      => $store['deduct'],

            'type'        => 1,

            'date'        => $store['date']

          ));

        }

      }

    }        

    $response = array(

      'ok'  =>  true,

      'msg' => 'Saved!',

      'data'=>  $this->request->data,

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Advance', 'Add'); 

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {
    
    $data = $this->CashAdvance->findById($id);

    $data['CashAdvance']['date'] = !is_null($data['CashAdvance']['date'])? fdate($data['CashAdvance']['date'],'m/d/Y'):  null;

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

        'ok'  => true,

        'msg' => 'Updated!',

        'data' => $this->request->data,

      );   

    } else{

      $response = array(

        'ok'  =>false,

        'msg' => 'not Updated!',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'
      
    ));

  }  
  
  public function delete($id = null){}  
  
}