<?php

class FilledUnfilledPositionsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array();
  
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

      $conditions['date'] = " AND DATE(PlantillaPosition.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PlantillaPosition.date) >= '$start' AND DATE(PlantillaPosition.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id']; 

      $conditions['office_id'] = " AND PlantillaPosition.office_id = $office_id";

      $conditionsPrint .= '&office_id='.$office_id;

    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id']; 

      $conditions['position_id'] = " AND PlantillaPosition.id = $position_id";

      $conditionsPrint .= '&position_id='.$position_id;

    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      if($status == 0){

        $conditions['status'] = " AND IFNULL(PlantillaPersonnel.total,0) <= 0"; 

      }else{

        $conditions['status'] = " AND IFNULL(PlantillaPersonnel.total,0) > 0"; 

      }

      $conditionsPrint .= '&status='.$status;

    }  

    $this->loadModel('FilledUnfilledPosition');

    $this->paginate = array('FilledUnfilledPosition' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('FilledUnfilledPosition');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $datas[] = array(

          'id'               => $data['PlantillaPosition']['id'],

          'position'         => $data['PlantillaPosition']['name'],

          'item_num'         => $data['PlantillaItem']['item_num'],

          'step'             => $data['PlantillaSalarySchedule']['step'].'-'.$data['PlantillaPosition']['step'],

          'salary'           =>  @$data['PublicationVacantPosition']['salary'],

          'place_assignment' =>  $data['PlantillaPosition']['place_assignment'],

          'education'        =>  $data['PlantillaPosition']['education'],

          'training'         =>  $data['PlantillaPosition']['training'],

          'experience'       =>  $data['PlantillaPosition']['experience'],

          'eligibility'      =>  $data['PlantillaPosition']['eligibility'],

          'competency'       =>  $data['PlantillaPosition']['competency'],

          'salary'           =>  $data['PlantillaPosition']['salary'],

          'lastName'         =>  $data['PlantillaPersonnel']['lastName'],

          'firstName'        =>  $data['PlantillaPersonnel']['firstName'],

          'middleName'       =>  $data['PlantillaPersonnel']['middleName'],

          'extension'        =>  $data['PlantillaPersonnel']['extension'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['FilledUnfilledPosition']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

?>