<?php

class SettingsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Setting',

    'DailyTimeRecordRealTime'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditions['Setting.visible'] = true;

    if(isset($this->request->query['search'])){

      $conditions['OR'] = array(

        'Setting.code LIKE'=> '%' . $this->request->query['search'] . '%',

        'Setting.name LIKE'=> '%' . $this->request->query['search'] . '%',

        'Setting.value LIKE'=> '%' . $this->request->query['search'] . '%'

      );

    }

    // paginate data

    $paginatorSettings = array(

      'conditions' => $conditions,

      'limit'      => 25,

      'page'       => $page

    );

    $modelName = 'Setting';

    $this->Paginator->settings = $paginatorSettings;

    $tmpData     = $this->Paginator->paginate($modelName);

    $paginator = $this->request->params['paging'][$modelName];

    
    $response = array(

      'ok'=>true,

      'message'=>'Getting data successful.',

      'user' => $this->Session->read('Auth.User.id'),

      'paginator'  => $paginator,

      'datas'=>$tmpData

    );
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->Setting->find('first', array('conditions'=>array('Setting.id'=>$id)));


    //for dtr


    // $all = Set::extract('{}.DailyTimeRecordRealTime',$this->DailyTimeRecordRealTime->find('all',array(

    //   'conditions' => array(
        
    //     'DailyTimeRecordRealTime.visible' => true,

    //     'DailyTimeRecordRealTime.date' => date('Y-m-d'),

    //     'DailyTimeRecordRealTime.dtr_type' => $data['Setting']['value']

    //   )
    
    // )));

    // if(!empty($all)){

    //   foreach ($all as $key => $value) {
        
    //     if($data['Setting']['value'] == 'AM IN'){
          
    //       $all[$key]['time'] = $value['am_in'];

    //     }else if($data['Setting']['value'] == 'AM OUT'){
          
    //       $all[$key]['time'] = $value['am_out'];

    //     }else if($data['Setting']['value'] == 'PM IN'){
          
    //       $all[$key]['time'] = $value['pm_in'];

    //     }else if($data['Setting']['value'] == 'PM OUT'){
          
    //       $all[$key]['time'] = $value['pm_out'];

    //     }else if($data['Setting']['value'] == 'OT IN'){
          
    //       $all[$key]['time'] = $value['out_in'];

    //     }else{

    //       $all[$key]['time'] = $value['out_out'];

    //     }

    //   }

    // }

    $response = array(

      'response'=>true,

      'result'=>$data,

      'all' => isset($all) ? @$all : array()

    );
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }
  
  public function add(){

    $this->request->data = $this->request->input('json_decode', true);

    $settings = array();

    foreach ($this->request->data as $key => $value) {

      if ($value['Setting']['id'] == 15) $val = $value['Setting']['value'];

      else $val = properCase(strtolower($value['Setting']['value']));

      $settings[] = array(

        'settingId' =>  $value['Setting']['id'],

        'value'     =>  $val,

      );

    }

    if($this->Setting->saveMany($settings)){

      $response = array(

        'response'=>true,

        'message'=>'Information has been saved.',

        'data'=> $settings,

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $this->request->data = $this->request->input('json_decode', true);

    if($this->Setting->save($this->request->data)){

      $response = array(

        'response'=>true,

        'message'=>'Information has been saved.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


}