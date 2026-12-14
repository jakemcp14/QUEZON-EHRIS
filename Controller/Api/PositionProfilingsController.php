<?php

class PositionProfilingsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PositionProfiling',

    'PositionProfilingSub',

    'Employee'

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

      $conditions['date'] = " AND DATE(PositionProfiling.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PositionProfiling.date) >= '$start' AND DATE(PositionProfiling.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PositionProfiling' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PositionProfiling');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Assesment){

        $c_assessment = $Assesment['PositionProfiling'];

        $assesments[] = array(

          'id'            => $c_assessment['id'],
     
          'position'      => $c_assessment['position_name'],
     
          'date'          => fdate($c_assessment['date'],'m/d/Y'),

          'remarks'       => $c_assessment['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['PositionProfiling']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PositionProfiling'];

    $sub = $this->request->data['PositionProfilingSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->PositionProfiling->save($main)) {

      $id = $this->PositionProfiling->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['competency_id'] = $value['id'];
          
          $sub[$key]['id'] = NULL;

          $sub[$key]['position_profiling_id'] = $id;
          
        }

        $this->PositionProfilingSub->saveMany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Position Profiling has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Position Profiling', 'Add');

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Position Profiling cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PositionProfiling->find('first',array(

      'contain' => array(

        'PositionProfilingSub' => array(

          'conditions' => array(

            'PositionProfilingSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PositionProfiling.id' => $id,

        'PositionProfiling.visible' => true,

      )

    ));


    $data['PositionProfiling']['date'] = !is_null($data['PositionProfiling']['date'])? date('m/d/Y', strtotime($data['PositionProfiling']['date'])):null;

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

    $main = $this->request->data['PositionProfiling'];

    $sub = $this->request->data['PositionProfilingSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->PositionProfiling->save($main)) {
    
      $this->PositionProfilingSub->updateAll(

        array('PositionProfilingSub.visible' => 0),

        array('PositionProfilingSub.position_profiling_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['competency_id'] = $value['id'];
          
          $sub[$key]['id'] = NULL;
          
          $sub[$key]['position_profiling_id'] = $id;
          
        }

        $this->PositionProfilingSub->saveMany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Position Profiling has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Position Profiling', 'Edit');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Position Profiling cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->PositionProfiling->hide($id)){

      $this->PositionProfilingSub->updateAll(

        array('PositionProfilingSub.visible' => 0),

        array('PositionProfilingSub.position_profiling_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Position Profiling has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Position Profiling', 'Delete');

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Position Profiling cannot be remove this time',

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