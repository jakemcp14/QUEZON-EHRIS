<!DOCTYPE html>
<html>
<head>
  <!--<title>EMPLOYEE INFORMATION</title>-->
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body ng-app="ehrms" style="background-color:white">
  <div class="main col-md-12">
    <div class="col-md-12">
      <div class="clearfix"></div>
        <div class="row">
<?php 
 ?>
  <div class="col-md-12">
    <div class="text-center uppercase" style="padding:5px 0px 0px 0px"><strong><?php echo $this->Global->Settings('company-name') ?></strong></div>
    <div class="text-center uppercase"><strong> PAYROLLS </strong></div>
    <div class="text-center uppercase" style="padding:0px 0px 0px 0px; font-size:12px"><strong>(<?php echo date('m/d/Y', strtotime($data['PayrollRecord']['startDate'])); ?> to <?php echo date('m/d/Y', strtotime($data['PayrollRecord']['endDate'])); ?>)</strong></div>

  </div>
  <div class="clearfix"></div><hr>
    <div class="col-md-12">
      <!--<div id="table-wrapper">-->
        <div style ="max-width:100%; max-height:100%;">        
          <table class="table table-bordered table-condensed table-striped center content-loader">
            <thead>
              <tr>
                <th class="text-center"> # </th>
                <th class="text-center"> EMPLOYEE NUMBER </th>
                <th class="text-center"> EMPLOYEE NAME </th>
                <th class="text-center"> DESIGNATION </th>
                <th class="text-center"> TOTAL # OF HRS. </th>              
                <th class="text-center"> GROSS AMOUNT </th>
                <th class="text-center"> TOTAL ALLOWANCE </th>
                <th class="text-center"> TOTAL DEDUCTION </th>
                <th class="text-center"> NET INCOME </th>
              </tr>
            </thead>
            <tbody>
              <?php if(!empty($data['PayrollRecordSub'])){ ?>
                <?php
                  $index = 0;
                  foreach($data['PayrollRecordSub'] as $key=>$value):
                  $index++;
                ?>

                <tr>
                  <td><?php echo $index; ?></td>
                  <td class="text-left"><?php echo properCase($value['employeeNumber']) ?></td>
                  <td class="text-left"><?php echo properCase($value['full_name']) ?></td>
                  <td class="text-left"><?php echo properCase($value['designation']) ?></td>       
                  <td><?php echo $value['totalHours'] > 0 ? floatval(number_format($value['totalHours'],2)):'-'; ?></td>
                  <td class="text-right"><?php echo $value['basic'] > 0 ? number_format($value['basic'],2) : '-'; ?></td>
                  <td class="text-right"><?php echo $value['allowances'] > 0 ? $value['allowances'] : '-'; ?></td>
                  <td class="text-right"><?php echo $value['insurances'] > 0 ? $value['insurances'] : '-'; ?></td>
                  <td class="text-right"><?php echo $value['net_income'] > 0 ? number_format($value['net_income'],2) : '-'; ?></td>
                </tr>
                <?php endforeach ?>

                <?php if (!empty($data['PayrollRecordSub'])) {?>
                  <tr ng-if="data.PayrollRecordSub != ''">
                    <th class="text-left" colspan="5">GRAND TOTAL</th>
                    <th class="text-right"><i><?php echo fnumber($data['PayrollRecord']['gross'],2); ?></i></th>
                    <th class="text-right"><i><?php echo fnumber($data['PayrollRecord']['allowance'],2) ?></i></th>
                    <th class="text-right"><i><?php echo fnumber($data['PayrollRecord']['deduction'],2) ?></i></th>
                    <th class="text-right"><i><?php echo fnumber($data['PayrollRecord']['net'],2) ?></i></th>
                  </tr>
                <?php  }?>
              <?php  }else { ?>
                <tr>
                  <td colspan="21">No data available. . .</td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
      </div>
      <!--</div>-->
    </div>
  </div>

  <div class="clearfix"></div> <hr>

  <div class="pull-left" style="font-size: 10px">
    Printed By: <?php echo $this->Session->read('Auth.User.firstName'). ' ' .$this->Session->read('Auth.User.lastName');?>
  </div>
  <div class="pull-right" style="font-size: 10px">
    Datetime: <?php echo Date('Y/m/d h:i:s A') ?>
  </div>
</div>

</div>
</body>
</html>
<style type="text/css">
  .content-loader tr td {
    white-space: nowrap;
  }
  .content-loader tr th {
    
</style>