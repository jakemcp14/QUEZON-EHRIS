<?php

App::uses('CakeEmail', 'Network/Email');

class OpcrIpcrController extends AppController
{

    public function beforeFilter()
    {

        parent::beforeFilter();

        $this->RequestHandler->ext = 'json';
    }

    public $uses = array(

        'OpcrIpcrRequest',

        'Employee',

        'PlantillaOffice',

        'OpcrIpcrIamge',

        'OpcrIpcrImage'

    );

    public function index($id = null)
    {

        // default page 1

        $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

        // default conditions

        $conditions = array();

        $conditionsPrint = '';

        $conditions['search'] = '';

        if (isset($this->request->query['search'])) {

            $search = $this->request->query['search'];

            $conditions['search'] = $search;

            $conditionsPrint .= "&search=" . $search;
        }
        $conditions['type_id'] = '';

        if (isset($this->request->query['type_id'])) {

            $type_id = $this->request->query['type_id'];

            if($type_id  == 0){
                    $conditions['type_id'] = " AND OpcrIpcrRequest.type_id IN  (1,2)" ;

            } else {
                    $conditions['type_id'] = " AND OpcrIpcrRequest.type_id = " . $type_id;

            }


            $conditionsPrint .= "&type_id=" . $type_id;
        }

        $conditions['date'] = '';

        if (isset($this->request->query['date'])) {

            $date = date('Y-m-d', strtotime($this->request->query['date']));

            $conditions['date'] = "AND OpcrIpcrRequest.date_requested = '$date'";

            $conditionsPrint .= "&date=" . $date;
        }

        if (isset($this->request->query['startDate'])) {

            $start = date('Y-m-d', strtotime($this->request->query['startDate']));

            $end = date('Y-m-d', strtotime($this->request->query['endDate']));

            $conditions['date'] = "AND OpcrIpcrRequest.date_requested >= '$start' AND OpcrIpcrRequest.date_requested <= '$end'";

            $conditionsPrint .= "&startDate=" . $start . "&endDate=" . $end;
        }

        $conditions['status'] = '';

        if (isset($this->request->query['status'])) {

            $status = $this->request->query['status'];

            $conditions['status'] = "AND OpcrIpcrRequest.approve = $status";

            $conditionsPrint .= '&status=' . $this->request->query['status'];
        }

        $conditions['employeeId'] = '';

        if (isset($this->request->query['per_employee'])) {

            $per_employee = $this->request->query['per_employee'];

            $employee_id = $this->Session->read('Auth.User.employeeId');

            $conditions['employeeId'] = "AND OpcrIpcrRequest.employee_id = $employee_id";

            $conditionsPrint .= '&per_employee=' . $per_employee;
        }

        $this->paginate = array('OpcrIpcrRequest' => array(

            'limit' => 25,

            'page'  => $page,

            'extra' => array('conditions' => $conditions)

        ));

        $tmpData = $this->paginate('OpcrIpcrRequest');

        $datas = array();

        if (!empty($tmpData)) {

            foreach ($tmpData as $data) {

                $datas[] = array(

                    'id'               => $data['OpcrIpcrRequest']['id'],

                    'control_no'       => $data['OpcrIpcrRequest']['control_no'],

                    'employee_number'  => $data['OpcrIpcrRequest']['employee_number'],

                    'employee_name'    => $data['OpcrIpcrRequest']['employee_name'],

                    'office'           => $data['OpcrIpcrRequest']['office'],

                    'position'         => $data['OpcrIpcrRequest']['position'],

                    'type_id'         => $data['OpcrIpcrRequest']['type_id'] == 1 ? 'OPCR' : 'IPCR',

                    'date_requested'   => fdate($data['OpcrIpcrRequest']['date_requested'], 'm/d/Y'),

                    'status'           => $data['OpcrIpcrRequest']['approve']

                );
            }
        }

        $response = array(

            'ok'        => true,

            'data'      => $datas,

            'conditionsPrint'      => $conditionsPrint,

            'paginator' => $this->request->params['paging']['OpcrIpcrRequest']

        );

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function add()
    {


        if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

        $this->request->data = json_decode($_POST['data'], true);


        $main = $this->request->data['OpcrIpcrRequest'];


        //     debug($this->request->data);
        // die;

        $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

        if ($this->OpcrIpcrRequest->save($main)) {

            $id = $this->OpcrIpcrRequest->getLastInsertId();




            if (count($_FILES) > 0) {

                foreach ($_FILES as $image) {

                    for ($ctr = 0; $ctr < count($image['name']); $ctr++) {

                        $path = "uploads/ipcr_opcr_files/$id";

                        if (!file_exists('uploads')) mkdir('uploads');

                        if (!file_exists('uploads/ipcr_opcr_files')) mkdir('uploads/ipcr_opcr_files');

                        if (!file_exists($path)) mkdir($path);

                        move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

                        $names[$ctr] = $image['name'][$ctr];
                    }
                }

                $newPRImage = @$_FILES['attachment']['name'];

                $datasImages = array();

                if (!empty($newPRImage)) {

                    if (isset($this->request->data['OpcrIpcrImage'])) {

                        foreach ($this->request->data['OpcrIpcrImage'][count($this->request->data['OpcrIpcrImage']) - 1]['images'] as $key => $valueImages) {

                            $valueImages['images'] = $names[$key];

                            $valueImages['opcr_ipcr_request_id'] = $id;

                            $datasImages[] = $valueImages;
                        }

                        $this->OpcrIpcrImage->saveMany(@$datasImages);
                    }
                }
            }

            //EMAIL VERIFICATION


            $requestor = $this->Employee->findById($main['employee_id']);



            if (isset($requestor)) {

                $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

                if (isset($office)) {

                    $approver = $this->Employee->getEmployee($office['PlantillaOffice']['certify_id']);

                    if (isset($approver)) {

                        $name = @$approver['Employee']['proper_name'];

                        $email = @$approver['Employee']['personal_email'];

                        if (isset($email)) {

                            if ($email != '') {

                                $Email = new CakeEmail();

                                $Email->emailFormat('html');

                                $Email->template('employment-clearance', 'mytemplate');

                                $_SESSION['name'] = @$name;

                                $_SESSION['reference'] = $main['control_no'];

                                $_SESSION['emp_num'] = $main['employee_number'];

                                $_SESSION['employee_name'] = $main['employee_name'];

                                $_SESSION['id'] = $id;

                                $Email->to($email, $name);

                                $Email->subject('Employment Opcr and Ipcr Request');

                                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                                $Email->send();
                            }
                        }
                    }
                }
            }

            //EMAIL VERIFICATION

            $response = array(

                'ok'  =>  true,

                'msg' => 'Employment Clearance Request has been successfully saved.',

                'data' =>  $this->request->data,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Employment Clearance', 'Add', $main['control_no']);
        } else {

            $response = array(

                'ok'  =>  false,

                'msg' => 'Not saved!',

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

        // debug($id);
        $data = $this->OpcrIpcrRequest->find('first', array(
            'contain' => array(
                'OpcrIpcrImage' => array(
                    'conditions' => array(
                        'OpcrIpcrImage.visible' => true
                    )
                )
            ),
            'conditions' => array(
                'OpcrIpcrRequest.visible' => true,
                'OpcrIpcrRequest.id' => $id
            )
        ));



        $data['OpcrIpcrRequest']['date_requested'] = isset($data['OpcrIpcrRequest']['date_requested']) ? fdate($data['OpcrIpcrRequest']['date_requested'], 'm/d/Y') : null;

        $opcrIpcrImage = array();

        if (!empty($data['opcrIpcrImage'])) {

            foreach ($data['opcrIpcrImage'] as $key => $image) {

                if (!is_null($image['images'])) {

                    $opcrIpcrImage[] = array(

                        'imageSrc' => $this->base . '/uploads/ipcr_opcr_files/' . $id . '/' . @$image['images'],

                        'name' => @$image['images'],

                        'id' => @$image['id'],

                    );
                }
            }
        }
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
          if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 


        $main = $this->request->data['OpcrIpcrRequest'];

        $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

        if ($this->OpcrIpcrRequest->save($main)) {

            $response = array(

                'ok'  => true,

                'msg' => 'Employment Opcr and Ipcr Request has been successfully updated.',

                'data' => $this->request->data,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Employment Opcr and Ipcr Request', 'Edit', $main['control_no']);
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Not updated!',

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

        $main = $this->OpcrIpcrRequest->findById($id);

        if ($this->OpcrIpcrRequest->hide($id)) {

            $response = array(

                'ok'  => true,

                'msg' => 'Employment Clearance has been successfully deleted.',

                'data' => $id,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Employment Clearance', 'Delete', @$main['OpcrIpcrRequest']['control_no']);
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Loan cannot be deleted this time.',

                'data' => $id,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_save_amount($id = null)
    {

        $main = $this->request->data['OpcrIpcrRequest'];

        $main['date_requested'] = isset($main['date_requested']) ? date('Y-m-d', strtotime($main['date_requested'])) : null;

        if ($this->OpcrIpcr->save($main)) {

            $response = array(

                'ok'  => true,

                'msg' => 'Amount details has been successfully saved.',

                'data' => $this->request->data,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Employment Clearance', 'Amount details', $main['control_no']);
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Not updated!',

                'data' => $this->request->data,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_endorse($id = null)
    {

        $app = $this->OpcrIpcr->findById($id);


        // debug($app);
        // die();

        $data['id'] = $id;

        $data['approve'] = 1;

        $data['approved_by_id'] = $this->Session->read('Auth.User.id');

        if ($this->OpcrIpcr->save($data)) {

            //EMAIL VERIFICATION

            $requestor = $this->Employee->findById($app['OpcrIpcr']['employee_id']);

            if (isset($requestor)) {

                $office = $this->PlantillaOffice->findById($requestor['Employee']['officeId']);

                if (isset($office)) {

                    $approver = $this->Employee->getEmployee($office['PlantillaOffice']['approver_id']);

                    if (isset($approver)) {

                        $name = @$approver['Employee']['proper_name'];

                        $email = @$approver['Employee']['personal_email'];

                        if (isset($email)) {

                            if ($email != '') {

                                $Email = new CakeEmail();

                                $Email->emailFormat('html');

                                $Email->template('employment-clearance-endorse', 'mytemplate');

                                $_SESSION['name'] = @$name;

                                $_SESSION['reference'] = $app['OpcrIpcr']['control_no'];

                                $_SESSION['emp_num'] = $app['OpcrIpcr']['employee_number'];

                                $_SESSION['employee_name'] = $app['OpcrIpcr']['employee_name'];

                                $_SESSION['id'] = $id;

                                $Email->to($email, $name);

                                $Email->subject('Employment Clearance Request');

                                $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                                $Email->send();
                            }
                        }
                    }
                }
            }

            //EMAIL VERIFICATION

            $response = array(

                'ok'   => true,

                'data' => $data,

                'msg'  => 'Employment Clearance Request has been successfully endorsed.'

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Employment Clearance', 'Endorse', $app['OpcrIpcr']['control_no']);
        } else {

            $response = array(

                'ok'   => false,

                'data' => $data,

                'msg'  => 'Employment Clearance coudln\'t endorsed this time.'

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_approve($id = null)
    {

        $app = $this->OpcrIpcr->findById($id);

        $data['id'] = $id;

        $data['approve'] = 2;

        $data['approved_by_id'] = $this->Session->read('Auth.User.id');

        if ($this->OpcrIpcr->save($data)) {

            //EMAIL VERIFICATION

            $requestor = $this->Employee->findById($app['OpcrIpcr']['employee_id']);

            $name = @$requestor['Employee']['proper_name'];

            $email = @$requestor['Employee']['personal_email'];

            if (isset($requestor)) {

                if (isset($email)) {

                    if ($email != '') {

                        $Email = new CakeEmail();

                        $Email->emailFormat('html');

                        $Email->template('employment-clearance-approve', 'mytemplate');

                        $_SESSION['name'] = @$name;

                        $_SESSION['reference'] = $app['OpcrIpcr']['control_no'];

                        $_SESSION['emp_num'] = $app['OpcrIpcr']['employee_number'];

                        $_SESSION['employee_name'] = $app['OpcrIpcr']['employee_name'];

                        $_SESSION['id'] = $id;

                        $Email->to($email, $name);

                        $Email->subject('Employment Clearance Request');

                        $Email->from(array($this->Global->Settings('email') => 'EHRMIS'));

                        $Email->send();
                    }
                }
            }

            //EMAIL VERIFICATION

            $response = array(

                'ok'   => true,

                'data' => $data,

                'msg'  => 'Employment Clearance has been successfully approved.'

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Employment Clearance', 'Approved', $app['OpcrIpcr']['control_no']);
        } else {

            $response = array(

                'ok'   => false,

                'data' => $data,

                'msg'  => 'Employment Clearance coudln\'t approved this time.'

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_disapprove($id = null)
    {

        $app = $this->LeaveApplication->findById($id);

        $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

        $user = $this->LeaveApplication->findById($this->Session->read('Auth.User.id'));

        $data['id'] = $id;

        $data['half_day'] = $app['LeaveApplication']['half_day'];

        $data['approve'] = 2;

        $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

        $data['disapproved_reason'] = @$this->request->data['explanation'];

        $this->LeaveApplication->create();

        if ($this->LeaveApplication->save($data)) {

            $this->LeaveCreditComputation->updateAll(

                array('LeaveCreditComputation.visible' => 0),

                array('LeaveCreditComputation.leave_id' => $id)

            );

            $response = array(

                'ok'   => true,

                'data' => $data,

                'msg'  => 'Application has been disapproved.'

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Leave Application', 'Disapproved', @$app['LeaveApplication']['reference']);
        } else {

            $response = array(

                'ok'   => false,

                'data' => $data,

                'msg'  => 'Leave Application coudln\'t disapprove this time.'

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_cancel($id = null)
    {

        $app = $this->LeaveApplication->findById($id);

        $employee = $this->Employee->findById($app['LeaveApplication']['employee_id']);

        $user = $this->LeaveApplication->findById($this->Session->read('Auth.User.id'));

        $data['id'] = $id;

        $data['half_day'] = $app['LeaveApplication']['half_day'];

        $data['approve'] = 3;

        $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

        $data['cancelled_reason'] = @$this->request->data['explanation'];

        $this->LeaveApplication->create();

        if ($this->LeaveApplication->save($data)) {

            $this->LeaveCreditComputation->updateAll(

                array('LeaveCreditComputation.visible' => 0),

                array('LeaveCreditComputation.leave_id' => $id)

            );

            $response = array(

                'ok'   => true,

                'data' => $data,

                'msg'  => 'Application has been cancelled.'

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Leave Application', 'Cancelled', @$app['LeaveApplication']['reference']);
        } else {

            $response = array(

                'ok'   => false,

                'data' => $data,

                'msg'  => 'Leave Application coudln\'t cancel this time.'

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_deleteImage($id = null)
    {

        $data = $this->OpcrIpcrImage->findById($id);

        if ($this->OpcrIpcrImage->hide($id)) {

            $path = "uploads/ipcr_opcr_files/" . @$data['OpcrIpcrImage']['opcr_ipcr_request_id'];

            $orgfile = $path . '/' . @$data['OpcrIpcrImage']['images'];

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

        $this->set(array(

            'response'   => $response,

            '_serialize' => 'response'

        ));
    }
}
