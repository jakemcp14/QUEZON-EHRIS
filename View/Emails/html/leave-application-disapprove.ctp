<?php
  
  include 'variable.php';
$logo = $base_url . '/assets/img/quezonlogo.png';

?>
<!DOCTYPE html>
<html>
<head>
  <title> LEAVE APPLICATION - DISAPPROVED </title>
</head>
<body>
  <h4>Hello there Mr/Mrs <strong><?php echo $_SESSION['name'];?></strong>, </h4>
  <h5>Your leave application has been disapproved.</h5>
  <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;">
  <tr>
    <td style="text-align: center;"><center><img src="<?php echo $logo;?>" height="200" width="200"></center></td>
  </tr>
  <tr>
    <td><center><h1 style="background-color:#ffe6f2; color:black;font-family: 'Poppins';"> Leave Application </h1></center></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> REFERENCE NO. :</strong><i> <?php echo $_SESSION['reference'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> EMPLOYEE NUMBER :</strong><i> <?php echo $_SESSION['emp_num'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> EMPLOYEE NAME :</strong><i> <?php echo $_SESSION['employee_name'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> STATUS : </strong><i> Disapproved </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> REASON : </strong><i> <?php echo $_SESSION['reason'];?> </i></td>
  </tr>
  <tr>
    <td style="text-align: center;font-family:'Poppins';"><center><a href='<?php echo $url; ?>admin-leave-application/view/<?php echo $_SESSION['id']; ?>'. target="_blank" style="padding: 8px 12px; background-color: #038C8C;border-radius: 2px;font-family: Helvetica, Arial, sans-serif;font-size: 14px; color:white;text-decoration: none;font-weight:bold;display: inline-block;">
    Click Here</center></td>
  </tr>
</table>
</body>
</html>