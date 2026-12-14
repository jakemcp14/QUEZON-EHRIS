<!DOCTYPE html>
<html>
    <head>
    <title class="text-capitalize">LoanApplication</title>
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
      right:65%;
      width: 75px;
      height: 75px;
    }

    </style>
    </head>
    <body>
        <div class="col-md-12">
        <div class="text-center uppercase" style="padding:10px 0px 10px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
        <img src="/webroot/assets/img/logs.png" id="phot2">
        
        <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('cda_registration_no') ?></strong></div>
        <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
        <div class="text-center uppercase" style="font-size: 12px"><strong><?php echo $this->Global->Settings('email') ?></strong></div>
        <div class="text-center uppercase" style="padding:0px 0px 10px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('telephone') ?></strong></div>
        <div class="text-center uppercase" style="padding:0px 0px 20px 0px; font-size: 16px"><strong><u>LOANS APPLICATION</u></strong></div>
        </div>

        <div class="col-md-12">
            <table class="table table-striped center vcenter">
                <thead>
                    <tr>
                        <th style="width:30px">#</th>
                        <th>DATE APPLIED</th>    
                        <th>LOAN NUMBER</th>
                        <th>LOANER</th>
                        <th>APPLIED AMOUNT</th>
                        <th>LOAN TYPE</th>                   
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ctr = 0;
              foreach ($datas as $data) { ?>
                    <tr>
                      <td><?php  echo $ctr +=1;?></td>
                      <td><?php  echo fdate($data['LoanApplication']['date_applied'],'m/d/Y')?></td>
                      <td class="uppercase text-left"><?php  echo $data['LoanApplication']['code']?></td>
                      <td class="uppercase text-left"><?php  echo $data['LoanApplication']['full_name']?></td>
                      <td class="uppercase"><?php  echo fnumber($data['LoanApplication']['amount_applied'],2)?></td>
                      <td class="uppercase"><?php  echo $data['LoanApplication']['loantype']?></td>
                      <td class="text-right label label-<?php  echo $data['LoanApplication']['status'] ? 'success':'danger'?>"><?php  echo $data['LoanApplication']['status'] ? 'APPROVED':'PENDING' ?></td>
                    </tr>
                    <?php } ?>
                     <?php if (empty($loans)) {?>               
                      <tr ng-if="loans == ''">
                        <td colspan="6">No data available.</td>
                      </tr>
                     <?php } ?>
                </tbody>
                <!-- <tfoot>
                  <tr>
                        <th colspan="6" class="text-left bottom-">TOTAL</th>
                        <th  class="text-right bottom-"><?php  echo fnumber($total)?></th>
                    </tr>
                </tfoot> -->
            </table>
        </div>

    </body>
</html>
