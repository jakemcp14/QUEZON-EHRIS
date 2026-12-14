<!DOCTYPE html>
<html>
<head>
  <title>SHARE CAPITALS REPORT</title>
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
        <th class="text-center"><br><strong><u>SHARE CAPITALS REPORT </u></strong></th>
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
      <div class="text-center uppercase" style="padding:0px 0px 0px 0px; font-size: 16px"><strong><u>SHARE CAPITALS REPORT </u></strong></div>
      <div class="text-center" style="padding:0px 0px 20px 0px"><sup><?php echo $date != '' ? ($date):'' ?></sup></div>
    </div> -->

    <div class="col-md-12" >
      <table class="table table-striped center vcenter" style="font-size:11px">
        <thead>
          <tr>
            <th class=" text-center w30px p-3 mb-2 bg-primary text-white">#</th>
            <th class="text-center w100px p-3 mb-2 bg-primary text-white">DATE</th>
            <th class="text-center p-3 mb-2 bg-primary text-white">MEMBER</th>
            <th class="text-center w150px p-3 mb-2 bg-primary text-white">REFERENCE NO.</th>
            <th class="text-center w100px p-3 mb-2 bg-primary text-white">AMOUNT</th>
          </tr>
        </thead>
        <tbody >
          <?php $ctr=0 ?>
          <?php if (!empty($datas)) { ?>
          <?php foreach($datas as $data): ?>
          <tr>
            <td><?php echo $ctr +=1;?></td>
            <td class="text-center uppercase"><?php echo fdate($data['date']);?></td>
            <td class="text-left text-capitalize uppercase"><?php echo $data['full_name'];?></td>
            <td class="text-center uppercase"><?php echo $data['code'];?></td>
            <td class="text-right uppercase"><?php echo fnumber($data['amount']);?></td>
          </tr>
          <?php endforeach; ?>
          <?php } ?>
        </tbody>
        <tfoot>
        <?php if (empty($datas)) { ?>
          <tr>
            <td colspan="5" class="text-center">No data available...</td>
          </tr>
        <?php } else { ?>  
          <tr>
            <th class="text-left bottom-" colspan="4">TOTAL</th>
            <th class="text-right bottom-"> <?php echo fnumber($total) ?></th>
          </tr>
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