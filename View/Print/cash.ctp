<!DOCTYPE html>
<html>
<head>
	<title>Insurance Withdrawal Report</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	<style>
		.shares-table {
			font-size: 11px;
		}
		.bottom- {
    border-bottom-style:solid;border-bottom:4px double black;
  } 
	</style>
</head>
<body>
	<div class="row">
		<div class="col-md-12">    
	    <div class="text-center uppercase" style="padding:20px 0px 0px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
	    <div class="text-center uppercase" style="padding:0px 0px 20px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
	    <div class="text-center uppercase" style="padding:0px 0px 20px 0px; font-size: 16px"><strong><u>Insurance Withdrawal
Insurance Withdrawal Report</u></strong></div>
	  </div>
	  
		<div class="col-md-12">
			 <table class="table table-striped center">
			 <thead>
					<tr>
						<td class="w30px">#</td>
						<th class="w150px">ID NUMBER</th>
						<th>NAME</th>
						<th>CLUSTER</th>
						<th>CURRENT BALANCE</th>
						<th>REQUESTED AMOUNT</th>
					</tr>
			 </thead>
				<tbody>
					
					<?php foreach($datas as $share): ?>
						
					<tr>
						<td><?php echo $num+=1 ?></td>
						<td><?php echo $share['code'] ?></td>
						<td><?php echo $share['clusterID'] ?></td>
						<td><?php echo $share['total_amount'] ?></td>
						<td><?php echo $share['amount'] ?></td>
						
					</tr>
					<?php endforeach ?>
				</tbody>
				
				
			</table>
		</div>
		
	</div>
</body>
</html>


Insurance Withdrawal