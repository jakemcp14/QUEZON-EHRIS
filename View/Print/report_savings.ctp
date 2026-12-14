<!DOCTYPE html>
<html>
<head>
  <title>SAVINGS <?php echo $type_id == 1 ?'DEPOSITS' :'WITHDRAWALS' ?> REPORT</title>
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
        <th class="text-center"><br><strong><u>SAVINGS <?php echo $type_id == 1 ?'DEPOSITS' :'WITHDRAWALS' ?> REPORT</u></strong></th>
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
  
    <div class="col-md-12" >    
      <table class="table table-striped vcenter">
        <thead>
          <tr class="bg-primary">
            <th class="text-center w30px">#</th>
            <th class="text-center w100px">DATE</th>
            <th class="text-center w100px">PASSBOOK NUMBER</th>
            <th class="text-center w180px">TYPE</th>
            <th class="text-center">MEMBER</th>
            <th class="text-center w150px">REFERENCE NO.</th>
            <th class="text-center w100px">AMOUNT</th>
          </tr>
        </thead>
        <tbody>
          <?php $ctr=0 ?>
          <?php if (!empty($datas)) { ?>
          <?php foreach($datas as $data): ?>
          <tr>
            <td><?php echo $ctr +=1;?></td>
            <td class="text-center uppercase"><?php echo fdate($data['date']);?></td>
            <td class="text-center uppercase"><?php echo $data['code'];?></td>
            <td class="text-center text-capitalize uppercase"><?php echo $data['saving_type'];?></td>
            <td class="text-left text-capitalize uppercase"><?php echo $data['full_name'];?></td>
            <td class="text-center uppercase"><?php echo $data['or_number'];?></td>
            <td class="text-right uppercase"><?php echo fnumber($data['amount']);?></td>

          </tr>
          <?php endforeach; ?>
          <?php } else { ?>
          <tr>
            <td colspan="7" class="text-center">No data available...</td>
          </tr>
          <?php } ?>
        </tbody>
        <?php if (!empty($datas)) {?>
        <tfoot>
          <tr>
            <th class="text-left bottom-" colspan="6">TOTAL</th>
            <th class="text-right bottom-"><?php echo fnumber($total);?></th>
          </tr>
        </tfoot>
        <?php } ?>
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