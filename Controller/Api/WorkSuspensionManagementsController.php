<?php

App::uses('AppController', 'Controller');

class WorkSuspensionManagementsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'WorkSuspensionManagement',

    'DailyTimeRecordSub'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND WorkSuspensionManagement.date = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND WorkSuspensionManagement.date >= '$start' AND WorkSuspensionManagement.date <= '$end'";

    }

    $this->paginate = array('WorkSuspensionManagement'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('WorkSuspensionManagement');

    $data = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $tmp = $datas['WorkSuspensionManagement'];

        $data[] = array(

          'id'           => $tmp['id'],

          'code'         => $tmp['code'],

          'schedule'     => $tmp['schedule'],

          'date'         => fdate($tmp['date'],'m/d/Y'),

          'description'  => strtoupper($tmp['description']),

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $data,

      'paginator' => $this->request->params['paging']['WorkSuspensionManagement']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $tmpData = $this->WorkSuspensionManagement->findById($id);

    $tmpData['WorkSuspensionManagement']['date'] = fdate($tmpData['WorkSuspensionManagement']['date'],'m/d/Y');

    $response = array(

      'ok'   => true,

      'data' => $tmpData,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {

    $main = $this->request->data['WorkSuspensionManagement'];

    $main['date'] = fdate($main['date'],'Y-m-d');

    if($this->WorkSuspensionManagement->save($main)) {

      $id = $this->WorkSuspensionManagement->getLastInsertId();

      $date = $main['date'];

      $sched = $main['schedule'];

      $query = $this->DailyTimeRecordSub->query("

        UPDATE

          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

        SET

          DailyTimeRecordSub.work_suspension_id = $id,

          DailyTimeRecordSub.schedule = '$sched'

        WHERE 

          DailyTimeRecordSub.date = '$date' AND

          DailyTimeRecordSub.visible = true AND

          DailyTimeRecordEmployee.visible = true

      ");


      $response = array(

        'ok'   => true,

        'msg'  => 'Work Suspension has been saved.',

        'data' =>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Work Suspension', 'Add',$main['code']);

    } else {

       $response = array(

        'ok'  =>true,

        'data'=>$this->request->data

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['WorkSuspensionManagement'];

    $main['date'] = fdate($main['date'],'Y-m-d');

    $date = $main['date'];

    $sched = $main['schedule'];

    if($this->WorkSuspensionManagement->save($main)) {

      // UPDATING RECORD MAKING IT NULL

      $query = $this->DailyTimeRecordSub->query("

        UPDATE


          daily_time_record_subs as DailyTimeRecordSub

        SET

          DailyTimeRecordSub.work_suspension_id = null,

          DailyTimeRecordSub.schedule = null


        WHERE 

          DailyTimeRecordSub.work_suspension_id = $id

      ");

      // UPDATING RECORD WITH SELECTED DATE
      $query_1 = $this->DailyTimeRecordSub->query("

        UPDATE

          daily_time_record_employees as DailyTimeRecordEmployee LEFT JOIN

          daily_time_record_subs as DailyTimeRecordSub ON DailyTimeRecordEmployee.id = DailyTimeRecordSub.daily_time_record_employee_id

        SET

          DailyTimeRecordSub.work_suspension_id = $id,

          DailyTimeRecordSub.schedule = '$sched'

        WHERE 

          DailyTimeRecordSub.date = '$date' AND

          DailyTimeRecordSub.visible = true AND

          DailyTimeRecordEmployee.visible = true

      ");

      //END 

      $date = $main['date'];

      
 
      $response = array(

        'ok'    => true,

        'msg'  => 'Work Suspension has been updated.',

        'data'  => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Work Suspension', 'Edit',$main['code']);

    } else {

      $response = array(

        'ok'    => true,

        'msg'   => 'Cannot update',

        'data'  => $this->request->data,

      );

    }

    $this->set(array(

      'response'    => $response,

      '_serialize'  => 'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->WorkSuspensionManagement->findById($id);

    if ($this->WorkSuspensionManagement->hide($id)) {
        
      $query = $this->DailyTimeRecordSub->query("

        UPDATE


          daily_time_record_subs as DailyTimeRecordSub

        SET

          DailyTimeRecordSub.work_suspension_id = null,

          DailyTimeRecordSub.schedule = null


        WHERE 

          DailyTimeRecordSub.work_suspension_id = $id

      ");

      $response = array(

        'ok'   => true,

        'msg'  => 'Work Suspension has been deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Work Suspension', 'Delete',$main['WorkSuspensionManagement']['code']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Data cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}