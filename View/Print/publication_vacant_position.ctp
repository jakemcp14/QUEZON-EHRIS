<!DOCTYPE html>
<html>
<head>
  <title>PUBLICATION OF VACANT POSITIONS</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>

<body style="background-color:white">
  <div class="row">
    <div class="col-md-12">
      
      <table style="width: 100%;">
        
        <tr>
          <th class="text-center" style="padding-top: 30px;padding-bottom : 15px"><strong><u>PUBLICATION OF VACANT POSITIONS</u></strong></th>
        </tr>
      </table>
      <table style="width: 40%;float: right;"></table>
    </div>
  </div>
  <div class="col-md-12">
    <table class="table table-bordered">
      <thead>
            <tr class="bg-info">
              <th class="w10px" rowspan="2">#</th>
              <th class="text-center" rowspan="2">POSITION TITLE</th>
              <th class="text-center" rowspan="2">PLANTILLA ITEM #</th>
              <th class="text-center" rowspan="2">SALARY GRADE</th>
              <th class="text-center" rowspan="2">DEPARTMENT</th>
              <th class="text-center" rowspan="2">MONTLY SALARY</th>
              <th class="text-center" colspan="5">QUALIFICATION STANDARDS</th>
              <th class="text-center" rowspan="2"> DATE CREATED </th>
              <th class="text-center" rowspan="2"> PLACE OF ASSIGNMENTS</th>
              <tr class="bg-info">
                  <th class="text-center">Education</th>
                  <th class="text-center">Training</th>
                  <th class="text-center">Experience</th>
                  <th class="text-center">Eligibility</th>
                  <th class="text-center">Competency (if applicable)</th>
                </tr>
            </tr>
      </thead>
      <tbody>
        <?php if(!empty($data)){ $num = 0; ?>
          <?php foreach($data as $tmp){ ?>            
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="uppercase text-left"><?php echo $tmp['position'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['item_num'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['step'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['departments'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['salary'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['education'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['training'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['experience'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['eligibility'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['competency'] ?></td>
              <td class="uppercase text-center"><?php echo $tmp['date'] ?></td>
              <td class="uppercase text-left"><?php echo $tmp['offices'] ?></td>
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td colspan="13" class="text-center">No data available.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>    
    