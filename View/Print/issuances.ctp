<?php if (hasAccess('property - acceptance and inspection report/print', $currentUser)): ?>
<!DOCTYPE html>
<html>
  <head>

    <title>REQUISITION AND ISSUANCE SLIP</title>
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
    <style>
      body {
        padding: 15px;
        font-family: Times New Roman;
        font-size: 13px;
      }
    </style>
  </head>
  <body style="background-color:white">
    <div class="row">
    <div class="col-md-12">
      <table style="width: 25%;float: left;">
        <tr>
          <th class="text-right">
           &nbsp;
          </th>
        </tr>

      </table>

      <table style="width: 15%;float: left;">
        <tr>
          <th class="text-right">
           <img src="<?php echo '../assets/img/demo.png'?>"style="margin-top: -10px;width:100px; height:100px;">
          </th>
        </tr>

      </table>
      <table style="width: 33%;">
        <tr >
          <th class="text-center">Republic of the Philippines</th>
        </tr>
        <tr>
          <th class="text-center">Demo</th>
        </tr>

        <tr>
          <th class="text-center">REQUISITION AND ISSUANCE SLIP</th>
        </tr>

      </table>
      <table style="width: 40%;float: right;"></table>
    </div>
  </div>
    <br>
    <table class="table table-bordered">
      <thead>
        <tr class = "bg-info">
        <th class="w30px text-center">#</th>
        <th class="text-center">MIF NO.</th>
        <th class="text-center">DEPARTMENT</th> 
        <th class="text-center">PROPERTY NO</th> 
        <th class="text-center">ITEM DESCRIPTION</th> 
        <th class="text-center">UNIT</th> 
        <th class="text-center">QTY</th> 
        <th class="text-center">DATE & TIME</th>  
        <th class="text-center">STATUS</th>  
        </tr>
      </thead>
      <tbody>
        <?php $num = 0;?>
        <?php if(!empty($RequisitionAndIssuanceSlips)){ ?>
          <?php foreach($RequisitionAndIssuanceSlips as $key => $issue){ ?>    
            <tr>
              <td><?php echo $num += 1 ?></td>
              <td class="uppercase text-center"><?php echo $issue['mif_no'] ?></td>
              <td class="uppercase text-left"><?php echo $issue['division_code'] ?></td>
              <td class="text-center uppercase">

                <?php if(!empty($issue['subs'])){ ?>
                  <?php foreach($issue['subs'] as $data){ ?>
                    <div><?php echo $data['RequisitionAndIssuanceSlipSub']['item_no'] ?></div>
                  <?php }?>
                <?php } ?>

              </td>
              <td class="text-left uppercase">

                <?php if(!empty($issue['subs'])){ ?>
                  <?php foreach($issue['subs'] as $data){ ?>
                    <div><?php echo $data['RequisitionAndIssuanceSlipSub']['item_name'].' - '.$data['RequisitionAndIssuanceSlipSub']['description'] ?></div>
                  <?php }?>
                <?php } ?>

              </td>
              <td class="text-center uppercase">

                <?php if(!empty($issue['subs'])){ ?>
                  <?php foreach($issue['subs'] as $data){ ?>
                    <div><?php echo $data['RequisitionAndIssuanceSlipSub']['um'] ?></div>
                  <?php }?>
                <?php } ?>

              </td>
              <td class="text-center uppercase">

                <?php if(!empty($issue['subs'])){ ?>
                  <?php foreach($issue['subs'] as $data){ ?>
                    <div><?php echo $data['RequisitionAndIssuanceSlipSub']['qty'] ?></div>
                  <?php }?>
                <?php } ?>

              </td>
              <td class="uppercase text-center"><?php echo $issue['created'] ?></td>
              <td class="text-center uppercase">
                <?php if($issue['approved_by_id'] == null){ ?>
                  <span class="label label-warning">PENDING</span>
                <?php } ?>

                <?php if($issue['approved_by_id'] != null){ ?>
                  <span class="label label-primary">APPROVED</span>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
        <?php }else{ ?>
          <tr>
            <td class="text-center" colspan="8">No data available.</td>
          </tr>
        <?php } ?>
			</tbody>
    </table>
  </body>
</html> 
<?php endif ?>   
