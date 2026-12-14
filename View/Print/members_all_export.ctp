<body style="border: 1px solid #ccc">
  <?php $output = '';?>
    
  <?php

    $output .='

      <table class="table" bordered="1">
        <tr>
          <th class="text-center w30px">#</th>
          <th class="text-center w120px">ID NO.</th>
          <th class="text-center text-center">NAME</th>
          <th class="text-center w150px">MEMBERSHIP TYPE</th>
          <th class="text-center w100px">STATUS</th>
        </tr> 
    ';
    if(!empty($members)){

      $num = 0;
      
      foreach ($members as $key => $member) {
        
        $output .='
          <tr>
            <td style="width: 100px; padding-left: 2%;">'.($num += 1).'</td>
            <td style="mso-number-format:\@; width: 300px; padding-left: 100px;" class="text-center">'.$member[0]['code'].'</td>
            <td style="width: 400px; padding-left: 100px;">'.(properCase($member[0]['full_name'])).'</td>
            <td style="width: 300px; padding-left: 200px">'.$member['MembershipType']['name'].'</td>
            <td style="width: 200px;">'.($member['Member']['active'] ? "ACTIVE" : "INACTIVE").'</td>
          </tr>
        ';

      }
    }


    $output .= '</table>';

    header("Content-Type: application/xls");

    header("Content-Disposition:attachment;filename=Members.xls");

    echo $output;

  ?>

</body>