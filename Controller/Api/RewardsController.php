<?php
class RewardsController extends AppController {
  
  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Reward',

    'Employee',

    'Guest'

  );

  public function index() {

    //with pagination
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();
    
    $conditions['condition'] = '';

    //search by birthdate

    if(isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['condition'] = "AND Reward.date = '$date'"; 

      $trigerred = 1;

    }

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $this->paginate = array('Reward'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Reward');

    $reward_array = array();


    foreach ($tmpData as $rewads) {

      $reward_array[]=array(

        'id'             => $rewads['Reward']['id'],

        'reference'      => properCase($rewads['Reward']['reference']),

        'employee'     => properCase($rewads['Employee']['firstName']." ".$rewads['Employee']['middleName']." ".$rewads['Employee']['lastName']),

        'type'           => properCase($rewads['Reward']['type']),

        'location'      => properCase($rewads['Reward']['location']),

        'date'       => date('m/d/Y',strtotime($rewads['Reward']['date'])),

        'remarks'      => properCase($rewads['Reward']['remarks']),
      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$reward_array,

        'paginator'=>$this->request->params['paging']['Reward']);

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }



  public function add(){

    // $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));


  $this->request->data['Reward']['date'] = isset($this->request->data['Reward']['date'])? date('Y/m/d', strtotime($this->request->data['Reward']['date'])):null;

    $reward = $this->request->data['Reward'];

   
    $response = $this->Reward->validSave($reward);

    $guest = $this->request->data['Guest'];

      if($response['ok']){

      $id = $this->Reward->getLastInsertId();

     if(!empty($guest)){

        foreach ($guest as $key => $value) {

          // $guest[$key]['date'] =  !is_null($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $guest[$key]['rewardId'] = $id;

         }

        $this->Guest->saveMany($guest);
}}

     $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function view($id = null){

    $reward = $this->Reward->find('first', array(

      'conditions'  => array(
      'Reward.id'     => $id,
      'Reward.visible' => true,
      )
    ));

    $reward['Guest'] = Set::extract('{}.Guest',$this->Guest->find('all',array(
      'conditions'    => array(
      'Guest.visible'       => true,
      'Guest.rewardId'        => $id
      )
    )));

    // var_dump($reward['Guest']);

    // $crud['Reward']['date'] = !is_null($crud['Reward']['date'])? date('m/d/Y', strtotime($crud['Reward']['date'])):null;

    if(isset($reward['Guest'])){

      foreach ( $reward['Guest'] as $key => $value) {

        // $reward['Guest'][$key ]['date'] =  !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

      }

    }

    // if(isset($data['Guest'])){

    //   foreach ( $data['Guest'] as $key => $value) {

    //   }

    // }

    $reward['Reward']['date'] = !is_null($reward['Reward']['date'])? date('m/d/Y', strtotime($reward['Reward']['date'])):null;

    $response = array(
      'ok' => true,
      'msg' => 'view',
      'data' => $reward
    );
    $this->set(array(
      'response'=>$response,
      '_serialize'=>'response'
    ));
  }
  
  public function edit($id = null){


    $this->request->data['Reward']['date'] = isset($this->request->data['Reward']['date'])? date('Y/m/d', strtotime($this->request->data['Reward']['date'])):null;

    $reward = $this->request->data['Reward'];

    // var_dump($reward);

    // var_dump($crud);

    $response = $this->Reward->validSave($reward);

    $guest = $this->request->data['Guest'];



    if ($response['ok']){

    if(!empty($guest)){

    foreach ($guest as $key => $value) {



      $guest[$key]['rewardId'] = $id;

    }

    $this->Guest->updateAll(

      array('Guest.visible' => 0),

      array('Guest.rewardId' => $id)

    );

    $this->Guest->saveMany($guest);

  }


    $response = array(

      'ok' =>true,

      'msg' =>'updated!',

      'data' =>$this->request->data,

      );

    }   else {

      $response = array(

      'ok' =>false,

      'msg'=> 'not updated!',

      'data' =>$this->request->data,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

      ));

  }

  

  public function delete($id = null){

    if ($this->Reward->hide($id)){
    $response = array(
      'ok' =>true,
      'msg' =>'deleted!',
      'data' =>$id,
      );
    }else {
      $response = array(
      'ok' =>false,
      'msg'=> 'not deleted!',
      'data' =>$id,
      );
    }
    $this->set(array(
      'response'  =>  $response,
      '_serialize'=>  'response'
      ));
  }
}
