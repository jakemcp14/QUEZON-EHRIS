<body style="border: 1px solid #ccc">
  <?php $output = '';?>
    
  <?php

    $output .='

      <table class="table" bordered="1">
        <tr>
          <th class="text-center">#</th>
          <th class="text-center">PB NO.</th>
          <th class="text-center">NAME OF MEMBERS</th>
          <th class="text-center">SHARE CAPITAL</th>
          <th class="text-center">PERCENT</th>
          <th class="text-center">DIVIDENDS</th>
          <th class="text-center">AMOUNT DUE</th>
        </tr>
    ';

    if(!empty($data)){

      $num = 0;

      foreach ($data as $key => $mydata) {
        
        $output .='
          <tr>
            <td style="width: 80px; padding-left: 30px;">'.($num += 1).'</td>
            <td style="mso-number-format:\@; width: 150px; padding-left: 50px;">'.$mydata['code'].'</td>
            <td style="width: 300px; padding-left: 100px;">'.(properCase($mydata['name'])).'</td>
            <td style="width: 150px;"> '.(fnumber($mydata['shareTotal'],2)).'</td>
            <td style="width: 150px; padding-left: 50px;">'.(fnumber($mydata['allPercent'],2)).'</td>
            <td style="width: 150px; padding-left: 40px;">'.(fnumber($mydata['allDividends'],2)).'</td>
            <td style="width: 150px; padding-left: 30px;">'.(fnumber($mydata['allDividends'],2)).'</td>
          </tr>
        ';

      }

      $output .='

        <tr>

          <td colspan = "3" style="padding-left: 30px;"><strong>TOTAL</strong></td>

          <td>'.(fnumber($allShare,2)).'</td>

          <td style="padding-left:  50px;">'.(fnumber($allPercent,2)).'</td>

          <td style="padding-left:  40px;">'.(fnumber($allDividends,2)).'</td>

          <td style="padding-left: 30px;">'.(fnumber($allDividends,2)).'</td>

        </tr>

      ';

    }


    $output .= '</table>';

    header("Content-Type: application/xls");

    header("Content-Disposition:attachment;filename=Dividends.xls");

    echo $output;

  ?>

</body>