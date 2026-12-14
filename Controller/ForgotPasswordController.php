<?php

App::uses('CakeEmail', 'Network/Email');

use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\SMTP;

use PHPMailer\PHPMailer\Exception;

include 'PHPMailer/Exception.php';

include 'PHPMailer/PHPMailer.php';

include 'PHPMailer/SMTP.php';

class ForgotPasswordController extends AppController {

  public $layout = null;
  
  public $uses = array(
    
    'User',

    'Employee'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('add');

  }

  public function add() {

    $main = $this->request->data;
    $response = array('ok' => false, 'msg' => 'Invalid request');

    if (!empty($main['email'])) {
      $email = trim($main['email']);
      $safeEmail = strtolower($email);
      error_log('ForgotPassword: request for email="' . $email . '"');

      // 1) Try users table first (some accounts keep email on users)
      $userResult = $this->User->query("SELECT User.* FROM users as User WHERE LOWER(TRIM(User.email)) = '" . $safeEmail . "' LIMIT 1");

      if (!empty($userResult)) {
        $userRow = $userResult[0]['User'];
        $rows = array(array('User' => $userRow, 'full_name' => (!empty($userRow['name']) ? $userRow['name'] : (!empty($userRow['username']) ? $userRow['username'] : '')), 'name' => (!empty($userRow['name']) ? $userRow['name'] : (!empty($userRow['username']) ? $userRow['username'] : ''))));
      } else {
        // 2) Fallback: search employees.personal_email or users.email via join
        $rows = $this->Employee->query("SELECT User.*, CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name, CONCAT(Employee.lastName, ' ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name FROM employees as Employee LEFT JOIN users as User ON Employee.id = User.employeeId WHERE (LOWER(TRIM(Employee.personal_email)) = '" . $safeEmail . "' OR LOWER(TRIM(User.email)) = '" . $safeEmail . "') GROUP BY User.id");
      }

      error_log('ForgotPassword: lookup rows=' . count($rows) . ' for email=' . $safeEmail);

      if (empty($rows)) {
        $response = array('ok' => false, 'msg' => 'No account found for that email address.', 'debug' => array('user_count' => count($userResult), 'employee_count' => count($rows)));
      } else {
        $emailSent = false;
        $emailError = '';

        foreach ($rows as $r) {
          $user = $r['User'];
          $id = $user['id'];
          $tmp_password = random_strings(8);
          $this->User->query("UPDATE users as User SET User.tmp_password = '$tmp_password' WHERE User.id = $id");

          // prepare email template variables
          $_SESSION['name'] = !empty($r['full_name']) ? $r['full_name'] : (!empty($r['name']) ? $r['name'] : '');
          $_SESSION['username'] = !empty($user['username']) ? $user['username'] : '';
          $_SESSION['email'] = $email;
          $_SESSION['tmp_password'] = $tmp_password;

          $mail = new PHPMailer(true);

          try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mcpemailsystem@gmail.com';
            $mail->Password = 'cdzjdsljyktafudg';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->SMTPAutoTLS = true;
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->Debugoutput = function($str, $level) {
              error_log('PHPMailer debug level ' . $level . ': ' . trim($str));
            };
            $mail->SMTPOptions = array(
              'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
              ),
            );

            $mail->setFrom('mcpemailsystem@gmail.com', 'MCP Email System');
            $mail->addReplyTo('mcpemailsystem@gmail.com', 'MCP Email System');
            $mail->CharSet = 'UTF-8';
            $recipientName = !empty($r['name']) ? $r['name'] : (!empty($r['full_name']) ? $r['full_name'] : '');
            $mail->addAddress($email, $recipientName);

            $imagePath = APP . 'webroot' . DS . 'assets' . DS . 'img' . DS . 'mcp-milagros.png';
            if (file_exists($imagePath)) {
              $mail->addEmbeddedImage($imagePath, 'logo_cid', 'mcp-milagros.png');
            }

            ob_start();
            include(APP . 'Controller' . DS . 'Email' . DS . 'user-forgot-password.ctp');
            $bodyContent = ob_get_clean();

            $mail->isHTML(true);
            $mail->Subject = 'LIBI Forgot Password';
            $mail->Body = $bodyContent;
            $mail->AltBody = 'Hello ' . $recipientName . ",\n\n" .
              "Your temporary password is: " . $tmp_password . "\n\n" .
              "Please visit " . $this->request->webroot . "retrieve-password to reset your password.";

            if ($mail->send()) {
              $emailSent = true;
              error_log('ForgotPassword: email sent to ' . $email);
              break;
            } else {
              $emailError = 'Mailer Error: ' . $mail->ErrorInfo;
              error_log('ForgotPassword: ' . $emailError);
            }
          } catch (Exception $e) {
            $emailError = 'Email Exception: ' . $e->getMessage();
            error_log('ForgotPassword: ' . $emailError);
          }
        }

        if ($emailSent) {
          $response = array('ok' => true, 'msg' => 'A password reset link has been sent to your email.');
        } else {
          $response = array('ok' => false, 'msg' => !empty($emailError) ? $emailError : 'Unable to send password reset email. Check the email address and email configuration.', 'debug' => array('user_count' => count($userResult), 'matched_rows' => count($rows)));
        }
      }
    }
    $this->set(array('response' => $response, '_serialize' => 'response'));
  }
}