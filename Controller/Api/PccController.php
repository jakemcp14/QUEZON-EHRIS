<?php

class PccController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Pcc',

    'PccSub'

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

      $conditions['date'] = " AND DATE(Pcc.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Pcc.date) >= '$start' AND DATE(Pcc.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Pcc' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Pcc');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Pcc'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'type'          => $tmp['type'],
     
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

      'paginator'=>$this->request->params['paging']['Pcc']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Pcc'];

    $sub = $this->request->data['PccSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->Pcc->save($main)) {

      $id = $this->Pcc->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pcc_id'] = $id;

        }

        $this->PccSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PCC has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DPCC,DivPCC,IPCC', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'PCC cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Pcc->find('first',array(

      'contain' => array(

        'PccSub' => array(

          'conditions' => array(

            'PccSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Pcc.id' => $id,

        'Pcc.visible' => true,

      )

    ));

    if(!empty($data['PccSub'])){

      foreach ($data['PccSub'] as $key => $value) {

        $data['PccSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['Pcc']['date'] = !is_null($data['Pcc']['date'])? date('m/d/Y', strtotime($data['Pcc']['date'])):null;

    $data['Pcc']['startDate'] = !is_null($data['Pcc']['startDate'])? date('m/d/Y', strtotime($data['Pcc']['startDate'])):null;

    $data['Pcc']['endDate'] = !is_null($data['Pcc']['endDate'])? date('m/d/Y', strtotime($data['Pcc']['endDate'])):null;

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

    $main = $this->request->data['Pcc'];

    $sub = $this->request->data['PccSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->Pcc->save($main)) {

      $this->PccSub->updateAll(

        array('PccSub.visible' => 0),

        array('PccSub.pcc_id' => $id)

      );
            
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['aip_id'] = $id;

        }

        $this->PccSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PCC has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DPCC,DivPCC,IPCC', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  => false,

        'msg' => 'PCC cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Pcc->findById($id);

    if($this->Pcc->hide($id)){

      $this->PccSub->updateAll(

        array('PccSub.visible' => 0),

        array('PccSub.pcc_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'PCC has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('DPCC,DivPCC,IPCC', 'Delete',$main['Pcc']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'PCC cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}
