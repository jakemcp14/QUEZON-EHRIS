<!DOCTYPE html>
<html>
<head>
  <title>Confidential Background Investigations</title>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style type="text/css">
  body { font-family: Times New Roman;}
  </style>
</head>
<body>
  
    <div class="col-md-1">
      <div class="form-group">
      </div>
    </div>
    
    
    <div class="col-md-10">
      <div class="col-md-12 text-center">
      <div class="row">
        <table style="margin-left: 25%">
          <tr>
            <td>
              <img src="<?php echo $serverUrl?>assets/img/cert-logo-left.jpg"/>
            </td>
            <td>
              <font class="uppercase">
                <label><?php echo $this->Global->Settings('cooperative_name') ?></label><br>
                <?php echo $this->Global->Settings('branch_name') ?>
              </font><br>
              <?php echo $this->Global->Settings('address') ?>
            </td>
            <td>
              <img src="<?php echo $serverUrl?>assets/img/cert-logo-right.jpg"/>
            </td>
          </tr>
        </table>
        </div>
        </div>
          <div class="col-md-12">
        <div class="col-md-12"><div class="clearfix"></div>
        <hr width="100%"></div>        
      </div>

      <div class="clearfix"></div>

      <div class="col-md-12 text-center">
        <label class="">
          CONFIDENTIAL <br> BACKGROUND INVESTIGATION
        </label>
      </div>

      <div class="clearfix"></div>
      <br>

      <div>
        Punong Barangay<br>
        Brgy. <br>
        <div class="uppercase"><?php echo $datas['brgy'] ?></div>
      </div>
      <br>
      <div>Sir/Madam,</div>  
        
      <br>
      
      <p style="align: justify">
          The <label class="uppercase"><?php echo $this->Global->Settings('cooperative_name') ?></label>
          under <?php echo $this->Global->Settings('buss_registration') ?>, is offering Credit and Savings services. In connection to our loan services we would like to ask your humble office your permission to recruit and give background/ barangay if there is any derogative and/or having administrative proceedings or civil/ criminal pending cases involving financial and/or accountability in the barangay of the person mentioned below.
        </p>
    
      <br>
    
        <table class="col-md-12 table table-bordered vcenter text-center">
          <thead>
            <tr>
              <td>MEMBER'S NAME</td>
              <td>SPOUSE</td>
              <td>AMOUNT APPLIED</td>
              <td>REMARKS</td>
            </tr>
          </thead>   
          <tbody>
            <?php foreach($datas['subs'] as $sub): ?>

            <tr>
              <td class="uppercase"><?php echo $sub['member'] ?></td>
              <td class="uppercase"><?php echo $sub['spouse'] ?></td>
              <!-- <td><?php echo number_format($sub['loan'],2) ?></td> -->
              <td></td>
              <td><?php echo $sub['remarks'] ?></td>
            </tr>

            <?php endforeach ?>
          </tbody>
        </table>

        <div class="col-md-2 pull-right">
          <table class="text-center">
            <tr>
              <td style="border-top:1px solid black" width="20%">Date</td>
            </tr>
          </table>
        </div>

        <div class="col-md-3 pull-right">
          <table class="text-center">
            <tr>
              <td style="border-top:1px solid black" width="25%">Punong Barangay Signature</td>
            </tr>
          </table>
        </div>

        <div class="clearfix"></div><br>

        <p style="align: justify">
          Thank you for the information and cooperation, rest assure that the information’s that are given will treated as confidential.
        </p>
        
        <div class="col-md-3 pull-right">
          <table class="text-center">
            <tr>
              <th class="text-center"><?php echo $this->Global->Settings('branch_manager') ?></th>
            </tr>
            <tr>
              <td style="border-top:1px solid black" width="25%">Branch Manager</td>
            </tr>
          </table>
        </div>
      </div>  
    </div>
    
    <div class="col-md-1">
      <div class="form-group">
      </div>
    </div>
  </div>  
</body>
</html>    
    