<?php

App::uses('AppController', 'Controller');

class HolidayManagementsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['HolidayManagement.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('HolidayManagement'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('HolidayManagement');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['HolidayManagement']['id'],

         'name'         => $datas['HolidayManagement']['name'],

         'date'         => fdate($datas['HolidayManagement']['date'],'F d'),

         'type'         => $datas['HolidayManagement']['type']

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['HolidayManagement']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->HolidayManagement->find('first', array(

      'conditions' => array(

        'visible' => true ,

        'id'      => $id,

      )

    ));

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
      
		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

		));

	}

  public function edit($id = null){

    $main = $this->request->data['HolidayManagement'];

    if($this->HolidayManagement->save($main)) {

      // after updating holiday, re-sync affected DTR sub records
      if (!empty($main['id'])) {
        $this->api_sync($main['id']);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Holiday has beed successfully updated.',

        'data' => $this->request->data,

      );

      // $this->loadModel('UserLog');

      // $this->UserLog->addLogs('Allowance', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Holiday cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function add() {

    $main = $this->request->data['HolidayManagement'];

    if($this->HolidayManagement->save($main)) {

      $savedId = $this->HolidayManagement->getLastInsertId();

      // sync to DTR subs so the UI highlights rows matching this holiday
      $this->api_sync($savedId);

      $response = array(

        'ok'  =>true,

        'msg' =>'Holiday has been saved.',

        'data'=>$this->request->data

      );
	    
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

  public function delete($id = null) {

    $main = $this->HolidayManagement->findById($id);

    if ($this->HolidayManagement->hide($id)) {

      // clear holiday_id from dtr subs that referenced this holiday
      $this->loadModel('DailyTimeRecordSub');
      $this->DailyTimeRecordSub->updateAll(
        array('DailyTimeRecordSub.holiday_id' => 'NULL'),
        array('DailyTimeRecordSub.holiday_id' => $id)
      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Holiday has been deleted'

      );

    //   $this->loadModel('UserLog');

		  // $this->UserLog->addLogs('Type Of Leave', 'Delete',$main['TypeOfLeave']['name']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Holiday cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_sync($id = null) {

    $holiday = $this->HolidayManagement->find('first', array(

      'conditions' => array(

        'HolidayManagement.visible' => true,

        'HolidayManagement.id' => $id,

      )

    ));

    if (empty($holiday)) {

      $response = array(

        'ok' => false,

        'msg' => 'Holiday not found.',

      );

    } else {

      $holidayDate = $holiday['HolidayManagement']['date'];

      if (preg_match('/^\d{1,2}\/\d{1,2}$/', $holidayDate)) {

        list($month, $day) = explode('/', $holidayDate);

        $holidayDay = sprintf('%02d/%02d', $month, $day);

      } else {

        $timestamp = strtotime($holidayDate);

        $holidayDay = $timestamp ? date('m/d', $timestamp) : $holidayDate;

      }

      $this->loadModel('DailyTimeRecordSub');

      $conditions = array(

        "DATE_FORMAT(DailyTimeRecordSub.date, '%m/%d') = '$holidayDay'",

        'DailyTimeRecordSub.visible' => true,

      );

      $recordCount = $this->DailyTimeRecordSub->find('count', array(

        'conditions' => $conditions,

      ));

      // Debug log: record count and conditions
      $this->log("HolidayManagement.api_sync called: id={$id}, holidayDay={$holidayDay}, recordCount={$recordCount}", 'debug');

      // Include debug info in response for easier frontend diagnostics
      $debugInfo = array(
        'method' => isset($this->request) && isset($this->request->method) ? $this->request->method() : null,
        'holidayDay' => $holidayDay,
        'recordCount' => $recordCount,
      );
      if ($recordCount > 0) {

        $this->DailyTimeRecordSub->updateAll(

          array('DailyTimeRecordSub.holiday_id' => $id),

          $conditions

        );

      }

      $response = array(

        'ok' => true,

        'msg' => 'Holiday has been synced to DTR records.',

        'updated' => $recordCount,
        'debug' => $debugInfo,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response',

    ));

  }
   
}