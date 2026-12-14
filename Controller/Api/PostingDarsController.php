<?php

class PostingDarsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PostingDar',

    'PostingDarSub'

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

      $conditions['date'] = " AND DATE(PostingDar.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(PostingDar.date) >= '$start' AND DATE(PostingDar.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('PostingDar' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PostingDar');

    $dataAll = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['PostingDar'];

        $dataAll[] = array(

          'id'            => $tmp['id'],

          'code'          => $tmp['code'],

          'name'          => $tmp['name'],

          'position'      => $tmp['position_name'],
     
          'period'        => fdate($tmp['startDate'],'m/d/Y').' - '. fdate($tmp['endDate'],'m/d/Y'),
     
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

      'paginator'=>$this->request->params['paging']['PostingDar']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['PostingDar'];

    $sub = $this->request->data['PostingDarSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->PostingDar->save($main)) {

      $id = $this->PostingDar->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['posting_dar_id'] = $id;

        }

        $this->PostingDarSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Posting Dar has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Posting Of Dar', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Posting Dar cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->PostingDar->find('first',array(

      'contain' => array(

        'PostingDarSub' => array(

          'conditions' => array(

            'PostingDarSub.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'PostingDar.id' => $id,

        'PostingDar.visible' => true,

      )

    ));

    if(!empty($data['PostingDarSub'])){

      foreach ($data['PostingDarSub'] as $key => $value) {

        $data['PostingDarSub'][$key]['date'] = isset($value['date']) ? fdate($value['date'],'m/d/Y') : null;

      }

    }


    $data['PostingDar']['date'] = !is_null($data['PostingDar']['date'])? date('m/d/Y', strtotime($data['PostingDar']['date'])):null;

    $data['PostingDar']['startDate'] = !is_null($data['PostingDar']['startDate'])? date('m/d/Y', strtotime($data['PostingDar']['startDate'])):null;

    $data['PostingDar']['endDate'] = !is_null($data['PostingDar']['endDate'])? date('m/d/Y', strtotime($data['PostingDar']['endDate'])):null;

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

    $main = $this->request->data['PostingDar'];

    $sub = $this->request->data['PostingDarSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['startDate'] = isset($main['startDate'])? date('Y-m-d', strtotime($main['startDate'])):null;

    $main['endDate'] = isset($main['endDate'])? date('Y-m-d', strtotime($main['endDate'])):null;

    if($this->PostingDar->save($main)) {
      
      $this->PostingDarSub->updateAll(

        array('PostingDarSub.visible' => 0),

        array('PostingDarSub.posting_dar_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['date'] = isset($value['date'])? date('Y-m-d', strtotime($value['date'])):null;

          $sub[$key]['posting_dar_id'] = $id;

        }

        $this->PostingDarSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Posting Dar has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Posting Of Dar', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Posting Dar cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->PostingDar->findById($id);

    if($this->PostingDar->hide($id)){

      $this->PostingDarSub->updateAll(

        array('PostingDarSub.visible' => 0),

        array('PostingDarSub.posting_dar_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Posting Dar has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Posting of Dar', 'Delete',$main['PostingDar']['code']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Posting Dar cannot be remove this time',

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