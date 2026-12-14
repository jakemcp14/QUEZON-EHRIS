<?php
header('Content-Type: application/xls');
header('Content-Disposition: attachment; filename="Employee-Age-Distribution-' . date('Y-m-d') . '.xls"');
?>
<html>
<head>
  <meta charset="utf-8">
</head>
<body>
  <table border="1">
    <thead>
      <tr>
        <th colspan="4">EMPLOYEE AGE DISTRIBUTION</th>
      </tr>
      <tr>
        <td colspan="4"><strong>DATE GENERATED</strong> <?php echo h(date('F d, Y h:i:s A')); ?></td>
      </tr>
      <tr>
        <th>#</th>
        <th>AGE BRACKET</th>
        <th>EMPLOYEE COUNT</th>
        <th>SHARE OF TOTAL</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($datas as $index => $ageGroup): ?>
        <tr>
          <td><?php echo $index + 1; ?></td>
          <td><?php echo h($ageGroup['age_bracket']); ?></td>
          <td><?php echo number_format((int) $ageGroup['employee_count']); ?></td>
          <td><?php echo h($ageGroup['percent']); ?>%</td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="2">TOTAL EMPLOYEES</th>
        <th><?php echo number_format((int) $total); ?></th>
        <th><?php echo $total > 0 ? '100.00%' : '0.00%'; ?></th>
      </tr>
      <tr>
        <td colspan="4"><strong>PREPARED BY</strong> <?php echo h($full_name); ?></td>
      </tr>
    </tbody>
  </table>
</body>
</html>
