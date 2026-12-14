<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
    <?php
        $output .='
            <table class="table" bordered="1">
              <tr>
              <th>#</th>
              <th style="mso-number-format:\@">PASSBOOK NUMBER</th>
              <th class="col-md-3">NAME OF BORROWER</th>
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

        ';
        $ctr = 1;
        foreach ($loans as $loan) {
          $output .='
            <tr>
              <td>'.$ctr.'</td>
              <td style="mso-number-format:\@">'.$loan['codes'].'</td>
              <td>'.$loan['full_name'].''.($loan['full_names'] != null?'/':'').''.$loan['full_names'].'</td>
              <td>'.$loan['address'].'</td>
              <td>'.$loan['name'].'</td>
              <td>'.fnumber($loan['amount'],2).'</td>
              <td>'.fdate($loan['date_approved'],'m/d/Y').'</td>
              <td>'.fdate($loan['due_date'],'m/d/Y').'</td>
              <td>'.$loan['months'].'</td>
              <td>'.(@$loan['loan_date'] != null ? fdate(@$loan['loan_date'],'m/d/Y') : "").'</td>
              <td>'.fnumber($loan['new_amount']).'</td>
              <td>'.($loan['aging']<=0 ? fnumber($loan['new_amount']):'-').'</td>
              <td>'.(($loan['aging']>=1 && $loan['aging']<=30) ? fnumber($loan['new_amount']):'-').'</td>
              <td>'.(($loan['aging']>=31 && $loan['aging']<=90) ? fnumber($loan['new_amount']): '-').'</td>
              <td>'.(($loan['aging']>=91 && $loan['aging']<=180) ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['aging']>=181 && $loan['aging']<=360) ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['aging']>=361 && $loan['aging']<=1080) ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['aging']>=1081 && $loan['aging']<=1440)  ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['aging']>=1441 && $loan['aging']<=2160) ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['aging']>=2161 && $loan['aging']<=2880) ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['aging']>=2881) ? fnumber($loan['new_amount']) : '-').'</td>
              <td>'.(($loan['shares'] > 0) ? fnumber($loan['shares']) : '-').'</td>
              <td>'.(($loan['savings'] >0) ? fnumber($loan['savings']) : '-').'</td>
              <td>'.@$loan['comaker'].'</td>
              <td>'.fnumber($loan['dateLp'],0).'</td>
              <td>'.($loan['totalDueDays'] > 0 ? fnumber(abs($loan['totalDueDays']/30),0) : '0').'</td>
            </tr>
            
          ';
          
        

        
          $ctr +=1;
        }
        if(!empty($loans)){
          $output .='
          <tr>
            <th class="text-left" colspan="5"><strong>TOTAL</strong></th>
            <th class="text-right">'.($totals['amount'] > 0 ? fnumber($totals['amount'],2) :"-").'</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th class="text-right">'.fnumber($totals['balance'],2).'</th>
            <th class="text-right">'.fnumber($totals['current'],2).'</th>
            <th class="text-right">'.fnumber($totals['two'],2).'</th>
            <th class="text-right">'.fnumber($totals['three'],2).'</th>
            <th class="text-right">'.fnumber($totals['four'],2).'</th>
            <th class="text-right">'.fnumber($totals['five'],2).'</th>
            <th class="text-right">'.fnumber($totals['six'],2).'</th>
            <th class="text-right">'.fnumber($totals['seven'],2).'</th>
            <th class="text-right">'.fnumber($totals['eight'],2).'</th>
            <th class="text-right">'.fnumber($totals['nine'],2).'</th>
            <th class="text-right">'.fnumber($totals['ten'],2).'</th>
            <th class="text-right">'.fnumber($totals['share'],2).'</th>
            <th class="text-right">'.fnumber($totals['savings'],2).'</th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
          ';
        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=agings.xls");
        echo $output;
    ?>
  </body>
		