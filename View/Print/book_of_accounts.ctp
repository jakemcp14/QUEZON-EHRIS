<!DOCTYPE html>
<html>
<head>
  <title class="text-capitalize"><?php echo $book?> Report</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<style>
  
  #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:55%;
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
        <th class="text-center"><br><strong><u><?php echo strtoupper($book)?> REPORT</u></strong></th>
      </tr>
      <tr>
        <th>&nbsp;&nbsp;</th>
      </tr>
       <tr >
        <th class="text-center"><sup><?php echo $date != '' ? ($date):'' ?></sup></th>
      </tr>
    </table>
    <table style="width: 35%;float: right;">

    </table>
  </div>

    <!-- <div class="col-md-12">
      <div class="text-center uppercase" style="padding:10px 0px 10px 0px; font-size: 16px"><strong>DEMO</strong></div>
      <img src="/webroot/assets/img/logs.png" id="phot2">
      <div class="text-center uppercase" style="font-size: 12px"><strong>CDA Reg. No.:</strong></div>
      <div class="text-center uppercase" style="font-size: 12px"><strong>Address: </strong></div>
      <div class="text-center uppercase" style="font-size: 12px"><strong>E-Mail Add.:</strong></div>
      <div class="text-center uppercase" style="padding:0px 0px 10px 0px; font-size: 12px"><strong>Contact No.:</strong></div>
      <div class="text-center uppercase" style="padding:0px 0px 0px 0px; font-size: 16px"><strong><u><?php echo $book?> REPORT </u></strong></div>
      <div class="text-center" style="padding:0px 0px 20px 0px"><sup><?php echo $date != '' ? ($date):'' ?></sup></div>
    </div> -->

    <div class="col-md-12" >    
      <table class="table table-striped vcenter">
        <thead>
          <tr>
            <th class="text-center w30px p-3 mb-2 bg-primary text-white">#</th>
            <th class="text-center w100px p-3 mb-2 bg-primary text-white">DATE</th>
            <th class="text-center w100px p-3 mb-2 bg-primary text-white"><?php echo strtoupper($book) == 'SALES JOURNAL'? 'INVOICE NO.' : 'VOUCHER NO.' ?></th>
            <th class="text-center w100px p-3 mb-2 bg-primary text-white">ID NO</th>
            <th class="text-center p-3 mb-2 bg-primary text-white">NAME</th>
            <th class="text-center p-3 mb-2 bg-primary text-white">TRANSACTION</th>
            <th class="text-center p-3 mb-2 bg-primary text-white">AMOUNT</th>
          </tr>
        </thead>
        <tbody>
          <?php $ctr=0 ?>
          <?php if (!empty($datas)) { ?>
          <?php foreach($datas as $entry):
          
          echo "<tr>";
          echo "<td>".$ctr += 1; echo "</td>";
          echo "<td class='uppercase'>".fdate($entry['date'],'m/d/Y');echo "</td>";
          echo "<td class='uppercase text-center'>".$entry['code'];echo "</td>";
          echo "<td class='uppercase text-center'>".$entry['passbook'];echo "</td>";
          echo "<td class='uppercase'>".$entry['name'];echo "</td>";
          echo "<td class='uppercase text-center'>".$entry['explanation'];echo "</td>";
          echo "<th class='text-right'>".fnumber($entry['amount'],2); echo "</th>";
          echo "</tr>";
          
          endforeach ?>
          
          <?php } else { ?>
          <tr>
            <td colspan="7" class="text-center">No data available...</td>
          </tr>
          <?php } ?>
        </tbody>
        <?php if (!empty($datas)) {?>
        <tfoot>
          <tr>
            <th class="text-left bottom-" colspan="6">TOTAL</th>
            <th class="text-center bottom-"><?php echo fnumber($total);?></th>
          </tr>
        </tfoot>
        <?php } ?>
      </table>
    </div>
  </div>  
</body>
<footer>
      <div style="font-size: 10px">
      Date Printed: <?php echo Date('l , F d, Y h:i:s A') ?>
    </div>
</footer>
</html>

<style type="text/css">
  .bottom- {
    border-bottm-style:solid;border-bottom:4px double black;
  } 
</style>