<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PASS SLIP APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">  
          <tr>
            <th class="text-right" style="width: 20%"> REFERENCE NUMBER : </th>
            <td class="italic">{{ data.PassSlip.ref_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.PassSlip.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.PassSlip.emp_num }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.PassSlip.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> LEAVE STATION DATE : </th>
            <td class="italic">{{ data.PassSlip.leave_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RETURN STATION DATE : </th>
            <td class="italic">{{ data.PassSlip.return_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REASON : </th>
            <td class="italic">{{ data.PassSlip.reason }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.PassSlip.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.PassSlip.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.PassSlip.approve == 1"> APPROVED </span>
              <span ng-if="data.PassSlip.approve == 0"> PENDING </span>
            </td>
          </tr>         

        </table> 
        <div class="clearfix"></div><hr>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right"> 
          <a href="#/self-pass-slip/edit/{{ data.PassSlip.id }}" class="btn btn-primary btn-sm btn-min" ng-disabled="data.PassSlip.approve != 0"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.PassSlip)" ng-disabled="data.PassSlip.approve != 0"><i class="fa fa-trash"></i> DELETE</button>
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
