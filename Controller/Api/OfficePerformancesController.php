<?php

class OfficePerformancesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'OfficePerformance',

    'OfficePerformanceSub'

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

      $conditions['date'] = " AND DATE(OfficePerformance.created) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OfficePerformance.created) >= '$start' AND DATE(OfficePerformance.created) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('OfficePerformance' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('OfficePerformance');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['OfficePerformance'];

        $subs = Set::extract('{}.OfficePerformanceSub',$this->OfficePerformanceSub->find('all',array(
          
          'conditions'=>array(

            'OfficePerformanceSub.visible' => true,

            'OfficePerformanceSub.op_id' => $tmp['id']

          ),

        )));

        $dataAll[] = array(

          'id'   => $tmp['id'],

          'mfo'  => properCase($tmp['mfo']),

          'subs' => !empty($subs) ? $subs : array()

        );

      }

    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['OfficePerformance']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['OfficePerformance'];

    $sub = $this->request->data['OfficePerformanceSub'];

    if($this->OfficePerformance->save($main)) {

      $id = $this->OfficePerformance->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['op_id'] = $id;

        }

        $this->OfficePerformanceSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Indicator has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Indicator', 'Add',$main['mfo']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Office Performance Indicator cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->OfficePerformance->find('first',array(

      'contain' => array(

        'OfficePerformanceSub' => array(

          'conditions' => array(

            'OfficePerformanceSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'OfficePerformance.id' => $id,

        'OfficePerformance.visible' => true,

      )

    ));
    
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

    $main = $this->request->data['OfficePerformance'];

    $sub = $this->request->data['OfficePerformanceSub'];

    if($this->OfficePerformance->save($main)) {
    
      $this->OfficePerformanceSub->updateAll(

        array('OfficePerformanceSub.visible' => 0),

        array('OfficePerformanceSub.op_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['op_id'] = $id;

        }

        $this->OfficePerformanceSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Indicator has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Indicator', 'Edit',$main['mfo']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Office Performance Indicator cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->OfficePerformance->findById($id);

    if($this->OfficePerformance->hide($id)){

      $this->OfficePerformanceSub->updateAll(

        array('OfficePerformanceSub.visible' => 0),

        array('OfficePerformanceSub.op_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Indicator has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Indicator', 'Delete',$main['OfficePerformance']['mfo']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Office Performance Indicator cannot be remove this time',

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