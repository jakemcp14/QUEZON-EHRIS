<?php
class PurchaseRequestsController extends AppController {

  public $components = array('Paginator');

  public $uses = array(

    'PurchaseRequest',

    'PurchaseRequestSub',

    'PurchaseRequestImage',

    'UserLog',

    'Department'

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

    $conditionsPrint = '';

    // search conditions

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND PurchaseRequest.date = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; $end = $this->request->query['endDate'];

      $conditions['date'] = " AND PurchaseRequest.date >= '$start' AND PurchaseRequest.date <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    // paginate data

    $this->paginate = array('PurchaseRequest'=>array(

      'limit' => 25,

      'page' => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('PurchaseRequest');

    $request = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {
          
        //list of items

        $sub = Set::extract('{}.PurchaseRequestSub',$this->PurchaseRequestSub->find('all',array(

          'conditions' => array(

            'PurchaseRequestSub.pr_id' => $data['PurchaseRequest']['id'],

            'PurchaseRequestSub.visible' => true

          ),

        )));
       
        $pur = $data['PurchaseRequest'];

        $request[] = array(

          'id'            => $pur['id'],

          'pr_no'        => $pur['pr_no'],

          'purpose'      => $pur['purpose'],

          'requested_by' => $pur['requested_by'],

          'approve'      => $pur['approve'],

          'subs'         => $sub,

          'date'         => fdate($pur['date'],'m/d/Y')

        );

      }

    }

    $response = array(

      'ok'        => true,

      'data'      => $request,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PurchaseRequest']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
 
  }
  
  public function view($id = null) {

    // conditions

    $conditions = array();

    $conditions['PurchaseRequest.id'] = $id;

    $conditions['PurchaseRequest.visible'] = true;
            
    $data = $this->PurchaseRequest->find('first',array(

      'contain' => array(

        'PlantillaDivision' => array(

          'conditions' => array(

            'PlantillaDivision.visible' => true

          ),

        ),

        'PlantillaSection' => array(

          'conditions' => array(

            'PlantillaSection.visible' => true

          ),

        ),

        'PurchaseRequestSub' => array(

          'conditions' => array(

            'PurchaseRequestSub.visible' => true,

          ),

        ),

      ),
              
      'conditions' => $conditions

    ));
    
    $data['PurchaseRequest']['date'] = !is_null($data['PurchaseRequest']['date'])? date('m/d/Y', strtotime($data['PurchaseRequest']['date'])):null;

    $data['PurchaseRequest']['sai_date'] = !is_null($data['PurchaseRequest']['sai_date'])? date('m/d/Y', strtotime($data['PurchaseRequest']['sai_date'])):null;

    $data['PurchaseRequest']['approved_by_name'] = '';

    if(isset($data['PurchaseRequest']['approved_by_id']) && ($data['PurchaseRequest']['approve'] == 1 || $data['PurchaseRequest']['approve'] == 4)){

      $user = $this->User->findById($data['PurchaseRequest']['approved_by_id']);

      $data['PurchaseRequest']['approved_by_name'] = @$user['User']['name'];

    }

    $data['PurchaseRequest']['confirmed_by_name'] = '';

    if(isset($data['PurchaseRequest']['confirmed_by_id']) && ($data['PurchaseRequest']['approve'] == 1 || $data['PurchaseRequest']['approve'] == 4)){

      $user = $this->User->findById($data['PurchaseRequest']['confirmed_by_id']);

      $data['PurchaseRequest']['confirmed_by_name'] = @$user['User']['name'];

    }

    $data['PurchaseRequest']['disapproved_by_name'] = '';

    if(isset($data['PurchaseRequest']['disapproved_by_id']) && $data['PurchaseRequest']['approve'] == 2){

      $user = $this->User->findById($data['PurchaseRequest']['disapproved_by_id']);

      $data['PurchaseRequest']['disapproved_by_name'] = @$user['User']['name'];

    }

    $data['PurchaseRequest']['cancelled_by_name'] = '';

    if(isset($data['PurchaseRequest']['cancelled_by_id']) && $data['PurchaseRequest']['approve'] == 3){

      $user = $this->User->findById($data['PurchaseRequest']['cancelled_by_id']);

      $data['PurchaseRequest']['cancelled_by_name'] = @$user['User']['name'];

    }
    

    $response = array(

      'ok'       => true,

      'data'    => $data

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
           
  }
  
  public function add () {

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['PurchaseRequest'];

    $sub = $this->request->data['PurchaseRequestSub'];

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['sai_date'] = isset($main['sai_date']) ? date('Y-m-d', strtotime($main['sai_date'])) : null;

    if($this->PurchaseRequest->save($main)) {

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['pr_id'] = $this->PurchaseRequest->getLastInsertId();

        }

        $this->PurchaseRequestSub->saveMany($sub);

      }

      $response = array(

        'ok'  => true,

        'msg' => 'Purchase Request has been added.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Add',' '.$main['pr_no']);

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Purchase Request cannot be saved this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
   
  }
  
  public function edit ($id = null) {

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['PurchaseRequest'];

    $sub = $this->request->data['PurchaseRequestSub'];

    $main['approved_by_id'] = NULL;

    $main['confirmed_by_id'] = NULL;

    $main['disapproved_by_id'] = NULL;

    $main['cancelled_by_id'] = NULL;

    $main['approve'] = 0;

    $main['date'] = isset($main['date']) ? date('Y-m-d', strtotime($main['date'])) : null;

    $main['sai_date'] = isset($main['sai_date']) ? date('Y-m-d', strtotime($main['sai_date'])) : null;

    if ($this->PurchaseRequest->save($main)) {

      //removing to avoid duplication of data

      $this->PurchaseRequestSub->updateAll(

        array('PurchaseRequestSub.visible' => 0),

        array('PurchaseRequestSub.pr_id' => $id)

      );

      if(!empty($sub)){

        foreach ($sub as $key => $value) {

          $sub[$key]['pr_id'] = $id;

        }

        $this->PurchaseRequestSub->saveMany($sub);

      }
    
      $response = array(

        'ok'  => true,

        'msg' => 'Purchase Request has been saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Update',' '.$main['pr_no']);

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  
  }

  public function delete($id = null){

    $main = $this->PurchaseRequest->findById($id);

    if ($this->PurchaseRequest->hide($id)){

      $this->PurchaseRequestSub->updateAll(

        array('PurchaseRequestSub.visible' => 0),

        array('PurchaseRequestSub.pr_id' => $id)

      );

      $response = array(

        'ok' =>true,

        'msg' =>'Purchase Request has been successfully deleted.',

        'data' =>$id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Delete',@$main['PurchaseRequest']['pr_no']); 

    } else {

      $response = array(

        'ok' =>false,

        'msg'=> 'Purchase Request cannot be deleted this time.',

        'data' =>$id,

      );

    }

    $this->set(array(

      'response'  =>  $response,

      '_serialize'=>  'response'

    ));

  }

  public function api_approve($id = null){

    $app = $this->PurchaseRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 1;

    $data['approved_by_id'] = $this->Session->read('Auth.User.id');

    $this->PurchaseRequest->create();

    if($this->PurchaseRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Request has been approved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Approve',@$app['PurchaseRequest']['pr_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Request coudln\'t approved this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_confirm($id = null){

    $app = $this->PurchaseRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 4;

    $data['confirmed_by_id'] = $this->Session->read('Auth.User.id');

    $this->PurchaseRequest->create();

    if($this->PurchaseRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Request has been confirmed.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Confirm',@$app['PurchaseRequest']['pr_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Request coudln\'t confirmed this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function api_disapprove($id = null){

    $app = $this->PurchaseRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 2;

    $data['disapproved_by_id'] = $this->Session->read('Auth.User.id');

    $data['disapproved_reason'] = @$this->request->data['explanation'];

    $this->PurchaseRequest->create();

    if($this->PurchaseRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Request has been disapproved.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Disapproved',@$app['PurchaseRequest']['pr_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Request coudln\'t disapprove this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

  public function api_cancel($id = null){

    $app = $this->PurchaseRequest->findById($id);

    $data['id'] = $id;

    $data['approve'] = 3;

    $data['cancelled_by_id'] = $this->Session->read('Auth.User.id');

    $data['cancelled_reason'] = @$this->request->data['explanation'];

    $this->PurchaseRequest->create();

    if($this->PurchaseRequest->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Purchase Request has been cancelled.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Purchase Request', 'Cancel',@$app['PurchaseRequest']['pr_no']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Purchase Request coudln\'t cancel this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));
    
  }

}
