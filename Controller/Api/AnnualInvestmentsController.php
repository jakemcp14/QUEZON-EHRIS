<?php

class AnnualInvestmentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'AnnualInvestment',

    'AnnualInvestmentSub'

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

      $conditions['date'] = " AND DATE(AnnualInvestment.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(AnnualInvestment.date) >= '$start' AND DATE(AnnualInvestment.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('AnnualInvestment' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('AnnualInvestment');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['AnnualInvestment'];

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

      'paginator'=>$this->request->params['paging']['AnnualInvestment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['AnnualInvestment'];

    $sub = $this->request->data['AnnualInvestmentSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->AnnualInvestment->save($main)) {

      $id = $this->AnnualInvestment->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['startDate'] = isset($value['startDate'])? date('Y-m-d', strtotime($value['startDate'])):null;

          $sub[$key]['endDate'] = isset($value['endDate'])? date('Y-m-d', strtotime($value['endDate'])):null;

          $sub[$key]['aip_id'] = $id;

        }

        $this->AnnualInvestmentSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'AIP has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Annual Investment Plan', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'AIP cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->AnnualInvestment->find('first',array(

      'contain' => array(

        'AnnualInvestmentSub' => array(

          'conditions' => array(

            'AnnualInvestmentSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'AnnualInvestment.id' => $id,

        'AnnualInvestment.visible' => true,

      )

    ));

    if(!empty($data['AnnualInvestmentSub'])){

      foreach ($data['AnnualInvestmentSub'] as $key => $value) {

        $data['AnnualInvestmentSub'][$key]['startDate'] = isset($value['startDate']) ? fdate($value['startDate'],'m/d/Y') : null;

        $data['AnnualInvestmentSub'][$key]['endDate'] = isset($value['endDate']) ? fdate($value['endDate'],'m/d/Y') : null;

      }

    }


    $data['AnnualInvestment']['date'] = !is_null($data['AnnualInvestment']['date'])? date('m/d/Y', strtotime($data['AnnualInvestment']['date'])):null;

    $data['AnnualInvestment']['startDate'] = !is_null($data['AnnualInvestment']['startDate'])? date('m/d/Y', strtotime($data['AnnualInvestment']['startDate'])):null;

    $data['AnnualInvestment']['endDate'] = !is_null($data['AnnualInvestment']['endDate'])? date('m/d/Y', strtotime($data['AnnualInvestment']['endDate'])):null;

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

    $main = $this->request->data['AnnualInvestment'];

    $sub = $this->request->data['AnnualInvestmentSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->AnnualInvestment->save($main)) {

      $this->AnnualInvestmentSub->updateAll(

        array('AnnualInvestmentSub.visible' => 0),

        array('AnnualInvestmentSub.aip_id' => $id)

      );
            
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['startDate'] = isset($value['startDate'])? date('Y-m-d', strtotime($value['startDate'])):null;

          $sub[$key]['endDate'] = isset($value['endDate'])? date('Y-m-d', strtotime($value['endDate'])):null;

          $sub[$key]['aip_id'] = $id;

        }

        $this->AnnualInvestmentSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'AIP has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Annual Investment Plan', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  => false,

        'msg' => 'AIP cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->AnnualInvestment->findById($id);

    if($this->AnnualInvestment->hide($id)){

      $this->AnnualInvestmentSub->updateAll(

        array('AnnualInvestmentSub.visible' => 0),

        array('AnnualInvestmentSub.aip_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'AIP has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Annual Investment Plan', 'Delete',$main['AnnualInvestment']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'AIP cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}
