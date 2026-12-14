<!DOCTYPE html>
<html>
<head>
  <!--<title>EMPLOYEE INFORMATION</title>-->
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body style="background-color:white">
<?php
// echo '<pre>';
// echo var_dump($data);
// echo '</pre>';
?>
<style type="text/css">
  body {font-size: 11px}
</style>
  <div class="col-md-10 col-md-offset-1">
    <div class="row">
      <table border="1" width="100%" >
        <tr>
          <td style="border-right: 0">
            <img src="<?php echo $this->base ?>/assets/img/nacc-logo.png" width="100px" height="100px">
          </td>
          <td valign="top" class="text-center" style="border-left: 0"><strong>National Authority for Child Care</strong></td>
        </tr>
      </table>
      <table width="50%" style="float:left;">
        <tr>
          <th class="text-center bl1 br1">CASH REQUEST FORM</th>
        </tr>
        <tr>
          <td class="bl1 br1"><font style="visibility:hidden">sasa</font></td>
        </tr>
      </table>
      <table width="50%"  style="float:left">
        <tr>
          <th  class="text-left" style="width:20%">No.</th>
          <td style="width:30%" class="br1"><?php echo @$data['PayrollRequest']['code'] ?></td>
        </tr>
        <tr>
          <th class="bl0">Date:</th>
          <td class="text-left br1"><?php echo fdate($data['PayrollRequest']['date']) ?></td>
        </tr>
      </table>  
      <table width="100%" style="float:left;">
        <tr>
          <td style="width: 15% ;" rowspan="2"  class="text-left bl1 bt1"  valign="top">PAYEE / OFFICE</td>
          <th style="width:34.9%"  rowspan="2" class="bt1" valign="top">: <?php echo properCase(@$data['Project']['name']) ?></th>
          <th  style="width: 20%;" class="bl1 bt1" valign="top" ></th>
          <td class="text-center br1 bl1 bt1"  valign="top" style="width:30%;"> CODE</td>
        </tr>
        <tr>
          <td class="br1"></td>
          <th class="text-center br1"><?php echo @$data['Project']['code'] ?></th>
        </tr>
      </table>  
      <table width="100%" style="float:left;" >
        <tr>
          <td style="width: 15%;padding-bottom: 20px" class="text-left bt1 bl1">Address </td>
          <td style="width: 85%;padding-bottom: 20px" class="text-left bt1 br1">: &emsp; <?php echo @$data['Project']['location'] ?></td>
        </tr>
      </table>      
      <table width="100%" style="float:left;" >
        <tr>
          <th class="text-center bt1 bl1 br1" style="padding-bottom: 20px; width: 50%">EXPLANATION </th>
          <th class="text-center bt1 br1" style="width: 20%; padding-bottom: 20px">CHARGE TO </th>
          <th class="text-center bt1 br1" style="width: 30%; padding-bottom: 20px">AMOUNT </th>
        </tr>
        <tr>
          <td class="text-left bt1 bl1 br1" style="width:50%; padding-bottom: 20px; padding-top: 20px"><?php echo @$data['PayrollRequest']['description'] ?></td>
          <td class="text-center br1 bt1" style="padding-bottom: 20px; padding-top: 20px; width:20%"> <?php echo @$data['PayrollRequest']['charge_to'] ?></td>
          <th class="text-right br1 bt1" style="padding-bottom: 20px; padding-top: 20px; padding-right: 5px;width:30%"><?php echo fnumber(floatval($data['PayrollRequest']['amount'])) ?> </th>
        </tr>
      </table>     
      <table width="100%" style="float:left;" >
        <tr>
          <td style="width: 15%; padding-bottom: 20px" class="text-left bl1 bt1" valign="top">Pesos </td>
          <td style="width: 35%; padding-bottom: 20px" class="bt1 br1 text-capitalize" valign="top">: &emsp; <?php echo convert_number_to_words(floatval(round($data['PayrollRequest']['amount'],2))) . ' Pesos' ?></td>
          <th class="text-right bt1 br1" style="width: 20%; padding-top: 20px">Amount </th>
          <th class="text-center bt1 br1" style="width: 10%; padding-top: 20px"></th>
          <th class="text-right bt1 br1" style="width: 20%; padding-top: 20px;padding-right: 5px"><?php echo fnumber(floatval($data['PayrollRequest']['amount'])) ?></th>
        </tr>
      </table> 
      <table width="100%" style="float:left;" >
        <tr>
          <td style="width: 20%; padding-bottom: 20px" class="text-left bt1 bl1" valign="top">Certified </td>
          <td style="widtd: 30%; padding-bottom: 20px" class="bt1 br1">: &emsp; Supporting documents complete and proper cash available</th>
          <td style="width: 50%; padding-bottom: 20px" class="text-left bt1 br1"  valign="top">Checked and Verified by:</td>
        </tr>
        <tr>
          <td style="width: 20%; padding-bottom: 20px" class="text-left bl1"  valign="top">Cash requested by </td>
          <td style="width: 30%; padding-bottom: 20px" class="br1">: &emsp; <?php echo @$data['Employee']['firstName'] . ' ' , @$data['Employee']['lastName'] ?></td>
          <td style="width: 50%;" class="text-center br1" valign="bottom"><u></u></td>
        </tr>
        <tr>
          <td style="width: 20%; padding-bottom: 20px" class="text-left bl1"  valign="top">Position </td>
          <td style="width: 30%; padding-bottom: 20px" class="br1">: &emsp; <?php echo @$data['Employee']['EmployeePosition']['name']?></td>
          <td style="width: 50%; padding-bottom: 20px" class="text-center br1" valign="top">HRMO</td>
        </tr>
        <tr>
          <td style="width: 20%; padding-bottom: 20px" class="text-left bl1">Date </td>
          <td style="width: 30%; padding-bottom: 20px" class="br1">: &emsp; <?php echo fdate($data['PayrollRequest']['date']) ?></td>
          <td style="width: 50%; padding-bottom: 20px" class="text-center br1" valign="top"></td>
        </tr>
      </table>

      <table width="100%" style="float:left;" >
        <tr>
          <td style="width: 15%; padding-top: 0px" class="text-left bt1 bl1 bb1">Validated by: </td>
          <td style="width: 35%; padding-top: 40px; padding-bottom: 20px; " class="text-center bt1 br1 bb1"><strong><u>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</u></strong><br>HRMO</td>
          <td style="width: 15%; padding-top: 0px" class="text-left bt1 bb1 ">Approved by:</td>
          <td style="width: 35%; padding-bottom: 20px;padding-top: 40px;" class="text-center bb1 br1 bt1"><strong><u>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</u></strong><br>MAYOR</td>
        </tr>
      </table>

    </div>
  </div>
</body>
</html>

<style type="text/css">
  .bt0{border-top: 0px}
  .bb0{border-bottom: 0px}
  .bl0{border-left: 0px}
  .br0{border-right: 0px}
  .bt1{border-top: 1px solid black}
  .bb1{border-bottom: 1px solid black}
  .bl1{border-left: 1px solid black}
  .br1{border-right: 1px solid black}
</style>