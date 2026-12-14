<?php

class TardinessBuildUpsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses  = array(

    'TardinessBuildUp',

    'Employee',

    'UserLog'

  );

  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND TardinessBuildUp.date = '$date'"; 

    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id='.$position_id;

    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id='.$office_id;

    }
  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND TardinessBuildUp.date >= '$start' AND TardinessBuildUp.date <= '$end'";

    }



    $this->paginate = array('TardinessBuildUp'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TardinessBuildUp');

    $tardiness_buildups = array();

    foreach ($tmpData as $datas){

    $tardiness_buildups[] = array(

      'id'           =>  $datas['TardinessBuildUp']['id'],

      'code'           =>  $datas['TardinessBuildUp']['code'],

      'name'         =>  $datas['TardinessBuildUp']['employee_name'],

      'designation'        => $datas['Employee']['designation'],

      'position_name'      => $datas['PlantillaPosition']['name'],

      'office_name'        => $datas['PlantillaOffice']['name'],

      'date'     => fdate($datas['TardinessBuildUp']['date'],'m/d/Y'),

      'remarks'         =>  $datas['TardinessBuildUp']['remarks'],

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$tardiness_buildups,

        'paginator'=>$this->request->params['paging']['TardinessBuildUp']

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TardinessBuildUp'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->TardinessBuildUp->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Tardiness has been successfully saved!',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Tardiness Build-Up', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Tardiness cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TardinessBuildUp->find('first',array(

        'conditions' => array(

        'TardinessBuildUp.id'    => $id,

        'TardinessBuildUp.visible' => true,

        )

    ));

    $data['TardinessBuildUp']['date'] = !is_null($data['TardinessBuildUp']['date'])? date('m/d/Y', strtotime($data['TardinessBuildUp']['date'])):null;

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

    $main = $this->request->data['TardinessBuildUp'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->TardinessBuildUp->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Tardiness has been Updated!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Tardiness Build-Up', 'Edit',$main['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Tardiness cannot Updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TardinessBuildUp->findById($id);

    if($this->TardinessBuildUp->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Tardiness has been Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Tardiness Build-Up', 'Delete',$main['TardinessBuildUp']['code']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Tardiness cannot be deleted this time!.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

 }


}



