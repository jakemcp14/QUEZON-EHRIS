<!DOCTYPE html>
<html>
<head>
  <title></title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>
  /*body { font-family: Times New Roman;}*/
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
          <th class="text-center"><br><strong><u>CASH DISBURSEMENT JOURNAL REPORT</u></strong></th>
        </tr>
        <tr>
          <th>&nbsp;</th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>  	  
    <div class="col-md-12">
     <table class="table table-bordered table-hover  center table-entries vcenter">
      <thead>
        <tr style="font-size: 11px" class="bg-primary">
          <th class="text-center w30px">#</th>
          <th class="text-center w100px">Transaction Date</th>
          <th class="text-center">Passbook No.</th>
          <th class="text-center">Name of Member/Client</th>
          <th class="text-center">CDV NO.</th>
          <th class="text-center">Cash</th>
          <th class="text-center">Share Capital</th>
          <th class="text-center">Savings Deposit</th>
          <th class="text-center">Special Savings Deposit</th>
          <th class="text-center">Interest On Special Savings Deposit</th>
          <th class="text-center">Member's Benefit and Other Funds Payable</th>
          <th class="text-center">Internet Cafe</th>
          
          <th class="text-center">Loan</th>
          <th class="text-center">Interest</th>
          <th class="text-center">Service Fee</th>
          <th class="text-center">Share Capital 1</th>
          <th class="text-center">Share Capital 2</th>
          <th class="text-center">Savings Deposit</th>
          
          <!-- <th class="text-center">Surcharges</th> -->
          <th class="text-center w250px"><u>SUNDRY</u></th>
          <th class="text-center"><u>DR</u></th>
          <th class="text-center"><u>CR</u></th>
         <!--  <th class="w120px"></th> -->
        </tr>
        <tr style="font-size: 11px">
          <th></th>
          <th></th>
         
          <th></th>
          <th></th>
          <th></th>
          <th style="color: red">CR</th>
          <th style="color: red">DR</th>
          <th style="color: red">DR</th>
          <th style="color: red">DR</th>
          <th style="color: red">DR</th>
          <th style="color: red">DR</th>
          <th style="color: red">DR</th>
          
          <th style="color: red"></th>
          <th style="color: red">CR</th>
          <th style="color: red">CR</th>
          <th style="color: red">CR</th>
          <th style="color: red">CR</th>
          <th style="color: red">CR</th>
          <!-- <th style="color: red">CR</th> -->
          
          <th>Particulars:</th>
          <th></th>
          <th></th>
         <!--  <th></th> -->
        </tr>
      </thead>

      <tbody>
      <?php $ctr = 0;
        $total_cash = 0;
        $total_share = 0;
        $total_saving = 0;
        $total_special = 0;
        $total_intspecial = 0;
        $total_inter = 0;
        $total_benefit = 0;
        $total_cafe = 0;
        $total_loan = 0;
        $total_interest = 0;
        $total_service = 0;
        $total_share1 = 0;
        $total_share2 = 0;
        $total_savingcred = 0;
        $total_deb = 0;
        $total_cred = 0;

        if(!empty($datas)){
        foreach($datas as $data): ?> 
        <tr style="font-size: 11px">
          <td><?php echo $ctr+=1 ?></td>
          <td><?php echo fdate($data['date'],'m/d/Y') ?></td>
          <td><?php echo $data['passbook'] ?></td>
          <td class="text-left"><?php echo $data['name'] ?></td>
          <td><?php echo $data['code_temp'] ?></td>
          <td><?php echo fnumber($data['cash'],2) ?></td>
          <td><?php echo fnumber($data['share'],2) ?></td>
          <td><?php echo fnumber($data['saving']['debit'],2) ?></td>
          <td><?php echo fnumber($data['special'],2) ?></td>
          <td><?php echo fnumber($data['intspecial'],2) ?></td>
          <td><?php echo fnumber($data['benefit'],2) ?></td>
          <td><?php echo fnumber($data['cafe'],2) ?></td>
          <td><?php echo fnumber($data['loan'],2) ?></td>
          <td><?php echo fnumber($data['interest'],2) ?></td>
          <td><?php echo fnumber($data['service'],2) ?></td>
          <?php if(!empty($data['final_share'])){ ?>
            <td><?php foreach ($data['final_share'] as $keys => $final_shares): ?><?php echo @$final_shares['loan_fee_id'] == 2 ? $final_shares['amount'] : '0.00'; ?><?php endforeach ?></td>
            <td><?php foreach ($data['final_share'] as $keys => $final_sharess): ?><?php echo @$final_sharess['loan_fee_id'] == 13 ? $final_sharess['amount'] : '0.00'; ?><?php endforeach ?></td>

          <?php }else { ?>
            <td></td>
            <td></td>
          <?php } ?>
          <td><?php echo fnumber($data['saving']['credit'],2) ?></td>

          <?php if(!empty($data['sundry'])){ ?>
            <td><?php foreach ($data['sundry'] as $key => $sundry_titles): ?><?php echo $sundry_titles?><br><?php endforeach ?></td>
            <?php }else { ?>
              <td></td>
            <?php } ?>
           <?php if(!empty($data['sundry_debit'])){ ?>
            <td><?php foreach ($data['sundry_debit'] as $key => $sundry_debits): ?><?php echo $sundry_debits['debit'] > 0 ? fnumber($sundry_debits['debit'],2)  : 0; ?><br><?php endforeach ?></td>
            <?php }else { ?>
              <td>0.00</td>
            <?php } ?>
            <?php if(!empty($data['sundry_credit'])){ ?>
            <td><?php foreach ($data['sundry_credit'] as $key => $sundry_credits): ?><?php echo $sundry_credits['credit'] > 0 ? fnumber($sundry_credits['credit'],2)  : 0;?><br><?php endforeach ?></td>
            <?php }else { ?>
              <td>0.00</td>
            <?php } ?>
        </tr>
        <?php endforeach ?>
      <?php } ?>
      </tbody>

      <tfoot>
        <tr style="font-size: 11px">
          <td class="text-right" colspan="5">TOTAL</td>
          <td><?php echo fnumber($total['totalcash'],2) ?></td>
          <td><?php echo fnumber($total['totalshare'],2) ?></td>
          <td><?php echo fnumber($total['totalsavings'],2) ?></td>
          <td><?php echo fnumber($total['totalspecial'],2) ?></td>
          <td><?php echo fnumber($total['totalinterestspecial'],2) ?></td>
          <td><?php echo fnumber($total['totalbene'],2) ?></td>
          <td><?php echo fnumber($total['totalinter'],2) ?></td>
          <td><?php echo fnumber($total['totalloans'],2) ?></td>
          <td><?php echo fnumber($total['totalinterest'],2) ?></td>
          <td><?php echo fnumber($total['totalservice'],2) ?></td>
          <td><?php echo fnumber($total['totalshare1'],2) ?></td>
          <td><?php echo fnumber($total['totalshare2'],2) ?></td>
          <td><?php echo fnumber($total['totalsavings1'],2) ?></td>
          <td></td>
          <td><?php echo fnumber($total['totaldebit'],2) ?></td>
          <td><?php echo fnumber($total['totalcredit'],2) ?></td>
        </tr>
      </tfoot>
      </table>
    </div>
  </div>
</body>
</html>    
    