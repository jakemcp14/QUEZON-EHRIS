<?php
class SocialSecuritySystemsController extends AppController {
  
  public $uses = array(

    'SocialSecurityPayment', 

    'TaxPayment', 

    'SocialSecuritySystem',

    'UserLog'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index () {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    // paginate data

    $this->paginate = array('SocialSecuritySystem' => array(

      'limit' => 50,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('SocialSecuritySystem');

    $socialSecuritySystem = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $sss = $data['SocialSecuritySystem'];

        $socialSecuritySystem[] = array(

          'id'               => $sss['id'],

          'salaryRange1'     => $sss['salaryRange1'],

          'salaryRange2'     => $sss['salaryRange2'],

          'employee_compensation' => $sss['employee_compensation'],

          'total_comp'       => $sss['employee_compensation'] + $sss['provident_fund'],

          'provident_fund'   => $sss['provident_fund'],

          'total_regular'    => $sss['total_regular'],

          'total_employee'   => $sss['total_employee'],

          'total_mandatory'  => $sss['total_mandatory'],

          'er_regular'       => $sss['er_regular'],

          'er_employee'      => $sss['er_employee'],

          'er_mandatory'     => $sss['er_mandatory'],

          'ee_regular'       => $sss['ee_regular'],

          'ee_employee'      => $sss['ee_employee'],

          'ee_mandatory'     => $sss['ee_mandatory'],

          'total_ee'         => $sss['total_ee'],

          'total_er'         => $sss['total_er'],

          'total'            => $sss['total'],

        );

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $socialSecuritySystem,

      'paginator' => $this->request->params['paging']['SocialSecuritySystem']

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {


    $main = $this->request->data['SocialSecuritySystem'];

    $numericFields = [
      'salaryRange1', 'salaryRange2', 'employee_compensation', 'provident_fund',
      'er_regular', 'ee_regular', 'total_regular',
      'er_employee', 'ee_employee', 'total_employee',
      'er_mandatory', 'ee_mandatory', 'total_mandatory',
      'total_ee', 'total_er', 'total'
    ];

    foreach ($numericFields as $f) {
      if (isset($main[$f])) {
        $main[$f] = str_replace(',', '', $main[$f]);
      }
    }

    if($this->SocialSecuritySystem->save($main)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Social Security System has been added.'

      );

      if(@$main['edit'] == 'edit'){

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Social Security System', 'Edit'); 

      }else{

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Social Security System', 'Add'); 

      }

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Social Security System cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function view($id = null) {

    $socialSecuritySystem = $this->SocialSecuritySystem->findById($id);

    $response = array(

      'ok'   => true,

      'data' => $socialSecuritySystem,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->SocialSecuritySystem->hide($id)) {
        
      $response = array(

        'ok'  => true,

        'msg' => 'Social Security System has been removed.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Social Security System', 'Delete'); 

    } else {

      $response = array(

        'ok'  => true,

        'msg' => 'Social Security System cannot be removed this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function api_SocialSecurityPayment(){

    $this->request->data['SocialSecurityPayment']['employee_id'] = $this->request->data['employee_id'];
    
    $this->request->data['SocialSecurityPayment']['payAmount'] = $this->request->data['payAmount'];
    
    $this->request->data['SocialSecurityPayment']['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'].'-16' : $this->request->data['payMonth'].'-01';
    
    $this->request->data['SocialSecurityPayment']['payPeriod'] = $this->request->data['payPeriod'];
    
    $this->request->data['SocialSecurityPayment']['date_paid'] = $this->request->data['date_paid'];
    
    if ($this->SocialSecurityPayment->save($this->request->data['SocialSecurityPayment'])) {

      $response = array(

        'ok' => true,

        'msg' => 'Social Security Payment Added!',

        'data' => $this->request->data,

        'date' => $this->request->data['payMonth'].'-01'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Social Security Payment', 'Add');

    } else{

      $response = array(

        'ok'  =>false,

        'msg'=>'Cannot Pay!',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'
      
    ));

  }


  public function viewSSSDetails($rate = 0) {

    $socialSecuritySystem = $this->SocialSecuritySystem->get_sss_deduction($rate);

    return $socialSecuritySystem;

    // $response = array(

    //   'ok'   => true,

    //   'data' => $socialSecuritySystem,

    // );
    
    // $this->set(array(

    //   'response'   => $response,

    //   '_serialize' => 'response'

    // ));

  }

}    
  