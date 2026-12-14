<?php

class TrainingActivitiesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TrainingActivity',

    'TrainingActivitySub'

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

      $conditions['date'] = " AND DATE(TrainingActivity.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingActivity.date) >= '$start' AND DATE(TrainingActivity.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingActivity'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingActivity');

    //transform data

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $ac = $data['TrainingActivity'];

        $title = $data['TrainingTitle'];

        $recc = $data['TrainingRecomendation'];

        $datas[] = array(

          'id'              => $ac['id'],

          'reference'       => $ac['reference'],
  
          'training_title'  => properCase($title['training_title']),

          'period'          => fdate($recc['date_from'],'F d - ').''.fdate($recc['date_to'],'d, Y'),
  
          'date'            => fdate($ac['date'],'m/d/Y'),

        );

      }

    }
    
    $response = array(

      'ok' => true,

      'msg' => 'index',

      'conditionsPrint' => $conditionsPrint,

      'data' => @$datas,

      'paginator'=>$this->request->params['paging']['TrainingActivity']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingActivity'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $sub = $this->request->data['TrainingActivitySub'];

    if($this->TrainingActivity->save($main)) {

      $id = $this->TrainingActivity->getLastInsertId();
  
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;
          
          $sub[$key]['ta_id'] = $id;
        
        }

        $this->TrainingActivitySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Activity Plan has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Activity Plan', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Activity Plan cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingActivity->find('first',array(

      'contain'    => array(

        'TrainingRecomendation' => array(

          'TrainingTitle' => array(

            'conditions' => array(

              'TrainingTitle.visible' => true

            ),

          ),
          
          'conditions' => array(

            'TrainingRecomendation.visible' => true

          ),

        ),

        'TrainingActivitySub' => array(

          'conditions' => array(

            'TrainingActivitySub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'TrainingActivity.id'    => $id,

        'TrainingActivity.visible' => true,

      )

    ));

    $data['TrainingActivity']['date'] = !is_null($data['TrainingActivity']['date'])? date('m/d/Y', strtotime($data['TrainingActivity']['date'])):null;
  
    if($data['TrainingActivitySub']){

      foreach ($data['TrainingActivitySub'] as $key => $value) {

        $data['TrainingActivitySub'][$key]['date'] = !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

        $data['TrainingActivitySub'][$key]['date_and_time'] = (!is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null).' '.$value['time'];

      }

    }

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

    $main = $this->request->data['TrainingActivity'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $sub = $this->request->data['TrainingActivitySub'];

    if($this->TrainingActivity->save($main)) {

      $this->TrainingActivitySub->updateAll(

        array('TrainingActivitySub.visible' => 0),

        array('TrainingActivitySub.ta_id' => $id)

      );

      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;
          
          $sub[$key]['ta_id'] = $id;
        
        }

        $this->TrainingActivitySub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Recomendation has been successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Recomendation', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'L & D Recomendation cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingActivity->findById($id);

    if($this->TrainingActivity->hide($id)){

      $this->TrainingActivitySub->updateAll(

        array('TrainingActivitySub.visible' => 0),

        array('TrainingActivitySub.ta_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Activity Plan has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Activity Plan', 'Delete',$main['TrainingActivity']['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Activity Plan cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

