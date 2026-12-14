<!DOCTYPE html>
<html>
<head>
  <title> COMPETENCIES MAINTENANCE </title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u> COMPETENCIES MAINTENANCE </u></strong></th>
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
          <th class="text-center"> COMPETENCY </th>
          <th class="text-center" style="width: 40%"> DEFINITION </th>
          <th class="text-center"> DATE ADDED </th>
          <th class="text-center"> REMARKS </th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
			    <?php foreach($data as $tmp){ ?>            
						<tr>
							<td><?php echo $num += 1 ?></td>
              <td class="text-left uppercase"><?php echo $tmp['competency'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['definition'] ?></td>
              <td class="text-center"><?php echo $tmp['date'] ?></td>
              <td class="text-left uppercase"><?php echo $tmp['remarks'] ?></td>
				  <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="5" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
			</tbody>
    </table>
  </div>
</body>
</html>    
    