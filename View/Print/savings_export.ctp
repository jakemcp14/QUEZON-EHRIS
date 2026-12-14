<body style="border: 1px solid #ccc">
  <center>
  <?php $output = '';?>
    
  <?php

    $output .='

      <table class="table" bordered="1">
        <tr>
          <th class="text-center">#</th>
          <th class="text-center">PASSBOOK NUMBER</th>
          <th class="text-center">NAME</th>
          <th class="w150px text-center">BALANCE</th>
        </tr>
    ';

    if(!empty($data)){

      $num = 0;

      $totolRec = 0; 

      $totolPaid = 0;

      foreach ($data as $key => $saving) {
        
        $output .='
          <tr>
            <td style="width: 100px; padding-left: 20px;">'.($num += 1).'</td>
            <td style="mso-number-format:\@; width: 300px; padding-left: 80px;">'.$saving['code'].'</td>
            <td style="width: 300px; padding-left: 50px;">'.(properCase($saving['name'])).'</td>
            <td style="width: 300px; padding-left: 180px;">'.(fnumber($saving['amount'],2)).'</td>
          </tr>
        ';

      }

      $output .='

        <tr>

          <td colspan = "3"><strong>TOTAL</strong></td>

          <td style="width: 300px; padding-left: 180px;">'.(fnumber($total,2)).'</td>

        </tr>

      ';

    }


    $output .= '</table>';

    header("Content-Type: application/xls");

    header("Content-Disposition:attachment;filename=SavingsDeposit.xls");

    echo $output;

  ?>
  </center>

</body>