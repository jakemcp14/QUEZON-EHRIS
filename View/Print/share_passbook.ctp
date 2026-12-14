<!DOCTYPE html>
<html>
  <head>
    <title>Member Passbook</title>
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
    <style>
    body { font-family: Courier New;font-size:12px;background: gray}
    #amort td,#amort th,#aa td,#aa th, {padding: 3px !important;}
    page[size="Letter"] {
      background: white;
      width: 5in;
      height: 6.1in;
      display: block;
      margin: 0;
      box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
      }
      u.dotted{
            border-bottom: 1px dashed #000;
            text-decoration: none; 
            padding: 1px;
          }
    </style>

  </head>
  <body>
    <page size="Letter">
      <div class="clearfix"></div><br><br>
      <table border="0"  width="100%" id="amort">

      <?php 

        $validator = 0;

        $selectedCounter = 0;

        if(!empty($data)){

          foreach($data as $key => $share){ 

            $count = 0;

            if(!empty($datass)){

              foreach($datass as $keys => $id){

                if (@$id['ids'] == $key && $id['selected']) {

                  $count += 1;

                  $selectedCounter += 1;

                  $validator = $key  ?>

                  <tr>
                         
                    <td class="w120px" style="font-size: 11px" ><?php echo fdate($share['date'],'m/d/Y')?></td>
                    <td class="w100px"><?php echo $share['code'] ?></td>
                    <td class="w100px text-right"><?php if ($share['withdraw']) { echo $share['amount'] == 0? '':@fnumber($share['amount']);} ?></td>
                    <td class="w100px text-right"><?php if (!$share['withdraw']) {echo $share['amount'] == 0? '':@fnumber($share['amount']);} ?></td>
                    <td class="w100px text-right"><?php if($share['balance']) echo fnumber($share['balance']);?></td>
                    <td></td>
                    <td class="w100px text-center"><?php  if (@!$share['withdraw']) echo $share['amount'] == 0? '&nbsp':'SD'; else echo $share['amount']==0? '&nbsp':'SW' ?></td>
                    
                  </tr>

                <?php }?>
              <?php } ?>
            <?php } ?>

            <?php if($count <= 0){ ?>
            
              <tr>
                <td>&emsp;</td>
              </tr> 

            <?php } ?>

          <?php } ?>
        <?php } ?>
      </table>
    </page>
  </body>
<script>

var validator = <?php echo $validator ?>;

var selectedCounter = <?php echo $selectedCounter ?>;

if(validator >= 31 && selectedCounter < 30){

    for (var i = 0; i <= 31  ; i++) {

        document.getElementById("amort").deleteRow(0);

    }

  }

</script>
</html>

