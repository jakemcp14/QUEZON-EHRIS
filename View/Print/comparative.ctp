<!DOCTYPE html>
<html>
<head>
  <title>COMPARATIVE REPORT</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>
	.shares-table {
	  font-size: 11px;
	}
  </style>
</head>
<body>
  <div class="clearfix"></div><hr> 
  <table width="100%">
    <tr>
      <th style="width: 45%" class="text-right">
        <img src="<?php echo '/assets/img/porac.png'?>"style="width:70px; height:65px;">
      </th>
      <th class="text-center" style="width: 17%">
        <b>Republic of the Philippines</b><br><b>Province of Pampanga</b><br><b>Municipality of Porac</b>
      </th>
      <th style="width: 38%"></th>
    </tr>
  </table>

  <div class="clearfix"></div><hr>
  <div class="col-md-12">
  	<div class="text-center uppercase">
      <strong style="font-size: 20px">
        COMPARATIVE INCOME FROM BUSINESS
      </strong>
    </div>
   
  </div>
 <hr>
 <br>
  <div class="col-md-12">
	<table class="table table-striped center">
	  <thead>
      <tr style="background-color: lightgray">
        <th colspan="11" class="text-center"><b style="color: red"><?php echo $response['prev_year'] ?></b></th>
      </tr>
	    <tr style="background-color: #f4f48d">
        <th class="text-center" rowspan="2" style="background-color: yellowgreen !important">MONTH</th>
        <th class="text-center"><?php echo $response['total_last']['first'] > 0 ? fnumber($response['total_last']['first'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['second'] > 0 ? fnumber($response['total_last']['second'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['third'] > 0 ? fnumber($response['total_last']['third'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['forth'] > 0 ? fnumber($response['total_last']['forth'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['fifth'] > 0 ? fnumber($response['total_last']['fifth'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['sixth'] > 0 ? fnumber($response['total_last']['sixth'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['seventh'] > 0 ? fnumber($response['total_last']['seventh'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['eight'] > 0 ? fnumber($response['total_last']['eight'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['nine'] > 0 ? fnumber($response['total_last']['nine'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total_last']['ten'] > 0 ? fnumber($response['total_last']['ten'],2) : '0.00' ?></th>
      </tr>
      <tr>
        <th class="text-center">BUSINESS TAX</th>
        <th class="text-center">MAYOR'S<br>PERMIT</th>
        <th class="text-center">OCCUPATION<br>FEE</th>
        <th class="text-center">WEIGHT & <br> MEASURE</th>
        <th class="text-center">HEALTH FEE</th>
        <th class="text-center">ZONING/LOCATION</th>
        <th class="text-center">GARBAGE FEE</th>
        <th class="text-center">FINES & <br> PENALTIES</th>
        <th class="text-center">OTHER FEES</th>
        <th class="text-center">TOTAL</th>
      </tr>
	  </thead>
	  <tbody>
		<?php $num = 0; ?>
    <?php if(!empty($response['data'])){ ?>
  		<?php foreach($response['data'] as $data):?>
  		  <tr>
  			<td class="text-right uppercase" style="background-color: yellowgreen"><?php echo $data['month'] ?></td>
  			<td class="text-center uppercase"><?php echo $data['totalTax'] > 0 ?fnumber($data['totalTax'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalMfee'] > 0 ?fnumber($data['totalMfee'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalOccupation'] > 0 ?fnumber($data['totalOccupation'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalWeight'] > 0 ?fnumber($data['totalWeight'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalParking'] > 0 ?fnumber($data['totalWeight'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalZoning'] > 0 ?fnumber($data['totalZoning'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalGarbage'] > 0 ?fnumber($data['totalGarbage'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalPen'] > 0 ?fnumber($data['totalPen'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['totalOther'] > 0 ?fnumber($data['totalOther'],2) : '0.00' ?></td>
        <td class="text-center uppercase"><?php echo $data['total'] > 0 ?fnumber($data['total'],2) : '0.00' ?></td>
  		  </tr>
  		<?php  endforeach ?>
    <?php } ?>
	  </tbody>
    <tfoot>
      <tr style="background-color: #f4f48d">
        <th class="text-left">Total</th>
        <th class="text-center"><?php echo $response['total']['firstTotal'] > 0 ?fnumber($response['total']['firstTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['secondTotal'] > 0 ?fnumber($response['total']['secondTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['thirdTotal'] > 0 ?fnumber($response['total']['thirdTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['forthTotal'] > 0 ?fnumber($response['total']['forthTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['fifthTotal'] > 0 ?fnumber($response['total']['fifthTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['sixthTotal'] > 0 ?fnumber($response['total']['sixthTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['seventhTotal'] > 0 ?fnumber($response['total']['seventhTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['eightTotal'] > 0 ?fnumber($response['total']['eightTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['nineTotal'] > 0 ?fnumber($response['total']['nineTotal'],2) : '0.00' ?></th>
        <th class="text-center"><?php echo $response['total']['tenTotal'] > 0 ?fnumber($response['total']['tenTotal'],2) : '0.00' ?></th>
      </tr>
    </tfoot>
	</table>
  </div>
		
</div>
</body>
</html>


