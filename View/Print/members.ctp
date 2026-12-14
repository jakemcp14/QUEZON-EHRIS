<!DOCTYPE html>
<html>
<head>
  <title>MEMBER'S PROFILE</title>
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
      top:0px;
      z-index:1000;
      right:0px;
    }
    
    page[size="Letter"] {
  background: white;
  width: 8.5in;
  height: 11in;
  display: block;
  margin: 0 auto;
  box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
}

  </style>
</head>
<body>
<page size="Letter">
  <div class="col-md-12">    
    <div class="text-center uppercase" style="padding:20px 0px 0px 0px; font-size: 16px"><strong><?php echo $this->Global->Settings('cooperative_name') ?></strong></div>
    <div class="text-center uppercase" style="padding:0px 0px 20px 0px; font-size: 12px"><strong><?php echo $this->Global->Settings('address') ?></strong></div>
    <div class="text-center uppercase" style="padding:0px 0px 20px 0px; font-size: 16px"><strong><u>MEMBER'S PROFILE</u></strong></div>
    <img src="<?php echo $member['Member']['image'];?>" id="photo" width="150" height="150">
  </div>
  
  <div class="row">
    <?php
    $alpha = 'a';
    ?>
    <div class="col-md-12">
      <table width="100%"  cellpadding="50">
        <tr>
          <th style="width:100px">Member ID</th>
          <td colspan="3">: <?php echo $member['Member']['code']?></td>
        </tr>
        <tr>
          <th >Name</th>
          <td colspan="3">: <?php echo $member['Member']['full_name']?></td>
        </tr>
      </table>  
      <table width="100%"  cellpadding="50">
        <tr>
          <th style="width:100px">TIN No</th>
          <td>: <?php echo $member['Member']['tinNo']?></td>
        </tr>
      </table>  
      
      <br>
      <p><strong>&emsp;I.&emsp;<u>Membership Information</u></strong></p>

      <div style="margin-left:10px">
      <table  width="100%"  cellpadding="50">
        <tr>
          <td class="w30px tdleft"><?php echo $alpha ?>.</td>
          <td style="width:220px" class="tdleft">Membership Date</td>
          <td colspan="3">: <?php echo !is_null($member['MemberMembership']['membership_date']) ? fdate($member['MemberMembership']['membership_date']):''?></td>
        </tr>
         <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td class="tdleft">Type/Kind of Membership</td>
          <td colspan="3">: <?php echo $member['MemberMembership']['MembershipType']['name']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td class="tdleft">BOD Resolution Number</td>
          <td colspan="3">: <?php echo $member['MemberMembership']['bod_resolution_number']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td class="tdleft">Initial Capital Subscription</td>
          <td colspan="3"></td>
        </tr>
        <tr>
          <td class="tdleft"></td>
          <td class="tdleft">&emsp;1.&emsp;Number of Share</td>
          <td colspan="3">: <?php echo !is_null($member['MemberMembership']['number_of_share_subscribed']) ? fnumber($member['MemberMembership']['number_of_share_subscribed']):''?></td>
        </tr>
        <tr>
          <td class="tdleft"></td>
          <td class="tdleft">&emsp;2.&emsp;Amount</td>
          <td colspan="3">: <?php echo !is_null($member['MemberMembership']['amount_of_share_subscribed']) ? fnumber($member['MemberMembership']['amount_of_share_subscribed']):''?></td>
        </tr>
        
      </table>  
      </div>  
      <br>
      <p><strong>&emsp;II.&emsp;<u>Membership Profile</u></strong></p>
      
      <div style="margin-left:10px">
      <table  width="100%"  cellpadding="50">
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft" style="width:220px">Address</td>
          <td colspan="3">: <?php echo $member['Member']['address']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Birthday</td>
          <td colspan="3">: <?php echo !is_null($member['Member']['birthDate']) ? fdate($member['Member']['birthDate']):''?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Age</td>
          <td colspan="3">: <?php echo $member['Member']['age']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Civil Status</td>
           <td colspan="3">: <?php echo $member['CivilStatus']['name']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Gender</td>
           <td colspan="3">: <?php echo $member['Member']['gender']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Zip Code</td>
          <td colspan="3">: <?php echo properCase($member['Member']['zipCode'])?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Contact Number</td>
          <td colspan="3">: <?php echo $member['Member']['contactNo']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Spouse Name</td>
          <td colspan="3">: <?php echo $member['Member']['spouseName']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">No. of Dependents</td>
          <td colspan="3">: <?php echo $member['Member']['numberOfDependents']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Employer</td>
          <td colspan="3">: <?php echo $member['Member']['employer']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Employer Contact No</td>
          <td colspan="3">: <?php echo $member['Member']['employerContactNumber']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">No. Yrs. in Service</td>
          <td colspan="3">: <?php echo $member['Member']['employerYrsService']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Expected Retirement Year</td>
          <td colspan="3">: <?php echo $member['Member']['employerRetirement']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Position</td>
          <td colspan="3">: <?php echo $member['Member']['position']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Monthly Income</td>
          <td colspan="3">: <?php echo $member['Member']['monthlyIncome']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Other Source of Income</td>
          <td colspan="3">: <?php echo $member['Member']['otherIncome']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Acres Owned</td>
          <td colspan="3">: <?php echo $member['Member']['acresOwned']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Other Monthly Income</td>
          <td colspan="3">: <?php echo $member['Member']['otherMonthlyIncome']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Previous Employer</td>
          <td colspan="3">: <?php echo $member['Member']['previousEmployer']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Previous Employer Contact</td>
          <td colspan="3">: <?php echo $member['Member']['previousEmployerContactNumber']?></td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Character References</td>
          <?php if (!empty($member['MemberReference'])) { ?>
          <td colspan="3" class="tdleft">
             <table width="100%">
               <tr>
                <td  class="tdleft" style="width:220px"><u>Name</u></td>
                <td  class="tdleft" style="width:220px"><u>Position</u></td>
                <td  class="tdleft" style="width:220px"><u>Company</u></td>
                <td  class="tdleft" style="width:220px"><u>Tel. No.</u></td>
              </tr>
            </table>
          </td>
          <?php } else {?>
          <td colspan="3"></td>
          <?php } ?>
        </tr>
        <tr>
          <td class="w30px tdleft"></td>
          <td  class="tdleft"></td>
          <td colspan="3" class="tdleft">
             <table width="100%">
              <?php foreach ($member['MemberReference'] as $key => $val) { ?>
                <tr>
                  <td  class="tdleft" style="width:220px"><?php echo $val['name']?></td>
                  <td  class="tdleft" style="width:220px"><?php echo $val['position']?></td>
                  <td  class="tdleft" style="width:220px"><?php echo $val['company']?></td>
                  <td  class="tdleft" style="width:220px"><?php echo $val['contactNo']?></td>
                </tr>
               <?php } ?>
            </table>
          </td>
        </tr>
      </table>  
       </div>  
      <br>
      <p><strong>&emsp;III.&emsp;<u>Termination of Membership</u></strong></p>
      
      <div style="margin-left:10px">
      <table width="100%"  cellpadding="50">
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td   class="tdleft"style="width:220px">BOD Resolution Number</td>
          <td colspan="3">:</td>
        </tr>
        <tr>
          <td class="w30px tdleft"><?php echo ++$alpha ?>.</td>
          <td  class="tdleft">Date</td>
          <td colspan="3">:</td>
        </tr>
      </table>  
      </div>
    </div>
  </div>  

</page>
  
</body>
</html>    
    