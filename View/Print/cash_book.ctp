<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	
</head>
<style>
	
	#phot2 {
	  position: absolute;
	  /*border: 1px solid black;*/
	  z-index:1000;
	  right:65%;
	  width: 75px;
	  height: 75px;
	}

</style>
<body>
	<div class="row">

	 <div class="col-md-12">
	    <table style="width: 35%;float: left;">
	      <tr>
	        <th class="text-right">
	          <img src="/webroot/assets/img/DEMO(ECMS).png" style="width: 30%">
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
	        <th class="text-center"><br><strong><u>CASH BOOK FOR <i style="font-weight:300; font-size:16px" class="uppercase"><strong><?php echo date('M-d-Y', strtotime($_GET['date'])) ?></strong></i></u></strong></th>
	      </tr>
	      <tr>
	      	<th>&nbsp;&nbsp;</th>
	      </tr>
	    </table>
	    <table style="width: 35%;float: right;">

	    </table>
	  </div>

		<div class="col-md-12">
			<table class="table table-bordered table-striped center" style="font-family:'Open Sans'; font-size:12px">
				<thead>
					<tr>
						<th colspan="6" class="text-right">BEGINNING BALANCE</th>
						<th class="text-right"><?php echo fnumber($response['yesterday']) ?></th>
					</tr>
					<tr>
						<th class="text-center p-3 mb-2 bg-primary text-white">#</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">DATE</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">PARTICULARS</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">OR #</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">AMOUNT</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">CDV #</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">AMOUNT</th>
						<th class="text-center p-3 mb-2 bg-primary text-white">BALANCE</th>
					</tr>
				</thead>
				<tbody>
					<?php $endBalance = 0 ?>
					<?php $num = 0 ?>
					<?php foreach($response['result'] as $data): ?>
					<tr>
						<td><?php echo $num+=1 ?></td>
						<td class="text-center"><?php echo fdate($data['date'],'m/d/Y') ?></td>
						<td class="uppercase"><?php echo $data['particulars'] ?></td>
						<td class="text-center"><?php echo $data['or_number'] ?></td>
						<td class="text-right"><?php echo fnumber($data['or_amount'])  == 0 ? '0.00' : fnumber($data['or_amount']) ?></td>
						<td class="text-center"><?php echo $data['cdv_number'] ?></td>
						<td class="text-right"><?php echo fnumber($data['cdv_amount']) == 0 ? '0.00' : fnumber($data['cdv_amount']) ?></td>
						<td class="text-right"><?php echo fnumber($data['balance']) ?></td>
					</tr>
					<?php $endBalance = fnumber($data['balance']) ?>
					<?php endforeach ?>
					<tr>
						<th colspan="6" class="text-right">ENDING BALANCE</th>
						<th class="text-right"><?php echo $endBalance ?></th>
					</tr>
				</tbody>
			</table>
		</div>	
	</div>
</body>
</html>