<?php

class SalnsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Saln',

    'SalnChildren',

    'SalnReal',

    'SalnPersonal',

    'SalnLiability',

    'SalnEntity',

    'SalnRelative'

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

      $conditions['date'] = " AND DATE(Saln.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Saln.date) >= '$start' AND DATE(Saln.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];
      
      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND LeaveApplication.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee='.$per_employee;

    }

    $this->paginate = array('Saln' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Saln');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Saln'];

        $dataAll[] = array(

          'id'             => $tmp['id'],

          'code'           => $tmp['code'],

          'employeeNumber' => $data['Employee']['employeeNumber'],
     
          'employee_name'  => $data[0]['full_name'],
     
          'position_name'  => $data['PlantillaPosition']['position_name'],
     
          'address'        => $data[0]['address'],
     
          'asset'          => $tmp['total_asset'],
     
          'date'           => fdate($tmp['date'],'m/d/Y'),

          'remarks'        => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Saln']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Saln'];

    $main['employee_id'] = isset($main['employee_id']) ? $main['employee_id'] : $this->Session->read('Auth.User.employeeId');

    $children = $this->request->data['SalnChildren'];

    $real = $this->request->data['SalnReal'];

    $personal = $this->request->data['SalnPersonal'];

    $liability = $this->request->data['SalnLiability'];

    $entity = $this->request->data['SalnEntity'];

    $relative = $this->request->data['SalnRelative'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->Saln->save($main)) {

      $id = $this->Saln->getLastInsertId();
      
      if(!empty($children)){
        
        foreach ($children as $key => $value) {

          $children[$key]['bdate'] = isset($value['bdate'])? date('Y-m-d', strtotime($value['bdate'])):null;

          $children[$key]['saln_id'] = $id;

        }

        $this->SalnChildren->savemany($children);
      
      }
      
      if(!empty($real)){
        
        foreach ($real as $key => $value) {

          $real[$key]['saln_id'] = $id;

        }

        $this->SalnReal->savemany($real);
      
      }
      
      if(!empty($personal)){
        
        foreach ($personal as $key => $value) {

          $personal[$key]['saln_id'] = $id;

        }

        $this->SalnPersonal->savemany($personal);
      
      }
      
      if(!empty($liability)){
        
        foreach ($liability as $key => $value) {

          $liability[$key]['saln_id'] = $id;

        }

        $this->SalnLiability->savemany($liability);
      
      }
      
      if(!empty($entity)){
        
        foreach ($entity as $key => $value) {

          $entity[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $entity[$key]['saln_id'] = $id;

        }

        $this->SalnEntity->savemany($entity);
      
      }
      
      if(!empty($relative)){
        
        foreach ($relative as $key => $value) {

          $relative[$key]['saln_id'] = $id;

        }

        $this->SalnRelative->savemany($relative);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Saln has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Saln', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Saln cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Saln->find('first',array(

      'contain' => array(

        'Employee' => array(

          'PlantillaPosition' => array('name'),

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'SalnChildren' => array(

          'conditions' => array(

            'SalnChildren.visible' => true

          ),

        ),

        'SalnReal' => array(

          'conditions' => array(

            'SalnReal.visible' => true

          ),

        ),

        'SalnPersonal' => array(

          'conditions' => array(

            'SalnPersonal.visible' => true

          ),

        ),

        'SalnLiability' => array(

          'conditions' => array(

            'SalnLiability.visible' => true

          ),

        ),

        'SalnEntity' => array(

          'conditions' => array(

            'SalnEntity.visible' => true

          ),

        ),

        'SalnRelative' => array(

          'conditions' => array(

            'SalnRelative.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Saln.id' => $id,

        'Saln.visible' => true,

      )

    ));

    $data['Employee']['date_of_birth'] = $data['Employee']['date_of_birth'] != null ? fdate($data['Employee']['date_of_birth'],'m/d/Y') : '';

    if(!empty($data['SalnChildren'])){

      foreach ($data['SalnChildren'] as $key => $value) {

        $data['SalnChildren'][$key]['bdate'] = isset($value['bdate']) ? fdate($value['bdate'],'m/d/Y') : null;

      }

    }

    if(!empty($data['SalnEntity'])){

      foreach ($data['SalnEntity'] as $key => $value) {

        $data['SalnEntity'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }

    $data['Saln']['date'] = !is_null($data['Saln']['date'])? date('m/d/Y', strtotime($data['Saln']['date'])):null;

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

    $main = $this->request->data['Saln'];

    $children = $this->request->data['SalnChildren'];

    $real = $this->request->data['SalnReal'];

    $personal = $this->request->data['SalnPersonal'];

    $liability = $this->request->data['SalnLiability'];

    $entity = $this->request->data['SalnEntity'];

    $relative = $this->request->data['SalnRelative'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->Saln->save($main)) {
    
      $this->SalnChildren->updateAll(

        array('SalnChildren.visible' => 0),

        array('SalnChildren.saln_id' => $id)

      );
    
      $this->SalnReal->updateAll(

        array('SalnReal.visible' => 0),

        array('SalnReal.saln_id' => $id)

      );
    
      $this->SalnPersonal->updateAll(

        array('SalnPersonal.visible' => 0),

        array('SalnPersonal.saln_id' => $id)

      );
    
      $this->SalnLiability->updateAll(

        array('SalnLiability.visible' => 0),

        array('SalnLiability.saln_id' => $id)

      );
    
      $this->SalnEntity->updateAll(

        array('SalnEntity.visible' => 0),

        array('SalnEntity.saln_id' => $id)

      );
    
      $this->SalnRelative->updateAll(

        array('SalnRelative.visible' => 0),

        array('SalnRelative.saln_id' => $id)

      );
      
      if(!empty($children)){
        
        foreach ($children as $key => $value) {

          $children[$key]['bdate'] = isset($value['bdate'])? date('Y-m-d', strtotime($value['bdate'])):null;

          $children[$key]['saln_id'] = $id;

        }

        $this->SalnChildren->savemany($children);
      
      }
      
      if(!empty($real)){
        
        foreach ($real as $key => $value) {

          $real[$key]['saln_id'] = $id;

        }

        $this->SalnReal->savemany($real);
      
      }
      
      if(!empty($personal)){
        
        foreach ($personal as $key => $value) {

          $personal[$key]['saln_id'] = $id;

        }

        $this->SalnPersonal->savemany($personal);
      
      }
      
      if(!empty($liability)){
        
        foreach ($liability as $key => $value) {

          $liability[$key]['saln_id'] = $id;

        }

        $this->SalnLiability->savemany($liability);
      
      }
      
      if(!empty($entity)){
        
        foreach ($entity as $key => $value) {

          $entity[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $entity[$key]['saln_id'] = $id;

        }

        $this->SalnEntity->savemany($entity);
      
      }
      
      if(!empty($relative)){
        
        foreach ($relative as $key => $value) {

          $relative[$key]['saln_id'] = $id;

        }

        $this->SalnRelative->savemany($relative);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Saln has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Saln', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Saln cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Saln->findById($id);

    if($this->Saln->hide($id)){

      $this->SalnChildren->updateAll(

        array('SalnChildren.visible' => 0),

        array('SalnChildren.saln_id' => $id)

      );
    
      $this->SalnReal->updateAll(

        array('SalnReal.visible' => 0),

        array('SalnReal.saln_id' => $id)

      );
    
      $this->SalnPersonal->updateAll(

        array('SalnPersonal.visible' => 0),

        array('SalnPersonal.saln_id' => $id)

      );
    
      $this->SalnLiability->updateAll(

        array('SalnLiability.visible' => 0),

        array('SalnLiability.saln_id' => $id)

      );
    
      $this->SalnEntity->updateAll(

        array('SalnEntity.visible' => 0),

        array('SalnEntity.saln_id' => $id)

      );
    
      $this->SalnRelative->updateAll(

        array('SalnRelative.visible' => 0),

        array('SalnRelative.saln_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Saln has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Saln', 'Delete',$main['Saln']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Saln cannot be remove this time',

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