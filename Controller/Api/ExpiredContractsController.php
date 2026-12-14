<?php

class ExpiredContractsController extends AppController {

  public $uses = array(

    'Casual',

    'JobOrder',

    'ExpiredContract'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index(){

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    $conditions['status'] = '';

    $today = date('Y-m-d');

    if (isset($this->request->query['status'])) {

      if ($this->request->query['status'] == 'casual') {

        if (isset($this->request->query['date'])) {

          $date = date('Y-m-d', strtotime($this->request->query['date']));

          if (isset($this->request->query['office'])) { 

            $office = $this->request->query['office'];

            $conditions['date'] = "AND Casual.from = '$date' AND Casual.office_id = '$office'"; 

          }else{

            $conditions['date'] = "AND Casual.from = '$date'"; 

          }  

        }  

        if (isset($this->request->query['startDate'])) {

          $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

          $end = date('Y-m-d', strtotime($this->request->query['endDate']));

          if (isset($this->request->query['office'])) { 

            $office = $this->request->query['office'];

            $conditions['date'] = "AND Casual.from >= '$start' AND Casual.from <= '$end' AND Casual.office_id = '$office'"; 

          }else{

            $conditions['date'] = "AND Casual.from >= '$start' AND Casual.from <= '$end'";

          } 

        }

        if (!isset($this->request->query['date']) && !isset($this->request->query['startDate']) && isset($this->request->query['office'])) { 

          $office = $this->request->query['office'];

          $conditions['date'] = "AND Casual.office_id = '$office'"; 

        }

        $this->paginate = array('Casual'=>array(

          'limit'   => 25,

          'page'    => $page,

          'extra'   => array('conditions'=>$conditions),

        ));

        $tmpData = $this->paginate('Casual');

        //transform data

        $datas = array();

        foreach ($tmpData as $data){

          $data['Casual']['name_extension'] = !is_null($data['Casual']['name_extension'])? $data['Casual']['name_extension']:'N/A';

          $data['Casual']['middle_name'] = !is_null($data['Casual']['middle_name'])? $data['Casual']['middle_name']:'N/A';

          if($today >= $data['Casual']['to'] ){

            $datas[] = array(

              'id'                    =>  $data['Casual']['id'],

              'ref_no'                =>  $data['Casual']['ref_no'],

              'first_name'            =>  $data['Casual']['first_name'],

              'middle_name'           =>  $data['Casual']['middle_name'],

              'last_name'             =>  $data['Casual']['last_name'],

              'name_extension'        =>  $data['Casual']['name_extension'],

              'position_name'         =>  $data['Casual']['position_name'],

              'office_name'         =>  $data['Casual']['office_name'],

              'salary_grade'          =>  $data['Casual']['salary_grade'],

              'daily_wage'            =>  $data['Casual']['daily_wage'],

              'from'                  =>  date('m/d/Y', strtotime($data['Casual']['from'])),

              'to'                    =>  date('m/d/Y', strtotime($data['Casual']['to'])),

              'appointment_nature'    =>  $data['Casual']['appointment_nature']

            );

          }

        }

        $response = array(

          'ok'=>true,

          'msg'=>'index',

          'data'=>@$datas,

          'paginator'=>$this->request->params['paging']['Casual']

        );

      }else if($this->request->query['status'] == 'jobOrder'){

        if (isset($this->request->query['date'])) {

          $date = date('Y-m-d', strtotime($this->request->query['date']));

          if (isset($this->request->query['office'])) { 

            $office = $this->request->query['office'];

            $conditions['date'] = "AND JobOrder.from = '$date' AND JobOrder.office_id = '$office'"; 

          }else{

            $conditions['date'] = "AND JobOrder.from = '$date'"; 

          }  

        }  

        if (isset($this->request->query['startDate'])) {

          $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

          $end = date('Y-m-d', strtotime($this->request->query['endDate']));

          if (isset($this->request->query['office'])) { 

            $office = $this->request->query['office'];

            $conditions['date'] = "AND JobOrder.from >= '$start' AND JobOrder.from <= '$end' AND JobOrder.office_id = '$office'"; 

          }else{

            $conditions['date'] = "AND JobOrder.from >= '$start' AND JobOrder.from <= '$end'";

          } 

        }

        if (!isset($this->request->query['date']) && !isset($this->request->query['startDate']) && isset($this->request->query['office'])) { 

          $office = $this->request->query['office'];

          $conditions['date'] = "AND JobOrder.office_id = '$office'"; 

        }

        $this->paginate = array('JobOrder'=>array(

          'limit'   => 25,

          'page'    => $page,

          'extra'   => array('conditions'=>$conditions),

        ));

        $tmpData = $this->paginate('JobOrder');

        //transform data

        $datas = array();

        foreach ($tmpData as $data){

          if($today >= $data['JobOrder']['to'] ){

            $datas[] = array(

              'id'                =>  $data['JobOrder']['id'],

              'ref_no'            =>  $data['JobOrder']['ref_no'],

              'employee_name'     =>  $data['JobOrder']['employee_name'],

              'position_name'     =>  $data['JobOrder']['position_name'],

              'funding_charges'   =>  $data['JobOrder']['funding_charges'],

              'daily_wage'        =>  $data['JobOrder']['daily_wage'],

              'from'              =>  date('m/d/Y', strtotime($data['JobOrder']['from'])),

              'to'                =>  date('m/d/Y', strtotime($data['JobOrder']['to'])),

              'office_name'       =>  $data['JobOrder']['office_name']

            );

          }

        }

        $response = array(

          'ok'=>true,

          'msg'=>'index',

          'data'=>@$datas,

          'paginator'=>$this->request->params['paging']['JobOrder']

        );

      }else{

        $response = array();

      }

    } 

    

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}


