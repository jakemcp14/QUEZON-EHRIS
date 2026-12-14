<?php
class LeavesController extends AppController {
  
  public $components = array('Paginator', 'RequestHandler');
  
  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index($id = null) {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions
    
    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }
    
    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Leaves.date) = '$search_date'";

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = " AND DATE(Leaves.date) >= '$start' AND DATE(Leaves.endDate) <= '$end'";

    }

    $this->paginate = array('Leave'=>array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Leave');

    $leaves = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $leaves[] = array(

          'id'       => $datas['Leaves']['id'],

          'name'     => $datas['Employee']['firstName'] . ' ' . $datas['Employee']['lastName'],

          'from'     => fdate($datas['Leaves']['date'],'m/d/Y'),

          'to'       => fdate($datas['Leaves']['endDate'],'m/d/Y'),

          'type'     => $datas['Leaves']['leave_type'],

          'status'   => $datas['Leaves']['approved'],

        );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $leaves,

      'paginator' => $this->request->params['paging']['Leave']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function add() {

    $this->request->data['Leave']['date_filed'] = isset($this->request->data['Leave']['date_filed'])? date('Y-m-d', strtotime($this->request->data['Leave']['date_filed'])):null;

    $this->request->data['Leave']['date'] = isset($this->request->data['Leave']['date'])? date('Y-m-d', strtotime($this->request->data['Leave']['date'])):null;

    $this->request->data['Leave']['endDate'] = isset($this->request->data['Leave']['endDate'])? date('Y-m-d', strtotime($this->request->data['Leave']['endDate'])):null;

    $save = $this->Leave->validSave($this->request->data['Leave']);

    $response = $save;

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Leave', 'Add'); 

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
  
  public function edit($id = null) {

    $this->request->data['Leave']['date_filed'] = isset($this->request->data['Leave']['date_filed'])? date('Y-m-d', strtotime($this->request->data['Leave']['date_filed'])):null;

    $this->request->data['Leave']['date'] = isset($this->request->data['Leave']['date'])? date('Y-m-d', strtotime($this->request->data['Leave']['date'])):null;

    $this->request->data['Leave']['endDate'] = isset($this->request->data['Leave']['endDate'])? date('Y-m-d', strtotime($this->request->data['Leave']['endDate'])):null;

    if ($this->Leave->validSave($this->request->data)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Leave has been updated.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave', 'Edit');

    } else {

      $response = array(

        'ok'   => false,

        'msg'  => 'Leave cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'
      
    ));
    
  }
   
  public function view($id = null) {

    $conditions = array();

    $conditions['Leave.visible'] = true;

    $conditions['Leave.id'] = $id;
    
    $leaves = $this->Leave->find('first',array(

      'contain' => array(

        'Employee'=>array('Department')

      ),  

      'conditions' => $conditions,

    ));

    $leaves['Leave']['date_filed'] = @date('m/d/Y', strtotime($leaves['Leave']['date_filed']));

    $leaves['Leave']['date'] = @date('m/d/Y', strtotime($leaves['Leave']['date']));

    $leaves['Leave']['endDate'] = @date('m/d/Y', strtotime($leaves['Leave']['endDate']));

    $response = array(

      'ok'        => true,

      'data'      => $leaves,

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function delete($id = null) {

    if ($this->Leave->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Leave has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Leave', 'Delete'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Leave cannot be delete this time.',

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }
 public function api_certify($id = null) {
    $data = $this->request->data;
    
    $this->log('Certify - Data received: ' . print_r($data, true), 'debug');
    
    // Prepare save data with proper array structure
    $saveData = array(
        'Leave' => array(
            'id' => $id,
            'vacation_earned' => isset($data['vacation_earned']) ? floatval($data['vacation_earned']) : 0,
            'sick_earned' => isset($data['sick_earned']) ? floatval($data['sick_earned']) : 0,
            'vacation_less' => isset($data['vacation_less']) ? floatval($data['vacation_less']) : 0,
            'sick_less' => isset($data['sick_less']) ? floatval($data['sick_less']) : 0,
            'vacation_balance' => isset($data['vacation_balance']) ? floatval($data['vacation_balance']) : 0,
            'sick_balance' => isset($data['sick_balance']) ? floatval($data['sick_balance']) : 0,
            'certify_by_id' => isset($data['certify_by_id']) ? intval($data['certify_by_id']) : null,
            'approve' => 4
        )
    );
    
    $this->log('Certify - Saving: ' . print_r($saveData, true), 'debug');
    
    $this->Leave->id = $id;
    if ($this->Leave->save($saveData, false)) {
        $response = array('ok' => true, 'msg' => 'Leave endorsed successfully');
        $this->loadModel('UserLog');
        $this->UserLog->addLogs('Leave', 'Certify');
    } else {
        $this->log('Certify error: ' . print_r($this->Leave->validationErrors, true), 'error');
        $response = array('ok' => false, 'msg' => 'Failed to endorse leave application');
    }
    
    $this->set(array('response' => $response, '_serialize' => 'response'));
}
  public function api_approve($id = null){

	 $data = $this->request->data;
    
    $this->log('Approve - Received data: ' . print_r($data, true), 'debug');
    
    // Prepare data for saving
    $saveData = array(
        'id' => $id,
        'days_with_pay' => isset($data['days_with_pay']) ? $data['days_with_pay'] : '',
        'days_without_pay' => isset($data['days_without_pay']) ? $data['days_without_pay'] : '',
        'others_specify' => isset($data['others_specify']) ? $data['others_specify'] : '',
        'approved_by_id' => isset($data['approved_by_id']) ? intval($data['approved_by_id']) : null,
        'recommendation' => isset($data['recommendation']) ? $data['recommendation'] : 'approved',
        'disapproved_reason_final' => isset($data['disapproved_reason_final']) ? $data['disapproved_reason_final'] : '',
        'approve' => 5 // Status: APPROVED
    );
    
    // If recommendation is disapproved, change status
    if (isset($data['recommendation']) && $data['recommendation'] == 'disapproved') {
        $saveData['approve'] = 2; // Status: DISAPPROVED
        $saveData['disapproved_by_id'] = isset($data['approved_by_id']) ? intval($data['approved_by_id']) : null;
    }
    
    $this->log('Approve - Saving: ' . print_r($saveData, true), 'debug');
    
    // Save the data
    if ($this->Leave->save($saveData)) {
        
        if ($saveData['approve'] == 5) {
            $leave = $this->Leave->find('first', array(
                'conditions' => array('Leave.id' => $id),
                'fields' => array('Leave.id', 'Leave.employee_id', 'Leave.leave_type', 'Leave.days_with_pay', 'Leave.days_without_pay'),
                'recursive' => -1
            ));

            if (!empty($leave) && $leave['Leave']['employee_id'] && in_array($leave['Leave']['leave_type'], array('Vacation Leave', 'Sick Leave'))) {
                $days_with_pay = floatval($leave['Leave']['days_with_pay']);
                $days_without_pay = floatval($leave['Leave']['days_without_pay']);
                $leave_credit_id = $this->Leave->LeaveCredit->field('id', array(
                    'LeaveCredit.employee_id' => $leave['Leave']['employee_id'],
                    'LeaveCredit.visible' => true
                ));

                if ($leave_credit_id) {
                    $this->Leave->LeaveCredit->LeaveCreditComputation->create();
                    $this->Leave->LeaveCredit->LeaveCreditComputation->save(array(
                        'LeaveCreditComputation' => array(
                            'leave_credit_id' => $leave_credit_id,
                            'leave_application_id' => $id,
                            'vl_earned' => 0,
                            'sl_earned' => 0,
                            'vl_wp' => ($leave['Leave']['leave_type'] == 'Vacation Leave' ? $days_with_pay : 0),
                            'sl_wp' => ($leave['Leave']['leave_type'] == 'Sick Leave' ? $days_with_pay : 0),
                            'vl_wop' => ($leave['Leave']['leave_type'] == 'Vacation Leave' ? $days_without_pay : 0),
                            'sl_wop' => ($leave['Leave']['leave_type'] == 'Sick Leave' ? $days_without_pay : 0),
                            'visible' => true
                        )
                    ));
                }
            }
        }

        $msg = ($saveData['approve'] == 5) ? 'Leave application approved successfully' : 'Leave application disapproved';
        
        $response = array(
            'ok'  => true,
            'msg' => $msg
        );
        
        $this->loadModel('UserLog');
        $this->UserLog->addLogs('Leave', $saveData['approve'] == 5 ? 'Approve' : 'Disapprove');
        
    } else {
        
        $this->log('Approve - Error: ' . print_r($this->Leave->validationErrors, true), 'error');
        
        $response = array(
            'ok'  => false,
            'msg' => 'Failed to process leave application. Please try again.'
        );
    }
    
    $this->set(array(
        'response'   => $response,
        '_serialize' => 'response'
    ));
	}  

  public function api_disapprove($id = null){     //approval

	    $data = $this->request->data;
    
    $this->log('Approve - Received data: ' . print_r($data, true), 'debug');
    
    $saveData = array(
        'LeaveApplication' => array(
            'id' => $id,
            'days_with_pay' => isset($data['days_with_pay']) ? $data['days_with_pay'] : '',
            'days_without_pay' => isset($data['days_without_pay']) ? $data['days_without_pay'] : '',
            'others_specify' => isset($data['others_specify']) ? $data['others_specify'] : '',
            'approved_by_id' => isset($data['approved_by_id']) ? intval($data['approved_by_id']) : null,
            'recommendation' => isset($data['recommendation']) ? $data['recommendation'] : 'approved',
            'disapproved_reason_final' => isset($data['disapproved_reason_final']) ? $data['disapproved_reason_final'] : '',
            'approve' => 5 // Status: APPROVED
        )
    );
    
    // If recommendation is disapproved, change status
    if (isset($data['recommendation']) && $data['recommendation'] == 'disapproved') {
        $saveData['LeaveApplication']['approve'] = 2; // Status: DISAPPROVED
        $saveData['LeaveApplication']['disapproved_by_id'] = isset($data['approved_by_id']) ? intval($data['approved_by_id']) : null;
    }
    
    $this->log('Approve - Saving: ' . print_r($saveData, true), 'debug');
    
    $this->LeaveApplication->id = $id;
    if ($this->LeaveApplication->save($saveData['LeaveApplication'], false)) {
        
        $msg = ($saveData['LeaveApplication']['approve'] == 5) ? 'Leave application approved successfully' : 'Leave application disapproved';
        
        $response = array(
            'ok'  => true,
            'msg' => $msg
        );
        
        $this->loadModel('UserLog');
        $this->UserLog->addLogs('LeaveApplication', $saveData['LeaveApplication']['approve'] == 5 ? 'Approve' : 'Disapprove');
        
    } else {
        
        $this->log('Approve - Error: ' . print_r($this->LeaveApplication->validationErrors, true), 'error');
        
        $response = array(
            'ok'  => false,
            'msg' => 'Failed to process leave application. Please try again.'
        );
    }
    
    $this->set(array(
        'response'   => $response,
        '_serialize' => 'response'
    ));
  }
  public function api_cancel($id = null) {
    
    // Get the data from request
    $data = $this->request->data;
    
    // Validate reason is provided
    if (empty($data['cancelled_reason'])) {
        $response = array(
            'ok'  => false,
            'msg' => 'Please provide a reason for cancellation'
        );
        $this->set(array(
            'response'   => $response,
            '_serialize' => 'response'
        ));
        return;
    }
    
    $this->log('Cancel - Received data: ' . print_r($data, true), 'debug');
    
    // Prepare data for saving
    $saveData = array(
        'id' => $id,
        'cancelled_reason' => $data['cancelled_reason'],
        'cancelled_by_id' => isset($data['cancelled_by_id']) ? intval($data['cancelled_by_id']) : null,
        'approve' => 3 // Status: CANCELLED
    );
    
    $this->log('Cancel - Saving: ' . print_r($saveData, true), 'debug');
    
    // Save the data
    if ($this->Leave->save($saveData)) {
        
        $response = array(
            'ok'  => true,
            'msg' => 'Leave application cancelled successfully'
        );
        
        $this->loadModel('UserLog');
        $this->UserLog->addLogs('Leave', 'Cancel');
        
    } else {
        
        $this->log('Cancel - Error: ' . print_r($this->Leave->validationErrors, true), 'error');
        
        $response = array(
            'ok'  => false,
            'msg' => 'Failed to cancel leave application. Please try again.'
        );
    }
    
    $this->set(array(
        'response'   => $response,
        '_serialize' => 'response'
    ));
}
	
}
