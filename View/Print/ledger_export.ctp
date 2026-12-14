<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
    <?php
        $output .='
            <table class="table" bordered="1">
              <tr>
                <th class="text-center" style="width: 15%">DATE</th>
                <th class="text-center" style="width: 15%">REF NO</th>
                <th class="text-center" style="width: 40%">PARTICULARS</th>
                <th class="text-center" style="width: 40%">SUBSIDIARY</th>
                <th class="text-center" style="width: 15%">DEBIT</th>
                <th class="text-center" style="width: 15%">CREDIT</th>
              </tr>
        ';
        $ctr = 1;
        if(!empty($tmpData)){
          foreach ($tmpData as $datas) {
            $output .='
              <tr>
                <td class="uppercase">'.fdate($datas['date'],'m/d/Y').'</td>
                <td class="uppercase">'.$datas['code'].'</td>
                <td class="uppercase">'.$datas['explanation'].'</td>
                <td class="uppercase">'.$datas['full_name'].'</td>
                <td>'.($datas['debit'] > 0 ? fnumber($datas['debit'],'2') : "-").'</td>
                <td>'.($datas['credit'] > 0 ? fnumber($datas['credit'],'2') : "-").'</td>

              </tr>
              
            ';
          
            $ctr +=1;
          }
        }
        if(!empty($datas)){
          $output .='
          <tr>
            <th class="text-left" colspan="4">TOTAL</th>
            <th class="text-right">'.($total['debit_total'] > 0 ? fnumber($total['debit_total'],2) :"-").'</th>
            <th class="text-right">'.($total['credit_total'] > 0 ? fnumber($total['credit_total'],2) :"-").'</th>

          </tr>
          ';
        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=agings.xls");
        echo $output;
    ?>
  </body>
		