<?php

class TrainingAttendancesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'TrainingAttendance',

    'TrainingAttendanceSub',

    'EmployeeLearning',

    'TrainingNomination'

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

      $conditions['date'] = " AND DATE(TrainingAttendance.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(TrainingAttendance.date) >= '$start' AND DATE(TrainingAttendance.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('TrainingAttendance'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('TrainingAttendance');

    //transform data

    $training_recomendation = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $sub){

        $tmp = $sub['TrainingAttendance'];

        $off = $sub['PlantillaOffice'];

        $training_recomendation[] = array(

          'id'           => $tmp['id'],

          'reference'    => $tmp['reference'],

          'office'       => $off['name'],

          'venue'        => $tmp['venue'],

          'period'       => fdate($tmp['date_from'],'F d - ').''.fdate($tmp['date_to'],'d, Y'),

          'training_title'   =>  properCase($tmp['training_title']),

          'resource_person'  =>  properCase($tmp['resource_person']),

          'remarks'       =>  $tmp['remarks'],

        );

      }

    }
    
    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionsPrint' => $conditionsPrint,

      'data'=>@$training_recomendation,

      'paginator'=>$this->request->params['paging']['TrainingAttendance']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['TrainingAttendance'];

    $sub = $this->request->data['TrainingAttendanceSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingAttendance->save($main)) {

      $id = $this->TrainingAttendance->getLastInsertId();
      
      $this->TrainingNomination->save(array(

        'id' => $main['nomination_id'],

        'attendance_id' => $id

      ));
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['training_attendance_id'] = $id;

        }
        
        $this->TrainingAttendanceSub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Attendance has been successfully saved.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Attendance', 'Add',$main['reference']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Attendance cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' =>'response'

    ));

  }

  public function view($id = null){

    $data = $this->TrainingAttendance->find('first',array(

      'contain' => array(

        'TrainingRecomendation' => array(

          'TrainingTitle' => array(

            'conditions' => array(

              'TrainingTitle.visible' => true

            ),

          ),

          'Resource' => array(

            'conditions' => array(

              'Resource.visible' => true

            ),

          ),

          'conditions' => array(

            'TrainingRecomendation.visible' => true

          ),

        ),

        'PlantillaOffice' => array(

          'conditions' => array(

            'PlantillaOffice.visible' => true,

          )

        ),

        'TrainingAttendanceSub' => array(

          'Employee' => array(

            'PlantillaOffice' => array(

              'conditions' => array(

                'PlantillaOffice.visible' => true

              ),

            ),

            'PlantillaPosition' => array(

              'conditions' => array(

                'PlantillaPosition.visible' => true

              ),

            ),

            'conditions' => array(

              'Employee.visible' => true

            ),

          ),

          'conditions' => array(

            'TrainingAttendanceSub.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'TrainingAttendance.id' => $id,

        'TrainingAttendance.visible' => true,

      )

    ));

    $data['TrainingAttendance']['date'] = !is_null($data['TrainingAttendance']['date'])? date('m/d/Y', strtotime($data['TrainingAttendance']['date'])):null;

    if(!empty($data['TrainingAttendanceSub'])){

      foreach ($data['TrainingAttendanceSub'] as $key => $value) {
    
        $data['TrainingAttendanceSub'][$key]['name'] = $value['Employee']['employeeNumber'].' - '.$value['Employee']['full_name'];
      
        
      }

    }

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

    $main = $this->request->data['TrainingAttendance'];

    $sub = $this->request->data['TrainingAttendanceSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TrainingAttendance->save($main)) {

      $this->TrainingAttendanceSub->updateAll(

        array('TrainingAttendanceSub.visible' => 0),

        array('TrainingAttendanceSub.training_attendance_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {
          
          $sub[$key]['training_attendance_id'] = $id;
        
        }
        
        $this->TrainingAttendanceSub->saveMany($sub);

      }  

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Attendance has been successfully updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Attendance', 'Edit',$main['reference']);

    }else{

        $response = array(

        'ok'  =>false,

        'msg' =>'L & D Attendance cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->TrainingAttendance->findById($id);

    if($this->TrainingAttendance->hide($id)){

      $this->TrainingAttendanceSub->updateAll(

        array('TrainingAttendanceSub.visible' => 0),

        array('TrainingAttendanceSub.training_attendance_id' => $id)

      );

      $response = array(

        'ok'  =>true,

        'msg' =>'L & D Attendance has been successfully deleted.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('L & D Attendance', 'Delete',$main['TrainingAttendance']['reference']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'L & D Attendance cannot be deleted this time.',

        'data'=>$id,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

}

