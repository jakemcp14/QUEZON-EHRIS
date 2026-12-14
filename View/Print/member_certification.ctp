<!DOCTYPE html>
<html>
<head>
	<title>Member Certification</title>
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style type="text/css">
  body { font-family: Times New Roman;}
  </style>
</head>
<body>
  <div class="row">
  	  <div class="col-md-2 col-md-offset-1">
  	    <img src="<?php echo $this->base;?>/assets/img/cert-logo-left.jpg"/>
  	  </div>
  	  
  	  <div class="col-md-6">
  	    <h4 class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?> <?php echo $this->Global->Settings('branch_name') ?> </h4>
  	    <p class="text-center"><?php echo $this->Global->Settings('address') ?></p>
  	  </div>
      
      <div class="col-md-2">
        <img src="<?php echo $this->base;?>/assets/img/cert-logo-right.jpg"/>
      </div>
      
      <div class="col-md-10 col-md-offset-1">
        <div class="clearfix"></div>
        <hr>        
      </div>

      
      <div class="col-md-5 col-md-offset-1">
        <p>
          To the Honorable Board of Directors <br>
          Sto. Domingo Development Cooperative <br>
          Sto. Domingo Ilocos Sur
        </p>
      </div>
      
      <div class="col-md-10 col-md-offset-1">
        <p  style="margin-top: 10px;margin-bottom: 20px;">
          <label><i>Sir/Ma'am:</i></label>
        </p>
        <p>
          I have the honor to apply for membership to the Sto. Domingo Development Cooperative, Sto. Domingo, Ilocos Sur.
        </p>
        <p>I have undergone the pre-membership seminar requisite to becoming a member. I pledge to abide to its By Laws, Policies, rules and regulations.</p>
        
        <div class="clearfix"></div>
        <div class="col-md-3 col-md-offset-9 text-right">
          Sincerely yours,
        </div>
        <div class="clearfix"></div>
        
        <div class="clearfix"></div>
        <div class="col-md-12" style="margin-top: 20px">
          <table class="pull-right">
            <tr>
              <td class="uppercase text-center">
                <label><?php echo $members['Member']['firstName'] . ' ' . $members['Member']['lastName'] ?></label>
              </td>
            </tr>
            <tr>
              <td style="border-top:1px solid gray">Signature over Printed Name of Applicants</td>
            </tr>
          </table>
        </div>
        
        <div class="clearfix"></div>
        <div class="row" style="margin-bottom: 20px">
        <div class="col-md-5">
          <label>CERTIFICATION</label>
        </div>
        </div>
        
        <div class="clearfix"></div>
        <div class="row" style="margin-bottom: 30px">
        <div class="col-md-12">
          This is to certify that the above applicant had satisfactorily passed the Pre-Membership education for new member, dated <?php echo $members['Member']['date']?>.
        </div>
        </div>
        
        <div class="clearfix"></div>
        <div class="col-md-12" style="margin-bottom: 30px">
          <table class="pull-right">
          	
          	<?php $count = 1; 
          		foreach($signees as $row): 
          			if ($count == 1) { ?>
          	
		              <td class="uppercase text-center">
		                <label><?php echo $row['MemberCertificationSignee']['name']?></label>
		                <p style="border-top: 1px solid black;"><?php echo $row['MemberCertificationSignee']['position']?></p>
		              </td>
            
            <?php } $count++; endforeach; ?>
            
          </table>
        </div>
        
        <div class="clearfix"></div>
        <hr>
        
        <div class="col-md-12">
	         <label>Action Taken: &emsp;</label>
	         <br>
	         <br>
	         <input disabled icheck type="radio" name="action" class="iCheck"> &nbsp;Approved
	         &emsp;
	         <input disabled icheck type="radio" name="action" class="iCheck"> &nbsp;Dissapproved 
        </div>
        
        <div class="clearfix"></div>
        <hr>
        
        <div class="clearfix"></div>
        <div class="col-md-12">
          <div class="row">
            <table style="border-spacing: 15px; width: 100%">
              
              <?php $counts = 1; 
              foreach($signees as $row): 
                if ($counts != 1 && $counts != 5) { ?>

                  <td class="uppercase text-center" style="padding:25px; width: 33%">
                    <label><?php echo $row['MemberCertificationSignee']['name']?></label>
                    <p style="border-top: 1px solid black;"><?php echo $row['MemberCertificationSignee']['position']?></p>
                  </td>
                  
                <?php } $counts++; endforeach ?>
                
            </table>
          </div>  
        </div>
        
        <div class="col-md-12">
          <table class="col-md-4 col-md-offset-4 text-center" style="border-spacing: 15px;">
            <tr ng-repeat="sign in signee" ng-if="$index+1==5">
              <?php $count = 1; 
              foreach($signees as $row): 
                if ($count == 5 ) { ?>
                
                <td style="padding:25px; width: 33%">
                  <label class="uppercase"><?php echo $row['MemberCertificationSignee']['name']?></label>
                  <p style="border-top: 1px solid black;"><?php echo $row['MemberCertificationSignee']['position']?></p>
                </td>
                
                <?php } $count++; endforeach ?>
                
            </tr>
          </table>
        </div>
        
      </div>
    </div>
</body>
</html>

<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/jquery/jquery.min.js"></script>
<?php echo $this->element('scripts') ?>
<?php echo $this->fetch('extrajs') ?>


