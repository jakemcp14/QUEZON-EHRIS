<?php

class RolesController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Role',

    'RolePermission',

    'Permission',

    'User',

    'UserPermission'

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

      $conditions['date'] = " AND DATE(Ipcr.date) = '$search_date'"; 

      $dates['date'] = $search_date;

      $conditionsPrint .= '&date='.$search_date;

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Ipcr.date) >= '$start' AND DATE(Ipcr.date) <= '$end'";

      $dates['startDate'] = $start;

      $dates['endDate']   = $end;

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('Role' => array(

      'limit'   => 25,

      'page'    => $page,

      'extra'   => array('conditions' => $conditions),

    ));

    $tmpData = $this->paginate('Role');

    $datas = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data){

        $tmp = $data['Role'];

        $datas[] = array(

          'id'   => $tmp['id'],
     
          'name' => $tmp['name'],

        );

      }

    }

    $response = array(

      'ok'=>true,

      'msg'=>'index',

      'data'=>@$datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator'=>$this->request->params['paging']['Role']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function add(){

    $main = $this->request->data['Role'];

    $main['name'] = properCase($main['name']);

    $main['code'] = $main['name'];

    $rolePermission = $this->request->data['RolePermission'];

    if($this->Role->save($main)) {

      $id = $this->Role->getLastInsertId();

      if(!empty($rolePermission)){
        
        foreach ($rolePermission as $key => $value) {

          $rolePermission[$key]['role_id'] = $id;
          
        }

        $this->RolePermission->saveMany($rolePermission);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Role has beed successfully saved.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Role', 'Add',$main['name']);

    }else{

      $response = array(

        'ok'   => false,

        'msg'  => 'IPCR cannot be save this time.',

        'data' => $this->request->data,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

  public function view($id = null){

    $data = $this->Role->find('first',array(

      'contain' => array(

        'RolePermission' => array(

          'conditions' => array(

            'RolePermission.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Role.id' => $id,

        'Role.visible' => true,

      )

    ));

    if(!empty($data['RolePermission'])){

      foreach ($data['RolePermission'] as $key => $value) {
      
        $tmp = $this->Permission->find('first',array(

          'conditions' => array(

            'Permission.visible' => true,

            'Permission.id' => $value['permission_id']

          )

        ));

        if(!empty($tmp)){
            
          $data['RolePermission'][$key]['module'] = strtoupper($tmp['Permission']['module']);

          $data['RolePermission'][$key]['action'] = strtoupper($tmp['Permission']['action']);

        }

      }

    }

    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['Role'];

    $main['name'] = properCase($main['name']);

    $main['code'] = $main['name'];

    $rolePermission = $this->request->data['RolePermission'];

    if($this->Role->save($main)) {

      $rolesOld = $this->RolePermission->find("all", array(

        'conditions' => array(

          'RolePermission.visible' => true,

          'RolePermission.role_id' => $id

        )

      ));
    
      $this->RolePermission->updateAll(

        array('RolePermission.visible' => 0),

        array('RolePermission.role_id' => $id)

      );
      
      if(!empty($rolePermission)){

        $user = $this->User->find('all', array(

          'conditions' => array(

            'User.visible' => true,

            'User.roleId' => $id

          )

        ));

        if(!empty($user)){

          foreach ($user as $key => $value) {
          
            $this->UserPermission->updateAll(

              array('UserPermission.visible' => 0),

              array('UserPermission.user_id' => $value['User']['id'])

            );

          }
          
          foreach ($rolePermission as $key => $value) {

            $userPermission = array();

            $rolePermission[$key]['role_id'] = $id;

            foreach ($user as $index => $value) {
            
              $userPermission[$index]['user_id'] = $value['User']['id'];

              $userPermission[$index]['permission_id'] = $rolePermission[$key]['permission_id'];

            }

            $this->UserPermission->saveMany($userPermission);
            
          }

          $this->RolePermission->saveMany($rolePermission); 

        }else{

          foreach ($rolePermission as $key => $value) {

            $rolePermission[$key]['role_id'] = $id;
            
          }

          $this->RolePermission->saveMany($rolePermission);

        }
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Role has beed successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Role', 'Edit',$main['name']);

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Role cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null){

    $main = $this->Role->findById($id);

    if($this->Role->hide($id)){

      $this->RolePermission->updateAll(

        array('RolePermission.visible' => 0),

        array('RolePermission.role_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Role has been removed.',

        'data' => $id,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Role', 'Delete',$main['Role']['name']); 

    }else{

      $response = array(

        'ok'   => false,

        'msg'  =>'Role cannot be remove this time',

        'data' => $id,

      );

    }

    $this->set(array(

      'response' => $response, 

      '_serialize' => 'response'

    ));

  }

}

?>