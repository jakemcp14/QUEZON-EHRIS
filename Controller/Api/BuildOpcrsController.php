<?php

class BuildOpcrsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'BuildOpcr',

    'BuildOpcrStrategy',

    'BuildOpcrRecord',

    'BuildOpcrSupport'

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

      $conditions['date'] = " AND DATE(BuildOpcr.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(BuildOpcr.date) >= '$start' AND DATE(BuildOpcr.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('BuildOpcr' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('BuildOpcr');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['BuildOpcr'];

        $id = $tmp['id'];
        
        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'code'          => $tmp['code'],
     
          'dept_head'     => $tmp['dept_head'],
    
          'position_name' => @$data['PlantillaPosition']['name'],

          'head_agency'   => $tmp['head_agency'],

          'pmt'           => $tmp['pmt'],
     
          'date_from'     => fdate($tmp['date_from'],'F d, Y'),
     
          'date_to'       => fdate($tmp['date_to'],'F d, Y'),

          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['BuildOpcr']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['BuildOpcr'];

    $strat = $this->request->data['BuildOpcrStrategy'];

    $record = $this->request->data['BuildOpcrRecord'];

    $support = $this->request->data['BuildOpcrSupport'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->BuildOpcr->save($main)) {

      $id = $this->BuildOpcr->getLastInsertId();
      
      if(!empty($strat)){
        
        foreach ($strat as $key => $value) {

          $strat[$key]['organization_plan_id'] = $id;
          
        }

        $this->BuildOpcrStrategy->saveMany($strat);
      
      }

      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['opcr_id'] = $id;
          
        }

        $this->BuildOpcrRecord->saveMany($record);
      
      }

      if(!empty($support)){
        
        foreach ($support as $key => $value) {

          $support[$key]['opcr_id'] = $id;
          
        }

        $this->BuildOpcrSupport->saveMany($support);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Commitment and Review has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Commitment and Review', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Office Performance Commitment and Review cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->BuildOpcr->find('first',array(

      'contain' => array(

        'BuildOpcrStrategy' => array(

          'conditions' => array(

            'BuildOpcrStrategy.visible' => true

          ),

        ),

        'BuildOpcrRecord' => array(

          'conditions' => array(

            'BuildOpcrRecord.visible' => true

          ),

        ),

        'BuildOpcrSupport' => array(

          'conditions' => array(

            'BuildOpcrSupport.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'BuildOpcr.id' => $id,

        'BuildOpcr.visible' => true,

      )

    ));

    $data['BuildOpcr']['date'] = !is_null($data['BuildOpcr']['date'])? date('m/d/Y', strtotime($data['BuildOpcr']['date'])):null;

    $data['BuildOpcr']['date_from'] = !is_null($data['BuildOpcr']['date_from'])? date('m/d/Y', strtotime($data['BuildOpcr']['date_from'])):null;

    $data['BuildOpcr']['date_to'] = !is_null($data['BuildOpcr']['date_to'])? date('m/d/Y', strtotime($data['BuildOpcr']['date_to'])):null;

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

    $main = $this->request->data['BuildOpcr'];

    $strat = $this->request->data['BuildOpcrStrategy'];

    $record = $this->request->data['BuildOpcrRecord'];

    $support = $this->request->data['BuildOpcrSupport'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_from'] = isset($main['date_from'])? date('Y/m/d', strtotime($main['date_from'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y/m/d', strtotime($main['date_to'])):null;

    if($this->BuildOpcr->save($main)) {

      $this->BuildOpcrStrategy->updateAll(

        array('BuildOpcrStrategy.visible' => 0),

        array('BuildOpcrStrategy.organization_plan_id' => $id)

      );

      $this->BuildOpcrRecord->updateAll(

        array('BuildOpcrRecord.visible' => 0),

        array('BuildOpcrRecord.opcr_id' => $id)

      );

      $this->BuildOpcrSupport->updateAll(

        array('BuildOpcrSupport.visible' => 0),

        array('BuildOpcrSupport.opcr_id' => $id)

      );

      if(!empty($strat)){
        
        foreach ($strat as $key => $value) {

          $strat[$key]['organization_plan_id'] = $id;
          
        }

        $this->BuildOpcrStrategy->saveMany($strat);
      
      }

      if(!empty($record)){
        
        foreach ($record as $key => $value) {

          $record[$key]['opcr_id'] = $id;
          
        }

        $this->BuildOpcrRecord->saveMany($record);
      
      }

      if(!empty($support)){
        
        foreach ($support as $key => $value) {

          $support[$key]['opcr_id'] = $id;
          
        }

        $this->BuildOpcrSupport->saveMany($support);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Commitment and Review has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Commitment and Review', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Office Performance Commitment and Review cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->BuildOpcr->findById($id);

    if($this->BuildOpcr->hide($id)){

      $this->BuildOpcrStrategy->updateAll(

        array('BuildOpcrStrategy.visible' => 0),

        array('BuildOpcrStrategy.organization_plan_id' => $id)

      );

      $this->BuildOpcrRecord->updateAll(

        array('BuildOpcrRecord.visible' => 0),

        array('BuildOpcrRecord.opcr_id' => $id)

      );

      $this->BuildOpcrSupport->updateAll(

        array('BuildOpcrSupport.visible' => 0),

        array('BuildOpcrSupport.opcr_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Office Performance Commitment and Review has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Office Performance Commitment and Review', 'Delete',$main['BuildOpcr']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Office Performance Commitment and Review cannot be remove this time',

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