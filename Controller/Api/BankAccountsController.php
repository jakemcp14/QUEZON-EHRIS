<?php

class BankAccountsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'BankAccount',

    'BankAccountImage'

  );
  
  public function index() {

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(BankAccount.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(BankAccount.date) >= '$start' AND DATE(BankAccount.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('BankAccount' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('BankAccount');

    $assesments = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['BankAccount'];

        $assesments[] = array(

          'id'             => $tmp['id'],

          'employeeNumber' => $tmp['employeeNumber'],
     
          'employee_name'  => $data[0]['full_name'],
     
          'bank'           => $tmp['bank'],
     
          'account_number' => $tmp['account_number'],
     
          'date'           => fdate($tmp['date'],'m/d/Y'),

          'remarks'        => $tmp['remarks'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$assesments,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['BankAccount']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['BankAccount'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->BankAccount->save($main)) {

      $id = $this->BankAccount->getLastInsertId();

      //uploading files

      if (count($_FILES) > 0) {

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/bank/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/bank')) mkdir('uploads/bank');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newPRImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newPRImage)){

          if(isset($this->request->data['BankAccountImage'])){

            foreach ($this->request->data['BankAccountImage'][count($this->request->data['BankAccountImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['bank_id'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->BankAccountImage->saveMany(@$datasImages);

          }

        }

      }

      //end uploading files

      $response = array(

        'ok'   => true,

        'msg'  => 'Bank Account has been successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Bank Account Information', 'Add',$main['account_number']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Bank Account cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->BankAccount->find('first',array(

      'contain' => array(

        'BankAccountImage' => array(

          'conditions' => array(

            'BankAccountImage.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'BankAccount.id' => $id,

        'BankAccount.visible' => true,

      )

    ));

    $data['BankAccount']['date'] = !is_null($data['BankAccount']['date'])? date('m/d/Y', strtotime($data['BankAccount']['date'])):null;

    $bankImage = array();

    if(!empty($data['BankAccountImage'])){

      foreach($data['BankAccountImage'] as $key => $image){

        if (!is_null($image['images'])) {

          $bankImage[] = array(

            'imageSrc' => $this->base . '/uploads/bank/' . $id . '/' . @$image['images'],

            'name' => @$image['images'],

            'id' => @$image['id'],

          );

        }

      }
    }

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

      'bankImage'  =>$bankImage,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true); 

    $main = $this->request->data['BankAccount'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->BankAccount->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Bank Account has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Bank Account Information', 'Edit',$main['account_number']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Bank Account cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->BankAccount->findById($id);

    if($this->BankAccount->hide($id)){

      $response = array(

        'ok'   => true,

        'msg'  => 'Bank Account has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Bank Account Information', 'Delete',$main['BankAccount']['account_number']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Bank Account cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->BankAccountImage->findById($id);

    if ($this->BankAccountImage->hide($id)) {

      $path = "uploads/bank/" . @$data['BankAccountImage']['bank_id'];

      $orgfile = $path . '/' . @$data['BankAccountImage']['images'];

      if(file_exists($orgfile)){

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

?>