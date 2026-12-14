<?php

class OtherIncomeRegistriesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'OtherIncomeRegistry',

    'OtherIncomeRegistrySub'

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

      $conditions['date'] = " AND DATE(OtherIncomeRegistry.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(OtherIncomeRegistry.date) >= '$start' AND DATE(OtherIncomeRegistry.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('OtherIncomeRegistry' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('OtherIncomeRegistry');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['OtherIncomeRegistry'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'employeeNumber'=> $tmp['employeeNumber'],
     
          'employee_name' => $tmp['employee_name'],
     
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

      'paginator'=>$this->request->params['paging']['OtherIncomeRegistry']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['OtherIncomeRegistry'];

    $sub = $this->request->data['OtherIncomeRegistrySub'];
    
    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->OtherIncomeRegistry->save($main)) {

      $id = $this->OtherIncomeRegistry->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['income_id'] = $id;

        }

        $this->OtherIncomeRegistrySub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Other Income Registry has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Other Income Registry', 'Add',$main['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Other Income Registry cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->OtherIncomeRegistry->find('first',array(

      'contain' => array(

        'OtherIncomeRegistrySub' => array(

          'conditions' => array(

            'OtherIncomeRegistrySub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'OtherIncomeRegistry.id' => $id,

        'OtherIncomeRegistry.visible' => true,

      )

    ));

    if(!empty($data['OtherIncomeRegistrySub'])){

      foreach ($data['OtherIncomeRegistrySub'] as $key => $value) {

        $data['OtherIncomeRegistrySub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['OtherIncomeRegistry']['date'] = !is_null($data['OtherIncomeRegistry']['date'])? date('m/d/Y', strtotime($data['OtherIncomeRegistry']['date'])):null;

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

    $main = $this->request->data['OtherIncomeRegistry'];

    $sub = $this->request->data['OtherIncomeRegistrySub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->OtherIncomeRegistry->save($main)) {
    
      $this->OtherIncomeRegistrySub->updateAll(

        array('OtherIncomeRegistrySub.visible' => 0),

        array('OtherIncomeRegistrySub.income_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['income_id'] = $id;

        }
        $this->OtherIncomeRegistrySub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Other Income Registry has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Other Income Registry', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Other Income Registry cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->OtherIncomeRegistry->findById($id);

    if($this->OtherIncomeRegistry->hide($id)){

      $this->OtherIncomeRegistrySub->updateAll(

        array('OtherIncomeRegistrySub.visible' => 0),

        array('OtherIncomeRegistrySub.income_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Other Income Registry has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Other Income Registry', 'Delete',$main['OtherIncomeRegistry']['code']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Other Income Registry cannot be remove this time',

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