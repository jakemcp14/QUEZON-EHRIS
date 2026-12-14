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
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u> PLANTILLA </u></strong></th>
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
          <th>PLANTILLAS REFERENCE NO.</th>
          <th>OFFICE</th>
          <th>DIVISION</th>
          <th>SECTION</th>
          <th>ITEM NUMBER</th>
          <th>SALARY SCHDELUE</th>
          <th>POSITION</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
                <td class="text-center"><?php echo $num += 1 ?></td>
                <td class="text-left uppercase"><?php echo $tmp['reference'] ?></td>
                <td class="text-left uppercase"><?php echo $tmp['office'] ?></td>
                <td class="text-left uppercase"><?php echo $tmp['division'] ?></td>
                <td class="text-left uppercase"><?php echo $tmp['section'] ?></td>
                <td class="text-left uppercase"><?php echo $tmp['item_number'] ?></td>
                <td class="text-left uppercase"><?php echo $tmp['step'] ?></td>
                <td class="text-left uppercase"><?php echo $tmp['position'] ?></td>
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
    