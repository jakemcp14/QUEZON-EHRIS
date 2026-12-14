<!DOCTYPE html>
<html>
<head>
  <title>Loan Account Ledger</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
   <style>
      body { font-family: Calibri;}
      .f11 {
        font-size: 11px;
      }
      .f12 {
        font-size: 12px;
      }
      .f15 {
        font-size: 15px;
      }
      hr{
        border-top: 3px solid #000 !important;
        margin-bottom: 10px !important;
        margin-top: 10px !important;
      }
  </style>
</head>
<body>
  
  <div style="width: 100%; float: left">  

    <div class="col-md-12">
      <table style="width: 35%;float: left;">
        <tr>
          <th class="text-right">
            <img src="/webroot/assets/img/DEMO(ECMS).png" style="width: 25%">
          </th>
        </tr>

      </table>
      <table style="width: 40%;">
        <tr>
          <th class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></th>
        </tr>
        <tr>
          <th class="text-center"><?php echo 'CDA Registration No. ' .$this->Global->Settings('cda_registration_no') ?></th>
        </tr>
        <tr >
          <th class="text-center">Address: <?php echo $this->Global->Settings('address') ?></th>
        </tr>
        <tr >
          <th class="text-center">E-mail: <?php echo $this->Global->Settings('email') ?></th>
        </tr>
        <tr >
          <th class="text-center"><?php echo 'Telephone No:' . $this->Global->Settings('telephone') ?></th>
        </tr>
         <tr >
          <th class="text-center"><br><strong><u>Loan Account Ledger</u></strong></th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>
   
    <div class="col-md-12">
       
      <div style = "height:10px; border-top:3px solid #000000;"> </div>

      <div class="text-left pull-left"><h4><strong>LOAN RELEASE DETAILS/LOAN LEDGER</strong></h4></div> 

        <table border="0" width="100%">
          <tr>
            <th style="width: 100px">Voucher No.</th>
            <th><?php echo $data['Loan']['code'] ?></th>
            
          </tr>
          <tr>
            <th>Member</th>
            <th class="uppercase"><?php echo $data['Member']['complete_name'] ?></th>
           
          </tr>
         
        </table>

        <table width="100%" style="float:left;margin-top:5px;">
          <tr>
            <th style="border-top: 1px solid black; width:20%">Loan Amount</th>
            <td style="border-top: 1px solid black" class="text-left"> <?php echo fnumber($data['Loan']['amount']) ?></td>
             <th style="width:10px;border-top: 1px solid black"></th>
          </tr>
          <tr>
            <th>Interest</th>
            <td class="text-left" ><?php echo fnumber(($data['Loan']['amount']*($data['Loan']['interest']/100)),2);?></td>
            <th></th>
          </tr>
        </table>
        <table width="100%" style="float:left;margin-top:5px;">
          <tr>
            <th style="border-top: 1px solid black;width: 20%;">Release Date</th>
            <td style="border-top: 1px solid black" class="text-left"><?php echo fdate($data['Loan']['date_approved'],'m/d/Y') ?></td>
          </tr>
          <tr>
            <th>Maturity Date</th>
            <td class="text-left" ><?php echo fdate($data['Loan']['due_date'],'m/d/Y') ?></td>
          </tr>
          <tr>
            <th>Payment Mode</th>
            <td class="text-left" ><?php echo properCase($data['LoanPaymentType']['name']) ?></td>
          </tr>
          <tr>
            <th >Term</th>
            <td class="text-left"><?php echo intval($data['Loan']['months']) ?></td>
          </tr>
        </table>

        <div class="clearfix"></div>
        <table border="1" width="100%" style="margin-top:10px">
          <tr style="border: 1px solid black;">

            <th style="width: 100px;" class="text-center">Date</th>

            <th style="width: 100px;" class="text-center">OR/# CDV</th>

            <th style="width: 100px;" class="text-center uppercase">Principal</th>

            <th style="width: 100px;" class="text-center uppercase">Interest</th>

            <th style="width: 100px;" class="text-center uppercase">Penalty</th>

            <th style="width: 100px;" class="text-center uppercase">Balance</th>

          </tr>
          <tr>
          
            <th class="text-center"><?php echo fdate($data['Loan']['date_approved'],'m/d/Y') ?></th>
            <th  class="text-center"><?php echo $data['Loan']['or_number'] ?></th>
            <th></th>
            <th class="text-center"><?php echo fnumber(($data['Loan']['amount']*($data['Loan']['interest']/100)),2); ?></th>
            <th class="text-center"></th>
            <th class="text-center"> <?php echo fnumber($data['Loan']['amount']) ?></th>

          </tr>
          <?php if(!empty($data['LoanPayment'])){ ?>
            <?php $balance = $data['Loan']['amount']; ?>
            <?php foreach ($data['LoanPayment'] as $key => $sub): ?>
              <?php

                $balance -= (float)($sub['principal']);

              ?>
              <tr>  
                <td class="text-center"><?php echo fdate($sub['date'],'m/d/Y') ?></td>
                <td  class="text-center"><?php echo $sub['or_number'] ?></td>
                <td class="text-center"> <?php echo fnumber($sub['principal'],2) ?></td>
                <td class="text-center"> <?php echo fnumber($sub['interest'],2) ?></td>
                <td class="text-center"> <?php echo fnumber($sub['penalty'],2) ?></td>
                <td class="text-center"> <?php echo fnumber($balance,2) ?></td>

              </tr>
            <?php endforeach ?>
          <?php } ?>

        </table>
      </div>
    </div>
  </body>
</html>

<style type="text/css">
  #footer > td{
    padding:0 15px 0 15px;
  }
</style>



