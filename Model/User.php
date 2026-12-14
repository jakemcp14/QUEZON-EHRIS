<?php

App::uses('AppModel', 'Model');

class User extends AppModel {



	public $recursive = -1;

	public $actsAs = array('Containable');

	

	public $belongsTo = array(

		'Role' => array(

			'foreignKey' => 'roleId'

		),

				'Branch' => array(

			'foreignKey' => 'branchId'

		),

        'Employee' => array(

      'foreignKey' => 'employeeId'

    )

	);

	

	public $hasMany = array(

		'UserPermission',

    'ProfileImage' => array(

      'foreignKey' => 'application_id'

    ),

    'ProfileEmployer' => array(

      'foreignKey' => 'application_id'

    ),

    'ProfileLearning' => array(

      'foreignKey' => 'applicant_id'

    ),

    'ProfileService' => array(

      'foreignKey' => 'applicant_id'

    ),

	);

  public $hasOne = array(

    'ProfilePds' => array(

      'foreignKey' => 'application_id'

    ),

  );

	public function beforeSave($options = array()) {

		if (isset($this->data[$this->alias]['password'])) {

			$this->data[$this->alias]['password'] = AuthComponent::password($this->data[$this->alias]['password']);

		}

		return true;

	}





  public function validSave($data) {

	 $result = array();
		
		// transform data

    // $data['lastName']  = properCase(@$data['lastName']);

    // $data['firstName'] = properCase(@$data['firstName']);

    $lastName  = isset($data['lastName'])  ? properCase($data['lastName'])  : '';
    $firstName = isset($data['firstName']) ? properCase($data['firstName']) : '';

    $existingConditions = array();

    $existingConditions['username'] = @$data['username'];

    $existingConditions['visible'] = true;
			
    if (isset($data['id']))

      $existingConditions['id !='] = $data['id'];

    $existing = $this->existing($existingConditions);

    if ($existing) {

      $result = array(

      	'data'=> $data,

        'ok'  => false,

        'msg' => 'User account already exists.'

      );

    } else {

      if ($this->save($data)) {

        $result = array(

        	'data'=> $data,

          'ok'  => true,

          'msg' => 'User account has been saved.'

        );

      }

    }

    return $result;
  }
  
	public function findUserId($code=null) {

		$data = $this->find('first',array('conditions'=>array('User.code'=>$code))); 	

		return @$data['User']['id'];	

	}

	public function getAllUsers($conditions=array()){

    $search = isset($conditions['search']) ? $conditions['search'] : '';

    $role = isset($conditions['User']) ? $conditions['User'] : '';

    return "SELECT

    	User.id,

    	User.username,

    	User.first_name,

    	User.last_name,

    	Role.name,

    	User.developer,

    	User.active

      FROM

        users as User LEFT JOIN 

        roles as Role ON User.roleId = Role.id 

       WHERE

       	User.visible = true $role AND 

       	(

       		User.username LIKE '%$search%' OR

       		User.first_name LIKE '%$search%' OR

       		User.last_name LIKE '%$search%' OR

       		Role.name LIKE '%$search%'

       	)
        
      ORDER BY 

      User.first_name ASC,

      User.last_name ASC
        
    ";

  }

  public function countAllUsers($conditions = array()) {

    $search = isset($conditions['search']) ? $conditions['search'] : '';

    $role = isset($conditions['User']) ? $conditions['User'] : '';

    return "SELECT

    	count(*) as total

      FROM

        users as User LEFT JOIN 

        roles as Role ON User.roleId = Role.id 

       WHERE

       	User.visible = true $role AND 

       	(

       		User.username LIKE '%$search%' OR

       		User.first_name LIKE '%$search%' OR

       		User.last_name LIKE '%$search%' OR

       		Role.name LIKE '%$search%'

       	)

        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllUsers($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllUsers($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

	public $virtualFields = array(

    'name' => 'CONCAT(IFNULL(User.first_name,""), " ", IFNULL(User.last_name,""))',
    'img_path' => 'CONCAT("/uploads/users/", User.id, "/", User.image)',

  );

}

