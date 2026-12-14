<?php

class EmployeeAssignmentsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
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

      $conditions['date'] = " AND DATE(EmployeeAssignment.start_date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(EmployeeAssignment.start_date) >= '$start' AND DATE(EmployeeAssignment.start_date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('EmployeeAssignment' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('EmployeeAssignment');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['EmployeeAssignment'];

        $dataAll[] = array(

          'id'              => $tmp['id'],

          'code'            => $tmp['reference'],

          'employee_number' => $tmp['emp_num'],
     
          'employee_name'   => $tmp['employee_name'],

          'position'        => $tmp['position'],

          'office'          => $tmp['office'],
     
          'date'            => fdate($tmp['start_date'],'m/d/Y').' - '.fdate($tmp['end_date'],'m/d/Y'),

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['EmployeeAssignment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['EmployeeAssignment'];

    $main['start_date'] = isset($main['start_date'])? date('Y-m-d', strtotime($main['start_date'])):null;

    $main['end_date'] = isset($main['end_date'])? date('Y-m-d', strtotime($main['end_date'])):null;

    if($this->EmployeeAssignment->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Assignment has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Assignment', 'Add',$main['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Employee Assignment cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->EmployeeAssignment->find('first',array(

      'conditions' => array(

        'EmployeeAssignment.id' => $id,

        'EmployeeAssignment.visible' => true,

      )

    ));

    $data['EmployeeAssignment']['start_date'] = !is_null($data['EmployeeAssignment']['start_date'])? date('m/d/Y', strtotime($data['EmployeeAssignment']['start_date'])):null;

    $data['EmployeeAssignment']['end_date'] = !is_null($data['EmployeeAssignment']['end_date'])? date('m/d/Y', strtotime($data['EmployeeAssignment']['end_date'])):null;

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

    $main = $this->request->data['EmployeeAssignment'];

    $main['start_date'] = isset($main['start_date'])? date('Y-m-d', strtotime($main['start_date'])):null;

    $main['end_date'] = isset($main['end_date'])? date('Y-m-d', strtotime($main['end_date'])):null;

    if($this->EmployeeAssignment->save($main)) {
    
      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Assignment has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Assignment', 'Edit',$main['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Employee Assignment cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->EmployeeAssignment->findById($id);

    if($this->EmployeeAssignment->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee Assignment has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Assignment', 'Delete',$main['EmployeeAssignment']['reference']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Employee Assignment cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function api_multiple($id = null){

    $main = $this->request->data['Allowance'];

    $subs = $this->request->data['AllowanceSub'];

    $employee = $this->request->data['AllowanceEmployee'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $count = $this->Allowance->find('count');

    if(!empty($employee)){

      foreach ($employee as $key => $value) {

        if($value['selected']){

          $employee_id = $value['id'];

          $allowances = $this->Allowance->find('first',array(

            'conditions' => array(

              'Allowance.visible' => true,

              'Allowance.employee_id' => $employee_id

            ),

          ));

          if(!empty($allowances)){

            $allowance_id = $allowances['Allowance']['id'];

            if(!empty($subs)){
          
              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date'])? date('Y-m-d', strtotime($values['date'])):null;

                $subs[$keys]['allowance_id'] = $allowance_id;

              }

              $this->AllowanceSub->create();

              $this->AllowanceSub->savemany($subs);
            
            }

          }else{

            $datas = "ALL-".str_pad($count + 1, 6, "0", STR_PAD_LEFT);

            $count ++;

            $this->Allowance->create();

            $this->Allowance->save(array(

              'code'           => $datas,

              'employee_id'    => $employee_id,

              'employeeNumber' => $value['employeeNumber'],

              'employee_name'  => $value['employee_name'],

              'date'           => $main['date'],

              'remarks'        => $main['remarks'],

            ));

            $allowance_id = $this->Allowance->getLastInsertId();

            if(!empty($subs)){
          
              foreach ($subs as $keys => $values) {

                $subs[$keys]['date'] = isset($values['date'])? date('Y-m-d', strtotime($values['date'])):null;

                $subs[$keys]['allowance_id'] = $allowance_id;

              }

              $this->AllowanceSub->create();

              $this->AllowanceSub->savemany($subs);
            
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

      'msg'  =>'Allowances has been saved.'

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}

?>