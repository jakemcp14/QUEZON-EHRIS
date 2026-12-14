<?php

class GenerationStepIncrementsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'PlantillaOffice',

    'PlantillaItem',

    'PlantillaPosition',

    'PlantillaSalarySchedule',

    'GenerationSalaryAdjustment',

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

      $conditions['date'] = " AND DATE(GenerationSalaryAdjustment.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(GenerationSalaryAdjustment.date) >= '$start' AND DATE(GenerationSalaryAdjustment.date) <= '$end'";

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

      $conditions['status'] = "AND GenerationSalaryAdjustment.approve = $status";

      $conditionPrint .= '&status='.$status;

    }

    $conditions['index'] = "AND GenerationSalaryAdjustment.type = 'NOSI'";

    $this->paginate = array('GenerationSalaryAdjustment'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('GenerationSalaryAdjustment');

    $generations = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $generations[] = array(

          'id'           => $datas['GenerationSalaryAdjustment']['id'],

          'code'         => $datas['GenerationSalaryAdjustment']['code'],

          'name'         => $datas['GenerationSalaryAdjustment']['employee_name'],

          'status'       => $datas['GenerationSalaryAdjustment']['approve'],

          'item_number'  => $datas['GenerationSalaryAdjustment']['item_number'],

          'position'     => $datas['GenerationSalaryAdjustment']['position'],

          'office'       => $datas['GenerationSalaryAdjustment']['office'],

          // 'actual_sg'    => $datas['GenerationSalaryAdjustment']['salary_grade'].'/'.$datas['GenerationSalaryAdjustment']['step'],

          // 'adjusted_sg'  => $datas['GenerationSalaryAdjustment']['new_salary_grade'].'/'.$datas['GenerationSalaryAdjustment']['new_step'],

          'actual_sg'    => $datas['GenerationSalaryAdjustment']['salary_grade'],

          'adjusted_sg'  => $datas['GenerationSalaryAdjustment']['new_salary_grade'],

          'date'         => date('m/d/Y',strtotime($datas['GenerationSalaryAdjustment']['date']))

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'conditionPrint' => $conditionPrint,

      'data'=>@$generations,

      'paginator'=>$this->request->params['paging']['GenerationSalaryAdjustment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function add(){

    $main = $this->request->data['GenerationStepIncrement'];

    $main['circular_date'] = isset($main['circular_date'])? date('Y/m/d', strtotime($main['circular_date'])):null;

    $main['date_today'] = isset($main['date_today'])? date('Y/m/d', strtotime($main['date_today'])):null;

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['type'] = 'NOSI';

    if($this->GenerationSalaryAdjustment->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Step Increment has been Saved!.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Notice of Step Increment', 'Add',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Step Increment cannot be save this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->GenerationSalaryAdjustment->find('first',array(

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

        'GenerationSalaryAdjustment.id'    => $id,

        'GenerationSalaryAdjustment.visible' => true,

      )

    ));

    $data['GenerationSalaryAdjustment']['circular_date'] = !is_null($data['GenerationSalaryAdjustment']['circular_date'])? date('m/d/Y', strtotime($data['GenerationSalaryAdjustment']['circular_date'])):null;

    $data['GenerationSalaryAdjustment']['date_today'] = !is_null($data['GenerationSalaryAdjustment']['date_today'])? date('m/d/Y', strtotime($data['GenerationSalaryAdjustment']['date_today'])):null;

    $data['GenerationSalaryAdjustment']['date'] = !is_null($data['GenerationSalaryAdjustment']['date'])? date('m/d/Y', strtotime($data['GenerationSalaryAdjustment']['date'])):null;

    $data['GenerationStepIncrement'] = $data['GenerationSalaryAdjustment'];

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

    $main = $this->request->data['GenerationStepIncrement'];

    $main['circular_date'] = isset($main['circular_date'])? date('Y/m/d', strtotime($main['circular_date'])):null;

    $main['date_today'] = isset($main['date_today'])? date('Y/m/d', strtotime($main['date_today'])):null;

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    $main['type'] = 'NOSI';

    if($this->GenerationSalaryAdjustment->save($main)) {
     
      $response = array(

        'ok'  =>true,

        'msg' =>'Step Increment has been Successfully Updated.',

        'data'=>$this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Notice of Step Increment', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Step Increment cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->GenerationSalaryAdjustment->findById($id);

    if($this->GenerationSalaryAdjustment->hide($id)){

      $response = array(

        'ok'  =>true,

        'msg' =>'Step Increment has been Successfully Deleted!.',

        'data'=>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Notice of Step Increment', 'Delete',$main['GenerationSalaryAdjustment']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Step Increment cannot be deleted this time.',

        'data'=>$id,

      );

    }

      $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function api_approve($id = null){

    $main = $this->GenerationSalaryAdjustment->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->GenerationSalaryAdjustment->create();

    if($this->GenerationSalaryAdjustment->save($data)){

      // updating casual

      $new_salary_grade_id = $main['GenerationSalaryAdjustment']['new_salary_grade_id'];

      $new_salary_grade = $main['GenerationSalaryAdjustment']['new_salary_grade'];

      $new_step = $main['GenerationSalaryAdjustment']['new_step'];

      $new_monthly_salary = $main['GenerationSalaryAdjustment']['new_monthly_salary'];

      $employee_id = $main['GenerationSalaryAdjustment']['employee_id'];

      if($main['GenerationSalaryAdjustment']['employee_status'] == 'Regular'){

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.salary_grade_id = $new_salary_grade_id,

            PlantillaPersonnel.salary_grade = $new_salary_grade,

            PlantillaPersonnel.step = $new_step

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'REGULAR'

        ");

      }else{

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.salary_grade_id = $new_salary_grade_id,

            PlantillaPersonnel.salary_grade = '$new_salary_grade',

            PlantillaPersonnel.daily_wage = '$new_monthly_salary'

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'REGULAR'

        ");

      }

      // end updating plantilla personnel

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Notice of Step Increment', 'Approve',$main['GenerationStepIncrement']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Notice of Step Increment coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }  

  public function api_disapprove($id = null){

    $main = $this->GenerationSalaryAdjustment->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $this->GenerationSalaryAdjustment->create();

    if($this->GenerationSalaryAdjustment->save($data)){

      // updating casual

      $salary_grade_id = $main['GenerationSalaryAdjustment']['salary_grade_id'];

      $salary_grade = $main['GenerationSalaryAdjustment']['salary_grade'];

      $step = $main['GenerationSalaryAdjustment']['step'];

      $monthly_salary = $main['GenerationSalaryAdjustment']['monthly_salary'];

      $employee_id = $main['GenerationSalaryAdjustment']['employee_id'];

      if($main['GenerationSalaryAdjustment']['employee_status'] == 'Permanent'){

        $query = $this->PlantillaPersonnel->query("

          UPDATE

            plantilla_personnels as PlantillaPersonnel 

          SET 

            PlantillaPersonnel.salary_grade_id = $salary_grade_id,

            PlantillaPersonnel.salary_grade = $salary_grade,

            PlantillaPersonnel.step = $step

          WHERE 

            PlantillaPersonnel.employee_id = $employee_id AND

            PlantillaPersonnel.visible = true AND

            PlantillaPersonnel.appointment_status = 'REGULAR'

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

            PlantillaPersonnel.appointment_status = 'REGULAR'

        ");

      }

      // end updating plantilla personnel

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Notice of Step Increment', 'Disapprove',$main['GenerationStepIncrement']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Step Increment coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }  

  public function api_multiple($id = null){

    $main = $this->request->data['GenerationStepIncrement'];

    $subs = $this->request->data['GenerationStepIncrementSub'];

    $count = $this->GenerationSalaryAdjustment->find('count', array(

      'conditions' => array(

        'GenerationSalaryAdjustment.type' => 'NOSI'

      ),

    ));

    if(!empty($subs)){

      foreach ($subs as $key => $value) {

        $year = $this->Global->Settings('active_year');
        
        $sg = $this->PlantillaSalarySchedule->find('first',array(
          
          'conditions' => array(

            'PlantillaSalarySchedule.step' => $value['salary_grade'],

            'YEAR(PlantillaSalarySchedule.schedule)' => $year

          ),

        ));

        $new_monthly_salary = 0;

        if(!empty($sg)){

          if($value['due_step'] == '1'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level1'];

          }else if($value['due_step'] == '2'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level2'];

          }else if($value['due_step'] == '3'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level3'];

          }else if($value['due_step'] == '4'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level4'];

          }else if($value['due_step'] == '5'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level5'];

          }else if($value['due_step'] == '6'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level6'];

          }else if($value['due_step'] == '7'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level7'];

          }else if($value['due_step'] == '8'){

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level8'];

          }else{

            $new_monthly_salary = $sg['PlantillaSalarySchedule']['level8'];

          }

        }

        $main['circular_date'] = isset($main['circular_date'])? date('Y-m-d', strtotime($main['circular_date'])):null;

        $main['date_today'] = isset($main['date_today'])? date('Y-m-d', strtotime($main['date_today'])):null;

        $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

        $datas = "NOSI-".str_pad($count + 1, 6, "0", STR_PAD_LEFT);

        $count ++;
        
        $this->GenerationSalaryAdjustment->create();

        $this->GenerationSalaryAdjustment->save(array(

          'code'              => $datas,

          'employee_id'       => $value['employee_id'],

          'employeeNumber'    => $value['employeeNumber'],

          'employee_status'   => 'Permanent',

          'employee_name'     => $value['name'],

          'office'            => $value['office_name'],

          'position'          => $value['position_name'],

          'circular_no'       => $main['circular_no'],

          'circular_date'     => $main['circular_date'],

          'date_today'        => $main['date_today'],

          'date'              => $main['date'],

          'salary_grade_id'   => $value['salary_grade_id'],

          'salary_grade'      => $value['salary_grade'],

          'step'              => $value['step'],

          'item_number'       => $value['item_number'],

          'monthly_salary'    => $value['salary'],

          'new_salary_grade_id' => $value['salary_grade_id'],

          'new_salary_grade'    => $value['salary_grade'],

          'new_step'            => $value['due_step'],

          'new_monthly_salary'  => $new_monthly_salary,

          'type'                => 'NOSI'
        ));

      }

    }

    $response = array(

      'ok'   => true,

      'data' => $main,

      'sub' => $subs,

      'msg'  =>'Notice of Step Increment has been saved.'

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }  

}

