<?php

class RaterBuildUpsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'RaterBuildUp'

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

      $conditions['date'] = " AND DATE(RaterBuildUp.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(RaterBuildUp.date) >= '$start' AND DATE(RaterBuildUp.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('RaterBuildUp' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('RaterBuildUp');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $Assesment){

        $tmp = $Assesment['RaterBuildUp'];

        $assesments[] = array(

          'id'            => $tmp['id'],
     
          'rater'         => $tmp['rater'],
     
          'date'          => fdate($tmp['date'],'m/d/Y'),

          'remarks'       => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['RaterBuildUp']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['RaterBuildUp'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->RaterBuildUp->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Rater Build Up has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Rater Build Up', 'Add'); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Rater Build Up cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->RaterBuildUp->find('first',array(

      'conditions' => array(

        'RaterBuildUp.id' => $id,

        'RaterBuildUp.visible' => true,

      )

    ));


    $data['RaterBuildUp']['date'] = !is_null($data['RaterBuildUp']['date'])? date('m/d/Y', strtotime($data['RaterBuildUp']['date'])):null;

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

  public function edit($id = null){$main = $this->request->data['RaterBuildUp'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->RaterBuildUp->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Rater Build Up has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Rater Build Up', 'Edit'); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Rater Build Up cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->RaterBuildUp->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Rater Build Up has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Rater Build Up', 'Delete');

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Rater Build Up cannot be remove this time',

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