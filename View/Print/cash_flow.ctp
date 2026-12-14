<!DOCTYPE html>
<html>
<head>
	<title>STATEMENT OF CASH FLOW</title>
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
          <th class="text-center"><br><strong><u>STATEMENT OF CASH FLOW</u></strong></th>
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
	    					<th class="uppercase" style="width: 400px">Cash flows from operating activities</th>
	    					<th style="width:200px"><u></u></th>
	    					<th style="width:200px"><u><?php echo @$response['current_yearx']?></u></th>
	    					<th style="width:120px"><u><?php echo @$response['current_year']?></u></th>
	    				</tr>


	    				<tr>
	    					
	    					<th class="uppercase">Net surplus</th>
	    					<td></td>
                 <?php if(@$response['finalincome']!=0)  {?>
                <td><?php echo @$response['finalincome'] > 0? (fnumber(@$response['finalincome'])):'('.fnumber(abs(floatval(@$response['finalincome']))).')' ?></td>
                <?php } ?>
                <?php if(@$response['lastincome']!=0)  {?>
	    					<td><?php echo @$response['lastincome']?></td>
                <?php } ?>
                <?php if(@$response['finalincome']==0)  {?>
                <td><?php echo('-')?></td>
                <?php } ?>
                <?php if(@$response['lastincome']==0)  {?>
                <td><?php echo ('-')?></td>
                <?php } ?>
	    					
	    				
	    				</tr>
	    				 <tr>
        <td class="uppercase">Add: Non-cash item-deprecation</td>
        <td></td>
        <td>-</td>
        <td>-</td>
   		 </tr>
   		 <tr  class="darken">
	    					
	    					<th class="uppercase">Total Net Surplus</th>
	    					<td></td>
                 <?php if(@$response['totalnetsurplus']!=0)  {?>
                <td><?php echo @$response['totalnetsurplus'] > 0? (fnumber(@$response['totalnetsurplus'])):'('.fnumber(abs(floatval(@$response['totalnetsurplus']))).')' ?></td>
                <?php } ?>
                 <?php if(@$response['lasttotalnetsurplus']!=0)  {?>
	    					<td><?php echo @$response['lasttotalnetsurplus']?></td>
                <?php } ?>
                 <?php if(@$response['totalnetsurplus']==0)  {?>
                <td><?php echo('-')?></td>
                <?php } ?>
                <?php if(@$response['lasttotalnetsurplus']==0)  {?>
                <td><?php echo ('-')?></td>
                <?php } ?>
	    					
	    				
	    				</tr>
	    				<tr>
	    					<th class="uppercase" style="width: 400px">Changes in operating assets and liabilities</th>
	    					<th style="width:200px"><u></u></th>
	    					<th style="width:200px"></th>
	    					<th style="width:120px"></th>
	    				</tr>
	    				<tr>
       	<th class="uppercase">Decrease (increase) in:</th>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
       	<td class="uppercase">Loan Receivables</td>
        <td></td>
         <?php if(@$response['totalloans']!=0)  {?>
      <td><?php echo fnumber(@$response['totalloans'])?></td>
 <?php } ?>
     <?php if(@$response['lastyeartotalloans']!=0)  {?>
	   <td><?php echo @$response['lastyeartotalloans']?></td>
 <?php } ?>
      <?php if(@$response['totalloans']==0)  {?>
                <td><?php echo('-')?></td>
                <?php } ?>
                <?php if(@$response['lastyeartotalloans']==0)  {?>
                <td><?php echo ('-')?></td>
                <?php } ?>
    </tr>
    <tr>
       	<td class="uppercase">Allowance for probable losses on loans</td>
        <td></td>
      <?php if(@$response['assetHeader'][14]['Account']['amount']!= null ) { ?>
            <?php if(@$response['assetHeader'][14]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['assetHeader'][14]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['assetHeader'][14]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['assetHeader'][14]['Account']['last_amount'] != 0 ) { ?>
	     <td><?php echo fnumber(@$response['assetHeader'][14]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['assetHeader'][14]['Account']['amount'] == null ) { ?>
            <?php if(@$response['assetHeader'][14]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['assetHeader'][14]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['assetHeader'][14]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
    <tr>
       	<td class="uppercase">Inventory</td>
        <td></td>
       <?php if(@$response['assetHeader'][31]['Account']['amount']!= null ) { ?>
            <?php if(@$response['assetHeader'][31]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['assetHeader'][31]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['assetHeader'][31]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['assetHeader'][31]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['assetHeader'][31]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['assetHeader'][31]['Account']['amount'] == null ) { ?>
            <?php if(@$response['assetHeader'][31]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['assetHeader'][31]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['assetHeader'][31]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
    <tr>
       	<td class="uppercase">Other current asset</td>
        <td></td>
       <?php if(@$response['assetHeader'][26]['Account']['amount']!= null ) { ?>
            <?php if(@$response['assetHeader'][26]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['assetHeader'][26]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['assetHeader'][26]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['assetHeader'][26]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['assetHeader'][26]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['assetHeader'][26]['Account']['amount'] == null ) { ?>
            <?php if(@$response['assetHeader'][26]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['assetHeader'][26]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['assetHeader'][26]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
    
    <tr>
       	<th class="uppercase">Increase (decrease) in:</th>
        <td></td>
        <td></td>
        <td></td>
    </tr>

     <tr>
       	<td class="uppercase">Savings Deposit</td>
        <td></td>
        <?php if(@$response['totalsavings']!= null ) { ?>
            <?php if(@$response['totalsavings'] != 0 ) { ?>
      <td><?php echo fnumber(@$response['totalsavings']) ?></td>
      <?php } ?>
        <?php } ?>
<?php if(@$response['liabilitiesHeader'][0]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][0]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][0]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>

        <?php if(@$response['totalsavings']== null ) { ?>
            <?php if(@$response['totalsavings'] == 0 ) { ?>
      <td><?php echo ('-') ?></td>
      <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][0]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][0]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>

    </tr>
     <tr>
       	<td class="uppercase">Time Deposit</td>
        <td></td>
       <?php if(@$response['liabilitiesHeader'][1]['Account']['amount']!= null ) { ?>
            <?php if(@$response['liabilitiesHeader'][1]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['liabilitiesHeader'][1]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][1]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][1]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][1]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][1]['Account']['amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][1]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][1]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][1]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
     <tr>
        <td class="uppercase">Loans payable-short-term</td>
        <td></td>
        <td>-</td>
        <td>-</td>
    </tr>
    <tr>
        <td class="uppercase">Accounts payable-short-term</td>
        <td></td>
        <td>-</td>
        <td>-</td>
    </tr>
     <tr>
        <td class="uppercase">Accured expense payable</td>
        <td></td>
        <td>-</td>
        <td>-</td>
    </tr>
    <tr>
       	<td class="uppercase">Due to union/federation</td>
        <td></td>
      <?php if(@$response['liabilitiesHeader'][11]['Account']['amount']!= null ) { ?>
            <?php if(@$response['liabilitiesHeader'][11]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['liabilitiesHeader'][11]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][11]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][11]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][11]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][11]['Account']['amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][11]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][11]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][11]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
    <tr>
       	<td class="uppercase">Interest on share capital payable</td>
        <td></td>
                 <?php if(@$response['liabilitiesHeader'][9]['Account']['amount']!= null ) { ?>
            <?php if(@$response['liabilitiesHeader'][9]['Account']['amount'] != 0 ) { ?>

     <td><?php echo @$response['liabilitiesHeader'][9]['Account']['amount'] > 0? (fnumber(@$response['liabilitiesHeader'][9]['Account']['amount'])):'('.fnumber(abs(floatval(@$response['liabilitiesHeader'][9]['Account']['amount']))).')' ?>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][9]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][9]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][9]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][9]['Account']['amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][9]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][9]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][9]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
     <tr>
       	<td class="uppercase">Patronage refund payable</td>
        <td></td>
      <?php if(@$response['liabilitiesHeader'][10]['Account']['amount']!= null ) { ?>
            <?php if(@$response['liabilitiesHeader'][10]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['liabilitiesHeader'][10]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][10]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][10]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][10]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][10]['Account']['amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][10]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][10]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][10]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
    <tr>
       	<td class="uppercase">Other current liabilities</td>
        <td></td>
     <?php if(@$response['liabilitiesHeader'][13]['Account']['amount']!= null ) { ?>
            <?php if(@$response['liabilitiesHeader'][13]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['liabilitiesHeader'][13]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][13]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][13]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][13]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][13]['Account']['amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][13]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][13]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][13]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
  <tr>
        <td class="uppercase">Mutual benefits fund payable</td>
        <td></td>
        <td>-</td>
        <td>-</td>
    </tr>
    <tr>
       	<td class="uppercase">Retirement fund payable</td>
        <td></td>
     <?php if(@$response['liabilitiesHeader'][16]['Account']['amount']!= null ) { ?>
            <?php if(@$response['liabilitiesHeader'][16]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['liabilitiesHeader'][16]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][16]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['liabilitiesHeader'][16]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['liabilitiesHeader'][16]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['liabilitiesHeader'][16]['Account']['amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][16]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['liabilitiesHeader'][16]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['liabilitiesHeader'][16]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
     <tr>
       	<th class="uppercase">Cash flows from investing activities</th>
        <td></td>
    	<td></td>
    	<td></td>
    </tr>
     <tr>
       	<td class="uppercase">Addition to property and equipment</td>
        <td></td>
        <td>-</td>
        <td>-</td>
    </tr>
    <tr>
        <td class="uppercase">Addition to long term investment</td>
        <td></td>
        <td>-</td>
        <td>-</td>
    </tr>
<tr>
       	<th class="uppercase">Cash flows from member's equity</th>
        <td></td>
    	<td></td>
    	<td></td>
    </tr>
     <tr>
       	<td class="uppercase">increase (decrease) in share capital</td>
        <td></td>
        <?php if(@$response['totalshare']!= null ) { ?>
            <?php if(@$response['totalshare'] != 0 ) { ?>
      <td><?php echo fnumber(@$response['totalshare']) ?></td>
       <?php } ?>
        <?php } ?>
	      <?php if(@$response['equitiesHeader'][2]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['equitiesHeader'][2]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['equitiesHeader'][2]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['totalshare']== null ) { ?>
            <?php if(@$response['totalshare'] == 0 ) { ?>
      <td><?php echo ('-') ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['equitiesHeader'][2]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['equitiesHeader'][2]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
    <tr>
       	<td class="uppercase">increase (decrease) in donations and grants</td>
        <td></td>
         <?php if(@$response['equitiesHeader'][11]['Account']['amount']!= null ) { ?>
            <?php if(@$response['equitiesHeader'][11]['Account']['amount'] != 0 ) { ?>

      <td><?php echo fnumber(@$response['equitiesHeader'][11]['Account']['amount']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['equitiesHeader'][11]['Account']['last_amount'] != null ) { ?>
            <?php if(@$response['equitiesHeader'][11]['Account']['last_amount'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['equitiesHeader'][11]['Account']['last_amount']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['equitiesHeader'][11]['Account']['amount'] == null ) { ?>
            <?php if(@$response['equitiesHeader'][11]['Account']['amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['equitiesHeader'][11]['Account']['last_amount'] == null ) { ?>
            <?php if(@$response['equitiesHeader'][11]['Account']['last_amount'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
     <tr>
       	<th class="uppercase">increase (decrease) in Statutory fund</th>
        <td></td>
           <?php if(@$response['currenttotalstatutory']!= null ) { ?>
            <?php if(@$response['currenttotalstatutory']!= 0 ) { ?>

      <td><?php echo fnumber(@$response['currenttotalstatutory']) ?></td>
       <?php } ?>
        <?php } ?>
        <?php if(@$response['lasttotalstatutory'] != null ) { ?>
            <?php if(@$response['lasttotalstatutory'] != 0 ) { ?>
       <td><?php echo fnumber(@$response['lasttotalstatutory']) ?></td>
        <?php } ?>
        <?php } ?>
         <?php if(@$response['currenttotalstatutory'] == null ) { ?>
            <?php if(@$response['currenttotalstatutory'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['lasttotalstatutory'] == null ) { ?>
            <?php if(@$response['lasttotalstatutory'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
      <tr >
       	<th class="uppercase">Net increase (decrease) in cash and cash equivalent</th>
        <td></td>
         <?php if(@$response['beginingcashequivalent']!= null ) { ?>
            <?php if(@$response['beginingcashequivalent'] != 0 ) { ?>
                <td><?php echo @$response['beginingcashequivalent'] > 0? (fnumber(@$response['beginingcashequivalent'])):'('.fnumber(abs(floatval(@$response['beginingcashequivalent']))).')' ?></td>
                 <?php } ?>
        <?php } ?>
	     <?php if(@$response['lastyeartotalcashequivalent']!= null ) { ?>
            <?php if(@$response['lastyeartotalcashequivalent'] != 0 ) { ?>
                <td><?php echo @$response['lastyeartotalcashequivalent'] > 0? (fnumber(@$response['lastyeartotalcashequivalent'])):'('.fnumber(abs(floatval(@$response['lastyeartotalcashequivalent']))).')' ?></td>
                 <?php } ?>
        <?php } ?>
        <?php if(@$response['beginingcashequivalent'] == null ) { ?>
            <?php if(@$response['beginingcashequivalent'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['lastyeartotalcashequivalent'] == null ) { ?>
            <?php if(@$response['lastyeartotalcashequivalent'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
     <tr  class="bg-success">
       	<th class="uppercase">Cash and cash equivalents at the beginning of the year</th>
        <td></td>
                 <?php if(@$response['beginingcashequivalent']!= null ) { ?>
            <?php if(@$response['beginingcashequivalent'] != 0 ) { ?>
                <td><?php echo @$response['beginingcashequivalent'] > 0? (fnumber(@$response['beginingcashequivalent'])):'('.fnumber(abs(floatval(@$response['beginingcashequivalent']))).')' ?></td>
                 <?php } ?>
        <?php } ?>
       <?php if(@$response['lastyeartotalcashequivalent']!= null ) { ?>
            <?php if(@$response['lastyeartotalcashequivalent'] != 0 ) { ?>
                <td><?php echo @$response['lastyeartotalcashequivalent'] > 0? (fnumber(@$response['lastyeartotalcashequivalent'])):'('.fnumber(abs(floatval(@$response['lastyeartotalcashequivalent']))).')' ?></td>
                 <?php } ?>
        <?php } ?>
        <?php if(@$response['beginingcashequivalent'] == null ) { ?>
            <?php if(@$response['beginingcashequivalent'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
        <?php if(@$response['lastyeartotalcashequivalent'] == null ) { ?>
            <?php if(@$response['lastyeartotalcashequivalent'] == 0 ) { ?>
       <td><?php echo ('-') ?></td>
        <?php } ?>
        <?php } ?>
    </tr>
            <tr  class="darken ">
                <th class="uppercase">Cash and cash equivalents at the end of the year</th>
                     <td></td>
                         <?php if(@$response['beginingcashequivalent']!= null ) { ?>
                         <?php if(@$response['beginingcashequivalent'] != 0 ) { ?>
                     <td><?php echo @$response['beginingcashequivalent'] > 0? (fnumber(@$response['beginingcashequivalent'])):'('.fnumber(abs(floatval(@$response['beginingcashequivalent']))).')' ?></td>
                         <?php } ?>
                         <?php } ?>
                         <?php if(@$response['lastyeartotalcashequivalent']!= null ) { ?>
                         <?php if(@$response['lastyeartotalcashequivalent'] != 0 ) { ?>
                     <td><?php echo @$response['lastyeartotalcashequivalent'] > 0? (fnumber(@$response['lastyeartotalcashequivalent'])):'('.fnumber(abs(floatval(@$response['lastyeartotalcashequivalent']))).')' ?></td>
                         <?php } ?>
                         <?php } ?>
                         <?php if(@$response['beginingcashequivalent'] == null ) { ?>
                         <?php if(@$response['beginingcashequivalent'] == 0 ) { ?>
                    <td><?php echo ('-') ?></td>
                        <?php } ?>
                        <?php } ?>
                        <?php if(@$response['lastyeartotalcashequivalent'] == null ) { ?>
                        <?php if(@$response['lastyeartotalcashequivalent'] == 0 ) { ?>
                    <td><?php echo ('-') ?></td>
                        <?php } ?>
                        <?php } ?>
            </tr>




	    			</tbody>
	    			
	    		</table>
	    	</div>
  </div>
  </div>
</body>
</html>



