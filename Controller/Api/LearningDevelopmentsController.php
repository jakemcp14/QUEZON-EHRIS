<?php

class LearningDevelopmentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Employee',

    'LearningDevelopment',

    'LearningSeminar'



  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }



    $this->paginate = array('LearningDevelopment'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('LearningDevelopment');

    $learnings = array();

    foreach ($tmpData as $LearningDevelopment){

    $learnings[] = array(

      'id'           =>  $LearningDevelopment['LearningDevelopment']['id'],

      'reference'    =>  $LearningDevelopment['LearningDevelopment']['reference'],

      'employee_name'   => properCase($LearningDevelopment['LearningDevelopment']['employee_name']),

      'training_facility'   => properCase($LearningDevelopment['LearningDevelopment']['training_facility']),

      'training_title'   => properCase($LearningDevelopment['LearningDevelopment']['training_title']),

      'resource_person'   => properCase($LearningDevelopment['LearningDevelopment']['resource_person']),

      'training_providers'         =>  $LearningDevelopment['LearningDevelopment']['training_providers'],

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$learnings,

        'paginator'=>$this->request->params['paging']['LearningDevelopment']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

 public function add(){

    $seminar = $this->request->data['Seminars'];

    if($this->LearningDevelopment->save($this->request->data['LearningDevelopment'])) {


    $id = $this->LearningDevelopment->getLastInsertId();
    
    if(!empty($seminar)){
      
      foreach ($seminar as $key => $value) {

        $seminar[$key]['date'] =  !is_null($value['date'])? date('Y/m/d', strtotime($value['date'])):null;
        
        $seminar[$key]['learningId'] = $id;
      
      }
      
      $this->LearningSeminar->saveMany($seminar);
    
    

    }

      $response = array(

        'ok'  =>true,

        'msg' =>'Learning Development has beed successfully saved.',

        'data'=>$this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Learning Development Not save.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

}

 public function view($id = null){

    $data = $this->LearningDevelopment->find('first',array(

      'conditions' => array(

        'LearningDevelopment.id'    => $id,

        'LearningDevelopment.visible' => true,

        )

    ));

    $data['LearningSeminar'] = Set::extract('{}.LearningSeminar',$this->LearningSeminar->find('all',array(

      'conditions'    => array(

      'LearningSeminar.visible'       => true,

      'LearningSeminar.learningId'        => $id

      )

    )));


    if(isset($data['LearningSeminar'])){

      foreach ( $data['LearningSeminar'] as $key => $value) {

        $data['LearningSeminar'][$key ]['date'] =  !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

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

    $seminar = $this->request->data['LearningSeminar'];

    if($this->LearningDevelopment->save($this->request->data['LearningDevelopment'])) {
     
      if(!empty($seminar)){
      
        foreach ($seminar as $key => $value) {

          $seminar[$key]['date'] =  !is_null($value['date'])? date('Y-m-d', strtotime($value['date'])):null;
        
          $seminar[$key]['learningId'] = $id;
      
      }
      
    }

    $this->LearningSeminar->updateAll(

          array('LearningSeminar.visible' => 0),

          array('LearningSeminar.learningId' => $id)

        );

    $this->LearningSeminar->saveMany($seminar);


      $response = array(

        'ok'  =>true,

        'msg' =>'Learning Development has beed successfully updated.',

        'data'=>$this->request->data,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Learning Development Not Updated!.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));
 
}

 public function delete($id = null){

    if($this->LearningDevelopment->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Learning Development has beed successfully deleted.',

        'data'=>$id,

      );

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Learning Development Not Deleted!.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

}

}


?>