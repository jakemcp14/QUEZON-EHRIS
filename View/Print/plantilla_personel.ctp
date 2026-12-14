<!DOCTYPE html>
<html>
<head>
  <title>PLANTILLA PERSONEL</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>PLANTILLA PERSONEL</u></strong></th>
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
          <th class="text-center"> OFFICE </th>
          <th class="text-center"> ITEM NUMBER </th>
          <th class="text-center"> POSITION TITLE </th>
          <th class="text-center"> SALARY GRADE/STEP </th>
          <th class="text-center"> NAME OF INCUMBENT </th>
          <th class="text-center"> DATE </th>
        </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
			    <?php foreach($data as $tmp){ ?>            
						<tr>
							<td><?php echo $num += 1 ?></td>
							<td class="text-left uppercase" colspan="5"><?php echo $tmp['office'] ?></td>
              <td class="text-center uppercase"><?php echo $tmp['date'] ?></td>
              <?php

                foreach ($tmp['subs'] as $value) { ?>
                  <tr>
                    <td></td>
                    <td></td>
                    <td class="text-left uppercase"><?php echo $value['item_num'] ?></td>
                    <td class="text-center uppercase"><?php echo $value['position_name'] ?></td>
                    <td class="text-center uppercase"><?php echo $value['salary_schedule_step'].'/'.$value['step'] ?></td>
                    <td class="text-center uppercase"><?php echo $value['employee_name'] ?></td>
                    <!-- <td class="text-center uppercase"><?php echo $value['date'] ?></td> -->
                  </tr>
               <?php }

              ?>
              
              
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
    