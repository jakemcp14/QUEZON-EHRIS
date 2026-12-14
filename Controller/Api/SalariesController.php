<?php

class SalariesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Salary',

    'SalarySub'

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

      $conditions['date'] = " AND DATE(Salary.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Salary.date) >= '$start' AND DATE(Salary.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Salary' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Salary');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Salary'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'employeeNumber'=> $data['Employee']['employeeNumber'],
     
          'employee_name' => $data[0]['full_name'],
     
          'date'          => fdate($tmp['date'],'m/d/Y'),
     
          'date_to'       => fdate($tmp['date_to'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

          'salary_type'   => $tmp['salary_type'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Salary']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Salary'];

    $sub = $this->request->data['SalarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->Salary->save($main)) {

      $id = $this->Salary->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['salary_id'] = $this->Salary->getLastInsertId();

        }

        $this->SalarySub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Salary has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Salary', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Salary cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Salary->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'SalarySub' => array(

          'conditions' => array(

            'SalarySub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Salary.id' => $id,

        'Salary.visible' => true,

      )

    ));

    if(!empty($data['SalarySub'])){

      foreach ($data['SalarySub'] as $key => $value) {

        $data['SalarySub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    $data['Salary']['date'] = !is_null($data['Salary']['date'])? date('m/d/Y', strtotime($data['Salary']['date'])):null;

    $data['Salary']['date_to'] = !is_null($data['Salary']['date_to'])? date('m/d/Y', strtotime($data['Salary']['date_to'])):null;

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

    $main = $this->request->data['Salary'];

    $sub = $this->request->data['SalarySub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_to'] = isset($main['date_to'])? date('Y-m-d', strtotime($main['date_to'])):null;

    if($this->Salary->save($main)) {
    
      $this->SalarySub->updateAll(

        array('SalarySub.visible' => 0),

        array('SalarySub.Salary_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['salary_id'] = $id;

        }

        $this->SalarySub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Salary has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Salary', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Salary cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Salary->findById($id);

    if($this->Salary->hide($id)){

      $this->SalarySub->updateAll(

        array('SalarySub.visible' => 0),

        array('SalarySub.salary_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Salary has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Salary', 'Delete',$main['Salary']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Salary cannot be remove this time',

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