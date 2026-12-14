<?php if (hasAccess('contract of services/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW CONTRACT OF SERVICE </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
       
        <table class="table vcenter">
          <tr>
            <th style="width: 20%" class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.ContractService.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION TITLE : </th>
            <td class="uppercase italic">{{ data.ContractService.position_name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> PERIOD FROM : </th>
            <td class="uppercase italic">{{ data.ContractService.date_from }}</td>
          </tr> 
          <tr>
            <th class="text-right"> PERIOD TO : </th>
            <td class="uppercase italic">{{ data.ContractService.date_to }}</td>
          </tr>  
          <tr>
            <th class="text-right"> OFFICE ASSIGNMENT : </th>
            <td class="uppercase italic">{{ data.ContractService.office_name }}</td>
          </tr>  
          <tr>
            <th class="text-right"> MONTHLY WAGE : </th>
            <td class="uppercase italic">{{ data.ContractService.daily_wage }}</td>
          </tr>  
          <tr>
            <th class="text-right"> FUNDING CHARGES : </th>
            <td class="uppercase italic">{{ data.ContractService.funding_charges }}</td>
          </tr>   
        </table> 
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <table class="table table-bordered table-striped table-hover">
            <thead>
              <tr class="bg-info">
                <th class = "text-left" colspan="2">UPLOADED FILES</th>
              </tr>
              <tr>
                <th class="w30px text-center">#</th>
                <th class="text-center">FILE NAME</th>
              </tr>
            </thead>
            <tbody>
              <tr ng-repeat="image in contractImage">
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="uppercase text-left">
                  <a href="{{ image.imageSrc }}">{{ image.name }}</a>
              </tr>
              <tr ng-if = "contractImage == ''">
                <td class="text-center" colspan="2">No data available . . .</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div><hr>

      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('contract of services/edit', $currentUser)): ?>
            <a href="#/contract-service/edit/{{ data.ContractService.id }}" class="btn btn-primary btn-min btn-sm"><i class="fa fa-edit"></i> EDIT</a> 
          <?php endif ?> 
          <?php if (hasAccess('contract of services/delete', $currentUser)): ?>
            <button class="btn btn-danger btn-min btn-sm" ng-click="remove(data.ContractService)"><i class="fa fa-trash"></i> DELETE</button>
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
