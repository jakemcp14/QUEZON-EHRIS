<?php
$monthFileName = preg_replace('/[^A-Za-z0-9-]+/', '-', $monthLabel);
header('Content-Type: application/xls');
header('Content-Disposition: attachment; filename="Birthday-Celebrants-' . $monthFileName . '.xls"');
?>
<html>
<head>
  <meta charset="utf-8">
</head>
<body>
  <table border="1">
    <thead>
      <tr>
        <th colspan="3">BIRTHDAY CELEBRANTS - <?php echo h(strtoupper($monthLabel)); ?></th>
      </tr>
      <!-- <tr>
        <td colspan="3"><strong>DATE GENERATED</strong> <?php echo h(date('F d, Y h:i:s A')); ?></td>
      </tr> -->
      <tr>
        <th>#</th>
        <th>EMPLOYEE NAME</th>
        <th>DATE OF BIRTH</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($datas)): ?>
        <?php foreach ($datas as $index => $celebrant): ?>
          <?php
          $safeName = trim($celebrant['name']);
          $safeDate = trim($celebrant['date_of_birth']);
          if (preg_match('/^[=+\-@]/', $safeName)) {
            $safeName = "'" . $safeName;
          }
          if (preg_match('/^[=+\-@]/', $safeDate)) {
            $safeDate = "'" . $safeDate;
          }
          ?>
          <tr>
            <td><?php echo $index + 1; ?></td>
            <td><?php echo h($safeName); ?></td>
            <td><?php echo h($safeDate); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="3">No employee birthdays this month.</td>
        </tr>
      <?php endif; ?>
      <tr>
        <td colspan="3"><strong>PREPARED BY</strong> <?php echo h($full_name); ?></td>
      </tr>
    </tbody>
  </table>
</body>
</html>
