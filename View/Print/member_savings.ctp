<!DOCTYPE html>
<html>
<head>
	<title>Member Savings</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style type="text/css">
  body { 

    font-family: Times New Roman; 

    font-size: 17px;

  }

  .content { 

    outline: 1px solid black; 

    height: 500px; 

    width: 624px;

  }

  #phot2 {
      position: absolute;
      /*border: 1px solid black;*/
      z-index:1000;
      right:65%;
      width: 75px;
      height: 75px;
    }

  </style>

</head>
<body>
  <div class="col-md-12">
    <table style="width: 35%;float: left;">
      <tr>
        <th class="text-right">
          <img src="/webroot/assets/img/DEMO(ECMS).png" style="width: 25%">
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

    </table>
  </div>
  <div class="row">
    <?php if($current_saving_type == '1'): ?>
    <div class="col-md-12" ng-if = "current_saving_type == 1">

        <table style="width: 100%;">
          <tr>
            <th>ACCOUNT INFORMATION</th>
          </tr>     
          <tr>
            <td><strong>PASSBOOK NUMBER:</strong>  </td>
            <td class="text-left"><?php  echo $savings['Savings']['code'];?></td>
          </tr>

          <tr>
            <td class="text-left w260px"><strong>NAME:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left"><?php echo $savings['Savings']['name'];?></td>
            <td class="w5px" colspan="1"></td>
            <td ><strong>MEMBER ID:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php  echo $savings['Savings']['member_id'];?></td>
          </tr>
          <tr>
            <td><strong>DATE:</strong></td>
            <td style="border-bottom: 1px solid black;"><?php  echo fdate($savings['Savings']['date'], "M d, Y"); ?></td>
            <td class="w5px" colspan="1"></td>
            <td class="w120px"><strong>TYPE:</strong></td>
            <td style="border-bottom: 1px solid black;"><?php  echo $savings['Savings']['saving_type'];?></td>
          </tr>
          <tr>
            <td><strong>SAVING BALANCE:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php echo $savings['Savings']['savingbalance'] < 0? 0 : fnumber($savings['Savings']['savingbalance'],2) ;?></td>
            <td class="w5px" colspan="1"></td>
            <td class="w180px"><strong>TOTAL INTEREST:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php  echo fnumber($savings['Savings']['current_interest'],2) ;?></td>
          </tr>
          <tr>
            <td><strong>TOTAL BALANCE:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php  echo fnumber($savings['Savings']['balance'],2);?></td>
          </tr>
          
        </table>  

      <div class="clearfix"></div>

      <br><br>

      <strong><label>SAVINGS LEDGER</label></strong>
      <table style="width: 100%" border="1" >
        
        <tr>
          <th class="text-center p10px p-3 mb-2 bg-primary text-white">#</th>
          <th class="text-center p10px w150px p-3 mb-2 bg-primary text-white">CODE</th>
          <th class="text-center p10px p-3 mb-2 bg-primary text-white">DATE</th>
          <th class="text-center p10px p-3 mb-2 bg-primary text-white">DEPOSIT</th>
          <th class="text-center p10px p-3 mb-2 bg-primary text-white">WITHDRAWAL</th>
          <th class="text-center p10px p-3 mb-2 bg-primary text-white">INTEREST</th>
          
          <th class="text-center p10px p-3 mb-2 bg-primary text-white">BALANCE</th>
        </tr>
          
          <?php $count = 1; foreach($savings['SavingSubs'] as $sub): ?>    
          <tr>
            <td class="text-center"><?php echo $count++; ?></td>
            <td class="text-center"><?php echo fdate($sub['date'],'m/d/Y')?></td>
            <td class="text-center"><?php echo @$sub['code']?></td>
            <td class="text-center"><?php if (@$sub['type']) { echo (@fnumber($sub['amount'])>0?@fnumber($sub['amount']):'');}?></td>

            
            <td class="text-center"><?php if (@!$sub['type']){ echo (@fnumber($sub['amount'])<0?@fnumber(abs($sub['amount'])):'');}?></td>
            <td class="text-center"><?php echo $savings['Savings']['saving_type_id'] !=2 ? (@fnumber($sub['interest'])>0?@fnumber($sub['interest']):''):(@fnumber($sub['interest'])>0?@fnumber($sub['interest']):'');?></td>
            <td class="text-center"><?php echo @fnumber($sub['balance']);?></td>
          </tr>
          <?php endforeach ?>
      </table>

    </div>
    <?php endif?>
    <?php if($current_saving_type == '2'): ?>
    <div class="col-md-12">

        <table style="width: 100%">
          <tr>
            <th>ACCOUNT INFORMATION</th>
          </tr>     
          <tr>
            <td><strong>PASSBOOK NUMBER:</strong> </td>
            <td class="text-left"><?php  echo $savings['Savings']['code'];?></td>
          </tr>

          <tr>
            <td class="text-left w260px"><strong>NAME:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left "><?php echo $savings['Savings']['name'];?></td>
            <td class="w5px" colspan="1"></td>
            <td ><strong>MEMBER ID:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php  echo $savings['Savings']['member_id'];?></td>
          </tr>
          <tr>
            <td><strong>DATE:</strong></td>
            <td style="border-bottom: 1px solid black;"><?php  echo fdate($savings['Savings']['date'], "M d, Y"); ?></td>
            <td class="w5px" colspan="1"></td>
            <td class="wp120px"><strong>TYPE:</strong></td>
            <td style="border-bottom: 1px solid black;"><?php  echo $savings['Savings']['saving_type'];?></td>
          </tr>
          <tr>
            <td><strong>SAVING BALANCE:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php echo $savings['Savings']['savingbalance'] < 0? 0 : fnumber($savings['Savings']['savingbalance'],2) ;?></td>
            <td class="w5px" colspan="1"></td>
            <td class="w180px"><strong>TOTAL INTEREST:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php  echo fnumber($savings['Savings']['current_interest'],2) ;?></td>
          </tr>
          <tr>
            <td><strong>TOTAL BALANCE:</strong></td>
            <td style="border-bottom: 1px solid black;" class="text-left w260px"><?php  echo fnumber($savings['Savings']['balance'],2);?></td>
          </tr>
          
        </table>  

      <div class="clearfix"></div>

      <br><br>

      <strong><label>SAVINGS LEDGER</label></strong>
      <table style="width: 100%" border="1" >
        
        <tr class="bg-primary">
          <th class="text-center">#</th>
          <th class="text-center w150px">CODE</th>
          <th class="text-center">DATE</th>
          <th class="text-center">TERMS</th>
          <th class="text-center">DEPOSIT AMT</th>
          <th class="text-center">WITHDRAWAL AMT</th>
          <th class="text-center">INTEREST</th>
          <th class="text-center">BALANCE</th>
        </tr>
          
          <?php $count = 1; foreach($savings['SavingSubs'] as $sub): ?>    
          <tr>
            <td class="text-center"><?php echo $count++; ?></td>
            <td class="text-center"><?php echo @$sub['code']?></td>
            <td class="text-center"><?php echo fdate($sub['date'],'m/d/Y')?></td>
            <td class="text-center"><?php echo $sub['terms']?></td>
            <td class="text-right"><?php if (@$sub['type']) { echo (@fnumber($sub['amount'])>0?@fnumber($sub['amount']):'');}?></td>
            <td class="text-right"><?php if (@!$sub['type']) echo (@fnumber($sub['amount'])<0?@fnumber(abs($sub['amount'])):'');?></td>
            <td class="text-right"><?php echo $savings['Savings']['saving_type_id'] !=2 ? (@fnumber($sub['interest'])>0?@fnumber($sub['interest']):''):(@fnumber($sub['interest'])>0?@fnumber($sub['interest']):'');?></td>
            <td class="text-right"><?php echo @fnumber($sub['balance']);?></td>
          </tr>
          <?php endforeach ?>
      </table>

    </div>   
    <?php endif?>
  </div> 
</body>
</html>

