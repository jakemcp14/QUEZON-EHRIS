<!DOCTYPE html>
<html>
<head>
	<title>SHARE CAPITALS REPORT</title>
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
   .bottom- {
      border-bottom-style:solid;border-bottom:4px double black;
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
        <th class="text-center"><br><strong><u>SHARE CAPITAL REPORT OF <i><?php echo $member; ?></u></strong></th>
      </tr>
    </table>
    <hr>
  </div>
    <div class="col-md-12">
      <table class="table vcenter">
        <tr class="bg-primary">
          <th class="text-left" colspan="4">ACCOUNT INFORMATION</th>
        </tr>
        <tr>
          <td style="width:150px">MEMBER ID :</td>
          <td class="uppercase italic"><?php echo @$shareCap['member_code'] ?></td>
          <td style="width:150px">MEMBER NAME :</td>
          <td class="uppercase italic"><?php echo @$member ?></td>
  
        </tr>

        <tr>
          <td>DATE :</td>
          <td class="uppercase italic"><?php echo fdate(@$shareCap['ShareCapital']['date']) ?></td>
          <td><strong>TOTAL BALANCE :</strong></td>
          <th class="uppercase italic"><?php echo fnumber(@$shareCap['balance'],2) ?></th>

        </tr>
      </table>
    </div>
		<div class="col-md-12">
			<table class="table table-striped">
  			<thead>
  				<tr>
            <th class="w30px p-3 mb-2 bg-primary text-white">#</th>
  					<th class="text-center p-3 mb-2 bg-primary text-white">DATE </th>
  					<th class="text-center p-3 mb-2 bg-primary text-white">REFERENCE NO </th>
            <th class="text-center p-3 mb-2 bg-primary text-white">DEPOSIT</th>
            <th class="text-center p-3 mb-2 bg-primary text-white">WITHDRAWAL</th>
  					<th class="text-center p-3 mb-2 bg-primary text-white">AMOUNT</th>
  				</tr>
  			</thead>
  			<tbody>		
  				<?php $index = 0; foreach($datas as $data): ?>
  				<tr ng-repeat="share in data">
            <td><?php echo $index+=1; ?></td>
            <td class="uppercase text-center"><?php echo fdate($data['date']) ?></td>
            <td class="text-center"><?php echo $data['code'] ?></td>
            <td class="uppercase text-right"><?php echo $data['withdraw'] == 0 ? fnumber($data['amount'],2) : '' ?></td>
            <td class="uppercase text-right"><?php echo $data['withdraw'] == 1 ? fnumber($data['amount'],2) : '' ?></td>
            <td class="uppercase text-right"><?php echo '* '. fnumber($data['amount']) ?></td>
          </tr>
  				<?php endforeach ?>
  				<tr>
					  <th class="bottom-" colspan="5">TOTAL</th>
					  <th class="uppercase text-right bottom-"><?php echo fnumber($total) ?></th>
					</tr>
  				<?php if (empty($datas)) { ?>
					<tr>
    					<td colspan="4" class="text-center">No data available ...</td>
    				</tr>
    			<?php } ?>
  			</tbody>
  		</table>
		</div>
		
	</div>
</body>
</html>


