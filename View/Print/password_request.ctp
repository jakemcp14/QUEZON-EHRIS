<!DOCTYPE html>
<html>
<head>
  <title>PASSWORD REQUEST</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>PASSWORD REQUEST</u></strong></th>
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
          <th class="text-center"> EMPLYEE NUMBER</th>
          <th class="text-center"> EMAIL </th>
          <th class="text-center"> CONTACT NUMBER </th>
          <th class="text-center"> DATE FILLED </th>
          <th class="text-center"> STATUS </th>

          
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="text-center uppercase"><?php echo $tmp['emp_num'] ?></td>
              <td class="text-center "><?php echo $tmp['email'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['contact'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date'] ?></td>
              

              <?php 

              if($tmp['status'] == 0){
              ?>
                <td class="text-center uppercase"><span class="label label-warning"> PENDING </span></td>
              <?php
              }else if($tmp['status'] == 1){
              ?>
                <td class="text-center uppercase"><span class="label label-success"> APPROVED </span></td>
              <?php
              }else if($tmp['status'] == 2){
              ?>
                <td class="text-center uppercase"><span class="label label-danger"> DISSAPROVED </span></td>
              <?php
              }   

              ?>
              
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="6" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>    
    