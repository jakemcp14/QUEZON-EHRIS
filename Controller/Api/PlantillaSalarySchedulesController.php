<?php
App::uses('AppModel', 'Model');

class PlantillaSalarySchedulesController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'PlantillaSalarySchedule'

  );
  public function index()
  {

    //with pagination
    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditions['condition'] = '';

    $conditionsPrint = '';

    //search by date

    if (isset($this->request->query['date'])) {

      $schedule = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['condition'] = "AND PlantillaSalarySchedule.date = '$schedule'";

      $trigerred = 1;
    }

    $conditions = array();

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['year'])) {

      $year = $this->request->query['year'];

      $conditions['date'] = "AND YEAR(PlantillaSalarySchedule.schedule) = '$year'";

      $conditionsPrint .= "&year=" . $year;
    } else {

      $year = $this->Global->Settings('active_year');

      $conditions['date'] = "AND YEAR(PlantillaSalarySchedule.schedule) = '$year'";
    }

    $this->paginate = array('PlantillaSalarySchedule' => array(

      'limit'   => 50,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PlantillaSalarySchedule');

    $datas = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $datas[] = array(


          'id'          => $data['PlantillaSalarySchedule']['id'],

          'category_id'          => $data['PlantillaSalarySchedule']['category_id'],

          'schedule'        => $data['PlantillaSalarySchedule']['schedule'],

          'step'        => $data['PlantillaSalarySchedule']['step'],

          'level1'      => $data['PlantillaSalarySchedule']['level1'],

          'level2'      => $data['PlantillaSalarySchedule']['level2'],

          'level3'      => $data['PlantillaSalarySchedule']['level3'],

          'level4'      => $data['PlantillaSalarySchedule']['level4'],

          'level5'      => $data['PlantillaSalarySchedule']['level5'],

          'level6'      => $data['PlantillaSalarySchedule']['level6'],

          'level7'      => $data['PlantillaSalarySchedule']['level7'],

          'level8'      => $data['PlantillaSalarySchedule']['level8'],


        );
      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PlantillaSalarySchedule']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }


  // public function index() {
  //   //with pagination
  //   $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

  //   $conditions = array();

  //   $conditions['condition'] = '';

  //   $conditionsPrint = '';

  //   //search by date

  //   if(isset($this->request->query['date'])) {

  //     $schedule = date('Y-m-d', strtotime($this->request->query['date']));

  //     $conditions['condition'] = "AND PlantillaSalarySchedule.date = '$schedule'"; 

  //     $trigerred = 1;

  //   }

  //   $conditions = array();

  //   $conditions['search'] = '';

  //   if (isset($this->request->query['search'])){

  //     $search = $this->request->query['search'];

  //     $conditions['search'] = $search;

  //   }

  //   $conditions['date'] = '';

  //   if (isset($this->request->query['year'])) {

  //     $year =$this->request->query['year'];

  //     $conditions['date'] = "AND YEAR(PlantillaSalarySchedule.schedule) = '$year'"; 

  //     $conditionsPrint .= "&year=".$year;

  //   }else{

  //     $year = $this->Global->Settings('active_year');

  //     $conditions['date'] = "AND YEAR(PlantillaSalarySchedule.schedule) = '$year'"; 

  //   }  

  //   $this->paginate = array('PlantillaSalarySchedule'=>array(

  //     'limit'   => 50,

  //     'page'    => $page,

  //     'extra'   => array('conditions'=>$conditions),

  //   )); 

  //   $data_salary = $this->PlantillaSalarySchedule->find('all', array(
  //       'conditions'  => array(

  //         'PlantillaSalarySchedule.visible' => true,
  //         )
  //     ));

  //   $tmpData = $this->paginate($data_salary);


  //   $datas = array();

  //   if(!empty($tmpData)){

  //     foreach ($tmpData as $data) {

  //       $datas[] = array(

  //         'id'          => $data['PlantillaSalarySchedule']['id'],

  //         'step'        => $data['PlantillaSalarySchedule']['step'],

  //         'level1'      => $data['PlantillaSalarySchedule']['level1'],

  //         'level2'      => $data['PlantillaSalarySchedule']['level2'],

  //         'level3'      => $data['PlantillaSalarySchedule']['level3'],

  //         'level4'      => $data['PlantillaSalarySchedule']['level4'],

  //         'level5'      => $data['PlantillaSalarySchedule']['level5'],

  //         'level6'      => $data['PlantillaSalarySchedule']['level6'],

  //         'level7'      => $data['PlantillaSalarySchedule']['level7'],

  //         'level8'      => $data['PlantillaSalarySchedule']['level8'],


  //       );

  //     }

  //   }

  //   $response = array(

  //     'ok'=>true,

  //     'msg'=>'index',

  //     'data'=> @$datas,

  //     'conditionsPrint' => $conditionsPrint,

  //     'paginator'=>$this->request->params['paging']['PlantillaSalarySchedule']

  //   );

  //   $this->set(array(

  //     'response'=>$response,

  //     '_serialize'=>'response'

  //   ));

  // }

  public function add()
  {

    $plantillasalaryschedule = $this->request->data['PlantillaSalarySchedule'];

    $plantillasalaryschedule['schedule'] = date('Y-m-d', strtotime($this->request->data['PlantillaSalarySchedule']['schedule']));

    if ($this->PlantillaSalarySchedule->save($plantillasalaryschedule)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Salary Schedule has been saved.',

      );
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Salary Schedule cannot be saved.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    $plantillasalaryschedule = $this->PlantillaSalarySchedule->find('first', array(

      'conditions'  => array(

        'PlantillaSalarySchedule.id'     => $id,

        'PlantillaSalarySchedule.visible' => true,

      )

    ));

    $plantillasalaryschedule['PlantillaSalarySchedule']['schedule'] = !is_null($plantillasalaryschedule['PlantillaSalarySchedule']['schedule']) ? date('m/d/Y', strtotime($plantillasalaryschedule['PlantillaSalarySchedule']['schedule'])) : null;

    $response = array(

      'ok' => true,

      'msg' => 'view',

      'data' => $plantillasalaryschedule

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {

    $plantillasalaryschedule = $this->request->data['PlantillaSalarySchedule'];

    $plantillasalaryschedule['schedule'] = date('Y-m-d', strtotime($this->request->data['PlantillaSalarySchedule']['schedule']));

    if ($this->PlantillaSalarySchedule->save($plantillasalaryschedule)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Salary Schedule has been updated.',

      );
    } else {

      $response = array(

        'ok' => false,

        'msg' => 'Salary Schedule cannot be updated.',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize' =>  'response'

    ));
  }

  public function delete($id = null)
  {

    if ($this->PlantillaSalarySchedule->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'deleted!',

        'data' => $id,

      );
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'not deleted!',

        'data' => $id,

      );
    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize' =>  'response'

    ));
  }
}
