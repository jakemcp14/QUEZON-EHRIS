<!DOCTYPE html>
<html>
<head>
  <title>MEMBERS</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>
  /*body { font-family: Times New Roman;}*/
  #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:70%;
      width: 85px;
      height: 85px;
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
          <th class="text-center">Telephone No: <?php echo $this->Global->Settings('telephone') ?></th>
        </tr>
         <tr >
          <th class="text-center"><br><strong><u>MEMBER'S MASTERLIST REPORT</u></strong></th>
        </tr>
        <tr>
          <th>&nbsp;</th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>

    <div class="col-md-12">
      <table class="table table-striped vcenter">
        <thead>
          <tr class="bg-primary">
            <th class="w30px">#</th>
    				<th class="text-center">ID NO.</th>
    				<th class="text-center">NAME</th>
            <th class="text-center">MEMBERSHIP TYPE</th>
            <th class="text-center">STATUS</th>
          </tr>
        </thead>
            <tbody>
              <?php 
                $num = 0;   
              ?>
    			    <?php foreach($members as $member): ?>            
    						<tr>
    							<td><?php echo $num+=1 ?></td>
    							<td class="text-center"><?php echo $member[0]['code'] ?></td>
                  <td class="uppercase text-left"><?php echo $member[0]['full_name'] ?></td>
                  <td class="uppercase text-center"><?php echo $member['MembershipType']['name'] ?></td>
                  <td  class="text-center">
                    <?php if($member['Member']['active']){ ?>
                      <span class="label label-info">ACTIVE</span>
                    <?php }else{ ?>
                      <span class="label label-danger">INACTIVE</span>
                    <?php } ?>
                  </td>
    						</tr>
    				  <?php endforeach ?>
    				</tbody>
      </table>
    </div>
  </div>
</body>
</html>    
    