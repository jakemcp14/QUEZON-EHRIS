<?php
  
  include 'variable.php';
$logo = $base_url . '/assets/img/quezonlogo.png';
?>
<!DOCTYPE html>
<html>
<head>
  <title> NOTICE OF SALARY INCREMENT </title>
</head>
<body>
  <h4>Hello there Mr/Mrs <strong><?php echo $_SESSION['name'];?></strong>, </h4>
  <h5>Notification of Employees Eligible for Step Increment .</h5>
  <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;">
  <tr>
    <td style="text-align: center;"><center><img src="<?php echo $logo;?>" height="200" width="200"></center></td>
  </tr>
  <tr>
    <td><center><h1 style="background-color:#ffe6f2; color:black;font-family: 'Poppins';"> Employee eligible for Step Increment </h1></center></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> ITEM NUMBER :</strong><i> <?php echo $_SESSION['item_number'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> EMPLOYEE NAME :</strong><i> <?php echo $_SESSION['employee_name'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> POSITION :</strong><i> <?php echo $_SESSION['position'];?> </i></td>
  </tr>
  <tr>
    <td style="text-align: center;font-family:'Poppins';"><center><a href='<?php echo $url;?>' target="_blank" style="padding: 8px 12px; background-color: #038C8C;border-radius: 2px;font-family: Helvetica, Arial, sans-serif;font-size: 14px; color:white;text-decoration: none;font-weight:bold;display: inline-block;">
    Click Here</center></td>
  </tr>
</table>
</body>
</html>