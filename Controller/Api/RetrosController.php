<?php
class RetrosController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  public $uses  = array('Employee','Retro','PlantillaPosition');


  public function index() {
    
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionPrint = '';
    
    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search='.$search;

    }

    // $conditions['date'] = '';

    // if (isset($this->request->query['date'])) {

    //   $date = date('Y-m-d', strtotime($this->request->query['date']));

    //   $conditions['date'] = "AND PlantillaPersonnel.date_appointment = '$date'"; 

    //   $conditionPrint .= '&date='.$date; 

    // }  

    // if (isset($this->request->query['startDate'])) {

    //   $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

    //   $end = date('Y-m-d', strtotime($this->request->query['endDate']));

    //   $conditions['date'] = "AND PlantillaPersonnel.date_appointment >= '$start' AND PlantillaPersonnel.date_appointment <= '$end'";

    //   $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

    // }

    // $conditions['position_id'] = '';

    // if (isset($this->request->query['position_id'])) {

    //   $position_id = $this->request->query['position_id'];

    //   $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

    //   $conditionPrint .= '&position_id='.$position_id;

    // }

    // $conditions['office_id'] = '';

    // if (isset($this->request->query['office_id'])) {

    //   $office_id = $this->request->query['office_id'];

    //   $conditions['office_id'] = "AND Employee.officeId = $office_id";

    //   $conditionPrint .= '&office_id='.$office_id;

    // }

    // $conditions['appointment_status'] = '';

    // if (isset($this->request->query['appointment_status'])) {

    //   $appointment_status = $this->request->query['appointment_status'];

    //   $conditions['appointment_status'] = "AND PlantillaPersonnel.appointment_status = '$appointment_status'";

    //   $conditionPrint .= '&appointment_status='.$appointment_status;

    // }

    // // for viewing of expired contracts

    // $conditions['expired'] = '';

    // if (isset($this->request->query['expired'])) {

    //   $expired = $this->request->query['expired'];

    //   $today = date('Y-m-d');

    //   $conditions['expired'] = "AND PlantillaPersonnel.date_to < '$today'";

    //   $conditionPrint .= '&expired='.$expired;

    // }

    // for viewing of expired contracts

    $this->paginate = array('Retro'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Retro');

    //transform data

    $datas = array();

    if(!empty($tmpData)){
        
      foreach ($tmpData as $data){

        $datas[] = array(

          'id'                =>  $data['Retro']['id'],

          'employee_name'     =>  $data['Employee']['firstName'] . " " . $data['Employee']['lastName'],

          'position_name'     =>  $data['PlantillaPosition']['name'],

          'employee_id'                =>  $data['Retro']['employee_id'],

          'status'                =>  $data['Retro']['status'],

        //   'funding_charges'   =>  $data['PlantillaPersonnel']['funding_charges'],

        //   'daily_wage'        =>  $data['PlantillaPersonnel']['daily_wage'],

        //   'from'              =>  date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_from'])),

        //   'to'                =>  date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_to'])),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'tmp' => @$tmpData,

      'conditionPrint'=>@$conditionPrint,

      'paginator'=>$this->request->params['paging']['Retro']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));



    
  }
  public function view($id = null) {
 

        // conditions
        $conditions = array();

        $conditions['Retro.id'] = $id;
    
        $conditions['Retro.visible'] = true;

        $data = [];
        

        // load fuel request
        $retro = $this->Retro->find('first',array(

          'conditions' => $conditions
    
        ));

        $employee = $this->Employee->find('first', array(

          'conditions' => array(

            'Employee.id' =>  $retro['Retro']['employee_id']

          )

        ));
        $position = $this->PlantillaPosition->find('first', array(

          'conditions' => array(

            'PlantillaPosition.id' =>  $employee['Employee']['PlantillaPositionId']

          )

        ));
        
        $data['Retro'] = $retro['Retro'];

        $data['Employee'] = $employee['Employee'];

        $data['PlantillaPosition'] = $position['PlantillaPosition'];
        
    
        $response = array(
    
          'ok'         => true,
    
          'data'       => $data,
    
        );
    
        $this->set(array(
    
          'response'   => $response,
    
          '_serialize' => 'response'
    
        ));

    
  }
  public function add() {
 
    $main = $this->request->data['Retro'];

    $main['promotion_date'] = date('Y/m/d', strtotime($main['promotion_date'])).' '.date('H:i:s A', strtotime($main['promotion_date']));

    $main['date_until'] = date('Y/m/d', strtotime($main['date_until'])).' '.date('H:i:s A', strtotime($main['date_until']));

    if($this->Retro->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Retro has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      // $this->UserLog->addLogs('Retro', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Retro cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));
    
  }
  public function delete($id = null) {
 
    if($this->Retro->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Data has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Data cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

    
  }
  // public function api_confirm() {
 
    
  // }
  public function api_approved() {
 
    $main = $this->request->data;

    $main['status'] = 2;

    if($this->Retro->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Retro has been successfully saved.',

        'data' => $this->request->data,

      );

      // $this->loadModel('UserLog');

      // $this->UserLog->addLogs('Retro', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Retro cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));


  }
  public function api_disapproved() {
 
     
    $main = $this->request->data;

    $main['status'] = 3;

    if($this->Retro->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Retro has been successfully saved.',

        'data' => $this->request->data,

      );

      // $this->loadModel('UserLog');

      // $this->UserLog->addLogs('Retro', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Retro cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

    
  }


}