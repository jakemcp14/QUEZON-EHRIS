<?php

class DibarsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Dibar',

    'DibarDecision',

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

      $conditions['date'] = " AND DATE(Dibar.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Dibar.date) >= '$start' AND DATE(Dibar.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Dibar' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Dibar');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Dibar'];

        $employee = $data['Employee'];

        $plantilla = $data['PlantillaPosition'];

        $assesments[] = array(

          'id'            => $tmp['id'],

          'lastName'      => $employee['lastName'],

          'firstName'     => $employee['firstName'],

          'middleName'    => $employee['middleName'],

          'extension'     => $employee['extension'],

          'gender'        => $employee['gender'],

          'birth'         => fdate($employee['date_of_birth'],'m/d/Y').' - '.$employee['place_of_birth'],

          'position_name' => $plantilla['name'],

          'category'      => $tmp['category'],

          'agency'        => $tmp['agency'],

          'date_of_examination' => $tmp['date_of_examination'],

          'rating'        => $tmp['rating'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Dibar']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Dibar'];

    $decision = $this->request->data['DibarDecision'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Dibar->save($main)) {

      $id = $this->Dibar->getLastInsertId();
      
      if(!empty($decision)){
        
        foreach ($decision as $key => $value) {

          $decision[$key]['dibar_id'] = $id;
          
        }

        $this->DibarDecision->saveMany($decision);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Dibar has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Dibar', 'Add');

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Dibar cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Dibar->find('first',array(

      'contain' => array(

        'DibarDecision' => array(

          'conditions' => array(

            'DibarDecision.visible' => true

          ),

        ),

        'Employee' => array(

          'PlantillaPosition' => array(

            'conditions' => array(

              'PlantillaPosition.visible' => true

            ),

          ),

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Dibar.id' => $id,

        'Dibar.visible' => true,

      )

    ));

    $data['Dibar']['date'] = !is_null($data['Dibar']['date'])? date('m/d/Y', strtotime($data['Dibar']['date'])):null;

    $data['Dibar']['birth'] = fdate($data['Employee']['date_of_birth'],'m/d/Y').' - '.$data['Employee']['place_of_birth'];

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

    $main = $this->request->data['Dibar'];

    $decision = $this->request->data['DibarDecision'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Dibar->save($main)) {
    
      $this->DibarDecision->updateAll(

        array('DibarDecision.visible' => 0),

        array('DibarDecision.dibar_id' => $id)

      );
      
      if(!empty($decision)){
        
        foreach ($decision as $key => $value) {

          $decision[$key]['dibar_id'] = $id;
          
        }

        $this->DibarDecision->saveMany($decision);
      
      }


      $response = array(

        'ok'   => true,

        'msg'  => 'Dibar has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Dibar', 'Edit');

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Dibar cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Dibar->findById($id);

    if($this->Dibar->hide($id)){

      $this->DibarDecision->updateAll(

        array('DibarDecision.visible' => 0),

        array('DibarDecision.dibar_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Dibar has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Dibar', 'Delete'); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Dibar cannot be remove this time',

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