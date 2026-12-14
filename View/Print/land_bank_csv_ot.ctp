<body style="border: 1px solid #ccc">
<?php $output='';?>
  <?php
    $output .='
      <table class="table" bordered="1">
        <thead>
          <tr>
            <th class="text-center"> ACCOUNT NUMBER </th>
            <th class="text-center"> ACCOUNT NAME </th>
            <th class="text-center"> AMOUNT </th>
          </tr>
        </thead>
      ';
      $ctr = 0;
      if(!empty($data['PayrollRecord']['PayrollRecordSub'])){

        $amount = 0;

        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $value) { 

          $first = $value['net_income'] / 2;

          $first = round($first,2);
          
          $second = floatval($value['net_income'] - $first);

          $second = round($second,2);

          $amount += $first;

          $ctr += 1;

          $output .='
            <tr>
              <td style="mso-number-format:\@">'.@$value['Employee']['BankAccount']['account_number'].'</td>
              <td>'.@$value['Employee']['BankAccount']['account_name'].'</td>
              <td class = "text-right">'.fnumber($value['net_income'],2).'</td>
            </tr>
          ';

        }

        $output .='
          <tr>
            <td colspan = "2">GRAND TOTAL</td>
            <td class = "text-right">'.fnumber($value['net_income'],2).'</td>
          </tr>
        ';

      }

      $output .= '</table>';
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=landbank.xls");
      echo $output;
  ?>
</body>
    
