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
          <table style="width: 100%;">
            <tr >
              <th class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></th>
            </tr>
            <tr>
              <th class="text-center"><?php echo $this->Global->Settings('address') ?></th>
            </tr>
            <tr>
              <th class="text-center" style="padding-top: 30px;padding-bottom : 10px"><strong><u>List of SSS Bracket</u></strong></th>
            </tr>
          </table>
          <table style="width: 40%;float: right;"></table>
        </div>
       </div>
        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="text-center w30px" rowspan="3"></th>
              <th class="text-center" rowspan="3">RANGE OF COMPENSATION</th>
              <th class="text-center" colspan="3">MONTHLY SALARY CREDIT</th>
              <th class="text-center uppercase" colspan="12">AMOUNT OF CONTRIBUTION</th>
            </tr>
            <tr>
              <th class="text-center">REGULAR SOCIAL SECURITY</th>   
              <th class="text-center" rowspan="2">MANDATORY PROVIDENT</th>
              <th class="text-center" rowspan="2">TOTAL</th>
              <th class="text-center" colspan="3">REGULAR SOCIAL SECURITY</th>   
              <th class="text-center" colspan="3">EMPLOYEES COMPENSATION</th>   
              <th class="text-center" colspan="3">MANDATORY PROVIDENT</th>   
              <th class="text-center" colspan="3">TOTAL</th>                                          
            </tr>
            <tr>
              <th class="text-center">EMPLOYEES COMPENSATION</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
              <th class="text-center">ER</th>
              <th class="text-center">EE</th>  
              <th class="text-center">TOTAL</th>
            </tr>                         
          </thead>
          <tbody>
            <?php if(!empty($socialSecuritySystem)){ ?>

              <?php foreach($socialSecuritySystem as $key => $data){ ?>
                <tr>
                  <td class="text-center"><?php echo $key + 1; ?></td>
                  <td class="text-center"><?php echo fnumber($data['salaryRange1'],2).' - '.fnumber($data['salaryRange2'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['employee_compensation'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['provident_fund'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total_comp'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['er_regular'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['ee_regular'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total_regular'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['er_employee'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['ee_employee'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total_employee'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['er_mandatory'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['ee_mandatory'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total_mandatory'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total_ee'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total_er'],2) ?></td>
                  <td class="text-right"><?php echo fnumber($data['total'],2) ?></td>
                </tr>
              <?php } ?>
            <?php }else{ ?>
              <tr>
                <td class="text-center" colspan="17">No data available.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      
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

