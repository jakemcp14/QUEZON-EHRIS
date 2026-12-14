<?php
  
  include 'variable.php';
  $logo = $base_url . '/assets/img/quezonlogo.png';
?>

<!DOCTYPE html>
<html>
<head>
  <title> Nomination Notification </title>
</head>
<body>
  <h4>Hello there Mr/Mrs <strong><?php echo $_SESSION['employee_name']; ?></strong>, </h4>
  <h5>We are pleased to inform you that you have been nominated for the <strong><?php echo $_SESSION['nomination_title']; ?></strong>.</h5>
  
  <table width="100%" style="border: 3px solid #ffe6f2; border-radius: 20px;">
    <tr>
      <td style="text-align: center;">
        <center><img src="<?php echo $logo;?>" height="200" width="200"></center>
      </td>
    </tr>
    <tr>
      <td>
        <center>
          <h1 style="background-color:#ffe6f2; color:black;font-family: 'Poppins';"> AGENCY LEVEL AWARD NOMINATION </h1>
        </center>
      </td>
    </tr>
   
    <tr>
      <td style="font-family:'Poppins'; text-align: left;">
        <strong>EMPLOYEE NAME :</strong><i> <?php echo $_SESSION['employee_name']; ?> </i>
      </td>
    </tr>
    
    <tr>
      <td style="font-family:'Poppins'; text-align: left;">
        <strong>NOMINATION TITLE :</strong><i> <?php echo $_SESSION['nomination_title']; ?> </i>
      </td>
    </tr>
    <tr>
      <td style="font-family:'Poppins'; text-align: left;">
        <strong>NOMINATION DATE :</strong><i> <?php echo date('F j, Y', strtotime($_SESSION['nomination_date'])); ?> </i>
      </td>
    </tr>
    <tr>
      <td style="font-family:'Poppins'; text-align: center;">
        <center>
          <a href='<?php echo $url; ?>national-award-nomination/<?php echo $_SESSION['id']; ?>' target="_blank"
             style="padding: 8px 12px; background-color: #038C8C;border-radius: 2px;font-family: Helvetica, Arial, sans-serif;
             font-size: 14px; color:white;text-decoration: none;font-weight:bold;display: inline-block;">
             View Your Nomination
          </a>
        </center>
      </td>
    </tr>
  </table>
  
  <p style="font-family: 'Poppins';">Congratulations on your nomination, and please reach out if you have any questions.</p>
  <br>
  <p style="font-family: 'Poppins';">Best regards, <br>Your Company/Team Name</p>
</body>
</html>
