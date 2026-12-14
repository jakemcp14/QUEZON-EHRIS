<!DOCTYPE html>
<html>
<head>
	<title>Mas Savings Report</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
	<style>
		.shares-table {
			font-size: 11px;
		}
	</style>
</head>
<body>
	<div class="row">
		<div class="col-md-12">    
	    <div class="text-center uppercase" style="padding:20px 0px">Mas Savings Report</div>
	  </div>
	  <!--<?php echo print_r($masSavings);?>-->
		<!--<div class="col-md-12">-->
		<!--	 <table class="table table-bordered table-hover shares-table center">-->
		<!--		<thead>-->
		<!--			<tr>-->
		<!--				<th>#</th>-->
		<!--				<th style="width:60px">ID #</th>-->
		<!--				<th>NAME</th>-->
		<!--				<th>JAN.</th>-->
		<!--				<th>FEB.</th>-->
		<!--				<th>MAR.</th>-->
		<!--				<th>APR.</th>-->
		<!--				<th>MAY.</th>-->
		<!--				<th>JUN.</th>-->
		<!--				<th>JUL.</th>-->
		<!--				<th>AUG.</th>-->
		<!--				<th>SEP.</th>-->
		<!--				<th>OCT.</th>-->
		<!--				<th>NOV.</th>-->
		<!--				<th>DEC.</th>-->
		<!--			</tr>-->
		<!--		</thead>-->
		<!--		<tbody>-->
		<!--			<?php $num=0 ?>-->
		<!--			<?php foreach($members as $member): ?>-->
		<!--			<tr>-->
		<!--				<td><?php echo $num+=1 ?></td>-->
		<!--				<td><?php echo $member['code'] ?></td>-->
		<!--				<td class="text-left"><?php echo $member['name'] ?></td>-->
		<!--				<?php foreach($months as $month=>$maxDay): ?>-->
		<!--				<td class="text-right"><?php echo number_format($member['shares']["$year-$month"]['balance'], 2) ?></td>-->
		<!--				<?php endforeach ?>-->
		<!--			</tr>-->
		<!--			<?php endforeach ?>-->
		<!--		</tbody>-->
		<!--	</table>-->
		<!--</div>-->
		<div class="col-md-12">
			<table class="table table-bordered center vcenter">
					<thead>
						<tr>
							<td class="w30px">#</td>
							<th>MEMBER ID</th>
							<th>NAME</th>
							<th class="w60px">AMOUNT</th>
							<!--<th class="text-right">PERCENT</th>-->
							<!--<th class="w80px"></th>-->
						</tr>
					</thead>
					<tbody>
						<?php $k=0; foreach($masSavings as $member): ?>
						<tr ng-repeat="share in datas">
							<td><?php echo $k=$k+1;?></td>
							<td><?php echo $member['code'] ?></td>
							<td class="uppercase"><?php echo $member['name'] ?></td>
							<td class="uppercase text-right"><?php echo  $member['shares']?></td>
							<!--<td class="uppercase text-right">{{ share.percent }}</td>-->
							
						</tr>
						<?php endforeach ?>
						<tr>
							<td></td>
							<td></td>
							<th>TOTAL</th>
							<th class="text-right"><?php echo number_format($addmasSavingsAll, 2, '.', '');?></th>
							
						</tr>
					</tbody>
				</table>
		</div>
	</div>
</body>
</html>



