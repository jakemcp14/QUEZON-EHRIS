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
            <!--  <table style="width: 35%;float: left;">
            <tr>
              <th class="text-right">
               <img src="<?php echo '/assets/img/logos.png'?>"style="margin-top: -10px;width:180px; height:100px;">
              </th>
            </tr>
          </table> -->
          <table style="width: 100%;">
            <tr >
              <th class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></th>
            </tr>
            <tr>
              <th class="text-center"><?php echo $this->Global->Settings('address') ?></th>
            </tr>
            <tr>
              <th class="text-center" style="padding-top: 30px;padding-bottom : 10px"><strong><u>Overtime Request</u></strong></th>
            </tr>
          </table>
         
        </div>
       </div>

        <table class="table table-bordered">
          <thead>
            <tr class="bg-info">
              <th class="w30px text-center">#</th>
              <th class="w90px uppercase text-center"> CONTROL #</th>
              <th class="uppercase text-center"> EMPLOYEE </th>
              <th class="uppercase text-center"> DATE</th>
              <th class="uppercase text-center"> TOTAL HOURS </th>              
              <th class="uppercase text-center"> STATUS</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($overtimerequests)){ ?>

              <?php foreach($overtimerequests as $key => $data){ ?>
                <tr>
                  <td class="text-center"><?php echo $key + 1; ?></td>
                  <td class="text-center uppercase"><?php echo $data['control_number'] ?></td>
                  <td class="text-center uppercase"><?php echo $data['full_name'] ?></td>
                  <td class="text-center uppercase"><?php echo $data['date_request'] ?></td>
                  <td class="text-center uppercase"><?php echo $data['hours'] ?></td>
                  <td class="text-center uppercase"><?php if($data['status'] == true){ echo 'GRANTED';}else{ echo 'PENDING'; } ?></td>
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

