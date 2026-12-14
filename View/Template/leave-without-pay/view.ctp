<?php if (hasAccess('leave without pay/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW LEAVE WITHOUTPAY</div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane active">
        <table class="table vcenter">
          <tr>
            <th style="width: 15%" class="text-right"> CODE : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.code }}</td>
          </tr>
          <tr>
            <th class="text-right"> EPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.employee_name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.emp_num }}</td>
          </tr>  
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.contact }}</td>
          </tr>  
          <tr>
            <th class="text-right"> DEPARTMENT : </th>
            <td class="uppercase italic">{{ data.PlantillaOffice.name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> LEAVE REQUESTED : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.reason }}</td>
          </tr>  
          <tr>
            <th class="text-right"> REASON OF LEAVE : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.other_reason }}</td>
          </tr>  
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> FROM : </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.date_from }}</td>
          </tr>
          <tr>
            <th class="text-right"> TO: </th>
            <td class="uppercase italic">{{ data.LeaveWithoutPay.date_to }}</td>
          </tr>         
        </table>
      </div>
      <div class="clearfix"></div><hr>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('leave without pay/edit', $currentUser)): ?>
            <a href="#/leave-without-pay/edit/{{ data.LeaveWithoutPay.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?> 
          <?php if (hasAccess('leave without pay/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min" ng-click="remove(data.LeaveWithoutPay)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>


<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
