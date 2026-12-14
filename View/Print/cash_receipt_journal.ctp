<!DOCTYPE html>
<html>
<head>
  <title>CASH RECEIPT JOURNAL</title>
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
          <div class="text-center" style="padding:5px 0px">CASH RECEIPT JOURNAL</div>
          <div class = "text-center"><?php echo $response['date']? $response['date'] : date("F j, Y"); ?></div>
        </div>

        <div class="col-md-12">
          <div class = "table-responsive">
            <table class = "table table-bordered table-hover center">
              <col>
              <col>
              <col>
              <colgroup span = "3"></colgroup>
              <colgroup span = "3"></colgroup>
                <tr>
                  <th rowspan = "3" class = "text-center">DATE</th>
                  <th rowspan = "3" class = "text-center">OR<br> NUMBER</th>
                  <th rowspan = "3" class = "text-center">PAYOR</th>
                  <th colspan = "<?php echo 1 + $response['account_counter']; ?>" class = "text-center w70px" scope = "colgroup">COLLECTIONS</th>
                  <th colspan = "3" class = "text-center w70px" scope = "colgroup">DEPOSITS</th>
                </tr>
                <tr>
                  <th colspan = "1" scope = "col" class = "text-center">DEBIT</th>
                  <th colspan = "<?php echo $response['account_counter']; ?>" scope = "col" class = "text-center">CREDIT</th>
                  <th colspan = "2" scope = "col" class = "text-center">DEBIT</th>
                  <th colspan = "1" scope = "col" class = "text-center">CREDIT</th>
                </tr>
                <tr>
                  <th scope = "col">Cash on Hand</th>
                  <?php if(!empty($response['real_codes'])) {foreach($response['real_codes'] as $codes) { ?>
                  <th>
                    <?php echo $codes['codes']; ?>
                  </th>
                  <?php } ?>
                  <th scope = "col">Cash in Bank - Rural Bank of Pura</th>
                  <th scope = "col">Cash in Bank - Bank of the Philippines</th>
                  <th scope = "col">Cash on Hand</th>
                </tr>

                <?php
                $y = 0;
                foreach($response['result'] as $entry) {
                ?>
                <tr>
                  <td><?php echo date('m/d/Y', strtotime($entry['date'])); ?></td>
                  <td class = "uppercase text-left"><?php echo $entry['code']; ?></td>
                  <td class = "uppercase text-left"><?php echo $entry['name']; ?></td>
                  <td class = "text-right"><?php echo number_format($entry['amount'], 2); ?></td>
                  <?php
                  $x = 0;
                  foreach($response['account_codes'] as $codes) {
                  ?>
                  <td  class = "text-right">
                      <?php echo $response['amounts'][$y][$x]['credit'] > 0 ? $response['amounts'][$y][$x]['credit'] : ''; ?>
                  </td>
                  <?php
                  $x = $x + 1;
                  } ?>
                  <td  class = "text-right"><?php echo $entry['bank_debit_pura'] > 0 ? number_format($entry['bank_debit_pura'],2) : ''; ?></td>
                  <td  class = "text-right"><?php echo $entry['bank_debit_land'] > 0 ? number_format($entry['bank_debit_land'],2) : ''; ?></td>
                  <td  class = "text-right"><?php echo $entry['bank_credit']  > 0 ? number_format($entry['bank_credit'], 2) : ''; ?></td>
                </tr>
                <?php $y = $y + 1; } }?>
                <tr>
                  <th colspan = "3"></th>
                  <th><?php echo number_format($response['collection_debit_total'], 2); ?> </th>
                  <?php
                  $x = 0;
                  foreach($response['account_codes'] as $codes) { ?>
                  <th  class = "text-right">
                    <?php echo number_format($response['collection_credit'][$x], 2); ?>
                  </th>
                  <?php
                  $x = $x + 1;
                  } ?>
                  <th  class = "text-right"><?php echo number_format($response['deposit_debit_pura'], 2); ?></th>
                  <th  class = "text-right"><?php echo number_format($response['deposit_debit_land'], 2); ?></th>
                  <th  class = "text-right"><?php echo number_format($response['deposit_credit'], 2); ?></th>
                </tr>
            </table>
          </div>
          <sup style="font-size:10px;color:gray">Date Printed: <?php echo date("l").", ".date("F j, Y, g:i a"); ?></sup>
        </div>
      </div>
    </div>

</body>
