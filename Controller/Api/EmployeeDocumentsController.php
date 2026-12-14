<?php
App::uses('AppController', 'Controller');

class EmployeeDocumentsController extends AppController {

  public $uses = array(

    'EmployeeDocument',

    'EmployeeDocumentImage'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index(){

    //with pagination
    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
 
    $conditions['condition'] = '';

    // search conditions
    $conditions['searching'] = '';

    if(isset($this->request->query['searching'])){

      $searching = $this->request->query['searching'];

      $searching = strtolower($searching);

      $conditions['searching'] = $searching;

    }

    //paginate data

    $this->paginate = array('EmployeeDocument'=>array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions'=>$conditions),

    ));

    $tmpData = $this->paginate('EmployeeDocument');

    //transform data

    foreach ($tmpData as $employee_document) {

      $employee_document_array[]=array(

        'id'             => $employee_document['EmployeeDocument']['id'],

        'name'           => $employee_document['EmployeeDocument']['name'],

        'date'   => date('m/d/Y',strtotime($employee_document['EmployeeDocument']['date'])),

        'remarks'           => $employee_document['EmployeeDocument']['remarks'],

      );

    }

    $response = array(

        'ok'=>true,

        'msg'=>'index',

        'data'=>@$employee_document_array,

        'paginator'=>$this->request->params['paging']['EmployeeDocument']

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

    $this->request->data['EmployeeDocument']['date'] = isset($this->request->data['EmployeeDocument']['date'])? date('Y/m/d', strtotime($this->request->data['EmployeeDocument']['date'])):null;

    $employee_document = $this->request->data['EmployeeDocument'];

    // var_dump($employee_document);
    
    if($this->EmployeeDocument->save($employee_document)){

      if (count($_FILES) > 0) {

        $id = $this->EmployeeDocument->getLastInsertId();

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/employee-documents/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/employee-documents')) mkdir('uploads/employee-documents');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

            $names[$ctr] = $image['name'][$ctr];

          }

        }

        $newEmployeeDocumentImage = @$_FILES['attachment']['name'];

        $datasImages = array();

        if(!empty($newEmployeeDocumentImage)){

          if(isset($this->request->data['EmployeeDocumentImage'])){

            foreach ($this->request->data['EmployeeDocumentImage'][count($this->request->data['EmployeeDocumentImage']) - 1]['images'] as $key => $valueImages) {

              $valueImages['images'] = $names[$key];

              $valueImages['employee_documentId'] = $id;

              $datasImages[] = $valueImages;

            }

            $this->EmployeeDocumentImage->saveMany(@$datasImages);

          }

        }

      }  
      
      $response = array(

        'ok'  =>  true,

        'msg' => 'Employee Document has been saved.',

        'data'=>  $employee_document

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Document', 'Add');     

    }

    else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Employee Document cannot be saved this time.',

        'data' => $employee_document

      );  

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->EmployeeDocument->find('first', array(

      'conditions' => array(

        'EmployeeDocument.id' => $id,

        'EmployeeDocument.visible' => true

      )

    ));

    $data['EmployeeDocument']['date'] = @date('m/d/Y', strtotime($data['EmployeeDocument']['date']));

    $employeDocument_images = $this->EmployeeDocumentImage->find('all',array(

      'conditions' => array(

        'EmployeeDocumentImage.visible' => true,

        'EmployeeDocumentImage.employee_documentId' => $id
      ),

    ));

    $data['EmployeeDocumentImage'] = !empty($employeDocument_images) ? Set::extract('{n}.EmployeeDocumentImage',$employeDocument_images) : array();

    $employeeDocumentImages = array();

    if(!empty($employeDocument_images)){

      foreach($employeDocument_images as $key => $image){

        if (!is_null($image['EmployeeDocumentImage']['images'])) {

          $employeeDocumentImages[] = array(

            'imageSrc' => $this->base . '/uploads/employee-documents/' . $id . '/' . @$image['EmployeeDocumentImage']['images'],

            'images' => @$image['EmployeeDocumentImage']['images'],

            'id' => @$image['EmployeeDocumentImage']['id'],

          );

        }else{

          $employeeDocumentImages = $this->base . '/assets/img/user.jpg';

        }

      }
    }

    $response = array(

      'ok' => true,

      'msg' => 'view',

      'data' => $data,

      'images'  => $employeeDocumentImages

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
  
    $this->request->data['EmployeeDocument']['date'] = isset($this->request->data['EmployeeDocument']['date'])? date('Y/m/d', strtotime($this->request->data['EmployeeDocument']['date'])):null;

    $employee_document = $this->request->data['EmployeeDocument'];

    if($this->EmployeeDocument->save($employee_document)){
    
      $response = array(

        'ok'  =>  true,

        'msg' => 'Employee Document has been updated.',

        'data'=>  $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Document', 'Edit');     

    }

    else{

      $response = array(

        'ok'   => false,

        'msg'  => 'Employee Document cannot be updated this time.',

        'data' => $this->request->data,

      );  

    }


    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    if($this->EmployeeDocument->hide($id)){

      $response = array(

        'ok' => true,

        'msg' => 'Employee Document has been deleted',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Document', 'Delete');     

    }

    else {

       $response = array(

        'ok' => false,

        'msg' => 'not deleted',

        'data' => $id,

      );

    }

     $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_deleteImage($id = null) {

    $data = $this->EmployeeDocumentImage->findById($id);

    if ($this->EmployeeDocumentImage->hide($id)) {

      $path = "uploads/employee-documents/" . @$data['EmployeeDocumentImage']['employee_documentId'];

      $orgfile = $path . '/' . @$data['EmployeeDocumentImage']['images'];

      unlink(@$orgfile);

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
