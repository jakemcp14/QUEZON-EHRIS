<!DOCTYPE html>
<html>
<head>
  <title>CUSTOMER LOGS</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>

     #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:65%;
      width: 85px;
      height: 85px;
    }

  /*body { font-family: Times New Roman;}*/
  </style>
</head>
<body>

  <div class="col-md-12">
    <table style="width: 35%;float: left;">
      <tr>
        <th class="text-right">
          <img src="/webroot/assets/img/logo.png" style="width: 30%">
        </th>
      </tr>

    </table>
    <table style="width: 40%;">
      <tr>
        <th class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></th>
      </tr>
      <tr>
        <th class="text-center"><?php echo 'CDA Registration No. ' .$this->Global->Settings('cda_registration_no') ?></th>
      </tr>
      <tr >
        <th class="text-center">Address: <?php echo $this->Global->Settings('address') ?></th>
      </tr>
      <tr >
        <th class="text-center">E-mail: <?php echo $this->Global->Settings('email') ?></th>
      </tr>
      <tr >
        <th class="text-center"><?php echo 'Telephone No:' . $this->Global->Settings('telephone') ?></th>
      </tr>
       <tr >
        <th class="text-center"><br><strong><u>CUSTOMER LOGS</u></strong></th>
      </tr>
    </table>
    <table style="width: 35%;float: right;">

    </table>
  </div>
  
  <!-- <div class="col-md-12">    
    <div class="text-center uppercase" style="padding:10px 0px 10px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
      <img src="/webroot/assets/img/DEMO(ECMS).png" id="phot2">
      <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('cda_registration_no') ?></strong></div>
      <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
      <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('email') ?></strong></div>
      <div class="text-center uppercase" style="padding:0px 0px 10px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('telephone') ?></strong></div>
    <div class="text-center uppercase" style="padding:0px 0px 20px 0px; font-size: 16px"><strong><u>CUSTOMER LOGS</u></strong></div>

  </div> -->
	  
  <div class="col-md-12">
    <table class="table table-striped vcenter">
          <thead>
            <tr>
              <th class="w30px p-3 mb-2 bg-primary text-white">#</th>
              <th class="w30px p-3 mb-2 bg-primary text-white">REF NO.</th>
							<th class="text-center p-3 mb-2 bg-primary text-white">DATE/TIME</th>
							<th class="text-center p-3 mb-2 bg-primary text-white">DEPARTMENT</th>
              <th class="text-center p-3 mb-2 bg-primary text-white">GUEST NAME</th>
              <th class="text-center p-3 mb-2 bg-primary text-white">CONCERN</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($customerLogs)){ ?>
              <?php  $num = 0;?>
  				    <?php foreach($customerLogs as $datax): ?>            
    						<tr>
    							<td><?php echo $num+=1 ?></td>
                  <td class="text-center uppercase"><?php echo $datax['refno'] ?></td>
    							<td class="text-center uppercase"><?php echo fdate($datax['created'],'m/d/Y').' '.$datax['time']  ?></td>
                  <td class="text-center uppercase"><?php echo $datax['department'] ?></td>
                  <td class="text-center uppercase"><?php echo $datax['name'] ?></td>
                  <td class="text-center uppercase"><?php echo $datax['concern'] ?></td>
    						</tr>
  					  <?php endforeach ?>
            <?php } ?>
					</tbody>
    </table>
  </div>

</body>
</html>    
    