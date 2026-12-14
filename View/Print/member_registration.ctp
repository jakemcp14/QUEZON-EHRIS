<!DOCTYPE html>
<html>
<head>
  <title>Member Registration</title>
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
      
      <div class="col-md-6" style="margin-top:25px">
        <h4 class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></h4>
      </div>
      
      <div class="col-md-2">
        <img src="<?php echo $this->base;?>/assets/img/cert-logo-right.jpg"/>
      </div>
      
      <div class="col-md-10 col-md-offset-1">
        <div class="clearfix"></div>
        <hr>        
      </div>

      <div class="clearfix"></div>
      <label class="text-center col-md-11">MEMBER’S PERSONAL DATA</label>
      <br><br>
      <div class="col-md-11 col-md-offset-1">
        <div class="col-md-6">
          <label>Name:</label> <p style="border-bottom: 1px solid #000; margin-left:50px"></p>
        </div>

        <div class="col-md-6">
          <label>Passbook No:</label> <p style="border-bottom: 1px solid #000; margin-left:100px"></p>
        </div>

        <div class="col-md-2">
          <label>Age:</label> <p style="border-bottom: 1px solid #000; margin-left:50px"></p>
        </div>

        <div class="col-md-2">
          <label>Civil Status:</label> <p style="border-bottom: 1px solid #000; margin-left:90px"></p>
        </div>

        <div class="col-md-2">
          <label>Sex:</label> <p style="border-bottom: 1px solid #000; margin-left:50px"></p>
        </div>

        <div class="col-md-6">
          <label>Contact No:</label> <p style="border-bottom: 1px solid #000; margin-left:100px"></p>
        </div>

        <div class="col-md-12">
          <label>Residential/Mailing Address:</label><p style="border-bottom: 1px solid #000; margin-left:210px"></p>
        </div>

        <div class="col-md-6">
          <label>Occupation:</label> <p style="border-bottom: 1px solid #000; margin-left:90px"></p>
          </div>

        <div class="col-md-6">
          <label>Date of Birth:</label> <p style="border-bottom: 1px solid #000; margin-left:100px"></p>
        </div>

        <div class="col-md-6">
          <label>Name of Spouse:</label> <p style="border-bottom: 1px solid #000; margin-left:120px"></p>
          
        <div class="col-md-2">
          <label>Age:</label> <p style="border-bottom: 1px solid #000; margin-left:35px"></p>
        </div>

        <div class="col-md-4">
          <label>Occupation:</label> <p style="border-bottom: 1px solid #000; margin-left:90px"></p>
        </div>

        <div class="col-md-12">
          <label>Name and Ages of the dependents</label> (Mark x before names if working)
        </div>       

        <div class="col-md-12">
          <table class="table table-bordered">
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
          </table>
        </div>   

        <div class="col-md-11">
          <label>Source of Income: Salary/Wages _________________________ </label>(Monthly or Annually) <label>Other income:________________</label>
          </div>

        <div class="col-md-11">
          <label>A) Name of Land owned or leased:</label><br>
          ________________________________________________________________________________________
        </div>

        <div class="col-md-6">
          <label>B) Area of Land owned or Leased:</label>
        </div>

        <div class="col-md-6">
          <label>Land Location:</label>
        </div>

        <div class="col-md-12">
          <table class="table table-bordered">
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
          </table>
        </div> 

        <div class="col-md-6">
          <label>C) Crop Production (Specify)</label>
        </div>

        <div class="col-md-6">
          <label>Annual Income:</label>
        </div>
        
        <div class="col-md-11">
          <table class="table table-bordered">
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
          </table>
        </div>

        <div class="col-md-11">
          <label>D) Livestock/Poultry/Fish Culture (Specify)</label>
        </div>

        <div class="col-md-11">
          <table class="table table-bordered">
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
          </table>
        </div> 

        <div class="col-md-11">
          <label>E) Others (Specify – Includes Appliances, Salary/Wages, Children, relatives who can help, etc.)</label>
        </div>

        <div class="col-md-11">
          <table class="table table-bordered">
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td></td>
              <td></td>
            </tr>
          </table>
        </div> 

        <div class="col-md-12" style="align: justify">
          <br><br>
          I, _________________________ hereby certify that the foregoing information is correct to the best of my knowledge.
          <br><br>

          Signed this _____ day of ______, 20___ at Sto. Domingo, Ilocos Sur, Philippines.
        </div>  

        <br>

        <div class="col-md-11">
          <table class="pull-right">
            <tr>
              <td class="uppercase text-center">
                
              </td>
            </tr>
            <tr>
              <td style="border-top:1px solid gray">Signature of Member</td>
            </tr>
          </table>
        </div>
      </div>
  </div>    
</body>
</html>      