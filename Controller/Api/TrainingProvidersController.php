<?php

class TrainingProvidersController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TrainingProvider',

    'TrainingProviderSub'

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

      $conditions['date'] = " AND DATE(TrainingProvider.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingProvider.date) >= '$start' AND DATE(TrainingProvider.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingProvider'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingProvider');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['TrainingProvider'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'name'          => $tmp['name'],

          'address'       => $tmp['address'],

          'website'       => $tmp['website'],

          'email'         => $tmp['email'],
     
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

      'paginator'=>$this->request->params['paging']['TrainingProvider']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingProvider'];

    $sub = $this->request->data['TrainingProviderSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingProvider->save($main)) {

      $id = $this->TrainingProvider->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['training_provider_id'] = $id;

        }

        $this->TrainingProviderSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Training Provider has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Provider', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Provider cannot be saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingProvider->find('first',array(

      'contain' => array(

        'TrainingProviderSub' => array(

          'conditions' => array(

            'TrainingProviderSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'TrainingProvider.id' => $id,

        'TrainingProvider.visible' => true,

      )

    ));

    if(!empty($data['TrainingProviderSub'])){

      foreach ($data['TrainingProviderSub'] as $key => $value) {

        $data['TrainingProviderSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    $data['TrainingProvider']['date'] = !is_null($data['TrainingProvider']['date'])? date('m/d/Y', strtotime($data['TrainingProvider']['date'])):null;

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

    $main = $this->request->data['TrainingProvider'];

    $sub = $this->request->data['TrainingProviderSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingProvider->save($main)) {
      
      $this->TrainingProviderSub->updateAll(

        array('TrainingProviderSub.visible' => 0),

        array('TrainingProviderSub.training_provider_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['training_provider_id'] = $id;

        }

        $this->TrainingProviderSub->savemany($sub);
      
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Provider has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Provider', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Provider cannot be saved this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingProvider->findById($id);

    if($this->TrainingProvider->hide($id)){

      $this->TrainingProviderSub->updateAll(

        array('TrainingProviderSub.visible' => 0),

        array('TrainingProviderSub.training_provider_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'Training Provider has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Training Provider', 'Delete',$main['TrainingProvider']['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Training Provider cannot be updated this time..',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

