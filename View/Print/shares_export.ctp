<body style="border: 1px solid #ccc">
  <?php $output = '';?>
    
  <?php

    $output .='

      <table class="table" bordered="1">
        <tr>
          <td class="text-center w30px">#</td>
          <th class="text-center w150px">ID NUMBER</th>
          <th class="text-center">NAME</th>
          <th class="text-center w100px">PERCENT</th>
          <th class="text-center w150px">SHARE CAPITAL</th>
          <th class="w80px"></th>
        </tr> 
    ';
    if(!empty($datas)){

      $num = 0;

      $totolRec = 0; 

      $totolPaid = 0;

      foreach ($datas as $key => $share) {
        
        $output .='
          <tr>
            <td style="width: 100px; padding-left: px;">'.($num += 1).'</td>
            <td style="mso-number-format:\@; width: 200px; padding-left: 50px;">'.$share['code'].'</td>
            <td style="width: 400px; padding-left: 200px;">'.(properCase($share['full_name'])).'</td>
            <td style="width: 300px; padding-left: 100px;">'.(fnumber($share['percent'],2)).'</td>
            <td style="width: 300px; padding-left: 100px;">'.(fnumber($share['shares'],2)).'</td>
          </tr>
        ';

      }

      $output .='
        <tr>
          <td colspan = "4">TOTAL</td>
          <td>'.(fnumber($totalShares,2)).'</td>
        </tr>
      ';
    }


    $output .= '</table>';

    header("Content-Type: application/xls");

    header("Content-Disposition:attachment;filename=ShareCapital.xls");

    echo $output;

  ?>

</body>