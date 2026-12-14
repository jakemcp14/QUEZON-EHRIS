<!DOCTYPE html>
<html>
<head>
  <title> COLLECTION REPORT </title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body style="background-color:white" >
  <div class="row">
    <div class="clearfix"></div><hr> 
    <table width="100%">
      <tr>
        <th style="width: 45%" class="text-right">
          <img src="<?php echo '/assets/img/porac.png'?>"style="width:70px; height:65px;">
        </th>
        <th class="text-center" style="width: 15%">
          <b>Republic of the Philippines</b><br><b>Province of Pampanga</b><br><b>Municipality of Porac</b>
        </th>
        <th style="width: 40%"></th>
      </tr>
    </table>

  <div class="clearfix"></div><hr>
    <div class="col-md-12">    
      <div class="text-center"><b> COLLECTION REPORT </b></div>
    </div><BR>
    <div class="col-md-12"> 
        <table class="table table-bordered center">
            <thead >
              <tr style="background-color: gray;">
                <th style="width: 30px">#</th>
                <th class="text-center" style="width: 500px">PAYOR</th>
                <th class="text-center">DATE</th>
                <th class="text-center">CODE</th>
                <th class="text-center">AMOUNT</th>
              </tr>
              
            </thead>
            <tbody>
              <?php if(!empty($allData)){ 
                $num = 0;
              ?>

                <?php foreach($allData as $data): 
                  $num += 1;
                ?>
                  <tr>
                    <td class="text-left uppercase"><?php echo $num ?></td>
                    <td class="text-left uppercase"><?php echo $data['name'] ?></td>
                    <td class="text-left uppercase"><?php echo $data['date'] ?></td>
                    <td class="text-left uppercase"><?php echo $data['code'] ?></td>
                    <td class="text-right uppercase"><?php echo fnumber($data['amount'],2) ?></td>
                  </tr>
                <?php endforeach ?>
              <?php } ?>
            </tbody>
            <tfoot>
              <?php if(empty($allData)){ ?> 
              <tr>
                <td class="text-center" colspan="5">No data available . . . </td>
              </tr>
              <?php }else{ ?>  
              <tr>
                <th class="text-left" colspan="4">TOTAL</th>
                <th class="text-right"><?php echo fnumber($total,2) ?></th>
              </tr>
              <?php } ?>
            </tfoot>
        </table>
        
    </div>
    
  </div>
  <div class="pull-left" style="font-size: 10px">
    Printed By: <?php echo $this->Session->read('Auth.User.firstName'). ' ' .$this->Session->read('Auth.User.lastName');?>
  </div>
  <div class="pull-right" style="font-size: 10px">
    Datetime: <?php echo Date('Y/m/d h:i:s A') ?>
  </div>
</body>
</html>



