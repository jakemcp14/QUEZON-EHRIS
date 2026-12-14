<?php
class UsersController extends AppController
{

  public $components = array('Paginator');

  public $uses = array(

    'User',

    'UserPermission',

    'UserProject',

    'Select',

    'Role',

    'Employee'

  );

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('validatePassword');
  }

  public function api_validatePassword()
  {
    // Disable view rendering
    $this->autoRender = false;

    // Set JSON response type
    $this->response->type('json');

    // Only accept POST requests
    if (!$this->request->is('post')) {
      echo json_encode(array(
        'valid' => false,
        'message' => 'Invalid request method'
      ));
      return;
    }

    // Get JSON data from request body
    $data = json_decode($this->request->input(), true);
    $password = isset($data['password']) ? $data['password'] : '';

    // Check if password is provided
    if (empty($password)) {
      echo json_encode(array(
        'valid' => false,
        'message' => 'Password is required'
      ));
      return;
    }

    // Get current logged-in user from session
    $userId = $this->Session->read('Auth.User.id');

    if (!$userId) {
      echo json_encode(array(
        'valid' => false,
        'message' => 'No active session found'
      ));
      return;
    }

    // Find the user
    $this->loadModel('User');
    $user = $this->User->findById($userId);

    if (empty($user)) {
      echo json_encode(array(
        'valid' => false,
        'message' => 'User not found'
      ));
      return;
    }

    // Hash the provided password using CakePHP's Auth component
    App::uses('AuthComponent', 'Controller/Component');
    $hashedPassword = AuthComponent::password($password);

    // Compare with stored password hash
    $isValid = ($user['User']['password'] === $hashedPassword);

    // Return JSON response
    echo json_encode(array(
      'valid' => $isValid,
      'message' => $isValid ? 'Password verified' : 'Invalid password'
    ));
  }

  public function test()
  {

    $this->autoRender = false;

    var_dump($this->Session->read('Auth.User'));
  }

  public function index()
  {

    $this->User->recursive = 0;

    // default page 1

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditions['User'] = '';

    if (isset($this->request->query['User'])) {

      if ($this->request->query['User'] == 'user') {

        $conditions['User'] = "AND User.roleId <> 12";
      } else if ($this->request->query['User'] == 'employee') {

        $conditions['User'] = "AND User.roleId = 12";
      }
    }

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;
    }

    $this->paginate = array('User' => array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('User');

    $user = array();

    if (!empty($tmpData)) {

      foreach ($tmpData as $datas) {

        $user[] = array(

          'id'                    => $datas['User']['id'],

          'name'                  => $datas['User']['first_name'] . ' ' . $datas['User']['last_name'],

          'username'              => $datas['User']['username'],

          'developer'             => $datas['User']['developer'],

          'active'                => $datas['User']['active'],

          'role'                  => $datas['Role']['name']

        );
      }
    }

    $response = array(

      'ok'         => true,

      'data'       => $user,

      'paginator'  => $this->request->params['paging']['User']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('User Management', 'Index', ' ');
  }

  public function view($id = null)
  {

    $user = $this->User->find('first', array(

      'contain' => array(

        'UserPermission' => array(

          'Permission' => array(),

          'conditions' => array(

            'UserPermission.visible' => true

          ),

        ),

        'Role',

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'User.id' => $id

      )

    ));

    unset($user['User']['password']);


    unset($user['User']['requestpassword']);


    // user permission

    $disabledPermission = array();

    foreach ($user['UserPermission'] as $k => $data) {

      $disabledPermission[] = @$data['Permission']['id'];

      $user['UserPermission'][$k] = array(

        'id'     => @$data['id'],

        'module' => @$data['Permission']['module'],

        'action' => @$data['Permission']['action']

        //'name'   => $data['Permission']['name'],

      );
    }

    // permission selection

    $permissionSelection = $this->User->UserPermission->Permission->find('all', array(

      'conditions' => array(

        'Permission.id !=' => $disabledPermission,

        'Permission.visible' => true

        // 'Permission.module like' => '%tool management%'

      ),

      'order' => array(

        'Permission.module' => 'ASC',

        'Permission.action' => 'ASC'

      )

    ));

    foreach ($permissionSelection as $k => $data) {

      $permissionSelection[$k] = array(

        'id'     => @$data['Permission']['id'],

        'module' => @$data['Permission']['module'],

        'action' => @$data['Permission']['action']

        //'name'   => $data['Permission']['name'],

      );
    }

    $user['PermissionSelection'] = $permissionSelection;

    $image = $user['User']['image'];

    if (!is_null($image) && file_exists("uploads/users/$id/$image")) {

      $user['User']['imageSrc'] = $this->serverUrl() . 'webroot/uploads/users/' . $id . '/' . $user['User']['image'];
    } else {

      $user['User']['imageSrc'] = $this->serverUrl() . 'webroot/assets/img/user.jpg';
    }

    $signature = $user['User']['signature'];

    if (!is_null($signature) && file_exists("uploads/userSignatures/$id/$signature")) {

      $user['User']['signatureSrc'] = $this->serverUrl() . 'webroot/uploads/userSignatures/' . $id . '/' . $user['User']['signature'];
    } else {

      $user['User']['signatureSrc'] = $this->serverUrl() . 'webroot/assets/img/signature.jpg';
    }

    $response = array(

      'ok'        => true,

      'data'      => $user,

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('User', 'View', ' ');
  }

  public function add()
  {

    if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

      $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $user = $this->request->data['User'];


    if (isset($_FILES['file'])) $user['image'] = $_FILES['file']['name'];

    if (isset($_FILES['signature'])) $user['signature'] = $_FILES['signature']['name'];

    $save = $this->User->validSave($user);

    if ($save['ok']) {

      $id = $this->User->getLastInsertId();

      //uploading files

      if (isset($_FILES['file'])) {

        $file = $_FILES['file'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/users')) mkdir('uploads/users');

        $imagePath = "uploads/users/$id";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (isset($_FILES['signature'])) {

        $file = $_FILES['signature'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/userSignatures')) mkdir('uploads/userSignatures');

        $imagePath = "uploads/userSignatures/$id";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      //.upload user image 

      //default user permission

      $role = $this->Role->find('first', array(

        'contain' => array(

          'RolePermission' => array(

            'conditions' => array(

              'RolePermission.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'Role.id' => $user['roleId'],

          'Role.visible' => true,

        )

      ));

      if (!empty($role['RolePermission'])) {

        foreach ($role['RolePermission'] as $key => $value) {

          $role['RolePermission'][$key]['id'] = null;

          $role['RolePermission'][$key]['user_id'] = $id;
        }

        $this->UserPermission->create();

        $this->UserPermission->saveMany($role['RolePermission']);
      }

      // end default user permission

      $response = $save;

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('User', 'Save', ' ');
    } else {

      $response = $save;
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function edit($id = null)
  {

    if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

      $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $this->request->data = json_decode($_POST['data'], true);

    $user = $this->request->data['User'];

    // check uploaded file exists

    $userId = $id;




    if (isset($_FILES['file'])) $user['image'] = $_FILES['file']['name'];

    if (isset($_FILES['signature'])) $user['signature'] = $_FILES['signature']['name'];

    $save = $this->User->validSave($user);

    if ($save['ok']) {

      // upload user image

      if (isset($_FILES['file'])) {

        $file = $_FILES['file'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/users')) mkdir('uploads/users');

        $imagePath = "uploads/users/$userId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      if (isset($_FILES['signature'])) {

        $file = $_FILES['signature'];

        if (!file_exists('uploads')) mkdir('uploads');

        if (!file_exists('uploads/userSignatures')) mkdir('uploads/userSignatures');

        $imagePath = "uploads/userSignatures/$userId";

        if (!file_exists($imagePath)) mkdir($imagePath);

        move_uploaded_file($file['tmp_name'], $imagePath . '/' . $file['name']);
      }

      // .upload user image

      // $this->UserPermission->updateAll(

      //   array('UserPermission.visible' => 0),

      //   array('UserPermission.user_id' => $userId)

      // );

      $response = $save;

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('User', 'Update', ' ');
    } else {

      $response = $save;
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function delete($id = null)
  {

    if ($this->User->hide($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'User has been deleted.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('User', 'Delete', ' ');
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'User cannot be deleted this time.'

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function high_level($id = null)
  {

    $data = $this->User->find('first', array(

      'conditions' => array(

        'User.id' => $id

      )

    ));

    $response = array(

      'ok'   => true,

      'data' => $data['User']['high_level']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function api_saveSelectedPermission()
  {

    // $this->UserPermission->create();

    if ($this->UserPermission->saveMany($this->request->data['UserPermission'])) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Permission has been added',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('User Permission', 'Added', ' ');
    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data,

        'msg'  => 'Permission cannot be added this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  }

  public function api_deleteSelected()
  {

    // foreach ($this->request->data['permissiondelete'] as  $share)

    // {

    //   if(isset($share['id'])){

    //     $this->UserPermission->delete($share['id']);

    //   }

    // }

    $ids = Set::extract('{n}.id', $this->request->data['permissiondelete']);

    if ($this->UserPermission->deleteAll(array('UserPermission.id' => $ids), true)) {

      $response = array(

        'ok'   => true,

        'data' => $this->request->data['permissiondelete'],

        'msg'  => 'Permission has been deleted.',

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('User Permission', 'Delete', ' ');
    } else {

      $response = array(

        'ok'   => false,

        'data' => $this->request->data['permissiondelete'],

        'msg'  => 'Permission could not be deleted this time.',

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));
  }

  public function api_deletePermission($id = null)
  {

    if ($this->UserPermission->delete($id)) {

      $response = array(

        'ok'  => true,

        'msg' => 'User Permission has been deleted.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('User Permission', 'Delete', ' ');
    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'User Permission cannot be deleted this time.'

      );
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));
  }

  public function register()
  {
    $user = $this->Users->newEntity();
    if ($this->request->is('post')) {
      $user = $this->Users->patchEntity($user, $this->request->data);
      if ($this->Users->save($user)) {
        $this->Flash->success('You are registered and can login');
        return $this->redirect(['action' => 'login']);
      } else {
        $this->Flash->error('You are not registered');
      }
    }
    $this->set(compact('user'));
    $this->set('_serialzie', ['user']);
  }
}
