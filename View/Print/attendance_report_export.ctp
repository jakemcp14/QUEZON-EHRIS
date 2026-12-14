<body style="border: 1px solid #ccc">
<?php $output='';?>
  	
<?php
    $output .='

    <table class="table" bordered="1">
      <thead>
        <tr class="bg-info">
          <th class="text-center w30px"> # </th>
          <th class="text-center"> DATE </th>
          <th class="text-center"> EMPLOYEE NUMBER </th>
          <th class="text-center"> FULL NAME </th>
          <th class="text-center"> TIME IN </th>
          <th class="text-center"> TIME OUT </th>
          <th class="text-center"> TOTAL HOURS </th>
        </tr>
      </thead>
      
      
    ';

    $ctr = 0;

    if(!empty($datas)){

      foreach ($datas as $report) {

        $ctr +=1;

        $output .='
          <tr>
            <td>'.$ctr.'</td>
            <td class = "text-center">'.$report['date'].'</td>
            <td class = "text-center" style="mso-number-format:\@">'.$report['employeeNumber'].'</td>
            <td>'.$report['name'].'</td>
            <td class = "text-center">'.fdate($report['time_in'],'h:i').'</td>
            <td class = "text-center">'.fdate($report['time_out'],'h:i').'</td>
            <td>'.$report['total_hours'].'</td>
          </tr>
          
        ';
        

      }

    }

    $output .= '</table>';
    header("Content-Type: application/xls");
    header("Content-Disposition:attachment;filename=Attendance Report.xls");
    echo $output;
  ?>
</body>
		