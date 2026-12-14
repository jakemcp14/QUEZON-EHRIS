<!DOCTYPE html>
<html>
<head>
  <title>DIVIDENDS</title>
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
          <th class="text-center"><br><strong><u>DIVIDENDS REPORT</u></strong></th>
        </tr>
        </tr>
         <tr >
          <th class="text-center"><sup><?php echo $date != '' ? ('As Of ' . fdate($date,'F d, Y')):'' ?></sup></th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>
  		
    	<div class="col-md-12">
        <div style="width:100%; height:100%;">
  			 <table class="table  table-striped shares-table center table-condensed">
	  				<thead>
	      			<tr class="bg-primary">
	             	<th class="text-center">#</th>
                <th class="text-center">PB NO.</th>
              	<th class="text-center">NAME OF MEMBERS</th>
              	<th class="text-center">SHARE CAPITAL</th>
    	  				<th class="text-center">PERCENT</th>
    	  				<th class="text-center">DIVIDENDS</th>
    	  				<th class="text-center">AMOUNT DUE</th>
	            </tr>
	  				</thead>
	  				<tbody>
              <?php if(!empty($data)){ ?>
  	  				  <?php $index=0;
  	              foreach ($data as $mydata) {
                    $index++;
    	    					echo "<tr>";
    	    					echo "<td>".$index."</td>";
                    echo "<td class='text-center uppercase'>".$mydata["code"]."</td>";
    	    					echo "<td class='text-left uppercase'>".$mydata["name"]."</td>";
    	    					echo "<td class='text-right'>".fnumber($mydata['shareTotal'])."</td>";
    	    					echo "<td class='text-right'>".fnumber($mydata['allPercent'])."%</td>";
    	    					echo "<td class='text-right'>".fnumber($mydata['allDividends'])."</td>";
    	    					echo "<td class='text-right'>".fnumber($mydata['allDividends'],2)."</td>";
    	    					echo "</tr>";
    	            } ?>

  	  					<tr>
  	  						<th class="text-right uppercase border-bottom-double" colspan="3">TOTAL</th>
  	  						<th class="text-right border-bottom-double"><?php echo fnumber($allShare,2) ?></th>
  	  						<th class="text-right border-bottom-double"><?php echo fnumber($allPercent,2) ?>%</th>
  	  						<th class="text-right border-bottom-double"><?php echo fnumber($allDividends,2) ?></th>
  	  						<th class="text-right border-bottom-double"><?php echo fnumber($allDividends,2) ?></th>
  	  					</tr>
              <?php } ?>
	  				</tbody>
  				</table>
      	</div>
      <div style="font-size: 10px;bottom:0px">
        Date Printed: <?php echo Date('l , F d, Y h:i:s A') ?>
      </div>
     </div>
    </div>  		
</body>
</html>
<style type="text/css">
	.border-bottom-double {
		border-bottm-style:solid;
		border-bottom:4px double black;
	}
</style>