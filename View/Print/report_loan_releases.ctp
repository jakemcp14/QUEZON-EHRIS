<!DOCTYPE html>
<html>
<head>
  <title>LOAN RELEASES REPORT</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body>
<style>

  #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:65%;
      width: 75px;
      height: 75px;
    }
    
</style>

  <div class="row">
  <div class="col-md-12">
    <table style="width: 35%;float: left;">
      <tr>
        <th class="text-right">
          <img src="/webroot/assets/img/logo.png" style="width: 30%">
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
        <th class="text-center"><br><strong><u>LOAN RELEASES REPORT</u></strong></th>
      </tr>
      <tr>
        <th>&nbsp;</th>
      </tr>
      <tr >
        <th class="text-center"><sup><?php echo $date != '' ? ($date):'' ?></sup></th>
      </tr>
      <tr>
        <th>&nbsp;</th>
      </tr>
    </table>
    <table style="width: 35%;float: right;">

    </table>
  </div>
    <!-- <div class="col-md-12">
      <div class="text-center uppercase" style="padding:10px 0px 10px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
        <img src="/webroot/assets/img/logs.png" id="phot2">
        <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('cda_registration_no') ?></strong></div>
        <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
        <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('email') ?></strong></div>
        <div class="text-center uppercase" style="padding:0px 0px 10px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('telephone') ?></strong></div>
      <div class="text-center uppercase" style="padding:0px 0px 0px 0px; font-size: 16px"><strong><u>LOAN RELEASES REPORT </u></strong></div>
      <div class="text-center" style="padding:0px 0px 20px 0px"><sup><?php echo $date != '' ? ($date):'' ?></sup></div>
    </div> -->

    <div class="col-md-12" >
      <table class="table table-striped center vcenter" style="font-size:11px">
        <thead>
          <tr class="bg-primary">
            <th class=" text-center w30px">#</th>
            <th class="text-center">LOAN NO.</th>
            <th class="text-center">PASSBOOK NO.</th>
            <th class="text-center">NAME OF BORROWER</th>
            <th class="text-center">LOAN TYPE</th>
            <th class="text-center">LOAN AMOUNT</th>
            <th class="text-center">DATE OF LOAN</th>
            <th class="text-center">DUE DATE</th>
            <th class="text-center">TERMS</th>
            <th class="text-center">MODE</th>
          </tr>
        </thead>
        <tbody >
          <?php $ctr=0 ?>
          <?php if (!empty($data)) { ?>
          <?php foreach($data as $datas): ?>
          <tr>
            <td><?php echo $ctr +=1;?></td>
            <td class="text-center uppercase"><?php echo $datas['code'];?></td>
            <td class="text-center uppercase"><?php echo $datas['pb'];?></td>
            <td class="text-center tuppercase"><?php echo $datas['full_name'];?></td>
            <td class="text-center uppercase"><?php echo $datas['loan_type'];?></td>
            <td class="text-center uppercase"><?php echo fnumber($datas['amount']);?></td>
            <td class="text-center uppercase"><?php echo fdate($datas['released']);?></td>
            <td class="text-center uppercase"><?php echo fdate($datas['due_date']);?></td>
            <td class="text-center "><?php echo $datas['terms'];?> month(s)</td>
            <td class="text-center text-capitalize"><?php echo properCase($datas['payment_type']);?></td>
          </tr>
          <?php endforeach; ?>
          <?php } ?>
        </tbody>
        <tfoot>
        <?php if (empty($datas)) { ?>
          <tr>
            <td colspan="9" class="text-center">No data available...</td>
          </tr>
        <?php } else { ?>  
          <!-- <tr>
            <th class="text-left bottom-" colspan="5">TOTAL</th>
            <th class="text-center bottom-"> <?php echo fnumber($total[0][0]['total']) ?></th>
            <td class="bottom-"></td>
            <td class="bottom-"></td>
            <td class="bottom-"></td>
            <td class="bottom-"></td>
          </tr> -->
        <?php } ?>
        </tfoot>
      </table>
      
    
    </div>
  </div>  
</body>
<footer>
      <div style="font-size: 10px">
      Date Printed: <?php echo Date('l , F d, Y h:i:s A') ?>
    </div>
</footer>
</html>


<style type="text/css">
  .bottom- {
    border-bottm-style:solid;border-bottom:4px double black;
  } 
</style>
