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

    <div class="clearfix"></div>
    <table border="0"  width="95%" id="amort">

      <?php $holder = 0;?>

      <?php if(!empty($first)){ ?>

        <?php foreach($first as $firsts): ?>   

          <tr>
           
            <td class="text-center w120px" style="font-size: 11px"><?php echo fdate($firsts['date'],'m/d/Y')?></td>
            <td class="text-left w100px"><?php echo $firsts['or_number']?></td>
            <td class="text-right w100px"></td>
            <td class="text-right w100px"><?php echo $firsts['interest'] > 0 ? fnumber($firsts['interest']) : ''?></td>
            <td class="text-right w100px"></td>
            <td class="text-right w100px"><?php echo $firsts['principal'] > 0 ? fnumber($firsts['principal']) : ''?></td>
            <td class="text-right w100px"> <?php if($firsts['principal'] > 0){ echo 'LR';}else{ echo "&nbsp;";} ?></td>
            
          </tr>

          <?php $holder += 1;?>

        <?php endforeach ?>

      <?php } ?>

      <?php $validator = 0;?>

      <?php $selectedCounter = 0;?>

      <?php if(!empty($data)){ ?>

        <?php foreach($data as $key => $datas): ?>

            <?php $count = 0;?> 
           
            <?php foreach($datass as $keys => $id): ?>

              <?php if ($id['ids'] == $key && $id['selected']) { ?>

                <?php $count += 1;?>

                <?php $selectedCounter += 1;?>

                <?php $validator = $key ?>

                <tr >
                  <td class="text-center w120px" style="font-size: 11px"><?php echo fdate($datas['LoanPayment']['date'],'m/d/Y')?></td>
                  <td class="text-left w100px"><?php echo $datas['LoanPayment']['or_number']?></td>
                  <td class="text-right w100px"><?php echo $datas['LoanPayment']['principal']?></td>
                  <td class="text-right w100px"><?php echo $datas['LoanPayment']['interest']?></td>
                  <td class="text-right w100px"><?php echo $datas['LoanPayment']['penalty'] > 0 ? fnumber($datas['LoanPayment']['penalty']) : '0.00' ?></td>
                  <td class="text-right w100px"><?php if (@$datas['LoanPayment']['balance'])  echo @$datas['LoanPayment']['balance'] == 0? '' : fnumber(@$datas['LoanPayment']['balance'])?></td>
                  <td class="text-right w100px"><?php if(@$datas['LoanPayment']['balance'] > 0){ echo 'LR';}else{ echo "&nbsp;";} ?></td>
                </tr>
              <?php }?>

            <?php endforeach ?>

            <?php if($count <= 0){ ?>
           	
              <tr>

                <td>&emsp;</td>

              </tr> 

            <?php } ?>

          <?php endforeach ?>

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



