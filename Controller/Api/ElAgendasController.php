<?php

class ElAgendasController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ElAgenda',

    'ElAgendaSub'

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

      $conditions['date'] = " AND DATE(ElAgenda.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(ElAgenda.date) >= '$start' AND DATE(ElAgenda.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('ElAgenda' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('ElAgenda');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['ElAgenda'];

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

      'paginator'=>$this->request->params['paging']['ElAgenda']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['ElAgenda'];

    $sub = $this->request->data['ElAgendaSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->ElAgenda->save($main)) {

      $id = $this->ElAgenda->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['ela_id'] = $id;

        }

        $this->ElAgendaSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'ELA has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Executive Legislative Agenda', 'Add',$main['code']); 


    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'ELA cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->ElAgenda->find('first',array(

      'contain' => array(

        'ElAgendaSub' => array(

          'conditions' => array(

            'ElAgendaSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'ElAgenda.id' => $id,

        'ElAgenda.visible' => true,

      )

    ));

    if(!empty($data['ElAgendaSub'])){

      foreach ($data['ElAgendaSub'] as $key => $value) {

        $data['ElAgendaSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['ElAgenda']['date'] = !is_null($data['ElAgenda']['date'])? date('m/d/Y', strtotime($data['ElAgenda']['date'])):null;

    $data['ElAgenda']['startDate'] = !is_null($data['ElAgenda']['startDate'])? date('m/d/Y', strtotime($data['ElAgenda']['startDate'])):null;

    $data['ElAgenda']['endDate'] = !is_null($data['ElAgenda']['endDate'])? date('m/d/Y', strtotime($data['ElAgenda']['endDate'])):null;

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

    $main = $this->request->data['ElAgenda'];

    $sub = $this->request->data['ElAgendaSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->ElAgenda->save($main)) {

      $this->ElAgendaSub->updateAll(

        array('ElAgendaSub.visible' => 0),

        array('ElAgendaSub.ela_id' => $id)

      );
            
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['ela_id'] = $id;

        }

        $this->ElAgendaSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'ELA has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Executive Legislative Agenda', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'ELA cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->ElAgenda->findById($id);

    if($this->ElAgenda->hide($id)){

      $this->ElAgendaSub->updateAll(

        array('ElAgendaSub.visible' => 0),

        array('ElAgendaSub.ela_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'ELA has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Executive Legislative Agenda', 'Delete',$main['ElAgenda']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'ELA cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}
