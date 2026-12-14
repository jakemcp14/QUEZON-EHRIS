<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body ng-app="ehrms" style="background-color:white">
  <div class="main col-md-12">
    <div class="col-md-12">
      <div class="clearfix"></div>
      <div class="row">
        <div class="col-md-12">
          <div class="text-center uppercase"><strong> List of Stores </strong></div>
          <div class="text-center" style="padding:0px 0px 20px 0px; font-size:12px">
          </div>
        </div>
        <table class="table table-bordered">
          <thead>
            <tr class="bg-info">
              <th colspan="2" class="text-left">GRAND TOTALS</th>
              <th class="text-right"><?php echo fnumber($grand_total['amount'],2) ?></th>
              <th class="text-right"><?php echo fnumber($grand_total['deduct'],2) ?></th>
              <th class="text-right"><?php echo fnumber($grand_total['balance'],2) ?></th>
              <th></th>
            </tr>
            <tr>
              <th class="text-center w30px"></th>
              <th class="text-center">EMPLOYEES</th>
              <th class="text-center">TOTAL AMOUNT</th>
              <th class="text-center">TOTAL DEDUCTED</th>
              <th class="text-center">BALANCE</th>
              <th class="text-center">DATE</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($stores)){ ?>

              <?php foreach($stores as $key => $data){ ?>
                <tr>
                  <td class="text-center"><?php echo $key + 1; ?></td>
                  <td class="text-left uppercase"><?php echo $data['employee'] ?></td>
                  <td class="text-right uppercase"><?php echo fnumber($data['amount'],2) ?></td>
                  <td class="text-right uppercase"><?php echo fnumber($data['deducted'],2) ?></td>
                  <td class="text-right uppercase"><?php echo fnumber($data['balance'],2) ?></td>
                  <td class="text-center uppercase"><?php echo $data['date'] ?></td>
                </tr>
              <?php } ?>
            <?php }else{ ?>
              <tr>
                <td class="text-center" colspan="6">No data available.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="clearfix"></div><hr>
    <div class="pull-left" style="font-size: 10px">
      Printed By: <?php echo $this->Session->read('Auth.User.first_name'). ' ' .$this->Session->read('Auth.User.last_name');?>
    </div>
    <div class="pull-right" style="font-size: 10px">
      Datetime: <?php echo Date('Y/m/d h:i:s A') ?>
    </div>
  </div>
</body>
</html>
