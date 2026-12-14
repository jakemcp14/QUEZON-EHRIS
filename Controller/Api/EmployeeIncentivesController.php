<?php

class EmployeeIncentivesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'EmployeeIncentive',

    'EmployeeIncentiveSub'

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

      $conditions['date'] = " AND DATE(EmployeeIncentive.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(EmployeeIncentive.date) >= '$start' AND DATE(EmployeeIncentive.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('EmployeeIncentive' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('EmployeeIncentive');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['EmployeeIncentive'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'employeeNumber'=> $data['Employee']['employeeNumber'],
     
          'employee_name' => properCase($data[0]['full_name']),

          'incentive'        => $data[0]['incentive'],
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => properCase($tmp['remarks']),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['EmployeeIncentive']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['EmployeeIncentive'];

    $sub = $this->request->data['EmployeeIncentiveSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->EmployeeIncentive->save($main)) {

      $id = $this->EmployeeIncentive->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['employee_incentive_id'] = $this->EmployeeIncentive->getLastInsertId();

        }

        $this->EmployeeIncentiveSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Incentive has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Incentive', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Employee Incentive cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->EmployeeIncentive->find('first',array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'EmployeeIncentiveSub' => array(

          'conditions' => array(

            'EmployeeIncentiveSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'EmployeeIncentive.id' => $id,

        'EmployeeIncentive.visible' => true,

      )

    ));

    if(!empty($data['EmployeeIncentiveSub'])){

      foreach ($data['EmployeeIncentiveSub'] as $key => $value) {

        $data['EmployeeIncentiveSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['EmployeeIncentive']['date'] = !is_null($data['EmployeeIncentive']['date'])? date('m/d/Y', strtotime($data['EmployeeIncentive']['date'])):null;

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

    $main = $this->request->data['EmployeeIncentive'];

    $sub = $this->request->data['EmployeeIncentiveSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->EmployeeIncentive->save($main)) {
    
      $this->EmployeeIncentiveSub->updateAll(

        array('EmployeeIncentiveSub.visible' => 0),

        array('EmployeeIncentiveSub.employee_incentive_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y/m/d', strtotime($value['date'])):null;

          $sub[$key]['employee_incentive_id'] = $id;

        }

        $this->EmployeeIncentiveSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Incentive has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Incentive', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Employee Incentive cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->EmployeeIncentive->findById($id);

    if($this->EmployeeIncentive->hide($id)){

      $this->EmployeeIncentiveSub->updateAll(

        array('EmployeeIncentiveSub.visible' => 0),

        array('EmployeeIncentiveSub.employee_incentive_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Incentive has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Incentive', 'Delete',$main['EmployeeIncentive']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Employee Incentive cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function api_multiple($id = null){

    $main = $this->request->data['EmployeeIncentive'];

    $subs = $this->request->data['EmployeeIncentiveSub'];

    $employee = $this->request->data['EmployeeIncentiveEmployee'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $count = $this->EmployeeIncentive->find('count');

    if(!empty($employee)){

      foreach ($employee as $key => $value) {

        if($value['selected']){

          $employee_id = $value['id'];

          $incentives = $this->EmployeeIncentive->find('first',array(

            'conditions' => array(

              'EmployeeIncentive.visible' => true,

              'EmployeeIncentive.employee_id' => $employee_id

            ),

          ));

          if(!empty($incentives)){

            $employee_incentive_id = $incentives['EmployeeIncentive']['id'];

            if(!empty($subs)){
          
              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date'])? date('Y-m-d', strtotime($values['date'])):null;

                $subs[$keys]['employee_incentive_id'] = $employee_incentive_id;

              }

              $this->EmployeeIncentiveSub->create();

              $this->EmployeeIncentiveSub->savemany($subs);
            
            }

          }else{

            $datas = "BNS-".str_pad($count + 1, 6, "0", STR_PAD_LEFT);

            $count ++;

            $this->EmployeeIncentive->create();

            $this->EmployeeIncentive->save(array(

              'code'           => $datas,

              'employee_id'    => $employee_id,

              'employee_name'  => $value['employee_name'],

              'date'           => $main['date'],

              'remarks'        => $main['remarks'],

            ));

            $employee_incentive_id = $this->EmployeeIncentive->getLastInsertId();

            if(!empty($subs)){
          
              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date'])? date('Y-m-d', strtotime($values['date'])):null;

                $subs[$keys]['employee_incentive_id'] = $employee_incentive_id;

              }

              $this->EmployeeIncentiveSub->create();

              $this->EmployeeIncentiveSub->savemany($subs);
            
            }

          }

        }

      }

    }

    $response = array(

      'ok'   => true,

      'data' => $main,

      'sub'  => $subs,

      'employee'  => $employee,

      'msg'  =>'Employee Incentive has been saved.'

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

?>