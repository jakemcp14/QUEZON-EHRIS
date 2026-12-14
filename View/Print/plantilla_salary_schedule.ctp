<!DOCTYPE html>
<html>
<head>
  <title>PLANTILLA</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>SALARY SCHEDULE</u></strong></th>
        </tr>
      </table>
      <table style="width: 40%;float: right;"></table>
    </div>
  </div>
  <div class="col-md-12">
    <table class="table table-bordered">
      <thead>
        <tr class="bg-info">
              <th></th>
              <th class="text-center">STEP</th>
              <th class="text-center">LEVEL 1</th>
              <th class="text-center">LEVEL 2</th>
              <th class="text-center">LEVEL 3</th>
              <th class="text-center">LEVEL 4</th>
              <th class="text-center">LEVEL 5</th>
              <th class="text-center">LEVEL 6</th>
              <th class="text-center">LEVEL 7</th>
              <th class="text-center">SALARY SCHDELUE</th>
          
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="text-center uppercase"><?php echo $tmp['step'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level1'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level2'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level3'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level4'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level5'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level6'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['level7'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['schedule'] ?></td> 
  
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="9" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>    
    