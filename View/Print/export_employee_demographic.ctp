<body style="border: 1px solid #ccc">
<?php $output = ''; ?>

<?php
  $output .= '
    <table class="table" bordered="1">
      <tr>
        <th colspan="5" style="font-size:16px;">EMPLOYEE DEMOGRAPHICS</th>
      </tr>
      <tr>
        <td colspan="2"><strong>STATUS</strong></td>
        <td colspan="3">' . h($filterLabel) . '</td>
      </tr>
      <tr>
        <td colspan="2"><strong>DATE GENERATED</strong></td>
        <td colspan="3">' . date('F d, Y h:i:s A') . '</td>
      </tr>
      <tr>
        <td colspan="5"></td>
      </tr>
      <tr>
        <th>EMPLOYEE TYPE</th>
        <th>MALE</th>
        <th>FEMALE</th>
        <th>OTHER</th>
        <th>TOTAL</th>
      </tr>
      <tr>
        <td>' . h($filterLabel) . '</td>
        <td>' . (int) $male . '</td>
        <td>' . (int) $female . '</td>
        <td>' . (int) $other . '</td>
        <td>' . (int) $total . '</td>
      </tr>
      <tr>
        <td colspan="5"></td>
      </tr>
      <tr>
        <td colspan="2"><strong>PREPARED BY</strong></td>
        <td colspan="3">' . h($full_name) . '</td>
      </tr>
    </table>
  ';

  header("Content-Type: application/xls");
  header("Content-Disposition:attachment;filename=employee_demographics.xls");
  echo $output;
?>
</body>