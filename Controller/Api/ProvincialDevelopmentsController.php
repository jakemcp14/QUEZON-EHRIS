<?php

class ProvincialDevelopmentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ProvincialDevelopment',

    'ProvincialDevelopmentSub'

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

      $conditions['date'] = " AND DATE(ProvincialDevelopment.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(ProvincialDevelopment.date) >= '$start' AND DATE(ProvincialDevelopment.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('ProvincialDevelopment' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('ProvincialDevelopment');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['ProvincialDevelopment'];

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

      'paginator'=>$this->request->params['paging']['ProvincialDevelopment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['ProvincialDevelopment'];

    $sub = $this->request->data['ProvincialDevelopmentSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->ProvincialDevelopment->save($main)) {

      $id = $this->ProvincialDevelopment->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pdpfp_id'] = $id;

        }

        $this->ProvincialDevelopmentSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PDPFP has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Provincial Development', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'PDPFP cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->ProvincialDevelopment->find('first',array(

      'contain' => array(

        'ProvincialDevelopmentSub' => array(

          'conditions' => array(

            'ProvincialDevelopmentSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'ProvincialDevelopment.id' => $id,

        'ProvincialDevelopment.visible' => true,

      )

    ));

    if(!empty($data['ProvincialDevelopmentSub'])){

      foreach ($data['ProvincialDevelopmentSub'] as $key => $value) {

        $data['ProvincialDevelopmentSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['ProvincialDevelopment']['date'] = !is_null($data['ProvincialDevelopment']['date'])? date('m/d/Y', strtotime($data['ProvincialDevelopment']['date'])):null;

    $data['ProvincialDevelopment']['startDate'] = !is_null($data['ProvincialDevelopment']['startDate'])? date('m/d/Y', strtotime($data['ProvincialDevelopment']['startDate'])):null;

    $data['ProvincialDevelopment']['endDate'] = !is_null($data['ProvincialDevelopment']['endDate'])? date('m/d/Y', strtotime($data['ProvincialDevelopment']['endDate'])):null;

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

    $main = $this->request->data['ProvincialDevelopment'];

    $sub = $this->request->data['ProvincialDevelopmentSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->ProvincialDevelopment->save($main)) {
      
      $this->ProvincialDevelopmentSub->updateAll(

        array('ProvincialDevelopmentSub.visible' => 0),

        array('ProvincialDevelopmentSub.pdpfp_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['pdpfp_id'] = $id;

        }

        $this->ProvincialDevelopmentSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PDPFP has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Provincial Development', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'PDPFP cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ProvincialDevelopment->findById($id);

    if($this->ProvincialDevelopment->hide($id)){

      $this->ProvincialDevelopmentSub->updateAll(

        array('ProvincialDevelopmentSub.visible' => 0),

        array('ProvincialDevelopmentSub.pdpfp_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'PDPFP has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Provincial Development', 'Delete',$main['ProvincialDevelopment']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'PDPFP cannot be remove this time',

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