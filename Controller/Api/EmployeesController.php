<?php

class EmployeesController extends AppController
{

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public $uses = array(

    'Employee',

    'EmployeeTraining',

    'EmployeePosition',

    'EmploymentStatus',

    'EmployeeChildren',

    'EmployeePds',

    'EmployeePerformance',

    'EmployeeSeminar',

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

    'EmployeeFileImage',

    'EmployeeFileAppointment',

    'EmployeeFileAssumption',

    'EmployeeFileEligibility',

    'EmployeeFileDiploma',

    'EmployeeFileDisciplinary',

    'EmployeeFileMarriage',

    'EmployeeFileDesignation',

    'EmployeeFileMedical',

    'EmployeeFileNbi',

    'EmployeeFileService',

    'EmployeeFileAdjustment',

    'EmployeeFileIncrement',

    'EmployeeFileOath',

    'EmployeeFileDescription',

    'EmployeeFileOther',

    'PlantillaPosition',

    'EmploymentHistory',

    'EmploymentStatuses'

  );

  public function index()
  {

    // default page 1

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditionPrint = "";

    $conditions['Employee.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionPrint .= '&search=' . $search;
    }


    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Employee.dateHired) = '$search_date'";

      $dates['date'] = $search_date;

      $conditionPrint .= '&date=' . $search_date;
    }

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Employee.dateHired) >= '$start' AND DATE(Employee.dateHired) <= '$end'";

      $conditionPrint .= '&startDate=' . $start . '&endDate=' . $end;
    }

    $conditions['position_id'] = '';

    if (isset($this->request->query['position_id'])) {

      $position_id = $this->request->query['position_id'];

      $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

      $conditionPrint .= '&position_id=' . $position_id;
    }

    $conditions['office_id'] = '';

    if (isset($this->request->query['office_id'])) {

      $office_id = $this->request->query['office_id'];

      $conditions['office_id'] = "AND Employee.officeId = $office_id";

      $conditionPrint .= '&office_id=' . $office_id;
    }

    $conditions['employmentStatusId'] = '';

    // if (isset($this->request->query['employmentStatusId'])) {

    //   $employmentStatusId = $this->request->query['employmentStatusId'];

    //   $conditions['employmentStatusId'] = "AND Employee.employmentStatusId = $employmentStatusId";

    //   $conditionPrint .= '&employmentStatusId=' . $employmentStatusId;
    // }

    if (!empty($this->request->query['employmentStatusId'])) {
      $employmentStatusId = (int) $this->request->query['employmentStatusId'];
      if ($employmentStatusId > 0) {
        $conditions['employmentStatusId'] = "AND Employee.employmentStatusId = $employmentStatusId";
        $conditionPrint .= '&employmentStatusId=' . $employmentStatusId;
      }
    }

    $conditions['order'] = "";

    if (isset($this->request->query['order'])) {

      $order = $this->request->query['order'];

      $conditions['order'] = $order;

      $conditionPrint .= '&order=' . $order;
    }

    $this->paginate = array('Employee' => array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('Employee');

    $employee = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $datas) {

        $employee[] = array(

          'id'              => $datas['Employee']['id'],

          'employeeNumber'  => $datas['Employee']['employeeNumber'],

          'name'            => $datas[0]['full_name'],

          'date_hired'      => fdate($datas['Employee']['dateHired'], 'm/d/Y'),

          'designation'     => $datas['Employee']['designation'],

          'status'          => $datas['EmploymentStatus']['name'],

          'position_name'   => $datas['PlantillaPosition']['name'],

          'office_name'     => $datas['PlantillaOffice']['name'],

          'grade'           => $datas['PlantillaPosition']['salary_grade_id']

        );
      }
    }

    $response = array(

      'ok'        => true,

      'data'      => $employee,

      'conditionPrint' => $conditionPrint,

      'paginator' => $this->request->params['paging']['Employee']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null, $print = false)
  {

    $data = $this->Employee->find('first', array(

      'contain' => array(

        'PlantillaOffice' => array('id', 'name'),

        'PlantillaPosition' => array('id', 'name', 'item_number', 'item_number_id', 'salary_grade_id', 'step', 'salary'),

        'PlantillaPersonnel' => array(

          'conditions' => array(

            'PlantillaPersonnel.visible' => true

          )

        ),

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

        // 'EmployeeFileImage' => array(

        //   'conditions' => array(

        //     'EmployeeFileImage.visible' => true

        //   ),

        // ),

        'EmployeeFileAppointment' => array(

          'conditions' => array(

            'EmployeeFileAppointment.visible' => true

          ),

        ),

        'EmployeeFileAssumption' => array(

          'conditions' => array(

            'EmployeeFileAssumption.visible' => true

          ),

        ),

        'EmployeeFileEligibility' => array(

          'conditions' => array(

            'EmployeeFileEligibility.visible' => true

          ),

        ),

        'EmployeeFileDiploma' => array(

          'conditions' => array(

            'EmployeeFileDiploma.visible' => true

          ),

        ),

        'EmployeeFileDisciplinary' => array(

          'conditions' => array(

            'EmployeeFileDisciplinary.visible' => true

          ),

        ),

        'EmployeeFileMarriage' => array(

          'conditions' => array(

            'EmployeeFileMarriage.visible' => true

          ),

        ),

        'EmployeeFileDesignation' => array(

          'conditions' => array(

            'EmployeeFileDesignation.visible' => true

          ),

        ),

        'EmployeeFileMedical' => array(

          'conditions' => array(

            'EmployeeFileMedical.visible' => true

          ),

        ),

        'EmployeeFileNbi' => array(

          'conditions' => array(

            'EmployeeFileNbi.visible' => true

          ),

        ),
        'EmployeeFileService' => array(

          'conditions' => array(

            'EmployeeFileService.visible' => true

          ),

        ),

        'EmployeeFileAdjustment' => array(

          'conditions' => array(

            'EmployeeFileAdjustment.visible' => true

          ),

        ),

        'EmployeeFileIncrement' => array(

          'conditions' => array(

            'EmployeeFileIncrement.visible' => true

          ),

        ),

        'EmployeeFileOath' => array(

          'conditions' => array(

            'EmployeeFileOath.visible' => true

          ),

        ),

        'EmployeeFileDescription' => array(

          'conditions' => array(

            'EmployeeFileDescription.visible' => true

          ),

        ),

        'EmployeeFileOther' => array(

          'conditions' => array(

            'EmployeeFileOther.visible' => true

          ),

        ),

        'EmploymentStatus' => array('name'),

      ),

      'conditions' => array(

        'Employee.id' => $id

      ),


    ));


    // debug($data);
    // die;

    $data['EmploymentHistory'] = array();

    $data_hsitory = $this->EmploymentHistory->find('all', array(
      'conditions' => array(

        'EmploymentHistory.visible' => true,
        'EmploymentHistory.employee_id' => $id,
      )
    ));



    // $data_hsitory['EmploymentHistory']['date_from'] = isset(  $data_hsitory['EmploymentHistory']['date_from']) ? fdate( $data_hsitory['EmploymentHistory']['date_from'], 'm/d/Y') : '';
    // $data_hsitory['EmploymentHistory']['date_to'] = isset(  $data_hsitory['EmploymentHistory']['date_to']) ? fdate( $data_hsitory['EmploymentHistory']['date_to'], 'm/d/Y') : '';
    $data['EmploymentHistory'] = $data_hsitory;

    // debug( $data['EmploymentHistory']);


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

    $data['Employee']['date_resigned'] = isset($data['Employee']['date_resigned']) ? fdate($data['Employee']['date_resigned'], 'm/d/Y') : null;

    $data['Employee']['probationary'] = isset($data['Employee']['probationary']) ? fdate($data['Employee']['probationary'], 'm/d/Y') : null;

    $data['Employee']['regular'] = isset($data['Employee']['regular']) ? fdate($data['Employee']['regular'], 'm/d/Y') : null;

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

    $data['EmployeePds']['spouseName'] = $data['EmployeePds']['spouselastName'] . ', ' . $data['EmployeePds']['spousefirstName'] . ' ' . $data['EmployeePds']['spousemiddleName'];

    $data['EmployeePds']['fatherName'] = $data['EmployeePds']['fatherlastName'] . ', ' . $data['EmployeePds']['fatherfirstName'] . ' ' . $data['EmployeePds']['fathermiddleName'];

    $data['EmployeePds']['motherName'] = $data['EmployeePds']['motherlastName'] . ', ' . $data['EmployeePds']['motherfirstName'] . ' ' . $data['EmployeePds']['mothermiddleName'];

    $image = $data['Employee']['image'];

    if (!is_null($image) && file_exists("uploads/employees/$id/$image")) {

      $data['Employee']['imageSrc'] = $this->serverUrl() . 'webroot/uploads/employees/' . $id . '/' . $data['Employee']['image'];
    } else {

      $data['Employee']['imageSrc'] = $this->serverUrl() . 'webroot/assets/img/user.jpg';
    }

    $signature = $data['Employee']['signature'];

    if (!is_null($signature) && file_exists("uploads/signatures/$id/$signature")) {

      $data['Employee']['signatureSrc'] = $this->serverUrl() . 'webroot/uploads/signatures/' . $id . '/' . $data['Employee']['signature'];
    } else {

      $data['Employee']['signatureSrc'] = $this->serverUrl() . 'webroot/assets/img/signature.jpg';
    }

    $mark = $data['Employee']['mark'];

    if (!is_null($mark) && file_exists("uploads/marks/$id/$mark")) {

      $data['Employee']['markSrc'] = $this->serverUrl() . 'webroot/uploads/marks/' . $id . '/' . $data['Employee']['mark'];
    } else {

      $data['Employee']['markSrc'] = $this->serverUrl() . 'webroot/assets/img/thumb.jpg';
    }

    $qr = $data['Employee']['qr'];

    if (!is_null($qr) && file_exists("uploads/qr/$id/$qr")) {

      $data['Employee']['qrSrc'] = $this->serverUrl() . 'webroot/uploads/qr/' . $id . '/' . $qr;
    } else {

      $data['Employee']['qrSrc'] = $this->serverUrl() . 'webroot/assets/img/qr.png';
    }

    // $fileImage = array();

    // if(!empty($data['EmployeeFileImage'])){

    //   foreach($data['EmployeeFileImage'] as $key => $image){

    //     if (!is_null($image['images'])) {

    //       $fileImage[] = array(

    //         'imageSrc' => $this->base . '/uploads/201file/' . $id . '/' . @$image['images'],

    //         'name' => @$image['images'],

    //         'id' => @$image['id'],

    //       );

    //     }

    //   }

    // }

    $fileImageAppointment = array();

    if (!empty($data['EmployeeFileAppointment'])) {

      foreach ($data['EmployeeFileAppointment'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageAppointment[] = array(

            'imageSrc' => $this->base . '/uploads/201fileAppointment/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageAssumption = array();

    if (!empty($data['EmployeeFileAssumption'])) {

      foreach ($data['EmployeeFileAssumption'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageAssumption[] = array(

            'imageSrc' => $this->base . '/uploads/201fileAssumption/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageEligibility = array();

    if (!empty($data['EmployeeFileEligibility'])) {

      foreach ($data['EmployeeFileEligibility'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageEligibility[] = array(

            'imageSrc' => $this->base . '/uploads/201fileEligibility/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageDiploma = array();

    if (!empty($data['EmployeeFileDiploma'])) {

      foreach ($data['EmployeeFileDiploma'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageDiploma[] = array(

            'imageSrc' => $this->base . '/uploads/201fileDiploma/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageDisciplinary = array();

    if (!empty($data['EmployeeFileDisciplinary'])) {

      foreach ($data['EmployeeFileDisciplinary'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageDisciplinary[] = array(

            'imageSrc' => $this->base . '/uploads/201fileDisciplinary/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageMarriage = array();

    if (!empty($data['EmployeeFileMarriage'])) {

      foreach ($data['EmployeeFileMarriage'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageMarriage[] = array(

            'imageSrc' => $this->base . '/uploads/201fileMarriage/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageDesignation = array();

    if (!empty($data['EmployeeFileDesignation'])) {

      foreach ($data['EmployeeFileDesignation'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageDesignation[] = array(

            'imageSrc' => $this->base . '/uploads/201fileDesignation/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageMedical = array();

    if (!empty($data['EmployeeFileMedical'])) {

      foreach ($data['EmployeeFileMedical'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageMedical[] = array(

            'imageSrc' => $this->base . '/uploads/201fileMedical/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageNbi = array();

    if (!empty($data['EmployeeFileNbi'])) {

      foreach ($data['EmployeeFileNbi'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageNbi[] = array(

            'imageSrc' => $this->base . '/uploads/201fileNbi/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }
    $fileImageService = array();

    if (!empty($data['EmployeeFileService'])) {

      foreach ($data['EmployeeFileService'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageService[] = array(

            'imageSrc' => $this->base . '/uploads/201fileServiceRecord/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageAdjustment = array();

    if (!empty($data['EmployeeFileAdjustment'])) {

      foreach ($data['EmployeeFileAdjustment'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageAdjustment[] = array(

            'imageSrc' => $this->base . '/uploads/201fileAdjustment/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageIncrement = array();

    if (!empty($data['EmployeeFileIncrement'])) {

      foreach ($data['EmployeeFileIncrement'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageIncrement[] = array(

            'imageSrc' => $this->base . '/uploads/201fileIncrement/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageOaths = array();

    if (!empty($data['EmployeeFileOath'])) {

      foreach ($data['EmployeeFileOath'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageOaths[] = array(

            'imageSrc' => $this->base . '/uploads/201fileOaths/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageDescription = array();

    if (!empty($data['EmployeeFileDescription'])) {

      foreach ($data['EmployeeFileDescription'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageDescription[] = array(

            'imageSrc' => $this->base . '/uploads/201fileDescription/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $fileImageOther = array();

    if (!empty($data['EmployeeFileOther'])) {

      foreach ($data['EmployeeFileOther'] as $key => $image) {

        if (!is_null($image['images'])) {

          $fileImageOther[] = array(

            'imageSrc' => $this->base . '/uploads/201fileOthers/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );
        }
      }
    }

    $response = array(

      'ok'   => true,

      'data'  => $data,

      'msg'  => null,

      'fileImageAppointment'   => $fileImageAppointment,

      'fileImageAssumption'    => $fileImageAssumption,

      'fileImageEligibility'   => $fileImageEligibility,

      'fileImageDiploma'       => $fileImageDiploma,

      'fileImageDisciplinary'  => $fileImageDisciplinary,

      'fileImageMarriage'      => $fileImageMarriage,

      'fileImageDesignation'   => $fileImageDesignation,

      'fileImageMedical'       => $fileImageMedical,

      'fileImageNbi'           => $fileImageNbi,

      'fileImageService'           => $fileImageService,

      'fileImageAdjustment'    => $fileImageAdjustment,

      'fileImageIncrement'     => $fileImageIncrement,

      'fileImageOaths'         => $fileImageOaths,

      'fileImageDescription'   => $fileImageDescription,

      'fileImageOther'         => $fileImageOther,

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

    if (isset($_FILES['file'])) {

      $employee['image'] = $_FILES['file']['name'];

      $employee['image'] = str_replace(" ", "", $employee['image']);
    }

    if (isset($_FILES['signature'])) {

      $employee['signature'] = $_FILES['signature']['name'];

      $employee['signature'] = str_replace(" ", "", $employee['signature']);
    }

    if (isset($_FILES['mark'])) {

      $employee['mark'] = $_FILES['mark']['name'];

      $employee['mark'] = str_replace(" ", "", $employee['mark']);
    }

    $employee['dateHired'] = isset($employee['dateHired']) ? date('Y-m-d', strtotime($employee['dateHired'])) : null;

    $employee['probationary'] = isset($employee['probationary']) ? date('Y-m-d', strtotime($employee['probationary'])) : null;

    $employee['regular'] = isset($employee['regular']) ? date('Y-m-d', strtotime($employee['regular'])) : null;

    $employee['date_of_birth'] = isset($employee['date_of_birth']) ? date('Y-m-d', strtotime($employee['date_of_birth'])) : null;

    $employee['date_resigned'] = isset($employee['date_resigned']) ? date('Y-m-d', strtotime($employee['date_resigned'])) : null;

    if ($this->Employee->save($employee)) {

      $employeeId = $this->Employee->getLastInsertId();

      // save employee pds data

      if (!empty($employeePds)) {

        if (isset($employeePds['date_of_issuance'])) {

          if (strtotime($employeePds['date_of_issuance'])) {

            $employeePds['date_of_issuance'] = date('Y-m-d', strtotime($employeePds['date_of_issuance']));
          } else {
            $employeePds['date_of_issuance'] = $employeePds['date_of_issuance'];
          }
        } else {
          $employeePds['date_of_issuance'] = null;
        }

        // $employeePds['elemSchool'] = @$employeePds['elems'][0].','.@$employeePds['elems'][1].','.@$employeePds['elems'][2].','.@$employeePds['elems'][3].','.@$employeePds['elems'][4].','.@$employeePds['elems'][5].','.@$employeePds['elems'][6] : null;

        // $employeePds['secSchool'] = @$employeePds['sec'][0].','.@$employeePds['sec'][1].','.@$employeePds['sec'][2].','.@$employeePds['sec'][3].','.@$employeePds['sec'][4].','.@$employeePds['sec'][5].','.@$employeePds['sec'][6];

        // $employeePds['vocCourse'] = @$employeePds['voc'][0].','.@$employeePds['voc'][1].','.@$employeePds['voc'][2].','.@$employeePds['voc'][3].','.@$employeePds['voc'][4].','.@$employeePds['voc'][5].','.@$employeePds['voc'][6];

        // $employeePds['college'] = @$employeePds['col'][0].','.@$employeePds['col'][1].','.@$employeePds['col'][2].','.@$employeePds['col'][3].','.@$employeePds['col'][4].','.@$employeePds['col'][5].','.@$employeePds['col'][6];

        // $employeePds['gradStudies'] = @$employeePds['grad'][0].','.@$employeePds['grad'][1].','.@$employeePds['grad'][2].','.@$employeePds['grad'][3].','.@$employeePds['grad'][4].','.@$employeePds['grad'][5].','.@$employeePds['grad'][6];


        $employeePds['elemSchool'] = isset($employeePds['elems']) && is_array($employeePds['elems'])
          ? implode(',', array_slice($employeePds['elems'], 0, 7))
          : null;

        $employeePds['secSchool'] = isset($employeePds['sec']) && is_array($employeePds['sec'])
          ? implode(',', array_slice($employeePds['sec'], 0, 7))
          : null;


        $employeePds['vocSchool'] = isset($employeePds['voc']) && is_array($employeePds['voc'])
          ? implode(',', array_slice($employeePds['voc'], 0, 7))
          : null;

        $employeePds['college'] = isset($employeePds['col']) && is_array($employeePds['col'])
          ? implode(',', array_slice($employeePds['col'], 0, 7))
          : null;

        $employeePds['college'] = isset($employeePds['col']) && is_array($employeePds['col'])
          ? implode(',', array_slice($employeePds['col'], 0, 7))
          : null;

        $employeePds['gradStudies'] = isset($employeePds['grad']) && is_array($employeePds['grad'])
          ? implode(',', array_slice($employeePds['grad'], 0, 7))
          : null;

        $employeePds['employeeId'] = $employeeId;
        $this->Employee->EmployeePds->save($employeePds);
      }


      $id = $this->Employee->getLastInsertId();

      //uploading files

      if (isset($_FILES['file'])) {

        $file = $_FILES['file'];

        $file['name'] = str_replace(" ", "", $file['name']);

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/employees')) mkdir('uploads/employees');

        $imagePath = "uploads/employees/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (isset($_FILES['signature'])) {

        $file = $_FILES['signature'];

        $file['name'] = str_replace(" ", "", $file['name']);

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/signatures')) mkdir('uploads/signatures');

        $imagePath = "uploads/signatures/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (isset($_FILES['mark'])) {

        $file = $_FILES['mark'];

        $file['name'] = str_replace(" ", "", $file['name']);

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/marks')) mkdir('uploads/marks');

        $imagePath = "uploads/marks/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (count($_FILES) > 0) {

        $tmpFiles = array();

        $tmpFiles[] = isset($_FILES) ? $_FILES : '';

        if (@$tmpFiles[0]['appointment'] != '') {

          foreach ($tmpFiles as $imageAppointment) {

            for ($ctr = 0; $ctr < count($imageAppointment['appointment']['name']); $ctr++) {

              $path = "uploads/201fileAppointment/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileAppointment')) mkdir('uploads/201fileAppointment');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageAppointment['appointment']['tmp_name'][$ctr], $path . '/' . $imageAppointment['appointment']['name'][$ctr]);

              $names[$ctr] = $imageAppointment['appointment']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['appointment']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileAppointment'])) {

              foreach ($this->request->data['EmployeeFileAppointment'][count($this->request->data['EmployeeFileAppointment']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileAppointment->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['assumption'] != '') {

          foreach ($tmpFiles as $imageAssumption) {

            for ($ctr = 0; $ctr < count($imageAssumption['assumption']['name']); $ctr++) {

              $path = "uploads/201fileAssumption/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileAssumption')) mkdir('uploads/201fileAssumption');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageAssumption['assumption']['tmp_name'][$ctr], $path . '/' . $imageAssumption['assumption']['name'][$ctr]);

              $names[$ctr] = $imageAssumption['assumption']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['assumption']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileAssumption'])) {

              foreach ($this->request->data['EmployeeFileAssumption'][count($this->request->data['EmployeeFileAssumption']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileAssumption->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['eligibility'] != '') {

          foreach ($tmpFiles as $imageEligibility) {

            for ($ctr = 0; $ctr < count($imageEligibility['eligibility']['name']); $ctr++) {

              $path = "uploads/201fileEligibility/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileEligibility')) mkdir('uploads/201fileEligibility');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageEligibility['eligibility']['tmp_name'][$ctr], $path . '/' . $imageEligibility['eligibility']['name'][$ctr]);

              $names[$ctr] = $imageEligibility['eligibility']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['eligibility']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileEligibility'])) {

              foreach ($this->request->data['EmployeeFileEligibility'][count($this->request->data['EmployeeFileEligibility']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileEligibility->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['diploma'] != '') {

          foreach ($tmpFiles as $imageDiploma) {

            for ($ctr = 0; $ctr < count($imageDiploma['diploma']['name']); $ctr++) {

              $path = "uploads/201fileDiploma/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileDiploma')) mkdir('uploads/201fileDiploma');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageDiploma['diploma']['tmp_name'][$ctr], $path . '/' . $imageDiploma['diploma']['name'][$ctr]);

              $names[$ctr] = $imageDiploma['diploma']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['diploma']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileDiploma'])) {

              foreach ($this->request->data['EmployeeFileDiploma'][count($this->request->data['EmployeeFileDiploma']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileDiploma->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['disciplinary'] != '') {

          foreach ($tmpFiles as $imageDisciplinary) {

            for ($ctr = 0; $ctr < count($imageDisciplinary['disciplinary']['name']); $ctr++) {

              $path = "uploads/201fileDisciplinary/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileDisciplinary')) mkdir('uploads/201fileDisciplinary');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageDisciplinary['disciplinary']['tmp_name'][$ctr], $path . '/' . $imageDisciplinary['disciplinary']['name'][$ctr]);

              $names[$ctr] = $imageDisciplinary['disciplinary']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['disciplinary']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileDisciplinary'])) {

              foreach ($this->request->data['EmployeeFileDisciplinary'][count($this->request->data['EmployeeFileDisciplinary']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileDisciplinary->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['marriage'] != '') {

          foreach ($tmpFiles as $imageMarriage) {

            for ($ctr = 0; $ctr < count($imageMarriage['marriage']['name']); $ctr++) {

              $path = "uploads/201fileMarriage/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileMarriage')) mkdir('uploads/201fileMarriage');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageMarriage['marriage']['tmp_name'][$ctr], $path . '/' . $imageMarriage['marriage']['name'][$ctr]);

              $names[$ctr] = $imageMarriage['marriage']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['marriage']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileMarriage'])) {

              foreach ($this->request->data['EmployeeFileMarriage'][count($this->request->data['EmployeeFileMarriage']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileMarriage->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['designation'] != '') {

          foreach ($tmpFiles as $imageDesignation) {

            for ($ctr = 0; $ctr < count($imageDesignation['designation']['name']); $ctr++) {

              $path = "uploads/201fileDesignation/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileDesignation')) mkdir('uploads/201fileDesignation');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageDesignation['designation']['tmp_name'][$ctr], $path . '/' . $imageDesignation['designation']['name'][$ctr]);

              $names[$ctr] = $imageDesignation['designation']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['designation']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileDesignation'])) {

              foreach ($this->request->data['EmployeeFileDesignation'][count($this->request->data['EmployeeFileDesignation']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileDesignation->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['medical'] != '') {

          foreach ($tmpFiles as $imageMedical) {

            for ($ctr = 0; $ctr < count($imageMedical['medical']['name']); $ctr++) {

              $path = WWW_ROOT . 'uploads' . DS . '201fileMedical' . DS . $id;

              if (!file_exists($path)) {
                mkdir($path, 0777, true);
              }

              move_uploaded_file($imageMedical['medical']['tmp_name'][$ctr], $path . DS . $imageMedical['medical']['name'][$ctr]);

              $names[$ctr] = $imageMedical['medical']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['medical']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileMedical'])) {

              foreach ($this->request->data['EmployeeFileMedical'][count($this->request->data['EmployeeFileMedical']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileMedical->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['nbi'] != '') {

          foreach ($tmpFiles as $imageNbi) {

            for ($ctr = 0; $ctr < count($imageNbi['nbi']['name']); $ctr++) {

              $path = WWW_ROOT . 'uploads' . DS . '201fileNbi' . DS . $id;

              if (!file_exists($path)) {
                mkdir($path, 0777, true);
              }

              move_uploaded_file($imageNbi['nbi']['tmp_name'][$ctr], $path . DS . $imageNbi['nbi']['name'][$ctr]);

              $names[$ctr] = $imageNbi['nbi']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['nbi']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileNbi'])) {

              foreach ($this->request->data['EmployeeFileNbi'][count($this->request->data['EmployeeFileNbi']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileNbi->saveMany(@$datasImages);
            }
          }
        }
        if (@$tmpFiles[0]['service'] != '') {

          foreach ($tmpFiles as $imageNbi) {

            for ($ctr = 0; $ctr < count($imageNbi['service']['name']); $ctr++) {

              $path = WWW_ROOT . 'uploads' . DS . '201fileServiceRecord' . DS . $id;

              if (!file_exists($path)) {
                mkdir($path, 0777, true);
              }

              move_uploaded_file($imageNbi['service']['tmp_name'][$ctr], $path . DS . $imageNbi['service']['name'][$ctr]);

              $names[$ctr] = $imageNbi['service']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['service']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileService'])) {

              foreach ($this->request->data['EmployeeFileService'][count($this->request->data['EmployeeFileService']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileService->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['adjustment'] != '') {

          foreach ($tmpFiles as $imageAdjustment) {

            for ($ctr = 0; $ctr < count($imageAdjustment['adjustment']['name']); $ctr++) {

              $path = WWW_ROOT . 'uploads' . DS . '201fileAdjustment' . DS . $id;

              if (!file_exists($path)) {
                mkdir($path, 0777, true);
              }

              move_uploaded_file($imageAdjustment['adjustment']['tmp_name'][$ctr], $path . DS . $imageAdjustment['adjustment']['name'][$ctr]);

              $names[$ctr] = $imageAdjustment['adjustment']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['adjustment']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileAdjustment'])) {

              foreach ($this->request->data['EmployeeFileAdjustment'][count($this->request->data['EmployeeFileAdjustment']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileAdjustment->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['increment'] != '') {

          foreach ($tmpFiles as $imageIncrement) {

            for ($ctr = 0; $ctr < count($imageIncrement['increment']['name']); $ctr++) {

              $path = "uploads/201fileIncrement/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileIncrement')) mkdir('uploads/201fileIncrement');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageIncrement['increment']['tmp_name'][$ctr], $path . '/' . $imageIncrement['increment']['name'][$ctr]);

              $names[$ctr] = $imageIncrement['increment']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['increment']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileIncrement'])) {

              foreach ($this->request->data['EmployeeFileIncrement'][count($this->request->data['EmployeeFileIncrement']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileIncrement->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['oaths'] != '') {

          foreach ($tmpFiles as $imageOaths) {

            for ($ctr = 0; $ctr < count($imageOaths['oaths']['name']); $ctr++) {

              $path = "uploads/201fileOaths/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileOaths')) mkdir('uploads/201fileOaths');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageOaths['oaths']['tmp_name'][$ctr], $path . '/' . $imageOaths['oaths']['name'][$ctr]);

              $names[$ctr] = $imageOaths['oaths']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['oaths']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileOath'])) {

              foreach ($this->request->data['EmployeeFileOath'][count($this->request->data['EmployeeFileOath']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileOath->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['description'] != '') {

          foreach ($tmpFiles as $imageDescription) {

            for ($ctr = 0; $ctr < count($imageDescription['description']['name']); $ctr++) {

              $path = "uploads/201fileDescription/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileDescription')) mkdir('uploads/201fileDescription');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageDescription['description']['tmp_name'][$ctr], $path . '/' . $imageDescription['description']['name'][$ctr]);

              $names[$ctr] = $imageDescription['description']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['description']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileDescription'])) {

              foreach ($this->request->data['EmployeeFileDescription'][count($this->request->data['EmployeeFileDescription']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileDescription->saveMany(@$datasImages);
            }
          }
        }

        if (@$tmpFiles[0]['others'] != '') {

          foreach ($tmpFiles as $imageOthers) {

            for ($ctr = 0; $ctr < count($imageOthers['others']['name']); $ctr++) {

              $path = "uploads/201fileOthers/$id";

              if (!file_exists('uploads')) mkdir('uploads');

              if (!file_exists('uploads/201fileOthers')) mkdir('uploads/201fileOthers');

              if (!file_exists($path)) mkdir($path);

              move_uploaded_file($imageOthers['others']['tmp_name'][$ctr], $path . '/' . $imageOthers['others']['name'][$ctr]);

              $names[$ctr] = $imageOthers['others']['name'][$ctr];
            }
          }

          $newPRImage = @$tmpFiles[0]['others']['name'];

          $datasImages = array();

          if (!empty($newPRImage)) {

            if (isset($this->request->data['EmployeeFileOther'])) {

              foreach ($this->request->data['EmployeeFileOther'][count($this->request->data['EmployeeFileOther']) - 1]['images'] as $key => $valueImages) {

                $valueImages['images'] = $names[$key];

                $valueImages['employee_file_id'] = $id;

                $datasImages[] = $valueImages;
              }

              $this->EmployeeFileOther->saveMany(@$datasImages);
            }
          }
        }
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

          $previousEmployer[$key]['start_date'] = isset($data['start_date']) ? date('Y-m-d', strtotime($data['start_date'])) : null;

          $previousEmployer[$key]['end_date'] = isset($data['end_date']) ? date('Y-m-d', strtotime($data['end_date'])) : null;
        }

        $this->EmployeePreviousEmployer->saveMany($previousEmployer);
      }

      // save EmployeePreviousEmployer

      if (!empty($employeeSalary)) {

        foreach ($employeeSalary as $key => $data) {

          $employeeSalary[$key]['employeeId'] = $employeeId;

          $employeeSalary[$key]['date'] = isset($data['date']) ? date('Y-m-d', strtotime($data['date'])) : null;
        }

        $this->EmployeeSalary->saveMany($employeeSalary);
      }

      // save EmployeePreviousEmployer

      if (!empty($employeeBonus)) {

        foreach ($employeeBonus as $key => $data) {

          $employeeBonus[$key]['employeeId'] = $employeeId;

          $employeeBonus[$key]['date'] = isset($data['date']) ? date('Y-m-d', strtotime($data['date'])) : null;
        }

        $this->EmployeeBonus->saveMany($employeeBonus);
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

      //QRCODE 

      //its a location where generated QR code can be stored.+

      include('php_qr_code/qrlib.php');

      $qr_code_file_path = "uploads/qr/$employeeId/";

      // If directory is not created, the create a new directory 

      if (!file_exists($qr_code_file_path)) {

        mkdir($qr_code_file_path);
      }

      //Set a file name of each generated QR code

      $filename = $qr_code_file_path . $employee['employeeNumber'] . '.png';

      /* All the user generated data must be sanitize before the processing */

      $errorCorrectionLevel = 'M';

      $matrixPointSize = 5;

      $frm_link = $employee['employeeNumber'];

      // After getting all the data, now pass all the value to generate QR code.

      QRcode::png($frm_link, $filename, $errorCorrectionLevel, $matrixPointSize, 2);

      $qr = $employee['employeeNumber'] . '.png';

      $this->Employee->create();

      $this->Employee->create();

      $this->Employee->query("

          UPDATE

            employees as Employee

          SET

            Employee.qr = '$qr'

          WHERE

            Employee.id = $employeeId

        ");

      //END QR CODE

      $response = array(

        'ok'  => true,

        'msg' => 'Employee has been saved.',

        'data' => $this->request->data,

        'id'  => $employeeId,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee', 'Add', $employee['employeeNumber']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Employee cannot be saved this time.'

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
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

    $employee['date_resigned'] = isset($employee['date_resigned']) ? date('Y-m-d', strtotime($employee['date_resigned'])) : null;

    // check uploaded file exists

    $employeeId = $id;



    $prev_status = $this->Employee->findById($employeeId);


    if ($employee['employmentStatusId'] != $prev_status['Employee']['employmentStatusId']) {

      $history = array();
      $date_from = '';
      if ($employee['dateHired'] != $prev_status['Employee']['dateHired']) {

        $date_to = date('Y-m-d');

        $date_from = $prev_status['Employee']['dateHired'];
      } else {

        $date_from = $employee['dateHired'];

        if ($employee['date_resigned'] == null) {
          $date_to =  date('Y-m-d');
        } else {
          $date_to =  $employee['date_resigned'];
        }
      }




      $position = $this->PlantillaPosition->findById($employee['PlantillaPositionId']);

      $status = $this->EmploymentStatuses->findById($prev_status['Employee']['employmentStatusId']);

      // debug($position);

      $history[] = array(

        'employee_id' => $id,
        'date_from' =>   $date_from,
        'date_to' =>  $date_to,
        'position' =>  $position['PlantillaPosition']['name'],
        'status' =>   $status['EmploymentStatuses']['name'],


      );

      // $this->EmploymentHistory->create();
      // debug( $history);

      if (!empty($history)) {

        $this->EmploymentHistory->saveMany($history);
      }
    }





    if (isset($_FILES['file'])) {

      $employee['image'] = $_FILES['file']['name'];

      $employee['image'] = str_replace(" ", "", $employee['image']);
    }

    if (isset($_FILES['signature'])) {

      $employee['signature'] = $_FILES['signature']['name'];

      $employee['signature'] = str_replace(" ", "", $employee['signature']);
    }

    if (isset($_FILES['mark'])) {

      $employee['mark'] = $_FILES['mark']['name'];

      $employee['mark'] = str_replace(" ", "", $employee['mark']);
    }

    if ($this->Employee->save($employee)) {

      if (!empty($employeePds)) {

        // $employeePds['date_of_issuance'] = isset($employeePds['date_of_issuance'])? date('Y-m-d', strtotime($employeePds['date_of_issuance'])):null;

        if (isset($employeePds['date_of_issuance'])) {

          if (strtotime($employeePds['date_of_issuance'])) {

            $employeePds['date_of_issuance'] = date('Y-m-d', strtotime($employeePds['date_of_issuance']));
          } else {
            $employeePds['date_of_issuance'] = $employeePds['date_of_issuance'];
          }
        } else {
          $employeePds['date_of_issuance'] = null;
        }

        $employeePds['elemSchool'] = (isset($employeePds['elems'][0]) ? $employeePds['elems'][0] : '') . ',' . (isset($employeePds['elems'][1]) ? $employeePds['elems'][1] : '') . ',' . (isset($employeePds['elems'][2]) ? $employeePds['elems'][2] : '') . ',' . (isset($employeePds['elems'][3]) ? $employeePds['elems'][3] : '') . ',' . (isset($employeePds['elems'][4]) ? $employeePds['elems'][4] : '') . ',' . (isset($employeePds['elems'][5]) ? $employeePds['elems'][5] : '') . ',' . (isset($employeePds['elems'][6]) ? $employeePds['elems'][6] : '');

        $employeePds['secSchool'] = (isset($employeePds['sec'][0]) ? $employeePds['sec'][0] : '') . ',' . (isset($employeePds['sec'][1]) ? $employeePds['sec'][1] : '') . ',' . (isset($employeePds['sec'][2]) ? $employeePds['sec'][2] : '') . ',' . (isset($employeePds['sec'][3]) ? $employeePds['sec'][3] : '') . ',' . (isset($employeePds['sec'][4]) ? $employeePds['sec'][4] : '') . ',' . (isset($employeePds['sec'][5]) ? $employeePds['sec'][5] : '') . ',' . (isset($employeePds['sec'][6]) ? $employeePds['sec'][6] : '');

        $employeePds['vocCourse'] = (isset($employeePds['voc'][0]) ? $employeePds['voc'][0] : '') . ',' . (isset($employeePds['voc'][1]) ? $employeePds['voc'][1] : '') . ',' . (isset($employeePds['voc'][2]) ? $employeePds['voc'][2] : '') . ',' . (isset($employeePds['voc'][3]) ? $employeePds['voc'][3] : '') . ',' . (isset($employeePds['voc'][4]) ? $employeePds['voc'][4] : '') . ',' . (isset($employeePds['voc'][5]) ? $employeePds['voc'][5] : '') . ',' . (isset($employeePds['voc'][6]) ? $employeePds['voc'][6] : '');

        $employeePds['college'] = (isset($employeePds['col'][0]) ? $employeePds['col'][0] : '') . ',' . (isset($employeePds['col'][1]) ? $employeePds['col'][1] : '') . ',' . (isset($employeePds['col'][2]) ? $employeePds['col'][2] : '') . ',' . (isset($employeePds['col'][3]) ? $employeePds['col'][3] : '') . ',' . (isset($employeePds['col'][4]) ? $employeePds['col'][4] : '') . ',' . (isset($employeePds['col'][5]) ? $employeePds['col'][5] : '') . ',' . (isset($employeePds['col'][6]) ? $employeePds['col'][6] : '');

        $employeePds['gradStudies'] = (isset($employeePds['grad'][0]) ? $employeePds['grad'][0] : '') . ',' . (isset($employeePds['grad'][1]) ? $employeePds['grad'][1] : '') . ',' . (isset($employeePds['grad'][2]) ? $employeePds['grad'][2] : '') . ',' . (isset($employeePds['grad'][3]) ? $employeePds['grad'][3] : '') . ',' . (isset($employeePds['grad'][4]) ? $employeePds['grad'][4] : '') . ',' . (isset($employeePds['grad'][5]) ? $employeePds['grad'][5] : '') . ',' . (isset($employeePds['grad'][6]) ? $employeePds['grad'][6] : '');

        $employeePds['employeeId'] = $employeeId;

        $this->Employee->EmployeePds->save($employeePds);
      }

      if (isset($_FILES['file'])) {

        $file = $_FILES['file'];

        $file['name'] = str_replace(" ", "", $file['name']);

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/employees')) mkdir('uploads/employees');

        $imagePath = "uploads/employees/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (isset($_FILES['signature'])) {

        $file = $_FILES['signature'];

        $file['name'] = str_replace(" ", "", $file['name']);

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/signatures')) mkdir('uploads/signatures');

        $imagePath = "uploads/signatures/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (isset($_FILES['mark'])) {

        $file = $_FILES['mark'];

        $file['name'] = str_replace(" ", "", $file['name']);

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/marks')) mkdir('uploads/marks');

        $imagePath = "uploads/marks/$employeeId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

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


      //QRCODE 

      //its a location where generated QR code can be stored.+

      include('php_qr_code/qrlib.php');

      $qr_code_file_path = "uploads/qr/$employeeId/";

      // If directory is not created, the create a new directory 

      if (!file_exists($qr_code_file_path)) {

        mkdir($qr_code_file_path);
      }

      //Set a file name of each generated QR code

      $filename = $qr_code_file_path . $employee['employeeNumber'] . '.png';

      /* All the user generated data must be sanitize before the processing */

      $errorCorrectionLevel = 'M';

      $matrixPointSize = 5;

      $frm_link = $employee['employeeNumber'];

      // After getting all the data, now pass all the value to generate QR code.

      QRcode::png($frm_link, $filename, $errorCorrectionLevel, $matrixPointSize, 2);

      $qr = $employee['employeeNumber'] . '.png';

      $this->Employee->create();

      $this->Employee->query("

          UPDATE

            employees as Employee

          SET

            Employee.qr = '$qr'

          WHERE

            Employee.id = $employeeId

        ");

      //END QR CODE

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee has been updated.',

        'data' => $employee

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee', 'Edit', $employee['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Employee cannot be update this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $emp = $this->Employee->findById($id);

    if ($this->Employee->hide($id)) {

      $response = array(

        'ok'   => true,

        'data' => $id,

        'msg' => 'Employee has been succesfully removed.'

      );


      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee', 'Delete', $emp['Employee']['employeeNumber']);
    } else {

      $response = array(

        'ok'   => false,

        'data' => $id,

        'msg' => 'Employee cannot be remove this time.'

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_deleteImage($id = null)
  {

    $file = $this->request->query['file'];

    if ($file == 'appointment') {

      $data = $this->EmployeeFileAppointment->findById($id);

      if ($this->EmployeeFileAppointment->hide($id)) {

        $path = "uploads/201fileAppointment/" . @$data['EmployeeFileAppointment']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileAppointment']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'assumption') {

      $data = $this->EmployeeFileAssumption->findById($id);

      if ($this->EmployeeFileAssumption->hide($id)) {

        $path = "uploads/201fileAssumption/" . @$data['EmployeeFileAssumption']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileAssumption']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'eligibility') {

      $data = $this->EmployeeFileEligibility->findById($id);

      if ($this->EmployeeFileEligibility->hide($id)) {

        $path = "uploads/201fileEligibility/" . @$data['EmployeeFileEligibility']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileEligibility']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'diploma') {

      $data = $this->EmployeeFileDiploma->findById($id);

      if ($this->EmployeeFileDiploma->hide($id)) {

        $path = "uploads/201fileDiploma/" . @$data['EmployeeFileDiploma']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileDiploma']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'disciplinary') {

      $data = $this->EmployeeFileDisciplinary->findById($id);

      if ($this->EmployeeFileDisciplinary->hide($id)) {

        $path = "uploads/201fileDisciplinary/" . @$data['EmployeeFileDisciplinary']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileDisciplinary']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'marriage') {

      $data = $this->EmployeeFileMarriage->findById($id);

      if ($this->EmployeeFileMarriage->hide($id)) {

        $path = "uploads/201fileMarriage/" . @$data['EmployeeFileMarriage']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileMarriage']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'designation') {

      $data = $this->EmployeeFileDesignation->findById($id);

      if ($this->EmployeeFileDesignation->hide($id)) {

        $path = "uploads/201fileDesignation/" . @$data['EmployeeFileDesignation']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileDesignation']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'medical') {

      $data = $this->EmployeeFileMedical->findById($id);

      if ($this->EmployeeFileMedical->hide($id)) {

        $path = "uploads/201fileMedical/" . @$data['EmployeeFileMedical']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileMedical']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'nbi') {

      $data = $this->EmployeeFileNbi->findById($id);

      if ($this->EmployeeFileNbi->hide($id)) {

        $path = "uploads/201fileNbi/" . @$data['EmployeeFileNbi']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileNbi']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'service') {

      $data = $this->EmployeeFileService->findById($id);

      if ($this->EmployeeFileService->hide($id)) {

        $path = "uploads/201fileServiceRecord/" . @$data['EmployeeFileService']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileService']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'adjustment') {

      $data = $this->EmployeeFileAdjustment->findById($id);

      if ($this->EmployeeFileAdjustment->hide($id)) {

        $path = "uploads/201fileAdjustment/" . @$data['EmployeeFileAdjustment']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileAdjustment']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'increment') {

      $data = $this->EmployeeFileIncrement->findById($id);

      if ($this->EmployeeFileIncrement->hide($id)) {

        $path = "uploads/201fileIncrement/" . @$data['EmployeeFileIncrement']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileIncrement']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'oaths') {

      $data = $this->EmployeeFileOath->findById($id);

      if ($this->EmployeeFileOath->hide($id)) {

        $path = "uploads/201fileOaths/" . @$data['EmployeeFileOath']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileOath']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'description') {

      $data = $this->EmployeeFileDescription->findById($id);

      if ($this->EmployeeFileDescription->hide($id)) {

        $path = "uploads/201fileDescription/" . @$data['EmployeeFileDescription']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileDescription']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    } elseif ($file == 'others') {

      $data = $this->EmployeeFileOther->findById($id);

      if ($this->EmployeeFileOther->hide($id)) {

        $path = "uploads/201fileOthers/" . @$data['EmployeeFileOther']['employee_file_id'];

        $orgfile = $path . '/' . @$data['EmployeeFileOther']['images'];

        if (file_exists($orgfile)) {

          unlink(@$orgfile);
        }

        $response = array(

          'ok'   => true,

          'data' => $id,

          'msg' => 'File has been deleted.'

        );
      } else {

        $response = array(

          'ok'   => false,

          'data' => $id,

        );
      }
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }
};
