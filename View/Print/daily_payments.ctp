<!DOCTYPE html>
<html>
<head>
  <title>Daily Payments Report</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style type="text/css">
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
          <th class="text-center"><br><strong><u>DAILY PAYMENTS NOTIFICATIONS</u></strong></th>
        </tr>
        <tr>
          <th>&nbsp;&nbsp;</th>
        </tr>
        <tr class="text-center">
          <th class="text-center"><?php echo fdate($date,'F d, Y') ?></th>
        </tr>
        <tr>
          <th>&nbsp;&nbsp;</th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>
  
    <div class="col-md-12">
      <table class="table table-striped center">
  			<thead>
  				<tr>
  					<th style="width:30px" class=" p-3 mb-2 bg-primary text-white">#</th>
  					<th style="width:120px" class=" p-3 mb-2 bg-primary text-white">LOAN NUMBER</th>
  					<th class=" p-3 mb-2 bg-primary text-white">NAME</th>
  					<th class="text-right p-3 mb-2 bg-primary text-white">PRINCIPAL BALANCE</th>
    					<th class="text-right p-3 mb-2 bg-primary text-white">INTEREST BALANCE</th>
    					<th class="text-right p-3 mb-2 bg-primary text-white">PENALTY BALANCE</th>
  					<th style="width:120px" class=" p-3 mb-2 bg-primary text-white">STATUS</th>
  				</tr>
  			</thead>
  			<tbody>
  				<?php $index = 0;?>
  			  <?php foreach($datas as $data): ?>
  			  
  				<tr>
  					<td><?php echo $index+=1; ?></td>
  					<td class="uppercase"><?php	echo $data['code']?></td>
  					<td class="uppercase text-left"><?php	echo $data['loaners_name']?></td>
  					<td class="text-right"><?php echo $data['principal_balance'] > 1 ? fnumber($data['principal_balance']): '0.00'?></td>
  					<td class="text-right"><?php echo $data['interest_balance'] > 1 ? fnumber($data['interest_balance']): '0.00'?></td>
  					<td class="text-right"><?php echo $data['penalty_balance'] > 1 ? fnumber($data['penalty_balance']): '0.00'?></td>
  					<td><?php echo $data['paid'] == 1? 'PAID':'NOT PAID'?></td>
  				</tr>
  				
  				<?php endforeach ?>
  				<?php if (empty($datas)) { ?>
  					<tr>
              <td colspan="7">No payments scheduled for today.</td>
            </tr>
  				<?php } ?>
  			</tbody>
  		</table>
    </div>
  </div>
</body>
</html>



