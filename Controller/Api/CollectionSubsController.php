<?php
class CollectionSubsController extends AppController {
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function delete($id = null){

    $sub = $this->CollectionSub->hide($id);

    // find and delete sub

    if ($sub) {

      $response = array(

        'response'=>true,

        'message'=>'Collection has been deleted.'

      );  

    } else {

      $response = array(

        'response'=>false,

        'message'=>'Collection can not be deleted.'

      );  

    } 

    // . end delete sub  

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

}
  