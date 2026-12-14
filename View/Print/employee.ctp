<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body ng-app="ehrms" style="background-color:white">
  <div class="main col-md-12">

    <div class="col-md-12">
     <!--  <div class="text-center uppercase" style="padding:5px 0px 0px 0px"><strong><?php echo $this->Global->Settings('company-name') ?></strong></div> -->
      <div class="text-center uppercase"><strong> Employee Information </strong></div>
      <div class="text-center" style="padding:0px 0px 20px 0px; font-size:12px">
      </div>
    </div>

    <div class="clearfix"></div>
    <div class="col-md-3">
      <div>
      	<img src="<?php echo $image ?>" class="img-responsive img-thumbnail">
      </div>
    </div>
    <div class="col-md-9"> 
      <table class="table table-striped">
        <tr>
          <td style="width:160px">EMPLOYEE NUMBER :</td>
          <td class="italic"><?php echo $tmpData['Employee']['employeeNumber'] ?></td>
          <td></td>
          <td class="uppercase italic"></td>
        </tr>
        
        <tr>
          <td>NAME :</td>
          <td class="uppercase italic"><?php echo $tmpData['Employee']['full_name'] ?></td>
          
          <td style="width:160px">DATE HIRED:</td>
          <td class="uppercase italic"><?php echo fdate($tmpData['Employee']['dateHired'],'m/d/Y') ?></td>
        </tr>
        
        <tr>
          <td>DEPARTMENT :</td>
          <td class="uppercase italic"><?php echo $tmpData['Department']['name'] ?></td>            
          
          <td>POSITION :</td>
          <td class="uppercase italic"><?php echo $tmpData['EmployeePosition']['name'] ?></td>
        </tr>

        <tr>
          <td>RATE :</td>
          <td class="uppercase italic"><?php echo $tmpData['Employee']['rate'] ?></td>            
          
          <td>STATUS :</td>
          <td class="uppercase italic"><?php echo $tmpData['EmploymentStatus']['name'] ?></td>
        </tr>
      </table>      
    </div>

    <div class="clearfix"></div>
    <hr>

    <div class="pull-left" style="font-size: 10px">
      Printed By: <?php echo $this->Session->read('Auth.User.first_name'). ' ' .$this->Session->read('Auth.User.last_name');?>
    </div>
    <div class="pull-right" style="font-size: 10px">
      Datetime: <?php echo Date('Y/m/d h:i:s A') ?>
    </div>
  </div>
</body>
</html>
