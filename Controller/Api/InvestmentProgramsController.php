<?php

class InvestmentProgramsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'InvestmentProgram',

    'InvestmentProgramSub'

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

      $conditions['date'] = " AND DATE(InvestmentProgram.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(InvestmentProgram.date) >= '$start' AND DATE(InvestmentProgram.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('InvestmentProgram' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('InvestmentProgram');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['InvestmentProgram'];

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

      'paginator'=>$this->request->params['paging']['InvestmentProgram']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['InvestmentProgram'];

    $sub = $this->request->data['InvestmentProgramSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->InvestmentProgram->save($main)) {

      $id = $this->InvestmentProgram->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pdip_id'] = $id;

        }

        $this->InvestmentProgramSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PDIP has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Investment Program', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'PDIP cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->InvestmentProgram->find('first',array(

      'contain' => array(

        'InvestmentProgramSub' => array(

          'conditions' => array(

            'InvestmentProgramSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'InvestmentProgram.id' => $id,

        'InvestmentProgram.visible' => true,

      )

    ));

    if(!empty($data['InvestmentProgramSub'])){

      foreach ($data['InvestmentProgramSub'] as $key => $value) {

        $data['InvestmentProgramSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['InvestmentProgram']['date'] = !is_null($data['InvestmentProgram']['date'])? date('m/d/Y', strtotime($data['InvestmentProgram']['date'])):null;

    $data['InvestmentProgram']['startDate'] = !is_null($data['InvestmentProgram']['startDate'])? date('m/d/Y', strtotime($data['InvestmentProgram']['startDate'])):null;

    $data['InvestmentProgram']['endDate'] = !is_null($data['InvestmentProgram']['endDate'])? date('m/d/Y', strtotime($data['InvestmentProgram']['endDate'])):null;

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

    $main = $this->request->data['InvestmentProgram'];

    $sub = $this->request->data['InvestmentProgramSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->InvestmentProgram->save($main)) {
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pdip_id'] = $id;

        }

        $this->InvestmentProgramSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PDIP has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Investment Program', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'PDIP cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->InvestmentProgram->findById($id);

    if($this->InvestmentProgram->hide($id)){

      $this->InvestmentProgramSub->updateAll(

        array('InvestmentProgramSub.visible' => 0),

        array('InvestmentProgramSub.pdip_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'PDIP has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Investment Program', 'Delete',$main['InvestmentProgram']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'PDIP cannot be remove this time',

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