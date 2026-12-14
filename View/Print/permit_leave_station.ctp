<!DOCTYPE html>
<html>
<head>
  <title> PERMIT TO LEAVE STATION APPLICATION </title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>PERMIT TO LEAVE STATION APPLICATION</u></strong></th>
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
          <th class="text-center"> DESIGNATION </th>
          <th class="text-center"> EMPLOYEE NUMBER </th>
          <th class="text-center"> CONTACT NUMBER </th>
          <th class="text-center"> TRAVEL PURPOSE</th>
          <th class="text-center"> DESTINATION </th>
          <th class="text-center"> DATE FILED </th>
          <th class="text-center"> DATE FROM:</th>
          <th class="text-center"> DATE TO: </th>
          
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="text-left uppercase"><?php echo $tmp['refference'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['name'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['designation'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['emp_num'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['contact'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['reason_for_leaving'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['charge_handed'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date_filed'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date_from'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date_to'] ?></td>

              
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="7" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>    
    