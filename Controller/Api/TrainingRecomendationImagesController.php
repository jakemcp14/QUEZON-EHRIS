<?php
class TrainingRecomendationImagesController extends AppController {
  
  public $uses = array('TrainingRecomendationImage');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function api_index() {

    if(isset($_SERVER["CONTENT_TYPE"]) and strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $ha = json_decode($_POST['data'], true);

    $id = @$this->request->data[0]['tr_id'];
    
    if(!empty($_FILES)){

      foreach($_FILES as $image){

        for($ctr = 0; $ctr < count($image['name']); $ctr++){

            $path = "uploads/training-recommendation/$id";

            if(!file_exists('uploads')) mkdir('uploads');

            if(!file_exists('uploads/training-recommendation')) mkdir('uploads/training-recommendation');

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

    if($this->TrainingRecomendationImage->saveMany($this->request->data)){

      $response = array(

        'ok'  => true,

        'msg' => 'Files(s) succesfully saved.',

        'data' => $this->request->data,

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Files(s) cannot be save this time.'

      );

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}
