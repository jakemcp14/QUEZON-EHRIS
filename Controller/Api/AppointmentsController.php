<?php
class AppointmentsController extends AppController {
  
  public function beforeFilter(){

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Appointment'

  );

  public function index() {

    //with pagination
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();
    
    $conditions['condition'] = '';

    //search by birthdate

    if(isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['condition'] = "AND Appointment.date = '$date'"; 

      $trigerred = 1;

    }

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $this->paginate = array('Appointment'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Appointment');

    $appointment_array = array();


    foreach ($tmpData as $appointments) {

      $appointment_array[]=array(

        'id'             => $appointments['Appointment']['id'],

        'reference'      => properCase($appointments['Appointment']['reference']),

        'employee'     => properCase($appointments['Employee']['firstName']." ".$appointments['Employee']['middleName']." ".$appointments['Employee']['lastName']),

        'email'           => properCase($appointments['Appointment']['email']),

        'schedule'       => date('m/d/Y h:i:sa',strtotime($appointments['Appointment']['schedule'])),

        // 'time'       => date('h:i:s A',strtotime($appointments['Appointment']['time'])),

        'address'      => properCase($appointments['Appointment']['address']),

        'purpose'      => properCase($appointments['Appointment']['purpose']),
      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>$appointment_array,

        'paginator'=>$this->request->params['paging']['Appointment']);

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }



  public function add(){

    // $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
    // var_dump($this->request->data['Appointment']['date']);

    // $this->request->data['Appointment']['date'] = isset($this->request->data['Appointment']['date'])? date('Y/m/d', strtotime($this->request->data['Appointment']['date'])):null;

    $schedule = $date = date('Y-m-d', strtotime($this->request->data['Appointment']['date'])) .' '. date('H:i:sa', strtotime($this->request->data['Appointment']['time']));

    $this->request->data['Appointment']['schedule'] = $schedule;

    $appointment = $this->request->data['Appointment'];

   
    $response = $this->Appointment->validSave($appointment);

    // $guest = $this->request->data['Guest'];

      if($response['ok']){

      $id = $this->Appointment->getLastInsertId();

     if(!empty($guest)){

        foreach ($guest as $key => $value) {

          // $guest[$key]['date'] =  !is_null($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $guest[$key]['appointmentId'] = $id;

         }

        $this->Guest->saveMany($guest);
         }}

       $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


  public function view($id = null){

    $appointment = $this->Appointment->find('first', array(

      'conditions'  => array(

          'Appointment.id'     => $id,

             'Appointment.visible' => true,

      )

    ));

    // $appointment['Guest'] = Set::extract('{}.Guest',$this->Guest->find('all',array(
    //   'conditions'    => array(
    //   'Guest.visible'       => true,
    //   'Guest.rewardId'        => $id
    //   )
    // )));

    // var_dump($reward['Guest']);

    // $crud['Reward']['date'] = !is_null($crud['Reward']['date'])? date('m/d/Y', strtotime($crud['Reward']['date'])):null;

    if(isset($appointment['Guest'])){

      foreach ( $appointment['Guest'] as $key => $value) {

        // $reward['Guest'][$key ]['date'] =  !is_null($value['date'])? date('m/d/Y', strtotime($value['date'])):null;

      }

    }


    $appointment['Appointment']['date'] = !is_null($appointment['Appointment']['schedule'])? date('m/d/Y', strtotime($appointment['Appointment']['schedule'])):null;

    $appointment['Appointment']['time'] = !is_null($appointment['Appointment']['schedule'])? date('h:i:sa', strtotime($appointment['Appointment']['schedule'])):null;



    $response = array(
      'ok' => true,
      'msg' => 'view',
      'data' => $appointment
    );
    $this->set(array(
      'response'=>$response,
      '_serialize'=>'response'
    ));
  }
  
  public function edit($id = null){


    $schedule = $date = date('Y-m-d', strtotime($this->request->data['Appointment']['date'])) .' '. date('H:i:sa', strtotime($this->request->data['Appointment']['time']));

    $this->request->data['Appointment']['schedule'] = $schedule;

    $appointment = $this->request->data['Appointment'];



    $response = $this->Appointment->validSave($appointment);

    // $guest = $this->request->data['Guest'];



    if ($response['ok']){

    if(!empty($guest)){

    foreach ($guest as $key => $value) {



      $guest[$key]['appointmentId'] = $id;

    }

    $this->Guest->updateAll(

      array('Guest.visible' => 0),

      array('Guest.appointmentId' => $id)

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

    if ($this->Appointment->hide($id)){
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
