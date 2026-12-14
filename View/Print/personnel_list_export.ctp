<body style="border: 1px solid #ccc">
<?php $output='';?>
    
    <?php
        $output .='
            <table class="table" bordered="1">
            <tr>
              <th class="text-center w30px">#</th>
              <th class="text-center"> EMPLOYEE NUMER </th>
              <th class="text-center"> EMPLOYEE NAME </th>
              <th class="text-center"> OFFICE </th>
              <th class="text-center"> DIVISION </th>
              <th class="text-center"> SECTION </th>
              <th class="text-center"> POSITION </th>
              <th class="text-center"> SALARY GRADE </th>
              <th class="text-center"> GENDER </th>
              <th class="text-center"> BIRTH DATE </th>
             </tr> 
            ';
        $ctr = 0;
        
        foreach ($tmpData as $data) { 
          
          if(strpos($data['Report']['employee_name'], 'null') !== false){

            $data['Report']['employee_name'] = str_replace('null', '', $data['Report']['employee_name']);

          } 

           $ctr +=1;
          $output .='
                <tr>
                  <td>'.$ctr.'</td>
              
                  <td>'.$data['Report']['employee_number'].'</td>
                  <td>'.$data['Report']['employee_name'].'</td>
                  <td>'.$data['Report']['office_name'].'</td>
                  <td>'.$data['Report']['division_name'].'</td>
                  <td>'.$data['Report']['section_name'].'</td>
                  <td>'.$data['Report']['position_name'].'</td>
                  <td>'.$data['Report']['salary_grade'].'</td>
                  <td>'.$data['Report']['gender'].'</td>
                  <td>'.date('m/d/Y', strtotime($data['Report']['birth_date'])).'</td>
                </tr>
          ';
        
       

        

        }

        $output .= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition:attachment;filename=Personnel Lists.xls");
        echo $output;
    ?>
  </body>
    
