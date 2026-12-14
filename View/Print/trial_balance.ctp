<!DOCTYPE html>
<html>
<head>
  <title>Trial Balances Report</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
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
          <th class="text-center"><br><strong><u>TRIAL BALANCE</u></strong></th>
        </tr>
        <tr>
          <th>&nbsp;&nbsp;</th>
        </tr>
        <tr >
          <th class="text-center"><?php echo fdate($trial['endDate'],'F d, Y') ?></th>
        </tr>
        <tr>
          <th>&nbsp;</th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>
  

    <div class="col-md-12">
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th class="text-center p-3 mb-2 bg-primary text-white">ACCOUNT NAME</th>
            <th class="text-center p-3 mb-2 bg-primary text-white" style="width:120px">DEBIT</th>
            <th class="text-center p-3 mb-2 bg-primary text-white" style="width:120px">CREDIT</th>
          </tr>
        </thead>
        <tbody>

          <?php foreach($trial['result']['assets'] as $entry): ?>

          <tr>
            <td class="uppercase"><?php echo $entry['Account']['name'] ?></td>
            <td class="text-right"><?php echo $entry[0]['total'] > 0? (fnumber($entry[0]['total'])):'('.fnumber(abs($entry[0]['total'])).')' ?></td>
            <td class="text-right"></td>
          </tr>
          <?php endforeach ?>
          <?php foreach($trial['result']['liabilities'] as $entry): ?>
          <tr>
            <td class="uppercase"><?php echo $entry['Account']['name'] ?></td>
            <td class="text-right"></td>
            <td class="text-right"><?php echo $entry[0]['total'] > 0? (fnumber($entry[0]['total'])):'('.fnumber(abs($entry[0]['total'])).')' ?></td>
          </tr>
          <?php endforeach ?>
          <?php foreach($trial['result']['equities'] as $entry): ?>
          <tr>
            <td class="uppercase"><?php echo $entry['Account']['name'] ?></td>
            <td class="text-right"></td>
            <td class="text-right"><?php echo $entry[0]['total'] > 0? (fnumber($entry[0]['total'])):'('.fnumber(abs($entry[0]['total'])).')' ?></td>
          </tr>
          <?php endforeach ?>
          <?php foreach($trial['result']['revenues'] as $entry): ?>
          <tr>
            <td class="uppercase"><?php echo $entry['Account']['name'] ?></td>
            <td class="text-right"></td>
            <td class="text-right"><?php echo $entry[0]['total'] > 0? (fnumber($entry[0]['total'])):'('.fnumber(abs($entry[0]['total'])).')' ?></td>
          </tr>
          <?php endforeach ?>
          <?php foreach($trial['result']['expenses'] as $entry): ?>
          <tr>
            <td class="uppercase"><?php echo $entry['Account']['name'] ?></td>
            <td class="text-right"><?php echo $entry[0]['total'] > 0? (fnumber($entry[0]['total'])):'('.fnumber(abs($entry[0]['total'])).')' ?></td>
            <td class="text-right"></td>
          </tr>
          <?php endforeach ?>
        </tbody>
        <tfoot>
          <tr>
            <th class="text-right">TOTAL</th>
            <th class="text-right"><?php echo $trial['debit'] > 0 ? (fnumber($trial['debit'])):'('+fnumber(abs($trial['debit']))+')'?></th>
            <th class="text-right"><?php echo $trial['credit'] > 0 ? (fnumber($trial['credit'])):'('+fnumber(abs($trial['credit']))+')'?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</body>
</html>



