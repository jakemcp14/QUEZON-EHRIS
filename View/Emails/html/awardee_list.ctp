<!DOCTYPE html>
<html>

<head>
  <title>LOYALTY AWARDEE</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">

      <table style="width: 100%;">

         <tr>
          <th class="text-center" style="padding-top: 20px;">
            <img src="<?php echo $this->base ?>/assets/img/quezonlogo.png" alt="Quezon logo" style="width: 120px; height: auto;">
          </th>
        </tr>

        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>AWARDEE LISTS</u></strong></th>
        </tr>
      </table>
      <table style="width: 40%;float: right;"></table>
    </div>
  </div>
  <div class="col-md-12">
    <table class="table table-bordered">
      <thead>
        <tr class="bg-info">
          <th class="text-center w30px">#</th>
          <!-- <th class="text-center"> REFERENCE NO. </th> -->
          <th class="text-center"> EMPLOYEE </th>
          <th class="text-center"> AWARD </th>
          <!-- <th class="text-center"> EMAIL </th> -->
          <!-- <th class="text-center"> SCHEDULE </th> -->
          <!-- <th class="text-center"> ADDRESS </th> -->
          <!-- <th class="text-center"> PURPOSE </th> -->

        </tr>
      </thead>
      <tbody>
        <?php
        $datas = isset($_SESSION['datas']) ? $_SESSION['datas'] : [];
        ?>
        <?php if (!empty($datas)) {
          $num = 0;

        ?>
          <?php foreach ($datas as $tmp) { ?>
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="text-left uppercase"><?php echo strtoupper($tmp['employees']['firstName']) . " " . $tmp['employees']['middleName'] . " " . $tmp['employees']['lastName'] . " - " ?></td>
              <td class="text-left uppercase"><?php echo strtoupper($tmp['employees']['milestone']) . " Loyalty Award" ?></td>
              <!-- <td class="text-center uppercase"><?php echo $tmp['email'] ?></td> -->
              <!-- <td class="text-center uppercase"><?php echo $tmp['purpose'] ?></td> -->

            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="7" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>

</html>