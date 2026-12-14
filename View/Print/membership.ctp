<!DOCTYPE html>
<html>
<head>
  <title>MEMBERSHIP TYPES</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>

     #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:65%;
      width: 85px;
      height: 85px;
    }

  /*body { font-family: Times New Roman;}*/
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
        <tr>
          <th>&nbsp;&nbsp;</th>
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
          <th class="text-center"><br><strong><u>MEMBERSHIP TYPES</u></strong></th>
        </tr>
        <tr>
          <th>&nbsp;&nbsp;</th>
        </tr>
      </table>
      <table style="width: 35%;float: right;">

      </table>
    </div>

    
    <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover center">
            <thead>
             <tr class="bg-primary">
                <th class="w30px">#</th>
                <th class="text-center">NAME</th>
                <th class="text-center">DESCRIPTION</th>
              </tr>
            </thead>
            <tbody>
              <?php if(!empty($tmpData)){ ?>
                <?php  $num = 0;?>
                <?php foreach($tmpData as $datax): ?>            
                  <tr>
                    <td class="text-center"><?php echo $num+=1 ?></td>
                    <td class="text-left uppercase"><?php echo $datax['MembershipType']['name'] ?></td>
                    <td class="text-left uppercase"><?php echo $datax['MembershipType']['description'] ?></td>
                  </tr>
                <?php endforeach ?>
              <?php } ?>
            </tbody>
      </table>
    </div>
  </div>
</body>
</html>    
    