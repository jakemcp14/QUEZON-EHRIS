<?php if (hasAccess('obas application/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW OBAS APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th style="width: 20%" class="text-right"> OBAS REFFERENCE NO. : </th>
            <td class="uppercase italic">{{ data.ObasApplication.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> EPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.ObasApplication.employee_name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.ObasApplication.emp_num }}</td>
          </tr>  
          <tr>
            <th class="text-right"> DESIGNATION : </th>
            <td class="uppercase italic">{{ data.ObasApplication.designation }}</td>
          </tr>  
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="uppercase italic">{{ data.ObasApplication.contact }}</td>
          </tr>  
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="uppercase italic">{{ data.ObasApplication.destination }}</td>
          </tr>  
          <tr>
            <th class="text-right"> TDEPARTURE DATE : </th>
            <td class="uppercase italic">{{ data.ObasApplication.purpose }}</td>
          </tr>  
          <tr>
            <th class="text-right"> RETURN DATE : </th>
            <td class="uppercase italic">{{ data.ObasApplication.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESTINATION : </th>
            <td class="uppercase italic">{{ data.ObasApplication.date_departure }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="uppercase italic">{{ data.ObasApplication.date_return }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.ObasApplication.approve == 2"  class="label label-danger"> Disapproved </span>
              <span ng-if="data.ObasApplication.approve == 1"  class="label label-info"> Approved </span>
              <span ng-if="data.ObasApplication.approve == 0"  class="label label-warning"> Pending </span>
            </td>
          </tr>         
        </table>
      </div>
      <div class="clearfix"></div><hr>

      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('obas application/approve', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="approve(data.ObasApplication)" ng-disabled="data.ObasApplication.approve != 0" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
          <?php endif ?> 
          <?php if (hasAccess('obas application/disapprove', $currentUser)): ?>
            <a href="javascript:void(0)" ng-click="disapprove(data.ObasApplication)" ng-disabled="data.ObasApplication.approve != 0" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
          <?php endif ?> 
          <?php if (hasAccess('obas application/edit', $currentUser)): ?>
            <a href="#/obas-sub-application/edit/{{ data.ObasApplication.id }}" ng-disabled="data.ObasApplication.approve != 0" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <?php endif ?> 
        </div>
      </div>     
    </div>
  </div>
</div>
<?php endif ?> 

