<?php
class LoanRequestController extends AppController
{

  public $uses  = array(

    'Loan',

    'LoanPayment',

    'Employee',

    'LoanRequest'

  );

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';
  }

  public function index($id = null)
  {

    // default page 1

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $printCondition = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $printCondition .= "&search=" . $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND LoanRequest.date = '$date'";

      $printCondition .= "&date=" . $date;
    }

      $conditions['employee_id'] = '';

    if ($this->Session->read('Auth.User.employeeId')) {


      $employeeId = $this->Session->read('Auth.User.employeeId');

      $conditions['employee_id'] = "AND LoanRequest.employee_id = $employeeId";

      $printCondition .= "&employee_id=" . $employeeId;
    }


    
    $conditions['loan_type_id'] = '';

    if (isset($this->request->query['loan_type_id'])) {

      $loan_type_id = $this->request->query['loan_type_id'];

      $conditions['loan_type_id'] = " AND LoanRequest.loan_type_id = " .$loan_type_id;

      $printCondition .= "&loan_type_id=" . $loan_type_id;
    }

  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND LoanRequest.date >= '$start' AND LoanRequest.date <= '$end'";

      $printCondition .= "&startDate=" . $start . "&endDate=" . $end;
    }

    $this->paginate = array('LoanRequest' => array(

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('LoanRequest');

    $loans = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $datas) {



        $loans[] = array(

          'id'       => $datas['LoanRequest']['id'],

          'name'     => @$datas[0]['full_name'],

          'employee_number'     => @$datas['Employee']['employeeNumber'],

          'type'     => @$datas['LoanType']['name'],

          'date'     => fdate($datas['LoanRequest']['date'], 'm/d/Y'),

        );
      }
    }

    $response = array(

      'ok'        => true,

      'data'      => $loans,

      'printCondition'      => $printCondition,

      'paginator' => $this->request->params['paging']['LoanRequest']

    );

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function add()
  {


    $employee_id = $this->Session->read('Auth.User.employeeId');

    $loan = $this->request->data['LoanRequest'];


    $emp = $this->Employee->find('first', array(
      'conditions' => array(
        'Employee.visible' => true,
        'Employee.id' => @$employee_id,
      )
    ));


    $loan['date'] = isset($loan['date']) ? date('Y-m-d', strtotime($loan['date'])) : null;

    $loan['employee_id'] =  $employee_id;
    $loan['employee_name'] =  $emp['Employee']['full_name'];
    $loan['employee_number'] =  $emp['Employee']['employeeNumber'];



    if ($this->LoanRequest->save($loan)) {

      $response = array(

        'ok'  =>  true,

        'msg' => 'Loan Request  has been saved!',

        'data' =>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan Request', 'Add',   @$loan['employee_name']);
    } else {

      $response = array(

        'ok'  =>  false,

        'msg' => 'Not Saved!',

        'data' =>  $this->request->data,

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function view($id = null)
  {

    $data = $this->LoanRequest->find('first', array(

      'contain' => array(
         'LoanType',

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          )

        ),
      ),

      'conditions' => array(

        'LoanRequest.visible' => true,

        'LoanRequest.id' => $id

      )

    ));



    $data['LoanRequest']['date'] = isset($data['LoanRequest']['date']) ? fdate($data['LoanRequest']['date'], 'm/d/Y') : null;


    $response = array(

      'ok'   => true,

      'data' => $data,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  }

  public function edit($id = null)
  {

    $loan = $this->request->data['LoanRequest'];

    $loan['date'] = isset($loan['date']) ? date('Y-m-d', strtotime($loan['date'])) : null;


    if ($this->LoanRequest->save($loan)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Loan Request has been updated!',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Loan Request', 'Edit', $loan['employee_name']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'not Updated!',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    $main = $this->LoanRequest->findById($id);

    if ($this->LoanRequest->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Deleted!',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('LoanRequest', 'Delete', @$main['LoanRequest']['employee_name']);
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not Deleted!',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_LoanPayment()
  {

    $this->request->data['LoanPayment']['loan_id'] = $this->request->data['loan_id'];

    $this->request->data['LoanPayment']['payAmount'] = $this->request->data['payAmount'];

    $this->request->data['LoanPayment']['payMonth'] = $this->request->data['payPeriod'] == 'second' ? $this->request->data['payMonth'] . '-16' : $this->request->data['payMonth'] . '-01';

    $this->request->data['LoanPayment']['payPeriod'] = $this->request->data['payPeriod'];

    $this->request->data['LoanPayment']['date_paid'] = $this->request->data['date_paid'];

    if ($this->LoanPayment->save($this->request->data['LoanPayment'])) {

      $response = array(

        'ok'  => true,

        'msg' => 'Loan Payment Added!',

        'data' => $this->request->data,

        'date' => $this->request->data['payMonth'] . '-01'

      );
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Cannot Pay!',

        'data' => $this->request->data,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_LoanPaymentDelete($id = null)
  {

    if ($this->LoanPayment->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'Payment Deleted!',

        'data' => $id,

      );
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Not Deleted!',

        'data' => $id,

      );
    }

    $this->set(array(

      'response' => $response,

      '_serialize' => 'response'


    ));
  }
}
