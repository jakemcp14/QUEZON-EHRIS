<!DOCTYPE html>
<html>
<head>
  <title>YTM MEMBER REPORT</title>
 <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
  <style>
  body { font-family: Times New Roman;}
  </style>
</head>
<body>
  <div class="col-md-12">    
    <div class="text-center uppercase" style="padding:20px 0px">YTM MEMBER REPORT</div>
  </div>
	  
  <div class="col-md-12">
    <table class="table table-striped vcenter">
          <thead>
            <tr>
              <th class="text-center" colspan="4">PERSONAL INFORMATION</th>
            </tr>
          </thead>
            <tbody> 
              <tr>
                  <td style:"width:50px">PASSBOOK NO.:</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['code']?></td>
                  
                  <td style="width:160px">GENDER:</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['gender']?></td>  
                </tr>
                <tr>
                  <td style="width:160px">NAME:</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['full_name']?></td> 
                  

                  <td>CONTACT NO:</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['contactNo']?></td>
                </tr>
                <tr>
                  <td>OCCUPATION:</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['occupation']?></td>
                
                  <td>TIN NO</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['tinNo']?></td>
                </tr>
                <tr>  
                  <td>ADDRESS</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['address']?></td>
                </tr>
              </tbody>  
            </table>
          
            <table class="table table-striped vcenter">
              <thead>
                <tr>
                  <th class=" text-center">FAMILY</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="width:160px">NAME OF SPOUSE</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['spouseName']?></td>
                  <td style="width:160px">AGE</td>
                  <td class="uppercase italic"><?php echo $mem['Member']['spouseAge']?></td>
                </tr>
                <tr>
                  <td>OCCUPATION</td>
                  <td colspan="3"class="uppercase italic"><?php echo $mem['Member']['spouseOccupation']?></td>
                </tr>
              </tbody>  
            </table>             
  </div>

</body>
</html>    
    