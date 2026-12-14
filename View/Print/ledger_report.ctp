<!DOCTYPE html>
<html>
  <head>
    <title class="text-capitalize">GENERAL LEDGER REPORT</title>
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
    <style type="text/css">
      .bottom- {
        border-bottom-style:solid;border-bottom:4px double black;
      } 
    </style>
  </head>
  <body>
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
            <th class="text-center"><br><strong><u>GENERAL LEDGER REPORT</u></strong></th>
          </tr>
          <tr>
          <th>&nbsp;</th>
        </tr>
        </table>
        <table style="width: 35%;float: right;">

        </table>
      </div> 
      <div class="col-md-12">
        <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
          <thead>
            <tr class="bg-primary">
              <th class="text-center" style="width: 15%">DATE</th>
              <th class="text-center" style="width: 15%">REF NO</th>
              <th class="text-center" style="width: 40%">PARTICULARS</th>
              <th class="text-center" style="width: 40%">SUBSIDIARY</th>
              <th class="text-center" style="width: 15%">DEBIT</th>
              <th class="text-center" style="width: 15%">CREDIT</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $ctr = 0;
              if(!empty($tmpData)){
                foreach ($tmpData as $datas) { 
                ?>
                <tr>
                  <td class="text-center uppercase"><?php  echo fdate($datas['date'],'m/d/Y') ?></td>
                  <td class="text-center uppercase"><?php  echo $datas['code'] ?></td>
                  <td class="text-left uppercase"><?php  echo $datas['explanation'] ?></td>
                  <td class="text-left uppercase"><?php  echo $datas['full_name'] ?></td>
                  <td class="text-right uppercase"><?php  echo $datas['debit'] > 0 ? fnumber($datas['debit'],2) : '-' ?></td>
                  <td class="text-right uppercase"><?php  echo $datas['credit'] > 0 ? fnumber($datas['credit'],2) : '-' ?></td>
                </tr>
              <?php } ?>
            <?php }?>
            <?php if (empty($tmpData)) {?>               
              <tr>
                <td colspan="6">No data available.</td>
              </tr>
            <?php }else{  ?>
              <tr>
                <th class="text-left" colspan="4">TOTAL</th>
                <th class="text-right"><?php  echo $total['debit_total'] > 0 ? fnumber($total['debit_total'],2) : '-'?></th>
                <th class="text-right"><?php  echo $total['credit_total'] > 0 ? fnumber($total['credit_total'],2) : '-'?></th>

              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </body>
  <style>
  .shares-table {
    font-size: 11px;
  }
    .content-loader tr td {
    white-space: nowrap;
  }
  .content-loader tr th {
    white-space: nowrap;
  }
</style>
</html>
