<!DOCTYPE html>
<html>
    <head>
        <title>PATRONAGE REFUND</title>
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
            <th class="text-center"><br><strong><u>RELEASE OF PATRONAGE REFUND</u></strong></th>
          </tr>
          <tr >
            <th class="text-center"><sup>For the year ended <?php echo date('F d, Y') ?></sup></th>
          </tr>
          <tr>
            <th>&nbsp;</th>
          </tr>
        </table>
        <table style="width: 35%;float: right;">

        </table>
      </div>
     <div class="col-md-12">
        <table class="table table-striped shares-table center table-condensed content-loader">
          <thead>
            <tr class="bg-primary">
              <th rowspan="2" class="text-center">#</th>
              <th rowspan="2" class="text-center">PB NO.</th>
              <th rowspan="2" class="text-center">NAME OF MEMBERS</th>
              <th class="text-center uppercase" colspan="<?php echo count($types)?>">Interest paid on the ff.</th>
              <th rowspan="2" class="text-center">TOTAL</th>
              <th rowspan="2" class="text-center">x PER UNIT <br>PATRONAGE</th>
              <th rowspan="2" class="text-center">PATRONAGE <br>REFUND</th>
              <th rowspan="2" class="text-center">AMOUNT <br>DUE</th>
            </tr>
            <tr class="bg-primary">
              <?php foreach ($types as $type) : ?>
                <th class="uppercase text-center"><?php echo $type['name']?></th>
              <?php endforeach ?>
            </tr>
          </thead>
          <tbody>
            <?php $index=0;$total_patro = 0;
            foreach ($members as $member) : ?>
            
            <tr>
              <td><?php echo $index+=1;?></td>
              <td class="text-left uppercase"><?php echo $member['code'] ?></td>
              <td class="text-left uppercase"><?php echo properCase($member['full_name'])?></td>
              <?php foreach ($types as $type) : ?>
              <td class="text-right">
                <?php echo @$member[$type['name']] > 0 ? fnumber($member[$type['name']]) : '-'?>
              </td>
              <?php endforeach ?>
              <th class="text-right">
                <?php echo @$member['total_paid_interest'] > 0 ? fnumber($member['total_paid_interest']) : '-'?>
              </th>
              <td class="text-right">
                <?php echo fnumber($per_unit,4)?>
              </td>
              <th class="text-right">
                <?php echo @$member['total_paid_interest'] > 0 ? fnumber($member['total_paid_interest'] * $per_unit) : '-'?>
              </th>
              <th class="text-right">
                <?php echo @$member['total_paid_interest'] > 0 ? fnumber($member['total_paid_interest'] * $per_unit) : '-'?>
              </th>
            </tr>
            <?php
              if (@$member['total_paid_interest'] > 0 ) {
                $total_patro +=$member['total_paid_interest'] * $per_unit;
              }
            ?>
            <?php endforeach ?>
          </tbody>
          <tfoot>
            <tr>
              <th class="text-left border-bottom-double " colspan="<?php echo count($types) + 3?>">GRAND TOTAL</th>
              <th class="text-right border-bottom-double "><?php echo fnumber($total) ?></th>
              <th class="border-bottom-double"></th>
              <th class="text-right border-bottom-double "><?php echo fnumber($total_patro) ?></th>
              <th class="text-right border-bottom-double "><?php echo fnumber($total_patro) ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
</body>
</html>

<style>
  .shares-table {
    font-size: 11px;
  }
  .content-loader tr td {
    white-space: nowrap;
  }
  .content-loader tr th {
    white-space: nowrap;
  }
  .border-bottom-double {
    border-bottm-style:solid;
    border-bottom:4px double black;
  }
</style>