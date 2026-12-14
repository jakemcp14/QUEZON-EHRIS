<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW RETRO INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <!-- <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.Retro.control_no }}</td>
          </tr> -->
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.Employee.lastName }} {{ data.Employee.firstName }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.Retro.employee_id }}</td>
          </tr>

          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.PlantillaPosition.name }}</td>
          </tr>

          <tr>
            <th class="text-right"> COMPENSATION : </th>
            <td class="italic">{{ data.Retro.compensation }}</td>
          </tr>

          <tr>
            <th class="text-right"> CURRENT RATE : </th>
            <td class="italic">{{ data.Retro.current_rate | number : 2}}</td>
          </tr>

          <tr>
            <th class="text-right"> PAST RATE : </th>
            <td class="italic">{{ data.Retro.past_rate | number : 2}}</td>
          </tr>

          <tr>
            <th class="text-right"> PROMOTION DATE : </th>
            <td class="italic">{{ data.Retro.promotion_date }}</td>
          </tr>

          <tr>
            <th class="text-right">   UNTIL DATE UNCLAIMED  : </th>
            <td class="italic">{{ data.Retro.date_until	 }}</td>
          </tr>


<!-- 
          <tr ng-show = "data.Retro.approved_by_name != ''">
            <th class="text-right"> APPROVED BY : </th>
            <td class="italic">{{ data.Retro.approved_by_name }}</td>
          </tr>
          <tr ng-show = "data.Retro.confirmed_by_name != ''">
            <th class="text-right"> CONFIRMED BY : </th>
            <td class="italic">{{ data.Retro.confirmed_by_name }}</td>
          </tr>
          <tr ng-show = "data.Retro.disapproved_by_name != ''">
            <th class="text-right"> DISAPPROVED BY : </th>
            <td class="italic">{{ data.Retro.disapproved_by_name }}</td>
          </tr>
          <tr ng-show = "data.Retro.disapproved_by_name != ''">
            <th class="text-right"> REASON FOR DISAPPROVAL : </th>
            <td class="italic">{{ data.Retro.disapproved_reason }}</td>
          </tr>
          <tr ng-show = "data.Retro.cancelled_by_name != ''">
            <th class="text-right"> CANCELLED BY : </th>
            <td class="italic">{{ data.Retro.cancelled_by_name }}</td>
          </tr>
          <tr ng-show = "data.Retro.cancelled_by_name != ''">
            <th class="text-right"> REASON FOR CANCELLATION : </th>
            <td class="italic">{{ data.Retro.cancelled_reason }}</td>
          </tr> -->
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.Retro.status == 3"> DISAPPROVED </span>
              <span ng-if="data.Retro.status == 2"> APPROVED </span>
              <span ng-if="data.Retro.status == 1"> PENDING </span>
            </td>
          </tr> 
        </table>
      </div>  


    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/retro/edit/{{ data.Retro.id }}" ng-disabled="data.Retro.status != 1" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          
         <!--  <button type="button" class="btn btn-info btn-sm btn-min" ng-disabled="data.Retro.approve != 1" ng-click="print(data.Retro.id )"><i class="fa fa-print"></i> PRINT</button>-->
          <button class="btn btn-success btn-sm btn-min" ng-disabled="data.Retro.status != 1" ng-click="approved(data.Retro)">APPROVED</button> 
          <button class="btn btn-danger btn-sm btn-min" ng-disabled="data.Retro.status != 1" ng-click="disapproved(data.Retro)">DISAPPROVED</button> 
        </div> 
      </div>
    </div>
  </div>
</div>

<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>