<!DOCTYPE html>
<html>
<head>
  <title>STATEMENT OF FINANCIAL CONDITION</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<style type="text/css">
  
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
        <th class="text-center"><br><strong><u>STATEMENT OF FINANCIAL CONDITION</u></strong></th>
      </tr>
      <tr>
        <th>&nbsp;&nbsp;</th>
      </tr>
      <tr >
        <th class="text-center"><?php echo date('F d - ',strtotime($bal['startDate'])) . date('F d, Y',strtotime($bal['endDate'])) ?></th>
      </tr>
      <tr>
        <th>&nbsp;&nbsp;</th>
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
      <div class="text-center" style="padding:0px 0px">STATEMENT OF FINANCIAL CONDITION</div>
      <div class="text-center" style="padding:0px 0px 20px 0px"><?php echo date('F d - ',strtotime($bal['startDate'])) . date('F d, Y',strtotime($bal['endDate'])) ?></div>
    </div> -->

    <div class="col-md-10 col-md-offset-1">
          <table class="table table-bordered">
            <tbody>
              <tr class="bg-primary">
                <th class="text-center">ASSETS</th>
                <th style="width:120px"></th>
              </tr>

              <?php foreach($bal['result']['assets'] as $entry): ?>

              <tr>
                <td><?php echo $entry['Account']['name'] ?></td>
                <td class="text-right"><?php echo $entry[0]['total'] > 0? number_format($entry[0]['total'],2):'('.number_format(abs($entry[0]['total']),2).')'?>
              </tr>

              <?php endforeach ?>

              <tr class="darken">
                <th>TOTAL ASSETS</th>
                <th class="text-right"><?php echo $bal['total']['assets'] > 0 ? number_format($bal['total']['assets'],2):'('.number_format(abs($bal['total']['assets']),2).')'?>
                </th>
              </tr>
              <tr>
                <td colspan="2" style="height:50px"></td>
              </tr>
            </tbody>
            
            <tbody>
              <tr class="bg-primary">
                <th class="text-center">LIABILITIES</th>
                <th></th>
              </tr>

              <?php foreach($bal['result']['liabilities'] as $entry): ?>

              <tr>
                <td><?php echo $entry['Account']['name'] ?></td>
                <td class="text-right"><?php echo $entry[0]['total'] > 0? number_format($entry[0]['total'],2):'('.number_format(abs($entry[0]['total']),2).')'?>
              </tr>

              <?php endforeach ?>

              <tr class="bg-success">
                <th>TOTAL LIABILITIES</th>
                <th class="text-right"><?php echo $bal['total']['liabilities'] > 0 ? number_format($bal['total']['liabilities'],2):'('.number_format(abs($bal['total']['liabilities']),2).')'?>
                </th>
              </tr>
              <tr>
                <td colspan="2" style="height:20px"></td>
              </tr>
            </tbody>

            <tbody>
              <tr class="bg-primary">
                <th class="text-center">EQUITIES</th>
                <th></th>
              </tr>

              <?php foreach($bal['result']['equities'] as $entry): ?>

              <tr>
                <td><?php echo $entry['Account']['name'] ?></td>
                <td class="text-right"><?php echo $entry[0]['total'] > 0? number_format($entry[0]['total'],2):'('.number_format(abs($entry[0]['total']),2).')'?>
              </tr>

              <?php endforeach ?>

              <tr>
              <td>NET INCOME</td>
              <td class="text-right"><?php echo $bal['total']['netIncome'] > 0 ? number_format($bal['total']['netIncome'],2):'('.number_format(abs($bal['total']['netIncome']),2).')'?></td>
              </tr>
              <tr class="bg-success">
                <th>TOTAL EQUITY</th>
                <th class="text-right"><?php echo $bal['total']['equities'] > 0 ? number_format($bal['total']['equities'],2):'('.number_format(abs($bal['total']['equities']),2).')'?>
                </th>
              </tr>
            </tbody>
            
            <tbody>
              <tr class="darken">
                <th>TOTAL LIABILITIES AND EQUITY</th>
                <th class="text-right"><?php echo $bal['total']['liabilitiesAndEquity'] > 0 ? number_format($bal['total']['liabilitiesAndEquity'],2):'('.number_format(abs($bal['total']['liabilitiesAndEquity']),2).')'?>  
              </tr>
            </tbody>
          </table>
        </div>
  </div>
</body>
</html>



