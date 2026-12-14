<!DOCTYPE html>
<html>
<head>
  <title>CASH DISBURSEMENTS JOURNAL</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>
    .shares-table {
      font-size: 11px;
    }
  </style>
</head>
<body>
    <div class = "container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="text-center" style=""><?php echo $response['company']; ?></div>
          <div class="text-center" style="padding:5px 0px">CASH DISBURSEMENTS JOURNAL</div>
          <div class = "text-center"><?php echo $response['date']? $response['date'] : date("F j, Y"); ?></div>
        </div>

        <div class="col-md-12">
          <div class = "table-responsive">
            <table class = "table table-bordered table-hover center">
              <!--<col>-->
              <col>
              <col>
              <col>
              <colgroup span = "3"></colgroup>
              <colgroup span = "3"></colgroup>
                <tr>
                  <!--<th rowspan = "3" class = "text-center">#</th>-->
                  <th rowspan = "2" class = "text-center">DATE</th>
                  <th rowspan = "2" class = "align-left">OR<br> NUMBER</th>
                  <th rowspan = "2" class = "text-center">PAYOR</th>
                  <th colspan = "<?php echo $response['account_counter']; ?>" class = "text-center w70px" scope = "colgroup">CREDIT</th>
                  <th colspan = "<?php echo $response['account_counter_debit']; ?>" class = "text-center w70px" scope = "colgroup">DEBIT</th>
                </tr>
                <tr>
                  <?php if(!empty($response['real_codes'])) {foreach($response['real_codes'] as $codes) { ?>
                  <th scope = "col">
                    <?php echo $codes['codes']; ?>
                  </th>
                  <?php } }?>
                  <?php if(!empty($response['real_codes_debit'])) {foreach($response['real_codes_debit'] as $codes) { ?>
                  <th scope = "col">
                    <?php echo $codes['codes']; ?>
                  </th>
                  <?php } }?>
                </tr>
                <?php
                $y = 0;
                foreach($response['result'] as $entry) { 
                ?>
                <tr>
                  <td><?php echo date('m/d/Y', strtotime($entry['date'])); ?></td>
                  <td class = "uppercase text-left"><?php echo $entry['code']; ?></td>
                  <td class = "uppercase text-left"><?php echo $entry['name']; ?></td>
                  <?php 
                  $x = 0;
                  foreach($response['account_codes'] as $codes) { ?>
                  <td class = "text-right">
                      <?php echo $response['amounts'][$y][$x]['credit'] > 0 ? number_format($response['amounts'][$y][$x]['credit'],2) : ''; ?>
                  </td>
                  <?php 
                  $x = $x + 1;
                  } ?>
                  <?php 
                  $x = 0;
                  foreach($response['account_codes_debit'] as $codes) { ?>
                  <td class = "text-right">
                    <?php echo $response['amount_debit'][$y][$x]['debit'] > 0 ? number_format($response['amount_debit'][$y][$x]['debit'],2) : ''; ?>
                  </td>
                  <?php
                  $x = $x + 1;
                  } ?>
                </tr>
                <?php
                $y = $y + 1;
                } ?>
                
                <tr>
                <th colspan = "3"></th>
                <?php 
                $x = 0;
                foreach($response['account_codes'] as $codes) { ?>
                <th class = "text-right">
                  <?php echo number_format($response['total_credit'][$x], 2); ?>
                </th>
                <?php
                $x = $x + 1;
                } ?>
                <?php 
                $x = 0;
                foreach($response['account_codes_debit'] as $codes) { ?>
                <th class = "text-right">
                  <?php echo number_format($response['total_debit'][$x], 2); ?>
                </th>
                <?php
                $x = $x + 1;
                } ?>
                </tr>
            </table>
          </div>
          <sup style="font-size:10px;color:gray">Date Printed: <?php echo date("l").", ".date("F j, Y, g:i a"); ?></sup>
        </div>
      </div>
    </div>

</body>
