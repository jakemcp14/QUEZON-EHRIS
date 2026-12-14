<!DOCTYPE html>
<html>
<head>
  <title>Collection List</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body>

  <table width="100%">
      <tr>
        <th style="width: 15%" class="text-right">
          <img src="<?php echo '/assets/img/porac.png'?>"style="width:70px; height:65px;">
        </th>
        <th class="text-center" style="width: 15%">
          <b>Republic of the Philippines</b><br><b>Province of Pampanga</b><br><b>Municipality of Porac</b>
        </th>
        <th style="width: 15%"></th>
      </tr>
    </table>
    
    <br><br>
  
  <div class="col-md-12">
    <div class="text-center uppercase" style=""></div>
    <div class="text-center" style="padding:5px 0px"><strong> COLLECTION LIST </strong></div>
  </div>

  <div class="col-md-12">
		<table class="table table-bordered center vcenter">
      <tr>
      	<th>#</th>
        <th>CODE</th>
        <th>DATE</th>
        <th>AMOUNT</th>
        <th>PAYOR</th>
      </tr>
      <?php $count = 1; foreach($data as $datas): ?>
      
      <tr>
        <td><?php echo $count++ ?></td>
        <td><?php echo $datas['Collection']['code']?></td>
        <td><?php echo fdate($datas['Collection']['date'],'m/d/Y')?></td>
        <td><?php echo fnumber($datas['Collection']['amount'],2)?></td>
        <td class="uppercase"><?php echo $datas['Collection']['name']?></td>
      </tr>
       <?php endforeach ?>
    </table>
  </div>
</body>
</html>


