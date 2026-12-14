<!DOCTYPE html>
<html>
<head>
  <title>TRAVEL APPLICATION</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>TRAVEL APPLICATION</u></strong></th>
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
          <th class="text-center"> TRAVEL REFFERENCE NO. </th>
          <th class="text-center"> EMPLOYEE NAME </th>
          <th class="text-center"> EMPLOYEE NUMBER </th>
          <th class="text-center"> DEPARTMENT </th>
          <th class="text-center"> TRAVEL PURPOSE</th>
          <th class="text-center"> DATE FILED </th>
          <th class="text-center"> STATUS </th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="text-center uppercase"><?php echo $tmp['reference'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['name'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['emp_num'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['department'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['purpose'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date_filed'] ?></td>
              <td class="w90px text-center">
                <?php if($tmp['status'] == 3){?>
                <span class="label label-success"> DISAPPROVED </span>
              <?php } ?>
                <?php if($tmp['status'] == 1){?>
                <span class="label label-info"> APPROVED </span>
              <?php } ?>
                <?php if($tmp['status'] == 0){?>
                <span class="label label-warning"> PENDING </span>
              <?php } ?>
              </td>
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="11" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>    
    