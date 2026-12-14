<!DOCTYPE html>
<html>
<head>
  <title>Payment Notifications Report</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<style>
  
   #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:70%;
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
          <th class="text-center"><br><strong><u>PAYMENT NOTIFICATIONS</u></strong></th>
        </tr>
        <tr>
          <th>&nbsp;&nbsp;</th>
        </tr>
        <tr >
          <th class="text-center"><?php echo fdate($date,'F d, Y') ?></th>
        </tr>
        <tr>
          <th>&nbsp;&nbsp;</th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>

    <div class="col-md-12">
      <table class="table table-striped center">
        <thead>
          <tr class="bg-primary">
            <th class="w30px">#</th>
            <th class="text-center">PB NO. </th>
            <th class="text-center">LOAN NUMBER </th>
            <th class="text-center">NAME</th>
            <th class="text-center">AMOUNT </th>
            <th class="text-center">BALANCE </th>
            <th class="text-center">DUE DATE </th>
            <th class="text-center">PAST DUE DAY(S) </th>
          </tr>
        </thead>
        <tbody>
          <?php $ctr = 0; $total = 0; $totals = 0; if (!empty($data) ) { foreach($data as $dat): ?>
          <tr>
            <td><?php echo $ctr +=1; ?></td>
            <td><?php echo $dat['pb_no'] ?></td>
            <td><?php echo $dat['code'] ?></td>
            <td class="uppercase text-left"><?php echo $dat['name'] ?></td>
            <td class="text-right"><?php echo number_format($dat['amount'],2); $total += $dat['amount']?></td>
            <td class="text-right"><?php echo number_format($dat['balance'],2); $totals += $dat['balance'] ?></td>
            <td class="text-right"><?php echo date('m/d/Y',strtotime($dat['dueDate'])) ?></td>
            <td class="text-right"><?php echo $dat['totalDays'] ?></td>
          </tr>
          <?php endforeach; } ?>
          <?php if (empty($data)) { ?>
            <tr>
              <td colspan="8">No data available.</td>
            </tr>
          <?php } ?>
        </tbody>
        <tr>
              <th class="text-left bottom-" colspan="4">TOTAL</th>
              <th class="text-right bottom-"><?php echo fnumber($total);?></th>
              <th class="text-right bottom-"><?php echo fnumber($totals);?></th>
            </tr>
      </table>
    </div>
  </div>
</body>
</html>



