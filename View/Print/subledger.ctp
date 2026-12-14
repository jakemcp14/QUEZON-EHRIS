<!DOCTYPE html>
<html>
<head>
  <title>SUBSIDIARY LEDGER PROFILE</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style type="text/css">
    body {font-family: 'Open Sans';font-size:12px;background:gray;}
    .table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td
    {
      border-bottom: 1px solid #7E7E7E;
      border-top: 0px !important;
      font-size:10px !important;
    }
    th, td {
    padding: 1px;
    text-align: left;
}
    table {border-collapse: separate !important; }
    td {border-bottom: 1px solid;border-color:#7E7E7E;}
    .tdleft {border-bottom: 0px;}
    #photo {
      position: absolute;
      /*border: 1px solid black;*/
      top:23px;
      z-index:1000;
      right:10px;
      width:120px; 
      height:120px
    }

    #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:70%;
      width: 75px;
      height: 75px;
    }
    
    page[size="Letter"] {
  background: white;
  width: 8.5in;
  height: 18in;
  display: block;
  margin: 0 auto;
  box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
}

  </style>
</head>
<body>
<page size="Letter">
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
        <th class="text-center"><br><strong><u>MEMBER'S PROFILE</u></strong></th>
      </tr>
    </table>
    <table style="width: 35%;float: right;">
      <img src="<?php echo $member['Member']['image'];?>" id="photo" >

    </table>
  </div>
  <!-- <div class="col-md-12">    
     <div class="text-center uppercase" style="padding:10px 0px 10px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
    <img src="/webroot/assets/img/DEMO(ECMS).png" id="phot2">
    <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('cda_registration_no') ?></strong></div>
    <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
    <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('email') ?></strong></div>
    <div class="text-center uppercase" style="padding:0px 0px 10px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('telephone') ?></strong></div>
    <div class="text-center uppercase" style="padding:0px 0px 0px 0px; font-size: 16px"><strong>MEMBER'S PROFILE</strong></div>
    <img src="<?php echo $member['Member']['image'];?>" id="photo" >
  </div> -->
  <br>
  <br>
  <div class="row">
    <?php
    $alpha = 'a';
    ?>
    <div class="col-md-12">
      <table width="100%"  cellpadding="50">
        <tr>
          <th style="width:100px">Passbook No</th>
          <td >: <?php echo $member['Member']['code']?></td>
        </tr>
        <tr>
          <th >Name</th>
          <td colspan="3">: <?php echo $member['Member']['full_name']?></td>
        </tr>
      </table>  
      <table width="100%"  cellpadding="50">
        <tr>
          <th style="width:100px">ADDRESS</th>
          <td colspan="3">: <?php echo $member['Member']['address']?></td>
        </tr>
      </table>  
       <table width="100%"  cellpadding="50">
        <tr>
          <th style="width:100px">TEL./CP #</th>
          <td colspan="3">: <?php echo $member['Member']['contactNo']?></td>
        </tr>
      </table> 
      
      <br>
        <div class = "col-md-12">
      <table class="table table-condensed table-striped vcenter">
        <thead ng-hide="loans == ''">
          <tr>
          <th colspan = "8" class = "text-center bg-info">SHARE CAPITAL</th>
          </tr>
          <tr>
            <th>#</th>
            <th class="text-center">DATE</th>
            <th class="text-center">OR/CDV #</th>
            <th class="text-center">RECEIVED</th>
            <th class="text-center">WITHDRAWN</th>
            <th class="text-center">BALANCE</th>
          </tr>
        </thead>
        <tbody>
         <?php $index = 0; foreach($datas as $data): ?>
          <tr ng-repeat="share in data">
            <td ><?php echo $index+=1; ?></td>
            <td class="uppercase text-left"><?php echo fdate($data['date'],'m/d/Y') ?></td>
            <td class="text-center"><?php echo $data['code'] ?></td>
            <td class="text-right"><?php echo $data['withdraw'] == 0 ? fnumber($data['amount'],2) : '0.00' ?></td>
            <td class="text-right"><?php echo $data['withdraw'] != 0 ? fnumber($data['amount'],2) : '0.00' ?></td>
            <td class="text-right"><?php echo fnumber($datax[$index - 1]['balance'],2) ?></td>
          
          </tr>
          <?php endforeach ?>
         
          <?php if (empty($datas)) { ?>
          <tr>
              <td colspan="8" class="text-center">No data available ...</td>
            </tr>
          <?php } ?>
        </tbody>
     
      </table>
      </div>
    
      <div class = "col-md-12">
        <table class="table table-condensed table-striped vcenter">
            <thead>
                <tr>
                  <th colspan = "8" class = "bg-info text-center">REGULAR SAVINGS </th>
                </tr>
                <tr>
                  <th class="text-center" style="width:30px">#</th>
                  <th class="text-center">DATE</th>
                  <th class="text-center">OR/CDV #</th>
                  <th class="text-center">RECEIVED</th>
                  <th class="text-center">INTEREST</th>
                  <th class="text-center">WITHDRAWN</th>
                  <th class="text-center" style="width:30px">BALANCE</th>
                </tr>
            </thead>
            <tbody>
                <?php $x = 1; ?>
                <?php if (!empty($savingSub)) { 
                  foreach($savingSub as $saving) { ?>
                <tr>
                  <td><?php echo $x; ?></td>
                  <td class="uppercase text-left"><?php echo fdate($saving['date'],'m/d/Y') ?></td>
                  <td class="uppercase text-center"><?php echo $saving['code']; ?></td> 
                  <td class="text-right w140px"><?php if (@$saving['type']) { echo (@fnumber($saving['amount']) > 0 ? @fnumber($saving['amount']):'0.00');}?></td>
                  <td class="text-right "><?php echo fnumber($saving['interest']) > 0 ?@fnumber($saving['interest'],2):'';?></td>    
                  <td class="text-right w140px"><?php if (@!$saving['type']) echo (@fnumber($saving['amount']) > 0 ? @fnumber($saving['amount']):'0.00');?></td>  
                  <td class="text-right w130px"><?php echo @fnumber($saving['balance'],2);?></td>
                </tr>
                <?php $x++; }} ?>
                <?php if(empty($savingSub)) { ?>
                <tr>
                  <td colspan="8" class="text-center">No data available..</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
      </div>
      <div class = "col-md-12">
        <table class="table table-condensed table-striped vcenter">
            <thead>
                <tr>
                  <th colspan = "8" class = "bg-info text-center">TIME DEPOSIT SAVINGS </th>
                </tr>
                <tr>
                  <th class="text-center" style="width:30px"></th>
                  <th class="text-center">DATE</th>
                  <th class="text-center">OR/CDV #</th>
                  <th class="text-center">RECEIVED</th>
                  <th class="text-center">INTEREST</th>
                  <th class="text-center">WITHDRAWN</th>
                  <th class="text-center" style="width:30px">BALANCE</th>
                </tr>
            </thead>
            <tbody>
                <?php $x = 1; ?>
                <?php if (!empty($savingSubTime)) { 
                  foreach($savingSubTime as $saving) { ?>
                <tr>
                  <td><?php echo $x; ?></td>
                  <td class="uppercase"><?php echo fdate($saving['date'],'m/d/Y') ?></td>
                  <td class="uppercase text-center"><?php echo $saving['code']; ?></td> 
                  <td class="text-right w140px"><?php if (@$saving['type']) { echo (@fnumber($saving['amount']) > 0 ? @fnumber($saving['amount']):'0.00');}?></td>
                  <td class="text-right"><?php echo fnumber($saving['interest']) > 0 ?@fnumber($saving['interest'],2):'';?></td>      
                  <td class="text-right w140px"><?php if (@!$saving['type']) echo (@fnumber($saving['amount']) > 0 ? @fnumber($saving['amount']):'0.00');?></td>
                  <td class="text-right w130px"><?php echo @fnumber($saving['balance'],2);?></td>
                </tr>
                <?php $x++; }} ?>
                <?php if(empty($savingSubTime)) { ?>
                <tr>
                  <td colspan="8" class="text-center">No data available..</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
      </div>
      <div class = "col-md-12">
        <table class="table table-condensed table-striped vcenter">
            <thead>
                <tr>
                  <th colspan = "8" class = "bg-info text-center"> LOANS </th>
                </tr>
                <tr>
                    <th style="width:30px"></th>
                    <th>LOAN NO.</th>
                    <th>LOAN TYPE</th>
                    <th>REF. NO</th>
                    <th>DATE</th>
                    <th>PRINCIPAL</th>
                    <th>INTEREST</th>
                    <th>BALANCE</th>
                </tr>
            </thead>
            <tbody>
               <?php $x = 1; ?>
          <?php 
            if (!empty($loans)) {
              foreach($loans as $loan){ ?>
                <tr>
                  <td class="text-center"><?php echo $x; ?></td>
                  <td class="uppercase"><?php echo $loan['code']; ?></td>
                  <td class="uppercase"><?php echo $loan['name']; ?></td>
                  <td class="uppercase"><?php echo $loan['code']; ?></td>
                  <td class="uppercase"><?php echo date('m/d/Y', strtotime($loan['date_approved'])); ?></td>
                  <td class="uppercase"></td>
                  <td class="uppercase"></td>
                  <td class="uppercase"><?php echo number_format($loan['amount'],2); ?></td>
                </tr>
                <?php if(!empty($loan['LoanPayment'])){ ?>

                  <?php foreach($loan['LoanPayment'] as $pay){ ?>
                    <tr>
                      <th colspan="3"></th>
                      <td class="uppercase"><?php echo $pay['paid']['or_number']; ?></td>
                      <td class="uppercase"><?php echo date('m/d/Y', strtotime($pay['date'])); ?></td>

                      <td class="uppercase"><?php echo number_format($pay['paid']['principal'],2); ?></td>
                      <td class="uppercase"><?php echo number_format($pay['paid']['interest'],2); ?></td>
                      <td class="uppercase"><?php echo number_format($pay['balance']['total'],2); ?></td>
                    </tr>
                  <?php } ?>
                <?php } ?>
                <tr>
                  <td colspan="8"></td>
                </tr>
             <?php $x++; } ?>
           <?php } ?>

         <?php if(empty($loans)) { ?>
                <tr>
                  <td colspan="8" class="text-center">No data available..</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
      </div>

     
      
        

</page>
  
</body>
</html>    
    