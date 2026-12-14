<body style="border: 1px solid #ccc">
  <?php $output = '';?>
    
  <?php

    $count = count($types);

    $output .='

      <table class="table" bordered="1">
        <tr>
          <th rowspan="2" class="text-center">#</th>
          <th rowspan="2" class="text-center">PB NO.</th>
          <th rowspan="2" class="text-center">NAME OF MEMBERS</th>
          <th class="text-center uppercase" colspan='.$count.'>Interest paid on the ff.</th>
          <th rowspan="2" class="text-center">TOTAL</th>
          <th rowspan="2" class="text-center">x PER UNIT <br>PATRONAGE</th>
          <th rowspan="2" class="text-center">PATRONAGE <br>REFUND</th>
          <th rowspan="2" class="text-center">AMOUNT <br>DUE</th>
        </tr>
        <tr>
    ';

    foreach ($types as $type){

      $output .='  

        <th class="uppercase text-center">'.$type['name'].'</th>';

    }

    $output .='    

      </tr>

    ';

    if(!empty($members)){

      $num = 0;

      $total_patro = 0;

      foreach ($members as $key => $member) {
        
        $output .='
          <tr>
            <td>'.($num += 1).'</td>
            <td style="mso-number-format:\@">'.$member['code'].'</td>
            <td>'.(properCase($member['full_name'])).'</td>';

            foreach ($types as $type){
              $output .='  

              <th class="uppercase text-center">'.(@$member[$type['name']] > 0 ? fnumber($member[$type['name']]) : '-').'</th>';

            }
        $output .='
            <td>'.(@$member['total_paid_interest'] > 0 ? fnumber($member['total_paid_interest']) : '-').'</td>
            <td>'.(fnumber($per_unit,4)).'</td>
            <td>'.(@$member['total_paid_interest'] > 0 ? fnumber($member['total_paid_interest'] * $per_unit) : '-').'</td>
            <td>'.(@$member['total_paid_interest'] > 0 ? fnumber($member['total_paid_interest'] * $per_unit) : '-').'</td>
          </tr>
        ';

        if (@$member['total_paid_interest'] > 0 ) {

          $total_patro += $member['total_paid_interest'] * $per_unit;

        }

      }

      $output .='

        <tr>

          <td colspan = '.(count($types) + 3).'><strong>TOTAL</strong></td>

          <td>'.(fnumber($total,2)).'</td>

          <td></td>

          <td>'.(fnumber($total_patro,2)).'</td>

          <td>'.(fnumber($total_patro,2)).'</td>

        </tr>

      ';

    }


    $output .= '</table>';

    header("Content-Type: application/xls");

    header("Content-Disposition:attachment;filename=Patronage.xls");

    echo $output;

  ?>

</body>