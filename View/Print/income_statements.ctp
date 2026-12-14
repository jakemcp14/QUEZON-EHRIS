<!DOCTYPE html>
<html>
<head>
	<title>STATEMENT OF OPERATION/COMPREHENSIVE INCOME</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body>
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
        <th class="text-center"><br><strong><u>STATEMENT OF OPERATION/COMPREHENSIVE INCOME</u></strong></th>
      </tr>
      <tr>
      	<th>&nbsp;</th>
      </tr>
      <tr >
        <th class="text-center"> as of <?php echo $response['date'] ?></th>
      </tr>
      <tr>
      	<th>&nbsp;</th>
      </tr>
    </table>
    <table style="width: 35%;float: right;">

    </table>
  </div>
	    	<!-- <div class="col-md-12">
	    		  <div class="text-center uppercase" style="padding:10px 0px 10px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
			    <img src="/webroot/assets/img/logs.png" id="phot2">
			    <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('cda_registration_no') ?></strong></div>
			    <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
			    <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('email') ?></strong></div>
			    <div class="text-center uppercase" style="padding:0px 0px 10px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('telephone') ?></strong></div>
	    		<div class="text-center" style="padding:5px 0px">STATEMENT OF OPERATION/COMPREHENSIVE INCOME</div>
	    		<div class="text-center" style="padding:0px 0px 20px 0px"> as of <?php echo $response['startDate'] ?></div>
	    	</div> -->

    <div class="col-md-12">
	    		<table class="table table-bordered">
	    			<tbody>
	    				<tr class="bg-primary">
	    					<th class="text-center">REVENUES</th>
	    					<th style="width:120px"></th>
	    				</tr>
	    				<?php foreach($response['result']['revenues'] as $rev): ?>
	    				<tr>
							<td><?php echo strtoupper($rev['Account']['name']) ?></td>
							<td class="text-right"> <?php echo $rev[0]['total'] > 0 ? number_format($rev[0]['total'],2):'('.number_format(abs($rev[0]['total']),2).')' ?></td>
	    				</tr> <!--{{ entry[0]['total'] > 0? (entry[0]['total'] 3| number:2):'(' + ((entry[0]['total'] | abs) | number:2) + ')' }}-->
	    				
	    				<?php endforeach ?>
	    				
	    				<tr class="bg-success">
	    					<th class="text-right">TOTAL REVENUES</th>
	    					<th class="text-right"><?php echo $response['total']['revenues'] > 0 ? number_format($response['total']['revenues'],2) : '('.number_format(abs($response['total']['revenues']),2).')' ?></th>
	    				</tr> <!--{{ data.total.revenues > 0? (data.total.revenues | number:2):'(' + ((data.total.revenues | abs) | number:2) + ')' }}-->
	    				<tr>
	    					<td colspan="2" style="height:50px"></td>
	    				</tr>
	    			</tbody>

	    			<tbody>
	    				<tr class="bg-primary">
	    					<th class="text-center">EXPENSES</th>
	    					<th></th>
	    				</tr>
	    				
	    				<?php foreach($response['result']['expenses'] as $ex): ?>
	    				<tr>
							<td><?php echo strtoupper($ex['Account']['name']) ?></td>
							<td class="text-right"><?php echo $ex[0]['total'] > 0 ? number_format($ex[0]['total'],2) : '('.number_format(abs($ex[0]['total']),2).')' ?></td>
	    				</tr>
	    				<?php endforeach ?>
	    				
	    				<tr class="bg-success">
	    					<th class="text-right">TOTAL EXPENSES</th>
	    					<th class="text-right"><?php echo $response['total']['expenses'] > 0 ? number_format($response['total']['expenses'],2) : '('.number_format(abs($response['total']['expenses']),2).')' ?></th>
	    				</tr>
	    				<tr>
	    					<td colspan="2" style="height:20px"></td>
	    				</tr>
	    			</tbody>
	    			<tbody>
	    				<tr class="darken">
	    					<th class="text-right">TOTAL INCOME</th>
	    					<th class="text-right"><?php echo $response['total']['netIncome'] > 0 ? number_format($response['total']['netIncome'],2) : '('.number_format(abs($response['total']['netIncome']),2).')' ?></th>
	    				</tr>
	    			</tbody>
	    		</table>
	    	</div>
  </div>
</body>
</html>



