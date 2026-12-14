<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/plugins/bootstrap-3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $this->base ?>/assets/css/style.css">
</head>
<body ng-app="ehrms" style="background-color:white">
  <div class="main col-md-12">
    <div class="col-md-12">
      <div class="clearfix"></div>
      <div class="row">
        <div class="col-md-12">
		     <!--  <table style="width: 35%;float: left;">
		        <tr>
		          <th class="text-right">
		           <img src="<?php echo '/assets/img/logos.png'?>"style="margin-top: -10px;width:180px; height:100px;">
		          </th>
		        </tr>
		      </table> -->
		      <table style="width: 100%">
		        <tr >
		          <th class="text-center"><?php echo $this->Global->Settings('cooperative_name') ?></th>
		        </tr>
		        <tr>
		          <th class="text-center"><?php echo $this->Global->Settings('address') ?></th>
		        </tr>
		         <tr>
		          <th class="text-center" style="padding-top: 30px;padding-bottom : 10px"><strong><u>List of Employees</u></strong></th>
		        </tr>
		      </table>
		  <!--     <table style="width: 40%;float: right;"></table> -->
		    </div>
		   </div>
        <table class="table table-bordered">
    			<thead>
            <tr class="bg-info">
              <th class="w30px">#</th>
              <th class="text-center">EMPLOYEE NUMBER</th>
              <th class="text-center">NAME</th>
              <th class="text-center">POSITION</th>
              <th class="text-center">DATE HIRED</th>
              <th class="text-center">STATUS</th>
            </tr>
    			</thead>
    			<tbody>
  					<?php if(!empty($employees)){ ?>

              <?php foreach($employees as $key => $data){ ?>
        				<tr>
                  <td class="text-center"><?php echo $key + 1; ?></td>
                  <td class="text-center uppercase"><?php echo $data['employeeNumber'] ?></td>
        					<td class="text-left uppercase"><?php echo $data['name'] ?></td>
        					<td class="text-left uppercase"><?php echo $data['title'] ?></td>
                  <td class="text-center uppercase"><?php echo $data['date_hired']; ?></td>
        					<td class="text-center uppercase"><?php echo $data['status'] ?></td>
        				</tr>
    				  <?php } ?>
            <?php }else{ ?>
              <tr>
                <td class="text-center" colspan="6">No data available.</td>
              </tr>
            <?php } ?>
    			</tbody>
    		</table>
      
    </div>

    <div class="clearfix"></div><hr>
    <div class="pull-left" style="font-size: 10px">
      Printed By: <?php echo $this->Session->read('Auth.User.first_name'). ' ' .$this->Session->read('Auth.User.last_name');?>
    </div>
    <div class="pull-right" style="font-size: 10px">
      Datetime: <?php echo Date('Y/m/d h:i:s A') ?>
    </div>
  </div>
</body>
</html>

