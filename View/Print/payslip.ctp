<!DOCTYPE html>
<html>
<head>
  <title>Payslip</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>
  body { font-size: 11px;font-family: "Times New Roman", Times, serif;}
  #addr { font-size: 7pt; }

  .title { line-height: 85% }

  @media print {      /* Just for printer */

    body { font-size: 10pt ; }

    #wrapper {left: 0%}
 
  }

  @media screen {     /* Just for computer */

    body { font-size: 11px; }

    #wrapper{left:24%;}

  }

  </style>

</head>

<body style="background-color:white">
  
  <?php 

    $sub = $data['PayrollRecordSub'][0];  

  ?>

  <div id="wrapper" class="col-md-7" style="float-left; border: 1px solid black; height: 20%"> 
    <div class="col-md-12">    
      <div class="text-center uppercase title" style="padding-top:10px; margin-bottom: -20px">
      <strong><?php echo $this->Global->Settings('lgu_name') ?></strong><br> 
      <span id="addr"><i><?php echo $this->Global->Settings('address') ?></i></span><br><br>
      <strong>Pay slip</strong></div>  
    </div>
    <div class="clearfix"></div>
      <div class="row">
        <div class="col-md-12" style="margin-top:25px">
          <table style="border: none;float:left; width: 50%">
            <tr>
              <td style="width:120px" class="text-left bt1" valign="top"><strong> NAME OF EMPLOYEE : </strong><?php echo @$sub['full_name']; ?></td>
            </tr>
            <tr>
              <td valign="top"><strong> POSITION : </strong><?php echo @$sub['position']; ?></td>
            </tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr >  
              <td valign="top"> MONTHLY WAGE : <span style="width:40px; float:right;visibility: hidden" >sasas</span><span style="float:right"><?php echo fnumber($sub['basic']); ?> </span></td>
            </tr>
            <tr >  
              <td valign="top"> ALLOWANCE : <span style="width:40px; float:right;visibility: hidden" >sasas</span><span style="float:right"><?php echo fnumber(@$sub['PayrollRecordAllowance'][0]['PayrollRecordAllowance'][0]['allowance']); ?> </span></td>
            </tr>
            <tr>  
              <td valign="top"> HOURS WORKED : <span style="width:40px; float:right;visibility: hidden" >sasas</span><span style="float:right"><?php echo floatval($sub['totalHours']); ?> </span></td>
            </tr>
            
            <tr>  
              <td valign="top">(GSIS, PHIC, PAG-IBIG, WTX,<span style="width:40px; float:right;visibility: hidden" >sasas</span><span style="float:right"><?php echo fnumber(floatval($sub['deduction'])); ?> </span></td>
            </tr>
            <tr>  
              <td valign="top">AND HEALTH INSURANCES</td>
            </tr>
            <tr>  
              <td valign="top">PAID BY QUEZON, PALAWAN FOR</td>
            </tr>
            <tr>  
              <td valign="top">EMPLOYEE PART)</td>
            </tr>
            <?php $limit = 5 ?>
            <?php for($i=0;$i< $limit;$i++) {?>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <?php } ?>
            <tr>  
              <td valign="top" class="bb1"><strong>GRAND TOTAL:</strong><span style="width:40px; float:right;visibility: hidden" >sasas</span><span style="float:right"><?php echo number_format($sub['basic'], 2); ?></span></td>
            </tr>
          </table>    

          <table style="border: none;float:left; width: 50%;">
            <tr>
              <td valign="top" style="width:120px" class="text-left bt1">&emsp;<strong> FOR THE MONTH OF : </strong><?php  echo fdate($data['PayrollRecord']['month'],'F Y'); ?></td>
            </tr>
            <tr>  
              <td valign="top">&emsp;<strong> OFFICE : </strong><?php echo @$employee['PlantillaOffice']['name']; ?></td>
            </tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr>
              <td>&emsp;GSIS:<span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><?php  echo fnumber($sub['gsis'],2)?> </span></td>
            </tr>
            <tr>
              <td>&emsp;PHILHEALTH:<span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><?php  echo fnumber($sub['philhealth'],2)?> </span></td>
            </tr>
            <tr>
              <td>&emsp;PAG-IBIG FUND:<span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><?php  echo fnumber($sub['pag_ibig'],2)?> </span></td>
            </tr>
            <tr>
              <td>&emsp;WITHHOLDING TAX:<span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><?php  echo fnumber($sub['tax'],2)?> </span></td>
            </tr>
            <tr>
              <td>&emsp;OTHER:<span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><?php  echo fnumber(@$sub['PayrollRecordDeduction'][0]['PayrollRecordDeduction'][0]['deduction'],2)?></span></td>
            </tr>
            <tr>
              <td>&emsp;</td>
            </tr>
            <tr>
              <td>&emsp;TOTAL DEDUCTIONS:<span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><u><?php echo number_format((@$sub['deduction']), 2); ?></u> </span></td>
            </tr>
            <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
            <tr>
              <td class="bb1">&emsp;<strong>NET PAYABLE:</strong><span style="width:130px; float:right;visibility: hidden" >sasas</span><span style="float:right;"><?php echo number_format($sub['net_income'], 2); ?> </span></td>
            </tr>
          </table>
        </div>  
        <div class="clearfix"></div>
         <div class="col-md-12" style="">
            <table style="border: none;float:left; width: 100%;margin-top: 0px" >
              <tr>
                <td style="width: 50%">APPROVED BY:</td>
                <td>&emsp;RECEIVED BY:</td>
              </tr>
              <tr style="min-height: 4px"> <td ><span style="visibility: hidden;">sasa</span></td></tr>
              <tr>
                  <th class="text-center"><u>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</u></th>
                <th class="uppercase text-center" ><u><?php echo $sub['full_name']; ?></u></th>
              </tr>
              <tr>
                <td class="text-center" id="addr">ADMIN HEAD</td>
                <td class="uppercase text-center" id="addr"><?php echo @$sub['position']; ?></td>
              </tr>
            </table>
         </div> 
      </div> 
    </div>    
  </div>
</body>
</html>    
    
<style>
. noborder, .noborder tr, .noborder th, .noborder td { border: none; }  
.doubleUnderline {
    text-decoration:underline;
    border-bottom: 1px solid #000;
}
.bt1 {border-top: 1px solid black;margin-top: -5px}
.bb1 {border-bottom: 1px solid black;}
</style>