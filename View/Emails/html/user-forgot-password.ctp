<?php
  
  include 'variable.php';
$logo = $base_url . '/assets/img/quezonlogo.png';
?>
<html>
  <head>
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <title>User Forgot Password</title>
  </head>
  <body>
    <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;">
      <tr>
        <td style="text-align: center;"><center><img src = "<?php echo $logo;?>" height = "150" width = "150"></center></td>
      </tr>
      <tr>
        <td><center><h1 style="background-color:#ffe6f2;font-family: 'Poppins';">Forgot Password</h1></center></td>
      </tr>
      <tr>
      <td style="font-family:'Poppins'; text-align:justify;"><center>Greetings from the LBP Insurance Brokerage - HRMS Team! This email contains the temporary password which will be used to change your password (please do not disclose this information to anyone):</center> <br><br></td>
        
      </tr>
      <tr>
        <td style="font-family:'Poppins'; text-align: center;"><center>Employee Name : <h3><?php echo $_SESSION['name']; ?></h3></center></td>
      </tr>
      <tr>
        <td style="font-family:'Poppins'; text-align: center;"><center>Username : <h3><?php echo $_SESSION['username']; ?></h3></center></td>
      </tr>
      <tr>
        <td style="font-family:'Poppins'; text-align: center;"><center>Email Address : <h3><?php echo $_SESSION['email']; ?></h3></center></td>
      </tr>
      <tr>
        <td style="font-family:'Poppins'; text-align: center;"><center>Temporary Password : <h3><?php echo $_SESSION['tmp_password']; ?></h3></center></td>
        
      </tr>
      <tr>
        <td style="text-align: center;font-family:'Poppins';"><center><br><a href="<?php echo $retrieve; ?>" target="_blank" style="padding: 8px 12px; background-color: #038C8C;border-radius: 2px;font-family: Helvetica, Arial, sans-serif;font-size: 14px; color:white;text-decoration: none;font-weight:bold;display: inline-block;">
        Change Password Here</a><br></center></td>
      </tr>
    </table>
    <br>
  </body>
</html>