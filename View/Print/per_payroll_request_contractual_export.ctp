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
              <td class="text-center" colspan="13">T.M. Kalaw St., Ermita, Manila</td>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">GENERAL PAYROLL INFORMATION</th>
            </tr>
            <tr class="bg-info">
              <th class="text-center" colspan="13">'.$title.'</th>
            </tr>
            <tr>
              <th class="text-center" rowspan="2"> NO. </th>
              <th class="text-center" rowspan="2"> NAME </th>
              <th class="text-center" rowspan="2"> POSITION </th>
              <th class="text-center" rowspan="2"> ORS NO. </th>
              <th class="text-center" rowspan="2"> Daily/ Monthly Rate </th>
              <th class="text-center" rowspan="2"> No. of Days </th>
              <th class="text-center" rowspan="2"> Earned for the Period </th>
              <th class="text-center" colspan="8"> DEDUCTIONS </th>
              <th class="text-center" rowspan="2"> Net Amount Due </th>
              <th class="text-center" colspan="2"> Remarks </th>
            </tr>
            <tr>
              <th class="text-center"> No. of hrs. </th>
              <th class="text-center"> Amount </th>
              <th class="text-center"> No. of mins. </th>
              <th class="text-center"> Amount </th>
              <th class="text-center"> TOTAL </th>
              <th class="text-center"> </th>
              <th class="text-center"> 1% Percentage Tax </th>
              <th class="text-center"> </th>
              <th class="text-center"> </th>
              <th class="text-center"></th>
            </tr>
          </thead>

      ';


      if(!empty($data['PayrollRecord']['PayrollRecordSub'] )){

        foreach ($data['PayrollRecord']['PayrollRecordSub'] as $key => $datas) {

          $output .='
            <tr>
              <td class = "text-center">'.($key + 1).'</td>
              <td class = "text-left">'.$datas['full_name'].'</td>
              <td class = "text-left">'.$datas['position'].'</td>
              <td class = "text-center">'.$datas['ors_no'].'</td>
              <td class = "text-right">'.fnumber($datas['rate_per_day'],2).'</td>
              <td class = "text-right">'.fnumber($datas['totalDays'],3).'</td>
              <td class = "text-right">'.fnumber($datas['basic'],2).'</td>
              <td class = "text-right">'.$datas['hourDeduction'].'</td>
              <td class = "text-right">'.fnumber($datas['hourDeductionAmount'],2).'</td>
              <td class = "text-right">'.$datas['minuteDeduction'].'</td>
              <td class = "text-right">'.fnumber($datas['minuteDeductionAmount'],2).'</td>
              <td class = "text-right">'.fnumber($datas['tardiness'],2).'</td>
              <td class = "text-center">-</td>
              <td class = "text-right">'.fnumber($datas['tax'],2).'</td>
              <td class = "text-center">-</td>
              <td class = "text-right">'.fnumber($datas['net_income'],2).'</td>
              <td class = "text-center">-</td>
              <td class = "text-center">-</td>
            </tr>
            
          ';

        }

        $output .='
          <tr>
            <td class = "text-center" colspan = "4">TOTAL</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['gross'],2).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['dayDeduction'],3).'</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['basic'],2).'</td>
            <td class = "text-right">'.$total['totalHours'].'</td>
            <td class = "text-right">'.fnumber($total['totalHoursAmount'],2).'</td>
            <td class = "text-right">'.$total['totalminutes'].'</td>
            <td class = "text-right">'.fnumber($total['totalminutesAmount'],2).'</td>
            <td class = "text-right">'.fnumber($total['totalHm'],2).'</td>
            <td class = "text-center">-</td>
            <td class = "text-right">'.fnumber($total['tax'],2).'</td>
            <td class = "text-center">-</td>
            <td class = "text-right">'.fnumber($data['PayrollRecord']['net'],2).'</td>
            <td class = "text-center">-</td>
            <td class = "text-center">-</td>
          </tr>
          
        ';

      }

      $output .= '</table>';
      header("Content-Type: application/xls");
      header("Content-Disposition:attachment;filename=General Payroll - ITD/JANITORIAL.xls");
      echo $output;
    ?>
  </body>
    