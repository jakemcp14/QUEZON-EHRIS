<!DOCTYPE html>
<html>
  <head>
    <title>Savings Passbook</title>
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
    <style>
    body { font-family: Courier New;font-size:12px;background: gray}
    #amort td,#amort th,#aa td,#aa th, {padding: 3px !important;}
    page[size="Letter"] {
      background: white;
      width: 6in;
      height: 6in;
      display: block;
      margin: none;
      box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
      }
    </style>
  </head>
  <body>
    <page size="Letter">
      <div class="clearfix"></div><br><br>
      <table border="0" id="amort">
        <?php if(!empty($data)){ ?>

          <?php foreach($data as $sub): ?>   

            <tr>
              
              <td class="text-left w15px" style="font-size: 11px">&nbsp;&nbsp;<?php echo  fdate($sub['date'],'m/d/Y')?></td>
              <?php if(!$sub['type']){ ?>
                <td class="text-center w60px"><?php  echo $sub['code']?></td>
              <?php } ?>
              <?php if($sub['type']){ ?>
                <td class="text-center w100px"><?php  echo $sub['code']?></td>
              <?php } ?>
              <td class="text-center w100px"><?php if (!$sub['type']) { echo $sub['amount'] == 0? '': fnumber(abs($sub['amount'])); } ?></td>
              <td class="text-center w90px"><?php if ($sub['type']) { echo $sub['amount'] == 0? '' : fnumber(abs($sub['amount'])); } ?></td>
              <td class="text-left w90px"><?php if($sub['balance']) { echo fnumber($sub['balance']); } ?></td>
              <td class="text-left w90px"><?php if (@$sub['type']) { echo $sub['amount'] == 0 || $sub['interest'] != 0 ? '&nbsp' : 'SD'; } else { echo $sub['amount'] == 0 ? '&nbsp' : 'SW'; } ?></td>
            </tr>
            <?php endforeach ?>

        <?php } ?>
        
      </table>
    </page>
  </body>
</html>

