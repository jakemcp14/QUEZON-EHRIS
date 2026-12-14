<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
    <?php
        $output .='
	        <table class="table" bordered="1">
	          <tr class="bg-primary">
              <th class="text-center w30px">#</th>
              <th class="text-center">MEMBER</th>
    					<th class="text-center">LOAN NUMBER</th>
    					<th class="text-center">REFERENCE NO.</th>
    					<th class="text-center">DATE</th>
              <th class="text-center">PRINCIPAL</th>
              <th class="text-center">INTEREST</th>
              <th class="text-center">PENALTY</th>
            </tr>
          

	        ';
        $ctr = 0;

        if(!empty($datas)){
          foreach ($datas as $data) { 
            $output .='
              <tr>
                <td>'.$ctr.'</td>
                <td>'.$data['full_name'].'</td>
                <td style="mso-number-format:\@">'.$data['code'].'</td>
                <td style="mso-number-format:\@">'.$data['or_number'].'</td>
                <td>'.fdate($data['date']).'</td>
                <td>'.fnumber($data['principal'],2).'</td>
                <td>'.fnumber($data['interest'],2).'</td>
                <td>'.fnumber($data['penalty'],2).'</td>
              </tr>
            ';
            $ctr +=1;
          }
        }
        
       
        $output .='

          <tr>

            <td colspan = "5"><strong>TOTAL</strong></td>

            <td class="text-right">'.fnumber($total[0][0]['principal'], 2).'</td>

            <td class="text-right">'.fnumber($total[0][0]['interest'], 2).'</td>

            <td class="text-right">'.fnumber($total[0][0]['penalty'], 2).'</td>

          </tr>

        ';

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=loan_payments.xls");
        echo $output;
    ?>
  </body>
		