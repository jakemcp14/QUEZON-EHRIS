<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
    <?php
        $output .='
            <table class="table" bordered="1">
            <tr>
              <th class="text-center w30px">#</th>
              <th class="text-center">Transaction Date</th>
              <th class="text-center" style="mso-number-format:\@">Passbook No.</th>
              <th class="text-center">Name of Member/Client</th>
              <th class="text-center" style="mso-number-format:\@">OR NO.</th>
              <th class="text-center">Cash</th>
              <th class="text-center">Share Capital</th>
              <th class="text-center">Savings Deposit</th>
              <th class="text-center">Special Savings Deposit</th>
              <th class="text-center">Members Benefit and Other Funds Payable</th>
              <th class="text-center">Internet Cafe</th>
              <th class="text-center">Loan</th>
              <th class="text-center">Interest</th>
              <th class="text-center">Fines/Surcharges</th>
              <th class="text-center">SUNDRY</th>
              <th class="text-center">DR</th>
              <th class="text-center">CR</th>
             </tr> 
             <tr>
              <th class="text-center"></th>
              <th class="text-center"></th>
              <th class="text-center"></th>
              <th class="text-center"></th>
              <th class="text-center"></th>
              <th style="color: red">DR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th style="color: red">CR</th>
              <th>Particulars:</th>
              <th class="text-center"></th>
              <th class="text-center"></th>
             </tr> 
            ';
        $ctr = 1;
        foreach ($datas as $data) { 
          if($data['visible'] != 0){
            $output .='
              <tr>
                <td>'.$ctr.'</td>
                <td>'.fdate($data['date'],'m/d/Y').'</td>
                <td style="mso-number-format:\@">'.$data['passbook'].'</td>
                <td>'.(($data['name'] == null ? $data['names'] : $data['name']).''.($data['full_names'] == null? '' : '/').''.($data['full_names'] == null ? '' : $data['full_names'])).'</td>
                <td style="mso-number-format:\@">'.$data['temp_code'].'</td>
                <td>'.fnumber($data['cash'],2).'</td>
                <td>'.fnumber($data['share'],2).'</td>
                <td>'.fnumber($data['saving'],2).'</td>
                <td>'.fnumber($data['special'],2).'</td>
                <td>'.fnumber($data['benefit'],2).'</td>
                <td>'.fnumber($data['cafe'],2).'</td>
                <td>'.fnumber($data['loan'],2).'</td>
                <td>'.fnumber($data['interest'],2).'</td>
                <td>'.fnumber($data['fines'],2).'</td>
                ';
                $sundry = '';
                foreach ($data['sundry'] as $key => $sundry_titles) {
                  $sundry = $sundry_titles.'<br>'.$sundry;
                }
                $output .='
                <td>'.@$sundry.'</td>
                ';
                $deb = '';
                foreach ($data['sundry_debit'] as $key => $sundry_debits) { 
                  $deb = (@$sundry_debits['debit'] > 0 ? fnumber($sundry_debits['debit'],2)  : 0).'<br>'.$deb;
                }
                $output .='
                <td>'.$deb.'</td>
                ';
                $cred = '';
                foreach ($data['sundry_credit'] as $key => $sundry_credits) {
                  $cred = (@$sundry_credits['credit'] > 0 ? fnumber($sundry_credits['credit'],2)  : 0).'<br>'.$cred;
                }
                $output .='
                <td>'.$cred.'</td>
                </tr>
              ';
          $ctr +=1;
        }
      }
      $output .='
        <tr>
          <td colspan="5"><strong>TOTAL</strong></td>
          <td>'.fnumber($total['totalcash'],2).'</td>
          <td>'.fnumber($total['totashare'],2).'</td>
          <td>'.fnumber($total['totalsavings'],2).'</td>
          <td>'.fnumber($total['totalspecial'],2).'</td>
          <td>'.fnumber($total['totalbene'],2).'</td>
          <td>'.fnumber($total['totalinter'],2).'</td>
          <td>'.fnumber($total['totalloans'],2).'</td>
          <td>'.fnumber($total['totalinterest'],2).'</td>
          <td>'.fnumber($total['totalfines'],2).'</td>
          <td></td>
          <td>'.fnumber($total['totaldebit'],2).'</td>
          <td>'.fnumber($total['totalcredit'],2).'</td>
        </tr>
      ';
      $output .= '</table>';
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=cash_receipt.xls");
      echo $output;
    ?>
  </body>
		