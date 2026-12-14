<!DOCTYPE html>
<html>
<head>
  <title>EMPLOYEE REGISTERED</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>EMPLOYEE REGISTERED</u></strong></th>
        </tr>
      </table>
      <table style="width: 40%;float: right;"></table>
    </div>
  </div>
  <div class="col-md-12">
    <table class="table table-bordered">
      <thead>
        <tr class="bg-info">
              <th class="w10px">#</th>
              <th class="text-center">EMP #</th>
              <th class="text-center">EMPLOYEE NAME</th>
              <th class="text-center">USERNAME</th>
              <th class="text-center">EMAIL</th>
              <th class="text-center">CONTACT NUMBER</th>
              <th class="text-center">DATE CREATED</th>
              <th class="text-center">STATUS</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="text-center uppercase"><?php echo $tmp['employee_num'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['name'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['username'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['email'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['contact_no'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date'] ?></td>
              <?php
              if($tmp['status'] == 0){
              ?>
                <td><span> PENDING </span></td>
              <?php
              }else if($tmp['status'] == 1){
              ?>
                <td><span> APPROVED </span></td>
              <?php
              }else if($tmp['status'] == 2){
              ?>
                <td><span> DISSAPROVED </span></td>
              <?php
              }   

              ?>
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="8" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>    
    