<?php

class SpmsCalendarsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'SpmsCalendar',

    'SpmsCalendarSub'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    $current_year = date('Y');

    $last_year = intval($current_year) - 1;

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(SpmsCalendar.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

      $current_year = fdate($search_date,'Y');

      $last_year = intval($current_year) - 1;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(SpmsCalendar.date) >= '$start' AND DATE(SpmsCalendar.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

      $current_year = fdate($start,'Y');

      $last_year = intval($current_year) - 1;

    }

    $this->paginate = array('SpmsCalendar' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('SpmsCalendar');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['SpmsCalendar'];

        $subs = Set::extract('{}.SpmsCalendarSub',$this->SpmsCalendarSub->find('all',array(
          
          'conditions'=>array(

            'SpmsCalendarSub.visible' => true,

            'SpmsCalendarSub.spms_id' => $tmp['id']

          ),

        )));

        $dataAll[] = array(

          'id'   => $tmp['id'],

          'activity'  => properCase($tmp['activity']),

          'subs' => !empty($subs) ? $subs : array()

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'current_year' => $current_year,

      'last_year' => $last_year,

      'data'=>@$dataAll,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['SpmsCalendar']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['SpmsCalendar'];

    $sub = $this->request->data['SpmsCalendarSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->SpmsCalendar->save($main)) {

      $id = $this->SpmsCalendar->getLastInsertId();

      if(!empty($sub)){

        foreach ($sub as $keys => $values) {

          $sub[$keys]['spms_id'] = $id;

        }

        $this->SpmsCalendarSub->create();

        $this->SpmsCalendarSub->saveMany($sub);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Strategic Performance Management System (SPMS) Calendar has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Strategic Performance Management System (SPMS) Calendar', 'Add',$main['activity']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Strategic Performance Management System (SPMS) Calendar cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->SpmsCalendar->find('first',array(

      'contain' => array(
        
        'SpmsCalendarSub' => array(

          'conditions' => array(

            'SpmsCalendarSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'SpmsCalendar.id' => $id,

        'SpmsCalendar.visible' => true,

      )

    ));

    $data['SpmsCalendar']['date'] = !is_null($data['SpmsCalendar']['date'])? date('m/d/Y', strtotime($data['SpmsCalendar']['date'])):null;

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

    $main = $this->request->data['SpmsCalendar'];

    $sub = $this->request->data['SpmsCalendarSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->SpmsCalendar->save($main)) {
    
      $this->SpmsCalendarSub->updateAll(

        array('SpmsCalendarSub.visible' => 0),

        array('SpmsCalendarSub.spms_id' => $id)

      );
      
      if(!empty($sub)){

        foreach ($sub as $keys => $values) {

          $sub[$keys]['spms_id'] = $id;

        }

        $this->SpmsCalendarSub->create();

        $this->SpmsCalendarSub->saveMany($sub);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Strategic Performance Management System (SPMS) Calendar has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Strategic Performance Management System (SPMS) Calendar', 'Edit',$main['activity']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Strategic Performance Management System (SPMS) Calendar cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->SpmsCalendar->findById($id);

    if($this->SpmsCalendar->hide($id)){

      $this->SpmsCalendarSub->updateAll(

        array('SpmsCalendarSub.visible' => 0),

        array('SpmsCalendarSub.spms_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Strategic Performance Management System (SPMS) Calendar has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Strategic Performance Management System (SPMS) Calendar', 'Delete',$main['SpmsCalendar']['activity']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Strategic Performance Management System (SPMS) Calendar cannot be remove this time',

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