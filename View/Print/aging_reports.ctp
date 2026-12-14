<!DOCTYPE html>
<html>
  <head>
    <title class="text-capitalize">Loans</title>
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
                <th class="text-center"><br><strong><u>AGING REPORT</u></strong></th>
              </tr>
              <tr>
                <th>&nbsp;&nbsp;</th>
              </tr>
            </table>
            <table style="width: 35%;float: right;">

            </table>
          </div>
          <div class="col-md-12">
            <table class="table table-bordered table-striped shares-table center table-condensed content-loader">
              <thead>
                <tr class="bg-primary">
                  <th>#</th>
                  <th>PASSBOOK NUMBER</th>
                  <th>NAME OF BORROWER</th>
                  <th>ADDRESS</th>
                  <th>LOAN TYPE</th>
                  <th>LOAN AMOUNT</th>
                  <th>DATE GRANTED</th>
                  <th>DUE DATE</th>
                  <th>TERM</th>
                  <th>DATE LAST PAID</th>
                  <th>BALANCE</th>
                  <th>CURRENT</th>
                  <th>1-30Days</th>
                  <th>31-90Days</th>
                  <th>91-180Days</th>
                  <th>181-360Days</th>
                  <th> 361-1080Days</th>
                  <th>1081-1440Days</th>
                  <th>1441-2160Days</th>
                  <th>2161-2880Days</th>
                  <th>2880-3600up</th>
                  <th>TOTAL SHARE CAPITAL</th>
                  <th>SAVINGS DEPOSIT</th>
                  <th>CO-MAKER</th>
                  <th>NO. OF MONTHS (LP)</th>
                  <th>NO. OF MONTHS (DD)</th> 
                </tr>
              </thead>
              <tbody>
                <?php
                  $ctr = 0;
                  foreach ($loans as $loan) { 
                ?>
                  <tr>
                    <td><?php  echo $ctr+=1?></td>
                    <td><?php  echo $loan['codes']?></td>
                    <td class="uppercase text-left"><?php  echo $loan['full_name']?><?php echo $loan['full_names'] != null?'/':'' ?><?php echo $loan['full_names'] ?></td>
                    <td class="uppercase text-left"><?php  echo $loan['address']?></td>
                    <td class="uppercase text-left"><?php  echo $loan['name']?></td>
                    <td class="text-right"><?php  echo fnumber($loan['amount'])?></td>
                    <td class="uppercase"><?php  echo fdate($loan['date_approved'],'m/d/Y')?></td>
                    <td class="uppercase"><?php  echo fdate($loan['due_date'],'m/d/Y')?></td>
                    <td class="uppercase text-left"><?php  echo $loan['months'] ?></td>
                    <!-- <td class="text-right"><?php  echo fdate($loan['lps'],'m/d/Y')?></td> -->
                    <td class="text-right"><?php  echo fdate($loan['loan_date'],'m/d/Y')?></td>
                    <td class="text-right"><?php  echo fnumber($loan['new_amount'])?></td>
                    <td class="text-right"><?php  if ($loan['aging']<=0) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=1 && $loan['aging']<=30) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=31 && $loan['aging']<=90) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=91 && $loan['aging']<=180) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=181 && $loan['aging']<=360) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=361 && $loan['aging']<=1080) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=1081 && $loan['aging']<=1440) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=1441 && $loan['aging']<=2160) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=2161 && $loan['aging']<=2880) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  if ($loan['aging']>=2881) { echo fnumber($loan['new_amount']); } else { echo '-'; } ?></td>
                    <td class="text-right"><?php  echo fnumber($loan['shares'])?></td>
                    <td class="text-right"><?php  echo fnumber($loan['savings'])?></td>
                    <td class="uppercase text-center"><?php  echo @$loan['comaker']?></td>
                    <td class="text-center"><?php  echo fnumber($loan['dateLp'],0) ?></td>
                    <td class="text-center"><?php  echo $loan['totalDueDays'] > 0 ? fnumber(abs($loan['totalDueDays']/30),0) : 0 ?></td>
                  </tr>
                <?php } ?>
                <?php if (empty($loans)) {?>               
                  <tr>
                    <td colspan="27">No data available.</td>
                  </tr>
                <?php }else{  ?>
                  <tr>
                    <th class="text-left" colspan="5">TOTAL</th>
                    <th class="text-right"><?php  echo $totals['amount'] > 0 ? fnumber($totals['amount'],2) : '-'?></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th class="text-right"><?php  echo $totals['balance'] > 0 ? fnumber($totals['balance'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['current'] > 0 ? fnumber($totals['current'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['two'] > 0 ? fnumber($totals['two'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['three'] > 0 ? fnumber($totals['three'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['four'] > 0 ? fnumber($totals['four'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['five'] > 0 ? fnumber($totals['five'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['six'] > 0 ? fnumber($totals['six']) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['seven'] > 0 ? fnumber($totals['seven'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['eight'] > 0 ? fnumber($totals['eight'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['nine'] > 0 ? fnumber($totals['nine'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['ten'] > 0 ? fnumber($totals['ten'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['share'] > 0 ? fnumber($totals['share'],2) : '-'?></th>
                    <th class="text-right"><?php  echo $totals['savings'] > 0 ? fnumber($totals['savings'],2) : '-'?></th>
                    <th></th>
                    <th></th>
                    <th></th>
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
