<body style="border: 1px solid #ccc">
  <?php $output = '';?>
    
  <?php

    $output .='

      <table class="table" bordered="1">
        <tr>
          <th class="text-center">#</th>
          <th class="text-center">PB NO. </th>
          <th class="text-center">LOAN NUMBER </th>
          <th class="text-center">NAME</th>
          <th class="text-center">AMOUNT </th>
          <th class="text-center">BALANCE </th>
          <th class="text-center">DUE DATE </th>
          <th class="text-center">PAST DUE DAY(S) </th>
        </tr>
    ';
    if(!empty($data)){

      $num = 0;

      $totolRec = 0; 

      $totolPaid = 0;

      $total = 0;

      $totals = 0;

      foreach ($data as $key => $dat) {
        
        $output .='
          <tr>
            <td style="width: 100px;">'.($num += 1).'</td>
            <td style="mso-number-format:\@; width: 150px;">'.$dat['pb_no'].'</td>
            <td style="mso-number-format:\@; width: 200px;">'.$dat['code'].'</td>
            <td style="width: 350px; padding-left: 50px;">'.(properCase($dat['name'])).'</td>
            <td style="width: 250px; padding-left: 50px">'.(fnumber($dat['amount'],2)).'</td>
            <td style="width: 250px; padding-left: 50px;">'.(fnumber($dat['balance'],2)).'</td>
            <td style="width: 300px; padding-left: 50px;">'.(fdate($dat['dueDate'],'m/d/Y')).'</td>
            <td style="width: 200px; padding-left: 20px">'.$dat['totalDays'].'</td>
          </tr>
        ';

      $total += $dat['amount'];

      $totals += $dat['balance'];

      }

    }

    $output .='

          <tr>

            <td colspan = "4"><strong>TOTAL</strong></td>

            <td class="text-right" style="width: 300px; padding-left: 50px">'.fnumber(@$total).'</td>

            <td class="text-right" style="width: 300px; padding-left: 50px">'.fnumber(@$totals).'</td>

          </tr>

        ';


    $output .= '</table>';

    header("Content-Type: application/xls");

    header("Content-Disposition:attachment;filename=PaymentNotification.xls");

    echo $output;

  ?>

</body>