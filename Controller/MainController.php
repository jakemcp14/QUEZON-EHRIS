<?php
App::uses('CakeEmail', 'Network/Email');


class MainController extends AppController
{

  public $layout = null;

  public $uses = array(

    'User',

    'UserLog',

    'Setting',

    'Member',

    'Employee',

    'Register',
    
    'PublicationVacantPosition',

    'AttendanceApi'

  );

  public function beforeFilter()
  {

    parent::beforeFilter();

    $this->Auth->allow(array(

      'login',

      'logout',

      'register',

      'password_request',

      'forgot_password',

      'retrieve_password',

      'employee_login',

      'job_opportunities',
      'job_opportunities_apply',

      'verify',

      'resendVerification',

      'verificationChoice',

      'receive'

    ));
  }

  public function index()
  {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));
  }

  public function register()
  {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));
  }

  public function job_opportunities()
  {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));
  }


  public function job_opportunities_apply($id = null)
  {
    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $job = $this->PublicationVacantPosition->findById($id);


    $this->set(compact(

      'base',

      'api',

      'tmp',

      'id'

    ));
  }

  public function forgot_password()
  {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));
  }

  public function retrieve_password()
  {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));
  }

  // public function login() {    

  //   // auto-update active year

  //   $this->Setting->save(array('id'=>13,'value'=>date('Y')));

  //   if ($this->request->is('post')) {

  //     if ($this->Auth->login()) {

  //       $this->UserLog->save(array(

  //         'userId'    =>  session('id'),

  //         'action'    =>  'Log In',

  //         'description'=> 'logged in - ' . session('name'),

  //         'code'       => ' ',

  //        ));

  //       $this->Global->GenerateLeave();

  //       $this->Global->UpadateSalaryGrade();

  //       $this->Global->CheckSubjectForNosi();

  //       return $this->redirect(array(
  //         'controller' => 'main',
  //         'action'     => 'index'
  //       ));          
  //     }

  //     unset($this->request->data['User']['password']);

  //   } else {

  //     if ($this->Auth->loggedIn()) {

  //       return $this->redirect(array(

  //         'controller' => 'main',

  //          'action'    => 'index'

  //       ));

  //     }

  //   }

  // }

  private function sendVerificationEmail($email, $name, $token)
  {
    App::uses('CakeEmail', 'Network/Email');

    // Debug: Log the attempt
    CakeLog::write('debug', 'Attempting to send verification email to: ' . $email);

    if (isset($email) && $email != '') {
      try {
        $Email = new CakeEmail();

        // Configure email manually
        $Email->config(array(
          'host' => 'smtp.gmail.com',
          'port' => 587,
          'username' => 'mcpemailsystem@gmail.com',
          'password' => 'cdzjdsljyktafudg',
          'transport' => 'Smtp',
          'tls' => true,
          'timeout' => 30
        ));

        $Email->emailFormat('html');
        $Email->template('verification', 'mytemplate');

        // Use viewVars instead of SESSION
        $Email->viewVars(array(
          'name' => $name,
          'token' => $token
        ));

        $Email->to($email, $name);
        $Email->subject('Email Verification Code - First Time Login');
        $Email->from(array('mcpemailsystem@gmail.com' => 'MCP Email System'));

        $result = $Email->send();

        // Debug: Log success
        CakeLog::write('debug', 'Email sent successfully to: ' . $email);

        return true;
      } catch (Exception $e) {
        // Log detailed error
        CakeLog::write('error', 'Email sending failed: ' . $e->getMessage());
        CakeLog::write('error', 'Stack trace: ' . $e->getTraceAsString());

        // Show error to user for debugging
        $this->Session->setFlash('Email error: ' . $e->getMessage(), 'default', array(), 'error');

        return false;
      }
    }

    CakeLog::write('error', 'Email address is empty or not set');
    return false;
  }
  // public function login()
  // {
  //   // auto-update active year
  //   $this->Setting->save(array('id' => 13, 'value' => date('Y')));

  //   if ($this->request->is('post')) {
  //     if ($this->Auth->login()) {

  //       // Check if this is first time login
  //       $user = $this->User->find('first', array(
  //         'conditions' => array(
  //           'User.id' => $this->Auth->user('id')
  //         ),
  //         'fields' => array('User.id', 'User.first_log', 'User.email', 'User.name', 'User.username', 'User.employeeId')
  //       ));


  //       $employee = $this->Employee->find('first', array(
  //         'conditions' => array(
  //           'Employee.visible' => true,
  //           'Employee.id' => @$user['User']['employeeId'],
  //         )
  //       ));
  //       // If first time login (first_log = false/0 or null)
  //       if ($user['User']['first_log'] == 0) {
  //         // Generate 6-digit verification token
  //         $token = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

  //         // Save token to database
  //         $this->User->id = $user['User']['id'];
  //         $this->User->saveField('token', $token);

  //         // Send verification email
  //         $emailSent = $this->sendVerificationEmail($employee['Employee']['personal_email'], $user['User']['name'], $token);



  //         if ($emailSent) {
  //           // Store user ID in session for verification page
  //           $this->Session->write('verification_user_id', $user['User']['id']);
  //           $this->Session->write('verification_username', $user['User']['username']);

  //           // Logout user temporarily
  //           $this->Auth->logout();

  //           // Redirect to verification page
  //           $this->Session->setFlash('A verification code has been sent to your email. Please enter it to continue.', 'default', array(), 'info');
  //           return $this->redirect(array(
  //             'controller' => 'main',
  //             'action' => 'verify'
  //           ));
  //         } else {
  //           // If email failed, still allow login but log the issue
  //           CakeLog::write('error', 'Verification email failed for user: ' . $user['User']['id']);
  //         }
  //       }

  //       // Normal login flow for returning users (first_log = true/1)
  //       $this->UserLog->save(array(
  //         'userId'    => $this->Auth->user('id'),
  //         'action'    => 'Log In',
  //         'description' => 'logged in - ' . $this->Auth->user('name'),
  //         'code'       => ' ',
  //       ));
  //       $this->Global->GenerateLeave();
  //       $this->Global->UpadateSalaryGrade();
  //       $this->Global->CheckSubjectForNosi();

  //       return $this->redirect(array(
  //         'controller' => 'main',
  //         'action'     => 'index'
  //       ));
  //     } else {
  //       // Login failed - invalid credentials
  //       $this->Session->setFlash('Invalid username or password. Please try again.', 'default', array(), 'error');
  //     }
  //     unset($this->request->data['User']['password']);
  //   } else {
  //     if ($this->Auth->loggedIn()) {
  //       return $this->redirect(array(
  //         'controller' => 'main',
  //         'action'    => 'index'
  //       ));
  //     }
  //   }
  // }  

  public function login()
  {
    // auto-update active year
    $this->Setting->save(array('id' => 13, 'value' => date('Y')));

    if ($this->request->is('post')) {
      if ($this->Auth->login()) {

        // Check if this is first time login
        $user = $this->User->find('first', array(
          'conditions' => array(
            'User.id' => $this->Auth->user('id')
          ),
          'fields' => array('User.id', 'User.first_log', 'User.email', 'User.name', 'User.username', 'User.employeeId', 'User.roleId')
        ));

        // Get employee details for mobile number
        $employee = $this->Employee->find('first', array(
          'conditions' => array('Employee.id' => @$user['User']['employeeId']),
          'fields' => array('Employee.contact_no', 'Employee.personal_email')
        ));

        // If first time login (first_log = false/0 or null)
        if ($user['User']['roleId'] != 1) {
          if ($user['User']['first_log'] == 0) {

            // Store user data in session for verification choice page
            // $this->Session->write('verification_user_id', @$user['User']['id']);
            // $this->Session->write('verification_username', @$user['User']['username']);
            // $this->Session->write('verification_email', !empty(@$employee['Employee']['personal_email']) ? @$employee['Employee']['personal_email'] : $user['User']['email']);
            // $this->Session->write('verification_mobile', @$employee['Employee']['contact_no']);
            // $this->Session->write('verification_name', @$user['User']['name']);


            // Store user data in session for verification choice page
$this->Session->write('verification_user_id', $user['User']['id'] ?? '');
$this->Session->write('verification_username', $user['User']['username'] ?? '');

// Checks employee personal email first; if missing or empty, falls back to user email
$emailFallback = $employee['Employee']['personal_email'] ?? '';
$this->Session->write('verification_email', !empty($emailFallback) ? $emailFallback : ($user['User']['email'] ?? ''));

$this->Session->write('verification_mobile', $employee['Employee']['contact_no'] ?? '');
$this->Session->write('verification_name', $user['User']['name'] ?? '');
            

            // Logout user temporarily
            $this->Auth->logout();

            // Redirect to verification method choice page
            return $this->redirect(array(
              'controller' => 'main',
              'action' => 'verificationChoice'
            ));
          }
        }

        // Normal login flow for returning users (first_log = true/1)
        $this->UserLog->save(array(
          'userId'    => $this->Auth->user('id'),
          'action'    => 'Log In',
          'description' => 'logged in - ' . $this->Auth->user('name'),
          'code'       => ' ',
        ));
        $this->Global->GenerateLeave();
        $this->Global->UpadateSalaryGrade();
        $this->Global->CheckSubjectForNosi();

        return $this->redirect(array(
          'controller' => 'main',
          'action'     => 'index'
        ));
      } else {
        // Login failed - invalid credentials
        $this->Session->setFlash('Invalid username or password. Please try again.', 'default', array(), 'error');
      }
      unset($this->request->data['User']['password']);
    } else {
      if ($this->Auth->loggedIn()) {
        return $this->redirect(array(
          'controller' => 'main',
          'action'    => 'index'
        ));
      }
    }
  }


  public function verificationChoice()
  {
    // Allow access without authentication
    $this->Auth->allow('verificationChoice');

    // Check if user has verification session
    if (!$this->Session->check('verification_user_id')) {
      $this->Session->setFlash('Verification session expired. Please login again.', 'default', array(), 'error');
      return $this->redirect(array('controller' => 'main', 'action' => 'login'));
    }

    $email = $this->Session->read('verification_email');
    $mobile = $this->Session->read('verification_mobile');
    $name = $this->Session->read('verification_name');

    // Mask email and mobile for security

    $maskedEmail = $this->maskEmail($email);
    $maskedMobile = $this->maskMobile($mobile);

    if ($this->request->is('post')) {
      $method = $this->request->data['User']['method']; // 'email' or 'sms'

      // Generate 6-digit verification token
      $token = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

      // Save token and method to database
      $userId = $this->Session->read('verification_user_id');
      $this->User->id = $userId;
      $this->User->save(array(
        'token' => $token,
        'verification_method' => $method
      ), false);

      // Send verification based on chosen method
      if ($method == 'email') {
        $sent = $this->sendVerificationEmail($email, $name, $token);
        $message = 'A verification code has been sent to your email.';
      } else {
        $sent = $this->sendVerificationSMS($mobile, $token);
        $message = 'A verification code has been sent to your mobile number.';
      }

      if ($sent) {
        $this->Session->write('verification_method', $method);
        $this->Session->setFlash($message . ' Please enter it to continue.', 'default', array(), 'info');
        return $this->redirect(array('controller' => 'main', 'action' => 'verify'));
      } else {
        $this->Session->setFlash('Failed to send verification code. Please try again.', 'default', array(), 'error');
      }
    }

    $this->set(compact('maskedEmail', 'maskedMobile'));
  }

  // Helper function to mask email
  private function maskEmail($email)
  {
    if (empty($email)) return '';
    $parts = explode('@', $email);
    $name = $parts[0];
    $domain = $parts[1];
    $nameLength = strlen($name);

    if ($nameLength <= 2) {
      $maskedName = $name[0] . str_repeat('*', $nameLength - 1);
    } else {
      $maskedName = $name[0] . str_repeat('*', $nameLength - 2) . $name[$nameLength - 1];
    }

    return $maskedName . '@' . $domain;
  }

  // Helper function to mask mobile
  private function maskMobile($mobile)
  {
    if (empty($mobile)) return '';
    $length = strlen($mobile);
    if ($length <= 4) return $mobile;

    return substr($mobile, 0, 3) . str_repeat('*', $length - 6) . substr($mobile, -3);
  }


  private function sendVerificationSMS($mobile, $token)
  {
    if (empty($mobile)) {
      CakeLog::write('error', 'Mobile number is empty');
      return false;
    }

    // Format the mobile number (must be international, e.g. 639XXXXXXXXX)
    // $formattedMobile = $this->formatMobileNumber($mobile);



    try {
      // engageSPARK credentials
      $apiKey = 'a8b616c779dcb5eb8b93d84a07e82a93b03ac118';   // <-- replace
      $orgId  = 17918;                  // <-- replace (integer)

      $message = "Your EHRMIS verification code is: {$token}. Valid for 30 minutes. Do not share this code.";

      $payload = [
        "orgId" => $orgId,
        "messages" => [
          [
            "to" => $mobile,
            "from" => "engageSPARK", // must be an approved sender ID
            "message" => $message
          ]
        ]
      ];

      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, "https://api.engagespark.com/v1/messaging/sms/phonenumbers");
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Token {$apiKey}",
        "Content-Type: application/json"
      ]);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // ok for local testing

      $output = curl_exec($ch);
      $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);

      // Log response
      CakeLog::write('debug', 'engageSPARK SMS Response: ' . $output);
      CakeLog::write('debug', 'engageSPARK HTTP Code: ' . $httpCode);

      if ($httpCode === 200 || $httpCode === 201) {
        CakeLog::write('debug', 'SMS sent successfully to: ' . $mobile);
        return true;
      } else {
        CakeLog::write('error', 'SMS sending failed. Response: ' . $output);
        return false;
      }
    } catch (Exception $e) {
      CakeLog::write('error', 'SMS error: ' . $e->getMessage());
      return false;
    }
  }


  // private function sendVerificationSMS($mobile, $token) {
  //     if (empty($mobile)) {
  //         CakeLog::write('error', 'Mobile number is empty');
  //         return false;
  //     }

  //     // Format the mobile number
  //     $formattedMobile = $this->formatMobileNumber($mobile);

  //     try {
  //         // Using Semaphore API (Philippine SMS Gateway)
  //         $apiKey = '9c6c49bbe12cef635af21672e42f85af'; // Get from semaphore.co
  //         $message = "Your EHRMIS verification code is: {$token}. Valid for 30 minutes. Do not share this code.";

  //         $ch = curl_init();
  //         $parameters = array(
  //             'apikey' => $apiKey,
  //             'number' => $formattedMobile, // Use formatted number
  //             'message' => $message,
  //             'sendername' => 'EHRMIS'
  //         );

  //         curl_setopt($ch, CURLOPT_URL, 'https://api.semaphore.co/api/v4/messages');
  //         curl_setopt($ch, CURLOPT_POST, 1);
  //         curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));
  //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Add this for local testing

  //         $output = curl_exec($ch);
  //         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

  //         // Log the response for debugging
  //         CakeLog::write('debug', 'SMS API Response: ' . $output);
  //         CakeLog::write('debug', 'SMS API HTTP Code: ' . $httpCode);

  //         curl_close($ch);

  //         if ($httpCode == 200) {
  //             CakeLog::write('debug', 'SMS sent successfully to: ' . $formattedMobile);
  //             return true;
  //         } else {
  //             CakeLog::write('error', 'SMS sending failed. Response: ' . $output);
  //             return false;
  //         }

  //     } catch (Exception $e) {
  //         CakeLog::write('error', 'SMS error: ' . $e->getMessage());
  //         return false;
  //     }
  // }
  // private function sendVerificationSMS($mobile, $token)
  // {
  //   if (empty($mobile)) {
  //     CakeLog::write('error', 'Mobile number is empty');
  //     return false;
  //   }

  //   try {
  //     // Using Semaphore API (Philippine SMS Gateway)
  //     $apiKey = '9c6c49bbe12cef635af21672e42f85af'; // Get from semaphore.co
  //     $message = "Your EHRMIS verification code is: {$token}. Valid for 30 minutes. Do not share this code.";

  //     $ch = curl_init();
  //     $parameters = array(
  //       'apikey' => $apiKey,
  //       'number' => $mobile,
  //       'message' => $message,
  //       'sendername' => 'EHRMIS'
  //     );

  //     curl_setopt($ch, CURLOPT_URL, 'https://api.semaphore.co/api/v4/messages');
  //     curl_setopt($ch, CURLOPT_POST, 1);
  //     curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));
  //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

  //     $output = curl_exec($ch);
  //     $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  //     curl_close($ch);

  //     if ($httpCode == 200) {
  //       CakeLog::write('debug', 'SMS sent successfully to: ' . $mobile);
  //       return true;
  //     } else {
  //       CakeLog::write('error', 'SMS sending failed. Response: ' . $output);
  //       return false;
  //     }
  //   } catch (Exception $e) {
  //     CakeLog::write('error', 'SMS error: ' . $e->getMessage());
  //     return false;
  //   }
  // }


  // Helper function to format Philippine mobile numbers
  private function formatMobileNumber($mobile)
  {
    // Remove all non-numeric characters
    $mobile = preg_replace('/[^0-9]/', '', $mobile);

    // Check if it's a valid Philippine number
    if (strlen($mobile) == 11 && substr($mobile, 0, 2) == '09') {
      // Format for most SMS gateways (convert 09 to +639)
      return '+63' . substr($mobile, 1); // Returns: +639166677824
    } elseif (strlen($mobile) == 10 && substr($mobile, 0, 1) == '9') {
      // Already without the 0
      return '+63' . $mobile; // Returns: +639166677824
    } elseif (strlen($mobile) == 12 && substr($mobile, 0, 3) == '+63') {
      // Already in international format
      return $mobile;
    } elseif (strlen($mobile) == 12 && substr($mobile, 0, 2) == '63') {
      // Missing the +
      return '+' . $mobile;
    }

    // Return original if format not recognized
    return $mobile;
  }
  // Alternative: Using Twilio (International)
  private function sendVerificationSMSTwilio($mobile, $token)
  {
    if (empty($mobile)) return false;

    try {
      require_once APP . 'Vendor' . DS . 'twilio' . DS . 'autoload.php';

      $accountSid = 'YOUR_TWILIO_ACCOUNT_SID';
      $authToken = 'YOUR_TWILIO_AUTH_TOKEN';
      $twilioNumber = 'YOUR_TWILIO_PHONE_NUMBER';

      $client = new Twilio\Rest\Client($accountSid, $authToken);

      $message = $client->messages->create(
        $mobile,
        array(
          'from' => $twilioNumber,
          'body' => "Your EHRMIS verification code is: {$token}. Valid for 30 minutes."
        )
      );

      CakeLog::write('debug', 'SMS sent via Twilio: ' . $message->sid);
      return true;
    } catch (Exception $e) {
      CakeLog::write('error', 'Twilio SMS error: ' . $e->getMessage());
      return false;
    }
  }

  // public function verify()
  // {
  //   // Allow access without authentication
  //   $this->Auth->allow('verify');

  //   // Check if user has verification session
  //   if (!$this->Session->check('verification_user_id')) {
  //     $this->Session->setFlash('Verification session expired. Please login again.', 'default', array(), 'error');
  //     return $this->redirect(array('controller' => 'main', 'action' => 'login'));
  //   }

  //   if ($this->request->is('post')) {
  //     $userId = $this->Session->read('verification_user_id');
  //     $inputToken = $this->request->data['User']['token'];

  //     // Find user and verify token
  //     $user = $this->User->find('first', array(
  //       'conditions' => array(
  //         'User.id' => $userId,
  //         'User.token' => $inputToken,
  //         'User.visible' => true,
  //         'User.active' => true,
  //         'User.verified' => true
  //       )
  //     ));

  //     if (!empty($user)) {
  //       // Token matches - update first_log to true and clear token
  //       $this->User->id = $userId;
  //       $this->User->save(array(
  //         'first_log' => 1, // Set to 1 (true)
  //         'token' => null
  //       ), false);

  //       // Manually log the user in
  //       if ($this->Auth->login($user['User'])) {
  //         // Clear verification session
  //         $this->Session->delete('verification_user_id');
  //         $this->Session->delete('verification_username');

  //         // Log the action
  //         $this->UserLog->save(array(
  //           'userId'    => $userId,
  //           'action'    => 'First Log In',
  //           'description' => 'verified and logged in - ' . $user['User']['name'],
  //           'code'       => ' ',
  //         ));

  //         $this->Global->GenerateLeave();
  //         $this->Global->UpadateSalaryGrade();
  //         $this->Global->CheckSubjectForNosi();

  //         $this->Session->setFlash('Email verified successfully! Welcome!', 'default', array(), 'success');
  //         return $this->redirect(array(
  //           'controller' => 'main',
  //           'action' => 'index'
  //         ));
  //       } else {
  //         $this->Session->setFlash('Login failed after verification. Please try logging in again.', 'default', array(), 'error');
  //         return $this->redirect(array('controller' => 'main', 'action' => 'login'));
  //       }
  //     } else {
  //       $this->Session->setFlash('Invalid verification code. Please try again.', 'default', array(), 'error');
  //     }
  //   }
  // }

  public function verify()
  {
    // Allow access without authentication
    $this->Auth->allow('verify');

    // Check if user has verification session
    if (!$this->Session->check('verification_user_id')) {
      $this->Session->setFlash('Verification session expired. Please login again.', 'default', array(), 'error');
      return $this->redirect(array('controller' => 'main', 'action' => 'login'));
    }

    $method = $this->Session->read('verification_method');
    $this->set('method', $method);

    if ($this->request->is('post')) {
      $userId = $this->Session->read('verification_user_id');
      $inputToken = $this->request->data['User']['token'];

      // Find user and verify token
      $user = $this->User->find('first', array(
        'conditions' => array(
          'User.id' => $userId,
          'User.token' => $inputToken,
          'User.visible' => true,
          'User.active' => true,
          'User.verified' => true
        )
      ));

      if (!empty($user)) {
        // Token matches - update first_log to true and clear token
        $this->User->id = $userId;
        $this->User->save(array(
          'first_log' => 1,
          'token' => null,
          'verification_method' => null
        ), false);

        // Manually log the user in
        if ($this->Auth->login($user['User'])) {
          // Clear verification session
          $this->Session->delete('verification_user_id');
          $this->Session->delete('verification_username');
          $this->Session->delete('verification_email');
          $this->Session->delete('verification_mobile');
          $this->Session->delete('verification_name');
          $this->Session->delete('verification_method');

          // Log the action
          $this->UserLog->save(array(
            'userId'    => $userId,
            'action'    => 'First Log In',
            'description' => 'verified and logged in - ' . $user['User']['name'],
            'code'       => ' ',
          ));

          $this->Global->GenerateLeave();
          $this->Global->UpadateSalaryGrade();
          $this->Global->CheckSubjectForNosi();

          $this->Session->setFlash('Verification successful! Welcome!', 'default', array(), 'success');
          return $this->redirect(array(
            'controller' => 'main',
            'action' => 'index'
          ));
        }
      } else {
        $this->Session->setFlash('Invalid verification code. Please try again.', 'default', array(), 'error');
      }
    }
  }

  // public function resendVerification()
  // {
  //   if (!$this->Session->check('verification_user_id')) {
  //     return $this->redirect(array('controller' => 'main', 'action' => 'login'));
  //   }

  //   $userId = $this->Session->read('verification_user_id');

  //   // Get user details
  //   $user = $this->User->find('first', array(
  //     'conditions' => array('User.id' => $userId),
  //     'fields' => array('User.id', 'User.email', 'User.name')
  //   ));

  //   if (!empty($user)) {
  //     // Generate new token
  //     $token = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

  //     // Save new token
  //     $this->User->id = $userId;
  //     $this->User->saveField('token', $token);

  //     // Resend email
  //     $this->sendVerificationEmail($user['User']['email'], $user['User']['name'], $token);

  //     $this->Session->setFlash('Verification code has been resent to your email.', 'default', array(), 'success');
  //   }

  //   return $this->redirect(array('controller' => 'main', 'action' => 'verify'));
  // }

  public function resendVerification()
  {
    $this->Auth->allow('resendVerification');

    if (!$this->Session->check('verification_user_id')) {
      return $this->redirect(array('controller' => 'main', 'action' => 'login'));
    }

    $userId = $this->Session->read('verification_user_id');
    $method = $this->Session->read('verification_method');
    $name = $this->Session->read('verification_name');

    // Generate new token
    $token = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

    // Save new token
    $this->User->id = $userId;
    $this->User->saveField('token', $token);

    // Resend based on method
    if ($method == 'email') {
      $email = $this->Session->read('verification_email');
      $sent = $this->sendVerificationEmail($email, $name, $token);
      $message = 'Verification code has been resent to your email.';
    } else {
      $mobile = $this->Session->read('verification_mobile');
      $sent = $this->sendVerificationSMS($mobile, $token);
      $message = 'Verification code has been resent to your mobile number.';
    }

    if ($sent) {
      $this->Session->setFlash($message, 'default', array(), 'success');
    } else {
      $this->Session->setFlash('Failed to resend code. Please try again.', 'default', array(), 'error');
    }

    return $this->redirect(array('controller' => 'main', 'action' => 'verify'));
  }



  public function logout()
  {

    $this->UserLog->save(array(

      'userId'    =>  session('id'),

      'action'    =>  'Log Out',

      'description' => 'logged out - ' . session('name'),

      'code'       => ' ',

    ));

    

    
    $this->Session->delete('Auth');
    $this->Session->destroy();

     echo "<script>
        sessionStorage.removeItem('passwordGuardAuthenticated');
        window.location.href = '" . $this->Auth->logout() . "';
    </script>";

    return $this->redirect($this->Auth->logout());
  }
}
