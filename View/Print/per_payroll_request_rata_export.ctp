<body style="border: 1px solid #ccc">
<?php $output='';?>
    
<?php
    $output .='

    <table class="table" bordered="1">
      <thead>
        <tr>
          <th class="text-center"> NO. </th>
          <th class="text-center"> NAME OF EMPLOYEE </th>
          <th class="text-center"> POSITION </th> 
          <th class="text-center"> MONTHLY<br>SALARY </th>
          <th class="text-center"> REPRESENTATION<br>ALLOWANCE </th>
          <th class="text-center"> DEDUCTIONS </th>
          <th class="text-center"> TOTAL </th>
          <th class="text-center"> TRANSPORTATION<br>ALLOWANCE </th>
          <th class="text-center"> DEDUCTIONS </th>
          <th class="text-center"> TOTAL </th>
          <th class="text-center"> NET AMOUNT </th>
        </tr>
      </thead>
      <tbody>

    ';

    $ctr = 0;

    if(!empty($data['PayrollRecord']['PayrollRecordSub'])){

      foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $datas) {

        $output .='
          <tr>
            <td>'.($key + 1).'</td>
            <td>'.$datas['full_name'].'</td>
            <td>'.$datas['position'].'</td>
            <td class = "text-right">'.($datas['rate_per_month'] > 0 ? fnumber($datas['rate_per_month'],2) : '-').'</td>
            <td class = "text-right">'.($datas['allowances'] > 0 ? fnumber($datas['allowances'],2) : '-').'</td>
            <td class = "text-right">'.($datas['deduction'] > 0 ? fnumber($datas['deduction'],2) : '-').'</td>
            <td class = "text-right">'.($datas['total'] > 0 ? fnumber($datas['total'],2) : '-').'</td>
            <td class = "text-right">'.($datas['allowance_2'] > 0 ? fnumber($datas['allowance_2'],2) : '-').'</td>
            <td class = "text-right">'.($datas['deduction_2'] > 0 ? fnumber($datas['deduction_2'],2) : '-').'</td>
            <td class = "text-right">'.($datas['total2'] > 0 ? fnumber($datas['total2'],2) : '-').'</td>
            <td class = "text-right">'.($datas['net_income'] > 0 ? fnumber($datas['net_income'],2) : '-').'</td>
          </tr>
          
        ';
        
      }

      $output .='
        <tr>
          <td colspan = "3">'.($key + 1).'</td>
          <td class = "text-right">'.($data['PayrollRecord']['gross'] > 0 ? fnumber($data['PayrollRecord']['gross'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['allowance'] > 0 ? fnumber($data['PayrollRecord']['allowance'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['deduction'] > 0 ? fnumber($data['PayrollRecord']['deduction'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['total'] > 0 ? fnumber($data['PayrollRecord']['total'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['allowance_2'] > 0 ? fnumber($data['PayrollRecord']['allowance_2'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['deduction_2'] > 0 ? fnumber($data['PayrollRecord']['deduction_2'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['total2'] > 0 ? fnumber($data['PayrollRecord']['total2'],2) : '-').'</td>
          <td class = "text-right">'.($data['PayrollRecord']['net'] > 0 ? fnumber($data['PayrollRecord']['net'],2) : '-').'</td>
        </tr>
        
      ';

    }

    $output .= '</table>';
    header("Content-Type: application/xls");
    header("Content-Disposition:attachment;filename=Payroll Generation - RATA.xls");
    echo $output;
  ?>
</body>
    