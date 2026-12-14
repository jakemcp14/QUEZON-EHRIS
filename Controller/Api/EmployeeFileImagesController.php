<?php
class EmployeeFileImagesController extends AppController {
  
  public $uses = array(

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

    'EmployeeFileAdjustment',

    'EmployeeFileIncrement',

    'EmployeeFileOath',

    'EmployeeFileDescription',

    'EmployeeFileOther',

    'EmployeeFileService'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function api_index() {

    if(isset($_SERVER["CONTENT_TYPE"]) and strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $ha = json_decode($_POST['data'], true);

    $id = @$this->request->data[0]['employee_file_id'];

    $file = @$this->request->data[0]['file'];

    if($file == 'appointment'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileAppointment/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileAppointment')) mkdir('uploads/201fileAppointment');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileAppointment->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'assumption'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileAssumption/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileAssumption')) mkdir('uploads/201fileAssumption');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileAssumption->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'eligibility'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileEligibility/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileEligibility')) mkdir('uploads/201fileEligibility');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileEligibility->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'diploma'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileDiploma/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileDiploma')) mkdir('uploads/201fileDiploma');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileDiploma->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'disciplinary'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileDisciplinary/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileDisciplinary')) mkdir('uploads/201fileDisciplinary');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileDisciplinary->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'marriage'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileMarriage/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileMarriage')) mkdir('uploads/201fileMarriage');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileMarriage->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'designation'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = WWW_ROOT . 'uploads' . DS . '201fileDesignation' . DS . $id;

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            move_uploaded_file($image['tmp_name'][$ctr], $path . DS . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileDesignation->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'medical'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = WWW_ROOT . 'uploads' . DS . '201fileMedical' . DS . $id;

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            move_uploaded_file($image['tmp_name'][$ctr], $path . DS . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileMedical->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }
    
    else if($file == 'nbi'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = WWW_ROOT . 'uploads' . DS . '201fileNbi' . DS . $id;

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            move_uploaded_file($image['tmp_name'][$ctr], $path . DS . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileNbi->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }

     else if($file == 'service'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = WWW_ROOT . 'uploads' . DS . '201fileServiceRecord' . DS . $id;

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            move_uploaded_file($image['tmp_name'][$ctr], $path . DS . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileService->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }
    
    else if($file == 'adjustment'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = WWW_ROOT . 'uploads' . DS . '201fileAdjustment' . DS . $id;

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            move_uploaded_file($image['tmp_name'][$ctr], $path . DS . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileAdjustment->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'increment'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileIncrement/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileIncrement')) mkdir('uploads/201fileIncrement');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileIncrement->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'oaths'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileOaths/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileOaths')) mkdir('uploads/201fileOaths');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileOath->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'description'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileDescription/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileDescription')) mkdir('uploads/201fileDescription');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileDescription->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }else if($file == 'others'){

      if(!empty($_FILES)){

        foreach($_FILES as $image){

          for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/201fileOthers/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/201fileOthers')) mkdir('uploads/201fileOthers');

            if(!file_exists($path)) mkdir($path);
            
            move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

          }

        }

      }

      if(!empty($this->request->data)){

        foreach ($this->request->data as $key => $value) {

          $this->request->data[$key]['images'] = $value['images'];

        }

      }

      if($this->EmployeeFileOther->saveMany($this->request->data)){

        $response = array(

          'ok'  => true,

          'msg' => 'File(s) succesfully saved.',

          'data' => $this->request->data,

        );

      } else {

        $response = array(

          'ok'  => false,

          'msg' => 'File(s) cannot be save this time.'

        );

      }

    }

    // if(!empty($_FILES)){

    //   foreach($_FILES as $image){

    //     for($ctr = 0; $ctr < count($image['name']); $ctr++){

    //       $path = "uploads/201file/$id";

    //       if(!file_exists('uploads')) mkdir('uploads');

    //       if(!file_exists('uploads/201file')) mkdir('uploads/201file');

    //       if(!file_exists($path)) mkdir($path);
          
    //       move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

    //     }

    //   }

    // }

    // if(!empty($this->request->data)){

    //   foreach ($this->request->data as $key => $value) {

    //     $this->request->data[$key]['images'] = $value['images'];

    //   }

    // }

    // if($this->EmployeeFileImage->saveMany($this->request->data)){

    //   $response = array(

    //     'ok'  => true,

    //     'msg' => 'File(s) succesfully saved.',

    //     'data' => $this->request->data,

    //   );

    // } else {

    //   $response = array(

    //     'ok'  => false,

    //     'msg' => 'File(s) cannot be save this time.'

    //   );

    // }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}
