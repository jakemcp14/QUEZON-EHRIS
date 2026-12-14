<?php

App::uses('CakeEmail', 'Network/Email');

class PersonalPdsIndexesController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'Employee',

    'PlantillaOffice',

    'PersonalPdsIndex',

    'EmployeeTraining',

    'EmployeePosition',

    'EmploymentStatus',

    'EmployeeChildren',

    'EmployeePds',

    'EmployeePerformance',

    'EmployeeSeminar',

    'Department',

    'EmployeePreviousEmployer',

    'EmployeeSalary',

    'EmployeeBonus',

    'Appointment',

    'Reward',

    'PerformanceManagement',

    'EmployeeService',

    'EmployeeVoluntary',

    'EmployeeLearning',

    'EmployeeOther',

    'EmployeeReference',

    'PdsRequest',

    'TmpEmployee',

    'TmpEmployeePds',

    'TmpEmployeeService',

    'TmpEmployeeVoluntary',

    'TmpEmployeeLearning',

    'TmpEmployeeOther',

    'TmpEmployeeReference',

    'TmpEmployeeChildren',

    'TmpEmployeePreviousEmployer',

    'TmpEmployeeSalary',

    'TmpEmployeeBonus'

  );

  public function index()
  {

    //with pagination

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search=' . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND PdsRequest.period_from = '$date'";

      $conditionsPrint .= '&date=' . $date;
    }

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND PdsRequest.period_from >= '$start' AND PdsRequest.period_from <= '$end'";

      $conditionsPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $conditions['status'] = '';

    if (isset($this->request->query['status'])) {

      $status = $this->request->query['status'];

      $conditions['status'] = "AND PdsRequest.approve = $status";

      $conditionsPrint .= '&status=' . $this->request->query['status'];
    }

    $conditions['employeeId'] = '';

    if (isset($this->request->query['per_employee'])) {

      $per_employee = $this->request->query['per_employee'];

      $employee_id = $this->Session->read('Auth.User.employeeId');

      $conditions['employeeId'] = "AND PdsRequest.employee_id = $employee_id";

      $conditionsPrint .= '&per_employee=' . $per_employee;
    }

    $this->paginate = array('PdsRequest' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('PdsRequest');

    // var_dump($tmpData);

    //transform data

    $ar = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $data) {

        $ar[] = array(

          'id'             => $data['PdsRequest']['id'],

          'emp_num'        => $data['Employee']['employeeNumber'],

          'name'           => $data[0]['full_name'],

          'office_name'    => $data['PlantillaOffice']['name'],

          'position_name'  => $data['PlantillaPosition']['name'],

          'status'         => $data['PdsRequest']['approve'],

          'date'           => fdate($data['PdsRequest']['date'], 'm/d/Y'),

        );
      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'index',

      'data' => $ar,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PdsRequest']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null, $print = false)
  {

    $employeeId = $this->Session->read('Auth.User.employeeId');

    $data = $this->Employee->find('first', array(

      'contain' => array(

        'EmployeeChildren' => array(

          'conditions' => array(

            'EmployeeChildren.visible' => true

          )

        ),

        'EmployeeService' => array(

          'conditions' => array(

            'EmployeeService.visible' => true

          )

        ),

        'EmployeeVoluntary' => array(

          'conditions' => array(

            'EmployeeVoluntary.visible' => true

          )

        ),

        'EmployeeLearning' => array(

          'conditions' => array(

            'EmployeeLearning.visible' => true

          )

        ),

        'EmployeeOther' => array(

          'conditions' => array(

            'EmployeeOther.visible' => true

          )

        ),

        'EmployeeReference' => array(

          'conditions' => array(

            'EmployeeReference.visible' => true

          )

        ),

        'EmployeePreviousEmployer' => array(

          'conditions' => array(

            'EmployeePreviousEmployer.visible' => true

          )

        ),

        'EmployeeSalary' => array(

          'conditions' => array(

            'EmployeeSalary.visible' => true

          )

        ),

        'EmployeeBonus' => array(

          'conditions' => array(

            'EmployeeBonus.visible' => true

          )

        ),

        'EmployeePds' => array(

          'conditions' => array(

            'EmployeePds.visible' => true

          )

        ),


        'EmploymentStatus' => array('name'),

      ),

      'conditions' => array(

        'Employee.id' => $employeeId

      ),


    ));

    if (!empty($data['EmployeeChildren'])) {

      foreach ($data['EmployeeChildren'] as $key => $value) {

        $data['EmployeeChildren'][$key]['birthDate'] = isset($value['birthDate']) ? fdate($value['birthDate'], 'm/d/Y') : null;
      }
    }

    if (!empty($data['EmployeeLearning'])) {

      foreach ($data['EmployeeLearning'] as $key => $value) {

        $data['EmployeeLearning'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

        $data['EmployeeLearning'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
      }
    }

    if (!empty($data['EmployeeVoluntary'])) {

      foreach ($data['EmployeeVoluntary'] as $key => $value) {

        $data['EmployeeVoluntary'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

        $data['EmployeeVoluntary'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
      }
    }

    if (!empty($data['EmployeeService'])) {

      foreach ($data['EmployeeService'] as $key => $value) {

        $data['EmployeeService'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;

        $data['EmployeeService'][$key]['date_validity'] = isset($value['date_validity']) ? fdate($value['date_validity'], 'm/d/Y') : null;
      }
    }

    if (!empty($data['EmployeePreviousEmployer'])) {

      foreach ($data['EmployeePreviousEmployer'] as $key => $value) {

        $data['EmployeePreviousEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

        if ($value['present_yes']) {

          $data['EmployeePreviousEmployer'][$key]['end_date'] = 'PRESENT';
        } else {

          $data['EmployeePreviousEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : NULL;
        }
      }
    }

    if (!empty($data['EmployeeSalary'])) {

      foreach ($data['EmployeeSalary'] as $key => $value) {

        $data['EmployeeSalary'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }

    if (!empty($data['EmployeeBonus'])) {

      foreach ($data['EmployeeBonus'] as $key => $value) {

        $data['EmployeeBonus'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }


    $data['Employee']['dateHired'] = isset($data['Employee']['dateHired']) ? fdate($data['Employee']['dateHired'], 'm/d/Y') : null;

    $data['Employee']['date_of_birth'] = isset($data['Employee']['date_of_birth']) ? fdate($data['Employee']['date_of_birth'], 'm/d/Y') : null;

    // $data['EmployeePds']['date_of_issuance'] = isset($data['EmployeePds']['date_of_issuance']) ? fdate($data['EmployeePds']['date_of_issuance'],'m/d/Y') : null;

    if (isset($data['EmployeePds']['date_of_issuance'])) {

      if (strtotime($data['EmployeePds']['date_of_issuance'])) {

        $data['EmployeePds']['date_of_issuance'] = fdate($data['EmployeePds']['date_of_issuance'], 'm/d/Y');
      } else {
        $data['EmployeePds']['date_of_issuance'] = $data['EmployeePds']['date_of_issuance'];
      }
    } else {
      $data['EmployeePds']['date_of_issuance'] = null;
    }

    $data['EmployeePds']['elems'] = explode(',', @$data['EmployeePds']['elemSchool']);

    $data['EmployeePds']['sec'] = explode(',', @$data['EmployeePds']['secSchool']);

    $data['EmployeePds']['voc'] = explode(',', @$data['EmployeePds']['vocCourse']);

    $data['EmployeePds']['col'] = explode(',', @$data['EmployeePds']['college']);

    $data['EmployeePds']['grad'] = explode(',', @$data['EmployeePds']['gradStudies']);

    if ($data['Employee']['image'] != null) {

      $data['Employee']['imageSrc'] = $this->base . '/uploads/employees/' . $employeeId . '/' . $data['Employee']['image'];
    } else {

      $data['Employee']['imageSrc'] = $this->base . '/assets/img/user.jpg';
    }

    if (!is_null($data['Employee']['signature'])) {

      $data['Employee']['signatureSrc'] = $this->base . '/uploads/signatures/' . $employeeId . '/' . $data['Employee']['signature'];
    } else {

      $data['Employee']['signatureSrc'] = $this->base . '/assets/img/signature.jpg';
    }

    $mark = $data['Employee']['mark'];

    if (!is_null($mark) && file_exists("uploads/marks/$id/$mark")) {

      $data['Employee']['markSrc'] = $this->base . '/uploads/marks/' . $id . '/' . $data['Employee']['mark'];
    } else {

      $data['Employee']['markSrc'] = $this->base . '/assets/img/thumb.jpg';
    }

    // if (!is_null($data['Employee']['mark'])) {

    //   $data['Employee']['markSrc'] = $this->base . '/uploads/marks/' . $employeeId . '/' . $data['Employee']['mark'];

    // } else {

    //   $data['Employee']['markSrc'] = $this->base . '/assets/img/thumb.jpg';

    // }

    // var_dump($data);

    $response = array(

      'ok'   => true,

      'data'  => $data,

      'msg'  => null,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_viewadmin($id = null, $print = false)
  {

    $data = $this->PdsRequest->find('first', array(

      'contain' => array(

        'TmpEmployee' => array(

          'EmploymentStatus' => array('name'),

          'conditions' => array(

            'TmpEmployee.visible' => true

          ),

        ),

        'TmpEmployeeChildren' => array(

          'conditions' => array(

            'TmpEmployeeChildren.visible' => true

          )

        ),

        'TmpEmployeeService' => array(

          'conditions' => array(

            'TmpEmployeeService.visible' => true

          )

        ),

        'TmpEmployeeVoluntary' => array(

          'conditions' => array(

            'TmpEmployeeVoluntary.visible' => true

          )

        ),

        'TmpEmployeeLearning' => array(

          'conditions' => array(

            'TmpEmployeeLearning.visible' => true

          )

        ),

        'TmpEmployeeOther' => array(

          'conditions' => array(

            'TmpEmployeeOther.visible' => true

          )

        ),

        'TmpEmployeeReference' => array(

          'conditions' => array(

            'TmpEmployeeReference.visible' => true

          )

        ),

        'TmpEmployeePreviousEmployer' => array(

          'conditions' => array(

            'TmpEmployeePreviousEmployer.visible' => true

          )

        ),

        'TmpEmployeeSalary' => array(

          'conditions' => array(

            'TmpEmployeeSalary.visible' => true

          )

        ),

        'TmpEmployeeBonus' => array(

          'conditions' => array(

            'TmpEmployeeBonus.visible' => true

          )

        ),

        'TmpEmployeeOther' => array(

          'conditions' => array(

            'TmpEmployeeOther.visible' => true

          )

        ),

        'TmpEmployeeReference' => array(

          'conditions' => array(

            'TmpEmployeeReference.visible' => true

          )

        ),

        'TmpEmployeePds' => array(

          'conditions' => array(

            'TmpEmployeePds.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'PdsRequest.id' => $id

      ),


    ));

    if (!empty($data['TmpEmployeeChildren'])) {

      foreach ($data['TmpEmployeeChildren'] as $key => $value) {

        $data['TmpEmployeeChildren'][$key]['birthDate'] = isset($value['birthDate']) ? fdate($value['birthDate'], 'm/d/Y') : null;
      }
    }

    $data['EmployeeChildren'] = $data['TmpEmployeeChildren'];

    if (!empty($data['TmpEmployeeLearning'])) {

      foreach ($data['TmpEmployeeLearning'] as $key => $value) {

        $data['TmpEmployeeLearning'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

        $data['TmpEmployeeLearning'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
      }
    }

    $data['EmployeeLearning'] = $data['TmpEmployeeLearning'];

    if (!empty($data['TmpEmployeeVoluntary'])) {

      foreach ($data['TmpEmployeeVoluntary'] as $key => $value) {

        $data['TmpEmployeeVoluntary'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

        $data['TmpEmployeeVoluntary'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
      }
    }

    $data['EmployeeVoluntary'] = $data['TmpEmployeeVoluntary'];

    if (!empty($data['TmpEmployeeService'])) {

      foreach ($data['TmpEmployeeService'] as $key => $value) {

        $data['TmpEmployeeService'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;

        $data['TmpEmployeeService'][$key]['date_validity'] = isset($value['date_validity']) ? fdate($value['date_validity'], 'm/d/Y') : null;
      }
    }

    $data['EmployeeService'] = $data['TmpEmployeeService'];

    if (!empty($data['TmpEmployeePreviousEmployer'])) {

      foreach ($data['TmpEmployeePreviousEmployer'] as $key => $value) {

        $data['TmpEmployeePreviousEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

        $data['TmpEmployeePreviousEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
      }
    }

    $data['EmployeePreviousEmployer'] = $data['TmpEmployeePreviousEmployer'];

    if (!empty($data['TmpEmployeeSalary'])) {

      foreach ($data['TmpEmployeeSalary'] as $key => $value) {

        $data['TmpEmployeeSalary'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }

    $data['EmployeeSalary'] = $data['TmpEmployeeSalary'];

    if (!empty($data['TmpEmployeeBonus'])) {

      foreach ($data['TmpEmployeeBonus'] as $key => $value) {

        $data['TmpEmployeeBonus'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
      }
    }

    $data['EmployeeBonus'] = $data['TmpEmployeeBonus'];


    $data['TmpEmployee']['dateHired'] = isset($data['TmpEmployee']['dateHired']) ? fdate($data['TmpEmployee']['dateHired'], 'm/d/Y') : null;

    $data['TmpEmployee']['date_of_birth'] = isset($data['TmpEmployee']['date_of_birth']) ? fdate($data['TmpEmployee']['date_of_birth'], 'm/d/Y') : null;

    $data['TmpEmployeePds']['date_of_issuance'] = isset($data['TmpEmployeePds']['date_of_issuance']) ? fdate($data['TmpEmployeePds']['date_of_issuance'], 'm/d/Y') : null;

    $data['TmpEmployeePds']['elems'] = explode(',', @$data['TmpEmployeePds']['elemSchool']);

    $data['TmpEmployeePds']['sec'] = explode(',', @$data['TmpEmployeePds']['secSchool']);

    $data['TmpEmployeePds']['voc'] = explode(',', @$data['TmpEmployeePds']['vocCourse']);

    $data['TmpEmployeePds']['col'] = explode(',', @$data['TmpEmployeePds']['college']);

    $data['TmpEmployeePds']['grad'] = explode(',', @$data['TmpEmployeePds']['gradStudies']);

    if ($data['TmpEmployee']['image'] != null) {

      $data['TmpEmployee']['imageSrc'] = $this->base . '/uploads/employees/' . $data['PdsRequest']['employee_id'] . '/' . $data['TmpEmployee']['image'];
    } else {

      $data['TmpEmployee']['imageSrc'] = $this->base . '/assets/img/user.jpg';
    }

    if (!is_null($data['TmpEmployee']['signature'])) {

      $data['TmpEmployee']['signatureSrc'] = $this->base . '/uploads/signatures/' . $data['PdsRequest']['employee_id'] . '/' . $data['TmpEmployee']['signature'];
    } else {

      $data['TmpEmployee']['signatureSrc'] = $this->base . '/assets/img/signature.jpg';
    }

    $mark = $data['TmpEmployee']['mark'];

    if (!is_null($mark) && file_exists("uploads/marks/$id/$mark")) {

      $data['TmpEmployee']['markSrc'] = $this->base . '/uploads/marks/' . $data['PdsRequest']['employee_id'] . '/' . $data['TmpEmployee']['mark'];
    } else {

      $data['TmpEmployee']['markSrc'] = $this->base . '/assets/img/thumb.jpg';
    }

    $data['Employee'] = $data['TmpEmployee'];

    $data['EmployeePds'] = $data['TmpEmployeePds'];

    $data['EmployeeBonus'] = $data['TmpEmployeeOther'];

    $data['EmployeeReference'] = $data['TmpEmployeeReference'];

    $response = array(

      'ok'   => true,

      'data'  => $data,

      'msg'  => null,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {

    if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

      $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $employee = @$this->request->data['Employee'];

    $employeePds = @$this->request->data['EmployeePds'];

    $children = @$this->request->data['EmployeeChildren'];

    $previousEmployer = @$this->request->data['EmployeePreviousEmployer'];

    $employeeSalary = @$this->request->data['EmployeeSalary'];

    $employeeBonus = @$this->request->data['EmployeeBonus'];

    $employeeService = @$this->request->data['EmployeeService'];

    $employeeVoluntary = @$this->request->data['EmployeeVoluntary'];

    $employeeLearning = @$this->request->data['EmployeeLearning'];

    $employeeOther = @$this->request->data['EmployeeOther'];

    $employeeReference = @$this->request->data['EmployeeReference'];

    $employee['dateHired'] = isset($employee['dateHired']) ? date('Y-m-d', strtotime($employee['dateHired'])) : null;

    $employee['date_of_birth'] = isset($employee['date_of_birth']) ? date('Y-m-d', strtotime($employee['date_of_birth'])) : null;

    // check uploaded file exists

    // $employeeId = $id;

    $employeeId = $this->Session->read('Auth.User.employeeId');

    if (isset($_FILES['file'])) {

      $employee['image'] = $_FILES['file']['name'];
    }

    if (isset($_FILES['signature'])) {

      $employee['signature'] = $_FILES['signature']['name'];
    }

    if (isset($_FILES['mark'])) {

      $employee['mark'] = $_FILES['mark']['name'];
    }

    $request = array(

      'employee_id'  => $employeeId,

      'date' => date('Y-m-d')

    );

    if ($this->PdsRequest->save($request)) {

      $id = $this->PdsRequest->getLastInsertId();

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($request['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $approver = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

          if (isset($approver)) {

            $name = @$approver['Employee']['proper_name'];

            $email = @$approver['Employee']['personal_email'];

            if (isset($email)) {

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('pds', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['emp_num'] = @$employee['employeeNumber'];

              $_SESSION['employee_name'] = @$employee['full_name'];

              $_SESSION['id'] = $this->PdsRequest->getLastInsertId();

              $Email->to($email, $name);

              $Email->subject('PDS Update');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $employee['employee_id'] = $employee['id'];

      $employee['id'] = NULL;

      $employee['request_id'] = $id;

      $this->TmpEmployee->save($employee);

      if (!empty($employeePds)) {

        $employeePds['date_of_issuance'] = isset($employeePds['date_of_issuance']) ? date('Y-m-d', strtotime($employeePds['date_of_issuance'])) : null;

        $employeePds['elemSchool'] = @$employeePds['elems'][0] . ',' . @$employeePds['elems'][1] . ',' . @$employeePds['elems'][2] . ',' . @$employeePds['elems'][3] . ',' . @$employeePds['elems'][4] . ',' . @$employeePds['elems'][5] . ',' . @$employeePds['elems'][6];

        $employeePds['secSchool'] = @$employeePds['sec'][0] . ',' . @$employeePds['sec'][1] . ',' . @$employeePds['sec'][2] . ',' . @$employeePds['sec'][3] . ',' . @$employeePds['sec'][4] . ',' . @$employeePds['sec'][5] . ',' . @$employeePds['sec'][6];

        $employeePds['vocCourse'] = @$employeePds['voc'][0] . ',' . @$employeePds['voc'][1] . ',' . @$employeePds['voc'][2] . ',' . @$employeePds['voc'][3] . ',' . @$employeePds['voc'][4] . ',' . @$employeePds['voc'][5] . ',' . @$employeePds['voc'][6];

        $employeePds['college'] = @$employeePds['col'][0] . ',' . @$employeePds['col'][1] . ',' . @$employeePds['col'][2] . ',' . @$employeePds['col'][3] . ',' . @$employeePds['col'][4] . ',' . @$employeePds['col'][5] . ',' . @$employeePds['col'][6];

        $employeePds['gradStudies'] = @$employeePds['grad'][0] . ',' . @$employeePds['grad'][1] . ',' . @$employeePds['grad'][2] . ',' . @$employeePds['grad'][3] . ',' . @$employeePds['grad'][4] . ',' . @$employeePds['grad'][5] . ',' . @$employeePds['grad'][6];

        $employeePds['pds_id'] = $employeePds['id'];

        $employeePds['id'] = NULL;

        $employeePds['employeeId'] = $employeeId;

        $employeePds['request_id'] = $id;
      }

      $this->TmpEmployeePds->save($employeePds);

      if (!empty($employeeService)) {

        foreach ($employeeService as $key => $data) {

          $employeeService[$key]['request_id'] = $id;

          $employeeService[$key]['employeeId'] = $employeeId;

          $employeeService[$key]['date'] = isset($data['date']) ? date('Y-m-d', strtotime($data['date'])) : null;

          $employeeService[$key]['date_validity'] = isset($data['date_validity']) ? date('Y-m-d', strtotime($data['date_validity'])) : null;
        }

        $this->TmpEmployeeService->saveMany($employeeService);
      }

      if (!empty($employeeVoluntary)) {

        foreach ($employeeVoluntary as $key => $data) {

          $employeeVoluntary[$key]['request_id'] = $id;

          $employeeVoluntary[$key]['employeeId'] = $employeeId;

          $employeeVoluntary[$key]['start_date'] = isset($data['start_date']) ? date('Y-m-d', strtotime($data['start_date'])) : null;

          $employeeVoluntary[$key]['end_date'] = isset($data['end_date']) ? date('Y-m-d', strtotime($data['end_date'])) : null;
        }

        $this->TmpEmployeeVoluntary->saveMany($employeeVoluntary);
      }

      if (!empty($employeeLearning)) {

        foreach ($employeeLearning as $key => $data) {

          $employeeLearning[$key]['request_id'] = $id;

          $employeeLearning[$key]['employeeId'] = $employeeId;

          $employeeLearning[$key]['start_date'] = isset($data['start_date']) ? date('Y-m-d', strtotime($data['start_date'])) : null;

          $employeeLearning[$key]['end_date'] = isset($data['end_date']) ? date('Y-m-d', strtotime($data['end_date'])) : null;
        }

        $this->TmpEmployeeLearning->saveMany($employeeLearning);
      }

      if (!empty($employeeOther)) {

        foreach ($employeeOther as $key => $data) {

          $employeeOther[$key]['request_id'] = $id;

          $employeeOther[$key]['employeeId'] = $employeeId;
        }

        $this->TmpEmployeeOther->saveMany($employeeOther);
      }

      if (!empty($employeeReference)) {

        foreach ($employeeReference as $key => $data) {

          $employeeReference[$key]['request_id'] = $id;

          $employeeReference[$key]['employeeId'] = $employeeId;
        }

        $this->TmpEmployeeReference->saveMany($employeeReference);
      }

      if (!empty($children)) {

        foreach ($children as $key => $data) {

          $children[$key]['request_id'] = $id;

          $children[$key]['employeeId'] = $employeeId;

          $children[$key]['birthDate'] = isset($data['birthDate']) ? fdate($data['birthDate'], 'Y-m-d') : NULL;
        }

        $this->TmpEmployeeChildren->saveMany($children);
      }

      if (!empty($previousEmployer)) {

        foreach ($previousEmployer as $key => $data) {

          $previousEmployer[$key]['request_id'] = $id;

          $previousEmployer[$key]['employeeId'] = $employeeId;

          $previousEmployer[$key]['start_date'] = isset($data['start_date']) ? fdate($data['start_date'], 'Y-m-d') : NULL;

          $previousEmployer[$key]['end_date'] = isset($data['end_date']) ? fdate($data['end_date'], 'Y-m-d') : NULL;
        }

        $this->TmpEmployeePreviousEmployer->saveMany($previousEmployer);
      }

      if (!empty($employeeSalary)) {

        foreach ($employeeSalary as $key => $data) {

          $employeeSalary[$key]['request_id'] = $id;

          $employeeSalary[$key]['employeeId'] = $employeeId;

          $employeeSalary[$key]['date'] = isset($data['date']) ? fdate($data['date'], 'Y-m-d') : NULL;
        }

        $this->TmpEmployeeSalary->saveMany($employeeSalary);
      }

      if (!empty($employeeBonus)) {

        foreach ($employeeBonus as $key => $data) {

          $employeeBonus[$key]['request_id'] = $id;

          $employeeBonus[$key]['employeeId'] = $employeeId;

          $employeeBonus[$key]['date'] = isset($data['date']) ? fdate($data['date'], 'Y-m-d') : NULL;
        }

        $this->TmpEmployeeBonus->saveMany($employeeBonus);
      }


      // upload member image

      if (isset($_FILES['file'])) {

        $file = $_FILES['file'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/employees')) mkdir('uploads/employees');

        $imagePath = "uploads/employees/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      // upload member image

      if (isset($_FILES['signature'])) {

        $file = $_FILES['signature'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/signatures')) mkdir('uploads/signatures');

        $imagePath = "uploads/signatures/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      // upload member image

      if (isset($_FILES['mark'])) {

        $file = $_FILES['mark'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/marks')) mkdir('uploads/marks');

        $imagePath = "uploads/marks/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'PDS Change Information has been requested.',

        'data' => $employee

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Change Information', 'Add', $employee['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'PDS Change Information cannot be saved this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $main = $this->PdsRequest->findById($id);

    $employee = $this->Employee->findById($main['PdsRequest']['employee_id']);

    if ($this->PdsRequest->hide($id)) {

      $this->TmpEmployeeService->updateAll(

        array('TmpEmployeeService.visible' => 0),

        array('TmpEmployeeService.request_id' => $id)

      );

      $this->TmpEmployeeVoluntary->updateAll(

        array('TmpEmployeeVoluntary.visible' => 0),

        array('TmpEmployeeVoluntary.request_id' => $id)

      );

      $this->TmpEmployeeLearning->updateAll(

        array('TmpEmployeeLearning.visible' => 0),

        array('TmpEmployeeLearning.request_id' => $id)

      );

      $this->TmpEmployeeOther->updateAll(

        array('TmpEmployeeOther.visible' => 0),

        array('TmpEmployeeOther.request_id' => $id)

      );

      $this->TmpEmployeeReference->updateAll(

        array('TmpEmployeeReference.visible' => 0),

        array('TmpEmployeeReference.request_id' => $id)

      );

      $this->TmpEmployeeChildren->updateAll(

        array('TmpEmployeeChildren.visible' => 0),

        array('TmpEmployeeChildren.request_id' => $id)

      );

      $this->TmpEmployeePreviousEmployer->updateAll(

        array('TmpEmployeePreviousEmployer.visible' => 0),

        array('TmpEmployeePreviousEmployer.request_id' => $id)

      );

      $this->TmpEmployeeSalary->updateAll(

        array('TmpEmployeeSalary.visible' => 0),

        array('TmpEmployeeSalary.request_id' => $id)

      );

      $this->TmpEmployeeBonus->updateAll(

        array('TmpEmployeeBonus.visible' => 0),

        array('TmpEmployeeBonus.request_id' => $id)

      );

      $this->TmpEmployee->updateAll(

        array('TmpEmployee.visible' => 0),

        array('TmpEmployee.request_id' => $id)

      );

      $this->TmpEmployeePds->updateAll(

        array('TmpEmployeePds.visible' => 0),

        array('TmpEmployeePds.request_id' => $id)

      );

      $response = array(

        'ok' => true,

        'msg' => 'PDS Update has been successfully deleted.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Update', 'Delete', @$employee['Employee']['employeeNumber']);
    } else {

      $response = array(

        'ok' => false,

        'msg' => 'PDS Update cannot be deleted this time.',

        'data' => $id,

      );
    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize' =>  'response'

    ));
  }

  public function api_approve_new($id = null)
  {

    $app = $this->PdsRequest->findById($id);

    $employee = $this->Employee->findById($app['PdsRequest']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['tag_request'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PdsRequest->create();

    if ($this->PdsRequest->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['PdsRequest']['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['confirmee_id']);

          if (isset($confirmee)) {

            $name = @$confirmee['Employee']['proper_name'];

            $email = @$confirmee['Employee']['personal_email'];

            if (isset($email)) {

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('pds-approve', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['emp_num'] = @$employee['Employee']['employeeNumber'];

              $_SESSION['employee_name'] = @$employee['Employee']['full_name'];

              $_SESSION['id'] = $id;

              $Email->to($email, $name);

              $Email->subject('PDS Update');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'PDS Update has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Update', 'Approve', @$employee['Employee']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'PDS Update coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
  public function api_approve($id = null)
  {

    $app = $this->PdsRequest->findById($id);

    $employee = $this->Employee->findById($app['PdsRequest']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PdsRequest->create();

    if ($this->PdsRequest->save($data)) {

      //EMAIL VERIFICATION

      $requestor = $this->Employee->findById($app['PdsRequest']['employee_id']);

      if (isset($requestor)) {

        $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

        if (isset($office)) {

          $confirmee = $this->Employee->getEmployee($office['PlantillaOffice']['confirmee_id']);

          if (isset($confirmee)) {

            $name = @$confirmee['Employee']['proper_name'];

            $email = @$confirmee['Employee']['personal_email'];

            if (isset($email)) {

              $Email = new CakeEmail();

              $Email->emailFormat('html');

              $Email->template('pds-approve', 'mytemplate');

              $_SESSION['name'] = @$name;

              $_SESSION['emp_num'] = @$employee['Employee']['employeeNumber'];

              $_SESSION['employee_name'] = @$employee['Employee']['full_name'];

              $_SESSION['id'] = $id;

              $Email->to($email, $name);

              $Email->subject('PDS Update');

              $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

              $Email->send();
            }
          }
        }
      }

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'PDS Update has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Update', 'Approve', @$employee['Employee']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'PDS Update coudln\'t approved this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_confirm($id = null)
  {

    $app = $this->PdsRequest->findById($id);

    $employee = $this->Employee->findById($app['PdsRequest']['employee_id']);

    $user = $this->User->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->Employee->id = $employee['Employee']['id'];

    $this->PdsRequest->create();

    if ($this->PdsRequest->save($data)) {
      $this->Employee->saveField('flag', 0);

      //EMAIL VERIFICATION

      $employeeData = $this->Employee->getEmployee($app['PdsRequest']['employee_id']);

      if (isset($employeeData)) {

        $name = @$employeeData['Employee']['proper_name'];

        $email = @$employeeData['Employee']['personal_email'];

        if (isset($email)) {

          $Email = new CakeEmail();

          $Email->emailFormat('html');

          $Email->template('pds-confirm', 'mytemplate');

          $_SESSION['name'] = @$name;

          $_SESSION['emp_num'] = @$employee['Employee']['employeeNumber'];

          $_SESSION['employee_name'] = @$employee['Employee']['full_name'];

          $_SESSION['id'] = $id;

          $Email->to($email, $name);

          $Email->subject('PDS Update');

          $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

          $Email->send();
        }
      }

      //EMAIL VERIFICATION

      $data = $this->PdsRequest->find('first', array(

        'contain' => array(

          'TmpEmployee' => array(

            'EmploymentStatus' => array('name'),

            'conditions' => array(

              'TmpEmployee.visible' => true

            ),

          ),

          'TmpEmployeeChildren' => array(

            'conditions' => array(

              'TmpEmployeeChildren.visible' => true

            )

          ),

          'TmpEmployeeService' => array(

            'conditions' => array(

              'TmpEmployeeService.visible' => true

            )

          ),

          'TmpEmployeeVoluntary' => array(

            'conditions' => array(

              'TmpEmployeeVoluntary.visible' => true

            )

          ),

          'TmpEmployeeLearning' => array(

            'conditions' => array(

              'TmpEmployeeLearning.visible' => true

            )

          ),

          'TmpEmployeeOther' => array(

            'conditions' => array(

              'TmpEmployeeOther.visible' => true

            )

          ),

          'TmpEmployeeReference' => array(

            'conditions' => array(

              'TmpEmployeeReference.visible' => true

            )

          ),

          'TmpEmployeePreviousEmployer' => array(

            'conditions' => array(

              'TmpEmployeePreviousEmployer.visible' => true

            )

          ),

          'TmpEmployeeSalary' => array(

            'conditions' => array(

              'TmpEmployeeSalary.visible' => true

            )

          ),

          'TmpEmployeeBonus' => array(

            'conditions' => array(

              'TmpEmployeeBonus.visible' => true

            )

          ),

          'TmpEmployeePds' => array(

            'conditions' => array(

              'TmpEmployeePds.visible' => true

            )

          ),

        ),

        'conditions' => array(

          'PdsRequest.id' => $id

        ),


      ));

      if (!empty($data['TmpEmployeeChildren'])) {

        foreach ($data['TmpEmployeeChildren'] as $key => $value) {

          $data['TmpEmployeeChildren'][$key]['birthDate'] = isset($value['birthDate']) ? fdate($value['birthDate'], 'm/d/Y') : null;
        }
      }

      $data['EmployeeChildren'] = $data['TmpEmployeeChildren'];

      if (!empty($data['TmpEmployeeLearning'])) {

        foreach ($data['TmpEmployeeLearning'] as $key => $value) {

          $data['TmpEmployeeLearning'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

          $data['TmpEmployeeLearning'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
        }
      }

      $data['EmployeeLearning'] = $data['TmpEmployeeLearning'];

      if (!empty($data['TmpEmployeeVoluntary'])) {

        foreach ($data['TmpEmployeeVoluntary'] as $key => $value) {

          $data['TmpEmployeeVoluntary'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

          $data['TmpEmployeeVoluntary'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
        }
      }

      $data['EmployeeVoluntary'] = $data['TmpEmployeeVoluntary'];

      if (!empty($data['TmpEmployeeService'])) {

        foreach ($data['TmpEmployeeService'] as $key => $value) {

          $data['TmpEmployeeService'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;

          $data['TmpEmployeeService'][$key]['date_validity'] = isset($value['date_validity']) ? fdate($value['date_validity'], 'm/d/Y') : null;
        }
      }

      $data['EmployeeService'] = $data['TmpEmployeeService'];

      if (!empty($data['TmpEmployeePreviousEmployer'])) {

        foreach ($data['TmpEmployeePreviousEmployer'] as $key => $value) {

          $data['TmpEmployeePreviousEmployer'][$key]['start_date'] = isset($value['start_date']) ? fdate($value['start_date'], 'm/d/Y') : null;

          $data['TmpEmployeePreviousEmployer'][$key]['end_date'] = isset($value['end_date']) ? fdate($value['end_date'], 'm/d/Y') : null;
        }
      }

      $data['EmployeePreviousEmployer'] = $data['TmpEmployeePreviousEmployer'];

      if (!empty($data['TmpEmployeeSalary'])) {

        foreach ($data['TmpEmployeeSalary'] as $key => $value) {

          $data['TmpEmployeeSalary'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
        }
      }

      $data['EmployeeSalary'] = $data['TmpEmployeeSalary'];

      if (!empty($data['TmpEmployeeBonus'])) {

        foreach ($data['TmpEmployeeBonus'] as $key => $value) {

          $data['TmpEmployeeBonus'][$key]['date'] = isset($value['date']) ? fdate($value['date'], 'm/d/Y') : null;
        }
      }

      $data['EmployeeBonus'] = $data['TmpEmployeeBonus'];


      $data['TmpEmployee']['dateHired'] = isset($data['TmpEmployee']['dateHired']) ? fdate($data['TmpEmployee']['dateHired'], 'm/d/Y') : null;

      $data['TmpEmployee']['date_of_birth'] = isset($data['TmpEmployee']['date_of_birth']) ? fdate($data['TmpEmployee']['date_of_birth'], 'm/d/Y') : null;

      $data['TmpEmployeePds']['date_of_issuance'] = isset($data['TmpEmployeePds']['date_of_issuance']) ? fdate($data['TmpEmployeePds']['date_of_issuance'], 'm/d/Y') : null;

      $data['TmpEmployeePds']['elems'] = explode(',', @$data['TmpEmployeePds']['elemSchool']);

      $data['TmpEmployeePds']['sec'] = explode(',', @$data['TmpEmployeePds']['secSchool']);

      $data['TmpEmployeePds']['voc'] = explode(',', @$data['TmpEmployeePds']['vocCourse']);

      $data['TmpEmployeePds']['col'] = explode(',', @$data['TmpEmployeePds']['college']);

      $data['TmpEmployeePds']['grad'] = explode(',', @$data['TmpEmployeePds']['gradStudies']);

      if ($data['TmpEmployee']['image'] != null) {

        $data['TmpEmployee']['imageSrc'] = $this->base . '/uploads/employees/' . $data['PdsRequest']['employee_id'] . '/' . $data['TmpEmployee']['image'];
      } else {

        $data['TmpEmployee']['imageSrc'] = $this->base . '/assets/img/user.jpg';
      }

      if (!is_null($data['TmpEmployee']['signature'])) {

        $data['TmpEmployee']['signatureSrc'] = $this->base . '/uploads/signatures/' . $data['PdsRequest']['employee_id'] . '/' . $data['TmpEmployee']['signature'];
      } else {

        $data['TmpEmployee']['signatureSrc'] = $this->base . '/assets/img/signature.jpg';
      }

      $mark = $data['TmpEmployee']['mark'];

      if (!is_null($mark) && file_exists("uploads/marks/$id/$mark")) {

        $data['TmpEmployee']['markSrc'] = $this->base . '/uploads/marks/' . $data['PdsRequest']['employee_id'] . '/' . $data['TmpEmployee']['mark'];
      } else {

        $data['TmpEmployee']['markSrc'] = $this->base . '/assets/img/thumb.jpg';
      }

      $data['Employee'] = $data['TmpEmployee'];

      $data['EmployeePds'] = $data['TmpEmployeePds'];

      $data['EmployeeOther'] = $data['TmpEmployeeOther'];

      $data['EmployeeReference'] = $data['TmpEmployeeReference'];

      $employee = $data['Employee'];

      $employeePds = $data['EmployeePds'];

      $children = $data['EmployeeChildren'];

      $previousEmployer = $data['EmployeePreviousEmployer'];

      $employeeSalary = $data['EmployeeSalary'];

      $employeeBonus = $data['EmployeeBonus'];

      $employeeService = $data['EmployeeService'];

      $employeeVoluntary = $data['EmployeeVoluntary'];

      $employeeLearning = $data['EmployeeLearning'];

      $employeeOther = $data['EmployeeOther'];

      $employeeReference = $data['EmployeeReference'];

      $employeeId = $data['Employee']['employee_id'];

      $employee['id'] = $data['Employee']['employee_id'];

      $employee['dateHired'] = isset($employee['dateHired']) ? date('Y-m-d', strtotime($employee['dateHired'])) : null;

      $employee['date_of_birth'] = isset($employee['date_of_birth']) ? date('Y-m-d', strtotime($employee['date_of_birth'])) : null;

      $employeePds['id'] = $data['EmployeePds']['pds_id'];


      if ($this->Employee->save($employee)) {

        $this->EmployeeService->updateAll(

          array('EmployeeService.visible' => 0),

          array('EmployeeService.employeeId' => $employeeId)

        );

        $this->EmployeeVoluntary->updateAll(

          array('EmployeeVoluntary.visible' => 0),

          array('EmployeeVoluntary.employeeId' => $employeeId)

        );

        $this->EmployeeLearning->updateAll(

          array('EmployeeLearning.visible' => 0),

          array('EmployeeLearning.employeeId' => $employeeId)

        );

        $this->EmployeeOther->updateAll(

          array('EmployeeOther.visible' => 0),

          array('EmployeeOther.employeeId' => $employeeId)

        );

        $this->EmployeeReference->updateAll(

          array('EmployeeReference.visible' => 0),

          array('EmployeeReference.employeeId' => $employeeId)

        );

        $this->EmployeeChildren->updateAll(

          array('EmployeeChildren.visible' => 0),

          array('EmployeeChildren.employeeId' => $employeeId)

        );

        $this->EmployeePreviousEmployer->updateAll(

          array('EmployeePreviousEmployer.visible' => 0),

          array('EmployeePreviousEmployer.employeeId' => $employeeId)

        );

        $this->EmployeeSalary->updateAll(

          array('EmployeeSalary.visible' => 0),

          array('EmployeeSalary.employeeId' => $employeeId)

        );

        $this->EmployeeBonus->updateAll(

          array('EmployeeBonus.visible' => 0),

          array('EmployeeBonus.employeeId' => $employeeId)

        );

        if (!empty($employeePds)) {

          $employeePds['date_of_issuance'] = isset($employeePds['date_of_issuance']) ? date('Y-m-d', strtotime($employeePds['date_of_issuance'])) : null;

          $employeePds['elemSchool'] = @$employeePds['elems'][0] . ',' . @$employeePds['elems'][1] . ',' . @$employeePds['elems'][2] . ',' . @$employeePds['elems'][3] . ',' . @$employeePds['elems'][4] . ',' . @$employeePds['elems'][5] . ',' . @$employeePds['elems'][6];

          $employeePds['secSchool'] = @$employeePds['sec'][0] . ',' . @$employeePds['sec'][1] . ',' . @$employeePds['sec'][2] . ',' . @$employeePds['sec'][3] . ',' . @$employeePds['sec'][4] . ',' . @$employeePds['sec'][5] . ',' . @$employeePds['sec'][6];

          $employeePds['vocCourse'] = @$employeePds['voc'][0] . ',' . @$employeePds['voc'][1] . ',' . @$employeePds['voc'][2] . ',' . @$employeePds['voc'][3] . ',' . @$employeePds['voc'][4] . ',' . @$employeePds['voc'][5] . ',' . @$employeePds['voc'][6];

          $employeePds['college'] = @$employeePds['col'][0] . ',' . @$employeePds['col'][1] . ',' . @$employeePds['col'][2] . ',' . @$employeePds['col'][3] . ',' . @$employeePds['col'][4] . ',' . @$employeePds['col'][5] . ',' . @$employeePds['col'][6];

          $employeePds['gradStudies'] = @$employeePds['grad'][0] . ',' . @$employeePds['grad'][1] . ',' . @$employeePds['grad'][2] . ',' . @$employeePds['grad'][3] . ',' . @$employeePds['grad'][4] . ',' . @$employeePds['grad'][5] . ',' . @$employeePds['grad'][6];

          $employeePds['employeeId'] = $employeeId;

          $this->Employee->EmployeePds->save($employeePds);
        }

        // save employeeService

        if (!empty($employeeService)) {

          foreach ($employeeService as $key => $data) {

            $employeeService[$key]['employeeId'] = $employeeId;

            $employeeService[$key]['date'] = isset($data['date']) ? date('Y-m-d', strtotime($data['date'])) : null;

            $employeeService[$key]['date_validity'] = isset($data['date_validity']) ? date('Y-m-d', strtotime($data['date_validity'])) : null;
          }

          $this->EmployeeService->saveMany($employeeService);
        }

        // save employeeVoluntary

        if (!empty($employeeVoluntary)) {

          foreach ($employeeVoluntary as $key => $data) {

            $employeeVoluntary[$key]['employeeId'] = $employeeId;

            $employeeVoluntary[$key]['start_date'] = isset($data['start_date']) ? date('Y-m-d', strtotime($data['start_date'])) : null;

            $employeeVoluntary[$key]['end_date'] = isset($data['end_date']) ? date('Y-m-d', strtotime($data['end_date'])) : null;
          }

          $this->EmployeeVoluntary->saveMany($employeeVoluntary);
        }

        // save employeeLearning

        if (!empty($employeeLearning)) {

          foreach ($employeeLearning as $key => $data) {

            $employeeLearning[$key]['employeeId'] = $employeeId;

            $employeeLearning[$key]['start_date'] = isset($data['start_date']) ? date('Y-m-d', strtotime($data['start_date'])) : null;

            $employeeLearning[$key]['end_date'] = isset($data['end_date']) ? date('Y-m-d', strtotime($data['end_date'])) : null;
          }

          $this->EmployeeLearning->saveMany($employeeLearning);
        }

        // save employeeOther

        if (!empty($employeeOther)) {

          foreach ($employeeOther as $key => $data) {

            $employeeOther[$key]['employeeId'] = $employeeId;
          }

          $this->EmployeeOther->saveMany($employeeOther);
        }

        // save employeeReference

        if (!empty($employeeReference)) {

          foreach ($employeeReference as $key => $data) {

            $employeeReference[$key]['employeeId'] = $employeeId;
          }

          $this->EmployeeReference->saveMany($employeeReference);
        }

        // save employee children

        if (!empty($children)) {

          foreach ($children as $key => $data) {

            $children[$key]['employeeId'] = $employeeId;

            $children[$key]['birthDate'] = isset($data['birthDate']) ? fdate($data['birthDate'], 'Y-m-d') : NULL;
          }

          $this->Employee->EmployeeChildren->saveMany($children);
        }

        // save EmployeePreviousEmployer

        if (!empty($previousEmployer)) {

          foreach ($previousEmployer as $key => $data) {

            $previousEmployer[$key]['employeeId'] = $employeeId;

            $previousEmployer[$key]['start_date'] = isset($data['start_date']) ? fdate($data['start_date'], 'Y-m-d') : NULL;

            $previousEmployer[$key]['end_date'] = isset($data['end_date']) ? fdate($data['end_date'], 'Y-m-d') : NULL;
          }

          $this->EmployeePreviousEmployer->saveMany($previousEmployer);
        }

        // save EmployeePreviousEmployer

        if (!empty($employeeSalary)) {

          foreach ($employeeSalary as $key => $data) {

            $employeeSalary[$key]['employeeId'] = $employeeId;

            $employeeSalary[$key]['date'] = isset($data['date']) ? fdate($data['date'], 'Y-m-d') : NULL;
          }

          $this->EmployeeSalary->saveMany($employeeSalary);
        }

        // save EmployeePreviousEmployer

        if (!empty($employeeBonus)) {

          foreach ($employeeBonus as $key => $data) {

            $employeeBonus[$key]['employeeId'] = $employeeId;

            $employeeBonus[$key]['date'] = isset($data['date']) ? fdate($data['date'], 'Y-m-d') : NULL;
          }

          $this->EmployeeBonus->saveMany($employeeBonus);
        }
      }

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'PDS Update has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Update', 'Confirm', @$employee['Employee']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'PDS Update coudln\'t confirmed this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_disapprove($id = null)
  {

    $app = $this->PdsRequest->findById($id);

    $employee = $this->Employee->findById($app['PdsRequest']['employee_id']);

    $user = $this->PdsRequest->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->PdsRequest->create();

    if ($this->PdsRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'PDS Update has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Update', 'Disapproved', @$app['PdsRequest']['control_no']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'PDS Update coudln\'t disapprove this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_cancel($id = null)
  {

    $app = $this->PdsRequest->findById($id);

    $employee = $this->Employee->findById($app['PdsRequest']['employee_id']);

    $user = $this->PdsRequest->findById($this->Session->read('Auth.User.id'));

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->PdsRequest->create();

    if ($this->PdsRequest->save($data)) {

      $response = array(

        'ok'   => true,

        'data' => $data,

        'msg'  => 'PDS Update has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('PDS Update', 'Cancel', @$employee['Employee']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  => 'PDS Update coudln\'t cancel this time.'

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }
  public function api_request_edit($id = null)
  {
    $app = $this->PdsRequest->findById($id);


    $employee_id = $app['PdsRequest']['employee_id'];

    // update only ONE field
    $this->PdsRequest->id = $id;
    $this->Employee->id = $employee_id;

    if ($this->Employee->saveField('flag', 1)) {
      $this->PdsRequest->saveField('approve', 1);
      $response = array(
        'ok'   => true,
        'msg'  => 'PDS Update has been approved.'
      );

      $this->loadModel('UserLog');
      $this->UserLog->addLogs(
        'PDS Update',
        'Cancel',
        $id
      );
    } else {

      $response = array(
        'ok'   => false,
        'msg'  => 'PDS Update couldn\'t cancel this time.'
      );
    }

    $this->set(array(
      'response' => $response,
      '_serialize' => 'response'
    ));
  }
}
