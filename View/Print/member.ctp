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
    <img src="<?php echo $member['Member']['image'];?>" id="photo" width="120" height="120">
  </div>
  <table border="1" style="width: 100%">
    <tr>
    <td style="width: 50%;">INSTRUCTION
    <br>
    1. Read the informations at the back before filling-out this form
    <br>
    2. Fill-out form correctly, completely and legibly
    <br>
    3. Print all entries and approppriate boxes</td>

    <td style="width: 50%;">
    <table border="1" style="width: 100%">
      <tr>
        <td colspan="2">Transaction Type
        <br>
        add
        </td>

      </tr>
      <tr>
        <td>ID No.
        <br>
        <?php echo $member['Member']['code']?>
        </td>
        <td>Acct No.
        <br>
        
        </td>
      </tr>
    </table>
    </td>
    </tr>

  </table>
  <div class="text-left uppercase bg-success" style="padding:0px 0px 10px 0px; font-size: 12px"><strong><u>PERSONAL DETAILS</u></strong></div>
  <table border="1" style="width: 100%">

    <tr>
      <td style="width: 75%;">
      <div class="col-md-12">
      <div class=" text-left col-md-3">
        Last Name
      </div>
      <div class="col-md-3">
        First Name
      </div>
      <div class="col-md-3">
        Extension Name
      </div>
      <div class="col-md-3">
        Middle Name
      </div>
      </div>
      <div class="col-md-12">
      <div class="col-md-3">
        <?php echo $member['Member']['lastName']?>
      </div>
      <div class="col-md-3">
        <?php echo $member['Member']['firstName']?>
      </div>
      <div class="col-md-3">
        <!-- <?php echo $member['Member']['firstName']?> -->
      </div>
      <div class="col-md-3">
        <?php echo $member['Member']['middleName']?>
      </div>
      </div>


      </td>  
      <td style="width: 25%;">
        Membership Type
        <br>
        <?php if ($member['MemberMembership']['membership_type_id']==1) { echo '&#9745;';} else{echo '&#10063;';} ?>Regular
        <?php if ($member['MemberMembership']['membership_type_id']==2) { echo '&#9745;';} else{echo '&#10063;';} ?>Associate
      </td>
    </tr>
  </table>
  <table border="1" style="width: 100%">
    <tr>
      <td style="width: 20%;"> Date of Birth(YYYY-MM-DD)
      <br>
      <?php echo $member['Member']['birth_Date']?>
      </td>
      <td style="width: 10%;"> Sex 
      <br>
      <?php echo $member['Member']['gender']?>
      </td>

      <td  style="width: 20%;"> TIN
      <br>
      <?php echo $member['Member']['tinNo']?>
      </td>
    </tr>


  </table>
  <table border="1" style="width: 100%;">
    <tr>
    <td style="width:30% ">Civil Status
    <br>
    <?php if ($member['Member']['civilStatusId']==1) { echo '&#9745;';} else{echo '&#10063;';} ?>Single <?php if ($member['Member']['civilStatusId']==2) { echo '&#9745;';} else{echo '&#10063;';} ?>Married <?php if ($member['Member']['civilStatusId']==6) { echo '&#9745;';} else{echo '&#10063;';} ?>Widow/er <?php if ($member['Member']['civilStatusId']==1 && $member['Member']['civilStatusId']==2 && $member['Member']['civilStatusId']==6) { echo '&#9745;';} else{echo '&#10063;';} ?> Other(Specify)<u><?php if ($member['Member']['civilStatusId']==3) { echo 'Separated';} else{echo '';} ?><?php if ($member['Member']['civilStatusId']==4) { echo 'Divorced';} else{echo '';} ?><?php if ($member['Member']['civilStatusId']==5) { echo 'Annulled';} else{echo '';} ?></u> 
    </td>
    <td style="width:30% ">Contact Number
    <br>
    <?php echo $member['Member']['contactNo']?>
    </td>
    <td style="width:40% ">Mother's Maiden Name(First Name, MI, First Name)
    <br>
    <?php echo $member['Member']['motherName']?>
    </td>
    </tr>


  </table>
  <table border="1" style="width: 100%">
  <tr>
    <td style="width: 85%;">Current Home Address (Number, Street, Barangay/town, Province City/ Zip Code)
    <br>
    <?php echo $member['Member']['address'] ?>
    </td>

  </tr>
  <tr>
    <td style="width: 85%;">Provincial Address (Number, Street, Barangay/town, Province City/ Zip Code)
    <br>
     <?php echo $member['Member']['address'] ?>
    </td>

  </tr>
  </table>
  <table border="1" style="width: 100%;">
    <tr>
    <td style="width: 60%;">Educational Attainment
    <br>
    <?php echo $member['Member']['education']?>
    </td>
    </tr>
 
  </table>
  <table border="1" style="width: 100%;">
    <tr>
    <td style="width: 25%;">Company/Employer's Name
    <br>
    <?php echo $member['Member']['employer']?>
    </td>

    <td style="width: 25%;">Monthly Income
    <br>
    <?php echo fnumber($member['Member']['monthlyIncome'],2)?>
    </td>

    </tr>
 
  </table>

    <div class="text-right" style="padding:0px 0px 20px 0px; font-size: 14px">
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;<br> <br>
      __________________________________________________<br>
       <b>Member's Signature over Printed Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>
    </div>
    <table border="1">
      <p style="padding:0px 0px 10px 0px; font-size: 14px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;This application for membership was approved/disapproved by the Board of Directors in its meeting held on this</p>
      <p>____________day of ______________________________, 20_____.</p>



    </table>
    <div class="text-right" style="padding:0px 0px 20px 0px; font-size: 14px">
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;<br> <br>
      __________________________________________________<br>
       <b>Board Secretary&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>
    </div>
 
  </div>  

</page>
  
</body>
</html>    
    