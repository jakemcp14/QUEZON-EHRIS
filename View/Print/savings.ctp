<!DOCTYPE html>
<html>
<head>
	<title><?php echo $type?> SAVINGS REPORT</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	<style>
		.shares-table {
			font-size: 11px;
		}
    #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:70%;
      width: 75px;
      height: 75px;
    }
	</style>
</head>
<body>
	<div class="row">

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
        <th class="text-center"><br><strong><u> <?php echo $type?> SAVINGS REPORT</u></strong></th>
      </tr>
      <tr>
        <th>&nbsp;</th>
      </tr>
    </table>
    <table style="width: 35%;float: right;">

    </table>
  </div>
  <?php if ($type == 'REGULAR'){ ?>

		<div class="col-md-12">
			<table class="table table-condensed table-striped table-hover center vcenter">
        <thead>
          <tr class="bg-info">
            <th colspan="4" class="text-right border-bottom-double">TOTAL</th>
            <th class="text-right border-bottom-double"><?php echo fnumber($total,2); ?></th>
          </tr>
          <tr class="bg-primary">
            <th style="width:30px" class="text-center">#</th>
            <th class="text-center w100px">PASSBOOK NUMBER</th>
            <th class="text-center w300px">NAME</th>
            <th class="text-center w300px">STATUS</th>
            <th class="text-center w150px">BALANCE</th>
          </tr>
        </thead>
        <tbody>
          
          <?php if(!empty($data)){ ?>
            <?php $num = 0 ?>
  				  <?php foreach($data as $saving): ?>
            <tr>
              <td><?php echo $num+=1 ?></td>
              <td><?php echo $saving['code'] ?></td>
              <td class="uppercase text-left"><?php echo $saving['name'] ?></td>
              <td class="text-center uppercase"><?php if($saving['closed'] == 0){ echo 'ACTIVE';}else{echo 'CLOSED';} ?></td>
              <td class="text-right"><?php echo fnumber($saving['amount'],2) ?></td>
            </tr>
            <?php endforeach ?>
          <?php }else{ ?>
            <tr>
              <td colspan="6">No data available.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>  
		</div>
  <?php } else { ?>
    <div class="col-md-12">
      <table class="table table-condensed table-striped table-hover center vcenter">
        <thead>
          <tr class="bg-info">
            <th colspan="6" class="text-right border-bottom-double">TOTAL</th>
            <th class="text-right border-bottom-double"><?php echo fnumber($total,2); ?></th>
          </tr>
          <tr class="bg-primary">
            <th style="width:30px" class="text-center">#</th>
            <th class="w150px text-center">PASSBOOK NUMBER</th>
            <th class="text-center">MEMBER ID</th>
            <th class="text-center">NAME</th>
            <th class="text-center w100px">STATUS</th>
            <th class=" p-3 mb-2">INTEREST</th>
            <th class="text-center">BALANCE</th>
          </tr>
        </thead>
        <tbody>
          
          <?php if(!empty($data)){ ?>

            <?php $num=0 ?>
            <?php foreach($data as $saving): ?>
            <tr>
              <td><?php echo $num+=1 ?></td>
              <td><?php echo $saving['code'] ?></td>
              <td><?php echo $saving['member_code'] ?></td>
              <td class="uppercase text-left"><?php echo $saving['name'] ?></td>
              <td class="text-center uppercase"><?php if($saving['closed'] == 0){ echo 'ACTIVE';}else{echo 'CLOSED';} ?></td>
              <td class="text-right"><?php echo fnumber($saving['interest'],2) ?></td>
              <td class="text-right"><?php echo fnumber($saving['amount'],2) ?></td>
            </tr>
            <?php endforeach ?>
          <?php }else{ ?>
            <tr>
              <td colspan="7">No data available.</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>  
    </div>
  <?php } ?>
		
	</div>
</body>
</html>



<style type="text/css">
  .border-bottom-double {
    border-bottm-style:solid;
    border-bottom:4px double black;
  }
</style>