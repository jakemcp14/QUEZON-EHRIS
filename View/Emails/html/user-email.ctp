<?php
  
  include 'variable.php';
$logo = $base_url . '/assets/img/quezonlogo.png';
?>
<!DOCTYPE html>
<html>
<head>
  <title> HRIS - LIBI USER ACCESS </title>
</head>
  <body style="font-size: 15px!important;font-family:'Poppins'">
    <h4>Hello there Mr/Mrs <strong><?php echo $_SESSION['name'];?></strong>, </h4>
    <p>Greetings,</p>
    <p>Please see attached file for your reference regarding URL & USER ACCESS that you will be using for the project “Procurement of Timekeeping, Payroll, and Human Resource Management Information System”.</p>
    <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;padding : 10px; font-family:'Poppins'">
      <tr>
        <td style="text-align: center;"><center><img src="<?php echo $logo;?>" height="150" width="200"></center></td>
      </tr>
      <tr>
        <td><center><h3 style="background-color:#ffe6f2;font-family:'Poppins'"> User Access </h3></center></td>
      </tr>
      <tr>
        <td style="text-align: left;font-family:'Poppins'"><strong> URL : </strong></td>
      </tr>
      <tr>
        <td style="text-align: left;font-family:'Poppins'"><i><strong>http://www.ehrislibi.mycreativepanda.ph/login</strong> </i></td>
      </tr>
      <tr style="height: 14px; "></tr>
      <tr style="height: 14px; "></tr>
      <tr>
        <td style="text-align: left;font-family:'Poppins'"><strong> USER ACCESS : </strong></td>
      </tr>
      <tr>
        <td style="text-align: left;font-family:'Poppins'"><strong> Name :</strong><i> <?php echo $_SESSION['name'];?> </i></td>
      </tr>
      <tr>
        <td style="text-align: left;font-family:'Poppins'"><strong> Username :</strong><i> <?php echo $_SESSION['username'];?> </i></td>
      </tr>
      <tr>
        <td style="text-align: left;font-family:'Poppins'"><strong> Password :</strong><i> <?php echo $_SESSION['password'];?> </i></td>
      </tr>
      <tr style="height: 14px; "></tr>
      <tr style="height: 14px; "></tr>
    </table>
    <h4>Note: </h4>
    <!-- <p>This User Access will be used for the upcoming User's Training on how to use the Human Resource Management Information System.</p>
    <p></p>For more information, please wait for further announcement.</p> -->
    <p></p>The content of this email is confidential and intended for the recipient specified in message only. It is strictly forbidden to share any part of this message with any third party, without a written consent of the sender. </p>
    <p>Have a nice day.</p>
  </body>
</html>