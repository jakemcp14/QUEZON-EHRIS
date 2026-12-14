<?php

class BalanceScorecardsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'BalanceScorecard',

    'BalanceScorecardFinancial',

    'BalanceScorecardInternal',

    'BalanceScorecardLearning',

    'BalanceScorecardCustomer'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(BalanceScorecard.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(BalanceScorecard.date) >= '$start' AND DATE(BalanceScorecard.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('BalanceScorecard' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('BalanceScorecard');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['BalanceScorecard'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'lce'           => $tmp['lce'],
     
          'period'        => fdate($tmp['startDate'],'m/d/Y').' - '. fdate($tmp['endDate'],'m/d/Y'),
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['BalanceScorecard']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['BalanceScorecard'];

    $financial = $this->request->data['BalanceScorecardFinancial'];

    $internal = $this->request->data['BalanceScorecardInternal'];

    $learning = $this->request->data['BalanceScorecardLearning'];

    $customer = $this->request->data['BalanceScorecardCustomer'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->BalanceScorecard->save($main)) {

      $id = $this->BalanceScorecard->getLastInsertId();
      
      if(!empty($financial)){
        
        foreach ($financial as $key => $value) {

          $financial[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $financial[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardFinancial->savemany($financial);
      
      }

      if(!empty($internal)){
        
        foreach ($internal as $key => $value) {

          $internal[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $internal[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardInternal->savemany($internal);
      
      }

      if(!empty($learning)){
        
        foreach ($learning as $key => $value) {

          $learning[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $learning[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardLearning->savemany($learning);
      
      }

      if(!empty($customer)){
        
        foreach ($customer as $key => $value) {

          $customer[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $customer[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardCustomer->savemany($customer);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'BSC has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Balance Score Card', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'BSC cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->BalanceScorecard->find('first',array(

      'contain' => array(

        'BalanceScorecardFinancial' => array(

          'conditions' => array(

            'BalanceScorecardFinancial.visible' => true

          ),

        ),

        'BalanceScorecardInternal' => array(

          'conditions' => array(

            'BalanceScorecardInternal.visible' => true

          ),

        ),

        'BalanceScorecardLearning' => array(

          'conditions' => array(

            'BalanceScorecardLearning.visible' => true

          ),

        ),

        'BalanceScorecardCustomer' => array(

          'conditions' => array(

            'BalanceScorecardCustomer.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'BalanceScorecard.id' => $id,

        'BalanceScorecard.visible' => true,

      )

    ));

    if(!empty($data['BalanceScorecardFinancial'])){

      foreach ($data['BalanceScorecardFinancial'] as $key => $value) {

        $data['BalanceScorecardFinancial'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['BalanceScorecardInternal'])){

      foreach ($data['BalanceScorecardInternal'] as $key => $value) {

        $data['BalanceScorecardInternal'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['BalanceScorecardLearning'])){

      foreach ($data['BalanceScorecardLearning'] as $key => $value) {

        $data['BalanceScorecardLearning'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    if(!empty($data['BalanceScorecardCustomer'])){

      foreach ($data['BalanceScorecardCustomer'] as $key => $value) {

        $data['BalanceScorecardCustomer'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    $data['BalanceScorecard']['date'] = !is_null($data['BalanceScorecard']['date'])? date('m/d/Y', strtotime($data['BalanceScorecard']['date'])):null;

    $data['BalanceScorecard']['startDate'] = !is_null($data['BalanceScorecard']['startDate'])? date('m/d/Y', strtotime($data['BalanceScorecard']['startDate'])):null;

    $data['BalanceScorecard']['endDate'] = !is_null($data['BalanceScorecard']['endDate'])? date('m/d/Y', strtotime($data['BalanceScorecard']['endDate'])):null;

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['BalanceScorecard'];

    $financial = $this->request->data['BalanceScorecardFinancial'];

    $internal = $this->request->data['BalanceScorecardInternal'];

    $learning = $this->request->data['BalanceScorecardLearning'];

    $customer = $this->request->data['BalanceScorecardCustomer'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->BalanceScorecard->save($main)) {
      
      $this->BalanceScorecardFinancial->updateAll(

        array('BalanceScorecardFinancial.visible' => 0),

        array('BalanceScorecardFinancial.bsc_id' => $id)

      );

      $this->BalanceScorecardInternal->updateAll(

        array('BalanceScorecardInternal.visible' => 0),

        array('BalanceScorecardInternal.bsc_id' => $id)

      );

      $this->BalanceScorecardLearning->updateAll(

        array('BalanceScorecardLearning.visible' => 0),

        array('BalanceScorecardLearning.bsc_id' => $id)

      );

      $this->BalanceScorecardCustomer->updateAll(

        array('BalanceScorecardCustomer.visible' => 0),

        array('BalanceScorecardCustomer.bsc_id' => $id)

      );
      
      if(!empty($financial)){
        
        foreach ($financial as $key => $value) {

          $financial[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $financial[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardFinancial->savemany($financial);
      
      }

      if(!empty($internal)){
        
        foreach ($internal as $key => $value) {

          $internal[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $internal[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardInternal->savemany($internal);
      
      }

      if(!empty($learning)){
        
        foreach ($learning as $key => $value) {

          $learning[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $learning[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardLearning->savemany($learning);
      
      }

      if(!empty($customer)){
        
        foreach ($customer as $key => $value) {

          $customer[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $customer[$key]['bsc_id'] = $id;

        }

        $this->BalanceScorecardCustomer->savemany($customer);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'BSC has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Balance Score Card', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'BSC cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->BalanceScorecard->findById($id);

    if($this->BalanceScorecard->hide($id)){

      $this->BalanceScorecardFinancial->updateAll(

        array('BalanceScorecardFinancial.visible' => 0),

        array('BalanceScorecardFinancial.bsc_id' => $id)

      );

      $this->BalanceScorecardInternal->updateAll(

        array('BalanceScorecardInternal.visible' => 0),

        array('BalanceScorecardInternal.bsc_id' => $id)

      );

      $this->BalanceScorecardLearning->updateAll(

        array('BalanceScorecardLearning.visible' => 0),

        array('BalanceScorecardLearning.bsc_id' => $id)

      );

      $this->BalanceScorecardCustomer->updateAll(

        array('BalanceScorecardCustomer.visible' => 0),

        array('BalanceScorecardCustomer.bsc_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'BSC has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Balance Score Card', 'Delete',$main['BalanceScorecard']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'BSC cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>