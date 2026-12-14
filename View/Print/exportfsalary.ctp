<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
      $output .='
        <table class="table" bordered="1">
          <thead>
            <tr class="bg-info">
              <td class="text-center" colspan="13">Republic of the Philippines</td>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">National Library of the Philippines</th>
            </tr>
            <tr class="bg-info">
              <td class="text-center" colspan="13">T.M. Kalaw St., Ermita</td>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">GENERAL PAYROLL INFORMATION</th>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">COMPUTATION OF FIRST SALARY</th>
            </tr>
            <tr>
              <th class="text-center" rowspan="2"> NO. </th>
              <th class="text-center" rowspan="2"> NAME OF EMPLOYEE </th>
              <th class="text-center" rowspan="2"> EMPLOYEE NO. </th>
              <th class="text-center" rowspan="2"> AMOUNT </th>
              <th class="text-center" colspan="4"> DEDUCTION </th>
              <th class="text-center" rowspan="2"> AMOUNT </th>
            </tr>
            <tr>
              <th class="text-center"> Life  & Retirement </th>
              <th class="text-center"> Philhealth </th>
              <th class="text-center"> Tax </th>
              <th class="text-center"> Pag-ibig </th>
            </tr>
          </thead>

      ';


      if(!empty($data)){

        
        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $datas) {

          $output .='
            <tr>
              <td class = "text-center">'.($key + 1).'</td>
              <td class = "text-left">'.$datas['full_name'].'</td>
              <td class = "text-left" style="mso-number-format:\@">'.$datas['employeeNumber'].'</td>
              <td class = "text-right">'.fnumber($datas['rate_per_month'],2).'</td>
              <td class = "text-right">'.fnumber($datas['gsis'],2).'</td>
              <td class = "text-right">'.fnumber($datas['philhealth'],2).'</td>
              <td class = "text-right">'.fnumber($datas['tax'],2).'</td>
              <td class = "text-right">'.fnumber($datas['pag_ibig'],2).'</td>
              <td class = "text-right">'.fnumber($datas['net_income'],2).'</td>
            </tr>
            
          ';

        }

        $output .='
          <tr>
            <td class = "text-center" colspan = "3">TOTAL</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['gross'],2).'</td>
            <td class = "text-right">'.fnumber($total['gsis'],2).'</td>
            <td class = "text-right">'.fnumber($total['philhealth'],2).'</td>
            <td class = "text-right">'.fnumber($total['tax'],2).'</td>
            <td class = "text-right">'.fnumber($total['pag_ibig'],2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['net'],2).'</td>    
          </tr>
          
        ';

      }

      $output .= '</table>';
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=General Payroll - First/Last Salary.xls");
      echo $output;
    ?>
  </body>
    