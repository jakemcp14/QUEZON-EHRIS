<?php

class PromotionsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Promotion',

    'PlantillaOffice',

    'PlantillaItem',

    'PlantillaPosition',

    'PlantillaSalarySchedule',

    'PlantillaPersonnel',

    'Casual',

    'UserLog'

  );

  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditionPrint = "";

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search='.$search;

    }
    
    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Promotion.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Promotion.date) >= '$start' AND DATE(Promotion.date) <= '$end'";

      $conditionPrint .= '&startDate='.$start.'&endDate='.$end;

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

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND Promotion.approve = $status";

      $conditionPrint .= '&status='.$status;

    }

    $this->paginate = array('Promotion'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('Promotion');

    $generations = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $generations[] = array(

          'id'           => $datas['Promotion']['id'],

          'code'         => $datas['Promotion']['code'],

          'name'         => $datas['Promotion']['employee_name'],

          'actual_sg'    => $datas['Promotion']['salary_grade'].'/'.$datas['Promotion']['step'],

          'adjusted_sg'  => $datas['Promotion']['new_salary_grade'].'/'.$datas['Promotion']['new_step'],

          'date'         => date('m/d/Y',strtotime($datas['Promotion']['date'])),

          'position'     => $datas['Promotion']['position_name'],

          'office'       => $datas['Promotion']['office_name'],

          'status'       => $datas['Promotion']['approve'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionPrint' => $conditionPrint,

      'data'=>@$generations,

      'paginator'=>$this->request->params['paging']['Promotion']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['Promotion'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['date_today'] = isset($main['date_today'])? date('Y/m/d', strtotime($main['date_today'])):null;

    if($this->Promotion->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Promotion has been Saved!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Promotion', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Promotion cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->Promotion->find('first',array(

      'contain'    => array(

        'Employee' => array(

          'PlantillaOffice',

          'PlantillaPosition',

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Promotion.id'    => $id,

        'Promotion.visible' => true,

      )

    ));

    $data['Promotion']['date'] = !is_null($data['Promotion']['date'])? date('m/d/Y', strtotime($data['Promotion']['date'])):null;

    $data['Promotion']['date_today'] = !is_null($data['Promotion']['date_today'])? date('m/d/Y', strtotime($data['Promotion']['date_today'])):null;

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

    $main = $this->request->data['Promotion'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Promotion->save($main)) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'Promotion has been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Promotion', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Promotion cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Promotion->findById($id);

    if($this->Promotion->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Promotion has been Successfully Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Promotion', 'Delete',$main['Promotion']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Promotion cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $main = $this->Promotion->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->Promotion->create();

    if($this->Promotion->save($data)){

      // updating casual

      $new_authorized = $main['Promotion']['new_authorized'];

      $new_actual = $main['Promotion']['new_actual'];

      $new_salary_grade_id = $main['Promotion']['new_salary_grade_id'];

      $new_salary_grade = $main['Promotion']['new_salary_grade'];

      $new_step = $main['Promotion']['new_step'];

      $date = $main['Promotion']['date'];

      $new_position_id = $main['Promotion']['new_position_id'];

      $new_position_name = $main['Promotion']['new_position_name'];

      $item_id = $main['Promotion']['new_item_number_id'];

      $new_item_number = $main['Promotion']['new_item_number'];

      $new_monthly_salary = $main['Promotion']['new_monthly_salary'];
      
      $salary_grade_id = $main['Promotion']['new_salary_grade_id'];
      
      $salary_grade = $main['Promotion']['new_salary_grade'];

      $step = $main['Promotion']['new_step'];

      $new_monthly_salary = $main['Promotion']['new_monthly_salary'];

      $employee_id = $main['Promotion']['employee_id'];

      if($main['Promotion']['employee_status'] == 'Regular'){

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.authorized = $new_authorized,

            PlantillaPersonnel.actual = $new_actual,

            PlantillaPersonnel.step = $new_step,

            PlantillaPersonnel.position_id = $new_position_id,

            PlantillaPersonnel.position_name = '$new_position_name',

            PlantillaPersonnel.item_id = $item_id,

            PlantillaPersonnel.item_number = '$new_item_number',

            PlantillaPersonnel.salary_grade_id = '$salary_grade_id',

            PlantillaPersonnel.salary_grade = '$salary_grade',

            PlantillaPersonnel.step = '$step'

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'REGULAR'

        ");

        $query1 = $this->PlantillaPersonnel->query("

          UPDATE

            employees as Employee 

          SET 

            Employee.PlantillaPositionId = $new_position_id

          WHERE 

            Employee.id = $employee_id AND

            Employee.visible = true

        ");

      }else{

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.salary_grade_id = $new_salary_grade_id,

            PlantillaPersonnel.salary_g rade = '$new_salary_grade',

            PlantillaPersonnel.daily_wage = '$new_monthly_salary'

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'CASUAL'

        ");

        $query1 = $this->PlantillaPersonnel->query("

          UPDATE

            employees as Employee 

          SET 

            Employee.PlantillaPositionId = $new_position_id

          WHERE 

            Employee.id = $employee_id AND

            Employee.visible = true

        ");

      }

      // end updating plantilla personnel

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Promotion', 'Approve',$main['Promotion']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Leave Application coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }  

  public function api_disapprove($id = null){

    $main = $this->Promotion->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $this->Promotion->create();

    if($this->Promotion->save($data)){

      // updating casual

      $authorized = $main['Promotion']['authorized'];

      $actual = $main['Promotion']['actual'];

      $new_salary_grade_id = $main['Promotion']['new_salary_grade_id'];

      $new_salary_grade = $main['Promotion']['new_salary_grade'];

      $step = $main['Promotion']['step'];

      $date = $main['Promotion']['date'];

      $position_id = $main['Promotion']['position_id'];

      $position_name = $main['Promotion']['position_name'];

      $item_id = $main['Promotion']['item_number_id'];

      $item_number = $main['Promotion']['item_number'];

      $monthly_salary = $main['Promotion']['monthly_salary'];
      
      $salary_grade_id = $main['Promotion']['salary_grade_id'];

      $salary_grade = $main['Promotion']['salary_grade'];

      $step = $main['Promotion']['step'];

      $employee_id = $main['Promotion']['employee_id'];

      if($main['Promotion']['employee_status'] == 'Permanent'){

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.authorized = $authorized,

            PlantillaPersonnel.actual = $actual,

            PlantillaPersonnel.step = $step,

            PlantillaPersonnel.position_id = $position_id,

            PlantillaPersonnel.position_name = '$position_name',

            PlantillaPersonnel.item_id = $item_id,

            PlantillaPersonnel.item_number = '$item_number',

            PlantillaPersonnel.salary_grade_id = '$salary_grade_id',

            PlantillaPersonnel.salary_grade = '$salary_grade',

            PlantillaPersonnel.step = '$step'

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'REGULAR'

        ");

        $query1 = $this->PlantillaPersonnel->query("

          UPDATE

            employees as Employee 

          SET 

            Employee.PlantillaPositionId = $position_id

          WHERE 

            Employee.id = $employee_id AND

            Employee.visible = true

        ");

      }else{

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.salary_grade_id = $salary_grade_id,

            PlantillaPersonnel.salary_grade = '$salary_grade',

            PlantillaPersonnel.daily_wage = '$monthly_salary'

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'CASUAL'

        ");

        $query1 = $this->PlantillaPersonnel->query("

          UPDATE

            employees as Employee 

          SET 

            Employee.PlantillaPositionId = $position_id

          WHERE 

            Employee.id = $employee_id AND

            Employee.visible = true

        ");

      }

      // end updating plantilla personnel

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Promotion', 'Disapprove',$main['Promotion']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Promotion coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }  

}

