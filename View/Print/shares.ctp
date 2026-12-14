<!DOCTYPE html>
<html>
<head>
	<title>Share Capital Report</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	<style>
	.shares-table {
		font-size: 11px;
	}
	.bottom- {
    border-bottom-style:solid;border-bottom:4px double black;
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
	        <th class="text-center"><br><strong><u>SHARE CAPITAL REPORT</u></strong></th>
	      </tr>
	    </table>
			 <hr>
	  	</div>
	  
		<div class="col-md-12">
			 <table class="table table-striped center">	
			 <thead>
			 	<tr class="bg-info">
					<th colspan="4" class="text-right">TOTAL</th>
					<th class="text-right"><?php echo fnumber($totalShares,2)?></th>
				</tr>
				<tr class="bg-primary">
					<td class="w30px">#</td>
					<th class="w150px">ID NO.</th>
					<th>NAME</th>
					<th>PERCENT</th>
					<th> SHARE CAPITAL</th>
				</tr>
			 </thead>
				<tbody>
					<?php $num=0;$totolRec = 0; $totolPaid = 0; ?>
					<?php foreach($datas as $share): 
						$receivable = $share['subscribed'] - $share['shares'];
						$totolRec += $receivable;
						$totolPaid += $share['subscribed'];
					?>
					<tr>
						<td><?php echo $num+=1 ?></td>
						<td><?php echo $share['code'] ?></td>
						<td class="text-left uppercase"><?php echo properCase($share['full_name']) ?></td>
						<td class="text-right w100px"><?php echo fnumber($share['percent'],2) ?> %</td>
						<td class="text-right w150px"><?php echo fnumber($share['shares']) ?></td>
					</tr>
					<?php endforeach ?>
					
				</tbody>
				
			</table>
		</div>
		
	</div>
</body>
</html>



