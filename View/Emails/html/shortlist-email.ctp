<?php
  
  include 'variable.php';
$logo = $base_url . '/assets/img/quezonlogo.png';
?>

<!DOCTYPE html>
<html>
<head>
  <title> EMAIL NOTIFICATION - <?PHP echo $_SESSION['subject']; ?> </title>
</head>
<body>
  <h4>Hello there Mr/Mrs <strong><?php echo $_SESSION['name'];?></strong>, </h4>
  <h5>Your submitted requirements has been already checked. Please see your schedule below</h5>
  <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;">
  <tr>
    <td style="text-align: center;"><center><img src="<?php echo $logo;?>" height="200" width="300"></center></td>
  </tr>
  <tr>
    <td><center><h1 style="background-color:#ffe6f2; color:black;font-family: 'Poppins';"> <?PHP echo $_SESSION['subject']; ?> </h1></center></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> REFERENCE NO. :</strong><i> <?php echo $_SESSION['reference'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> DATE :</strong><i> <?php echo $_SESSION['date'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> TIME :</strong><i> <?php echo $_SESSION['time'];?> </i></td>
  </tr>
  <tr>
    <td style="font-family:'Poppins'; text-align: left;"><strong> PLACE :</strong><i> <?php echo $_SESSION['place'];?> </i></td>
  </tr>
</table>
</body>
</html>