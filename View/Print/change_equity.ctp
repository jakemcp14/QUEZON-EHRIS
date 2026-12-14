<!DOCTYPE html>
<html>
<head>
	<title>STATEMENT OF CHANGE IN EQUITY</title>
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
	        <th class="text-center"><br><strong><u>STATEMENT OF CHANGES IN EQUITY</u></strong></th>
	      </tr>
	      <tr>
	      	<th>&nbsp;&nbsp;</th>
	      </tr>
	      <tr >
	        <th class="text-center"> as of <?php echo date('F d, Y',strtotime(@$response['endDate']))?></th>
	      </tr>
	      <tr>
	      	<th>&nbsp;&nbsp;</th>
	      </tr>
	    </table>
	    <table style="width: 35%;float: right;">

	    </table>
	  </div>

    		<div class="col-md-12">
	    		<table class="table table-bordered">
	    			<tbody>
	    				<tr class="bg-primary">
	    					<th style="width: 400px" class="text-center"></th>
	    					<th style="width:160px"><u></u></th>
	    					<th style="width:160px"><u><?php echo @$response['current_yearx']?></u></th>
	    					<th style="width:116px"><u><?php echo @$response['current_year']?></u></th>
	    				</tr>
	    				
	    				<tr>
	    					
	    					<th class="uppercase">Share capital</th>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					 
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Authorized</th>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					
	    				</tr>
	    				<tr>
	    					
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Beginning Balance </th>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']!=0) { ?>
							<td><?php echo @$response['equitiesHeader'][2]['Account']['last_amount'] > 0? (fnumber(@$response['equitiesHeader'][2]['Account']['last_amount'])):'('.fnumber(abs(floatval(@$response['equitiesHeader'][2]['Account']['last_amount']))).')' ?></td>	    					
							<?php } ?>
	    					<?php } ?>
	    					<td>-</td>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Add: additional capital</td>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['amount']!=0) { ?>
	    					<td><?php echo @$response['equitiesHeader'][2]['Account']['amount'] > 0? (fnumber(@$response['equitiesHeader'][2]['Account']['amount'])):'('.fnumber(abs(floatval(@$response['equitiesHeader'][2]['Account']['amount']))).')' ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][2]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">less: Withdrawal in  capital</td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase">-</td>
	    					<td class="uppercase">-</td>
	    				
	    				</tr>
	    				<tr  class="darken">

	    					<th class="uppercase" style="padding: 5px 60px">Total paid-up share capital</th>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['currenttoalpaid']!=null) { ?>
	    					<?php if (@$response['currenttoalpaid']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttoalpaid']) ?></td>
	    					<?php } ?>
	    					<?php } ?>

	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][2]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttoalpaid']==null) { ?>
	    					<?php if (@$response['currenttoalpaid']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][2]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					
	    				
	    				</tr>



	    				<tr>
	    					
	    					<th class="uppercase">Donation/grants</th>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Beginning Balance </th>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][11]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<td>-</td>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					 
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Add (less): Receipts </td>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][11]['Account']['amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][11]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 116px">Deductions </td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase">-</td>
	    					<td class="uppercase">-</td>
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px"> Ending Balance </th>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['currenttotaldonations']!=null) { ?>
	    					<?php if (@$response['currenttotaldonations']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttotaldonations']) ?></td>
	    					<?php } ?>
	    					<?php } ?>

	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][11]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttotaldonations']==null) { ?>
	    					<?php if (@$response['currenttotaldonations']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][11]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>



	    				<tr>
	    					
	    					<th class="uppercase">Reserve fund</th>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Beginning Balance </th>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][13]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<td>-</td>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					 
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Add (less): Provisions </td>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][13]['Account']['amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][13]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 116px">Deductions </td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase">-</td>
	    					<td class="uppercase">-</td>
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px"> Ending Balance </th>
	    					<td></td>
	    					<?php if (@$response['currenttotalreserve']!=null) { ?>
	    					<?php if (@$response['currenttotalreserve']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttotalreserve']) ?></td>
	    					<?php } ?>
	    					<?php } ?>

	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][13]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttotalreserve']==null) { ?>
	    					<?php if (@$response['currenttotalreserve']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][13]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>






	    				<tr>
	    					
	    					<th class="uppercase">Education and training fund - local</th>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					<td class="uppercase"></td>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Beginning Balance </th>
	    					<td class="uppercase"></td>
	    					
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][14]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<td>-</td>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					 
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Add (less): Provisions </td>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][14]['Account']['amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][14]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 116px">Deductions </td>
	    					<td></td>
	    					<td>-</td>
	    					<td>-</td>
	    				
	    				</tr>
	    					<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Additional fund </td>
	    					<td></td>
	    					<td>-</td>
	    					<td>-</td>
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px"> Ending Balance </th>
	    					<td></td>
	    					<?php if (@$response['currenttotaleduc']!=null) { ?>
	    					<?php if (@$response['currenttotaleduc']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttotaleduc']) ?></td>
	    					<?php } ?>
	    					<?php } ?>

	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][14]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttotaleduc']==null) { ?>
	    					<?php if (@$response['currenttotaleduc']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][14]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>



						<tr>
	    					
	    					<th class="uppercase">Optional fund </th>
	    					<td></td>
	    					<td></td>
	    					<td></td>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Beginning Balance </th>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][16]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<td>-</td>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					 
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Add (less): Provisions </td>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][16]['Account']['amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][16]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 116px">Deductions </td>
	    					<td></td>
	    					<td>-</td>
	    					<td>-</td>
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px"> Ending Balance </th>
	    					<td></td>
	    					<?php if (@$response['currenttotaloption']!=null) { ?>
	    					<?php if (@$response['currenttotaloption']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttotaloption']) ?></td>
	    					<?php } ?>
	    					<?php } ?>

	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][16]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttotaloption']==null) { ?>
	    					<?php if (@$response['currenttotaloption']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][16]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				
	    				</tr>





							<tr>
	    					
	    					<th class="uppercase">Community fund </th>
	    					<td></td>
	    					<td></td>
	    					<td></td>
	    					
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px">Beginning Balance </th>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][15]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<td>-</td>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					 
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 60px">Add (less): Provisions </td>
	    					<td></td>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][15]['Account']['amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][15]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				</tr>
	    				<tr>
	    					
	    					<td class="uppercase" style="padding: 5px 116px">Deductions </td>
	    					<td></td>
	    					<td>-</td>
	    					<td>-</td>
	    				
	    				</tr>
	    				<tr>
	    					
	    					<th class="uppercase" style="padding: 5px 60px"> Ending Balance </th>
	    					<td></td>
	    					<?php if (@$response['currenttotalcomm']!=null) { ?>
	    					<?php if (@$response['currenttotalcomm']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttotalcomm']) ?></td>
	    					<?php } ?>
	    					<?php } ?>

	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']!=null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']!=0) { ?>
	    					<td><?php echo fnumber(@$response['equitiesHeader'][15]['Account']['last_amount']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttotalcomm']==null) { ?>
	    					<?php if (@$response['currenttotalcomm']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']==null) { ?>
	    					<?php if (@$response['equitiesHeader'][15]['Account']['last_amount']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>

	    				<tr  class="darken">
	    					
	    					<th class="uppercase">Total statutory fund </th>
	    					<td class="uppercase"></td>
	    					<?php if (@$response['currenttotalstatutory']!=null) { ?>
	    					<?php if (@$response['currenttotalstatutory']!=0) { ?>
	    					<td><?php echo fnumber(@$response['currenttotalstatutory']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['lasttotalstatutory']!=null) { ?>
	    					<?php if (@$response['lasttotalstatutory']!=0) { ?>
	    					<td><?php echo fnumber(@$response['lasttotalstatutory']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['currenttotalstatutory']==null) { ?>
	    					<?php if (@$response['currenttotalstatutory']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['lasttotalstatutory']==null) { ?>
	    					<?php if (@$response['lasttotalstatutory']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>
	    				<tr  class="darken">
	    					
	    					<th class="uppercase">Total equity </th>
	    					<td></td>
	    					<?php if (@$response['total']['currenttotalEquities']!=null) { ?>
	    					<?php if (@$response['total']['currenttotalEquities']!=0) { ?>
	    					<td><?php echo fnumber(@$response['total']['currenttotalEquities']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['total']['lastequities']!=null) { ?>
	    					<?php if (@$response['total']['lastequities']!=0) { ?>
	    					<td><?php echo fnumber(@$response['total']['lastequities']) ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['total']['currenttotalEquities']==null) { ?>
	    					<?php if (@$response['total']['currenttotalEquities']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    					<?php if (@$response['total']['lastequities']==null) { ?>
	    					<?php if (@$response['total']['lastequities']==0) { ?>
	    					<td><?php echo ('-') ?></td>
	    					<?php } ?>
	    					<?php } ?>
	    				
	    				</tr>

	    			</tbody>
	    			
	    		</table>
	    	</div>
  </div>
</body>
</html>



