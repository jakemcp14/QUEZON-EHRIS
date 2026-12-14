<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW PASCO APPLICATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> REFERENCE NUMBER : </th>
            <td class="italic">{{ data.PascoApplication.ref_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.PascoApplication.employee_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.PascoApplication.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESIGNATION : </th>
            <td class="uppercase italic">{{ data.PascoApplication.designation }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="uppercase italic">{{ data.PascoApplication.contact_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE FILED : </th>
            <td class="italic">{{ data.PascoApplication.date_filed }}</td>
          </tr>
          <tr>
            <th class="text-right"> COMPENSATION TYPE : </th>
            <td class="italic">{{ data.PascoApplication.compensation }}</td>
          </tr>
          <tr>
            <th class="text-right"> DEPARTURE DATE : </th>
            <td class="italic">{{ data.PascoApplication.departure_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> RETURN DATE : </th>
            <td class="italic">{{ data.PascoApplication.return_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> PURPOSE : </th>
            <td class="italic">{{ data.PascoApplication.purpose }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESIGNATION : </th>
            <td class="italic">{{ data.PascoApplication.destination }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.PascoApplication.approve == 2"> DISAPPROVED </span>
              <span ng-if="data.PascoApplication.approve == 1"> APPROVED </span>
              <span ng-if="data.PascoApplication.approve == 0"> PENDING </span>
            </td>
          </tr>  
        </table> 
        <div class="clearfix"></div><hr>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right"> 
          <a href="#/self-pasco-application/edit/{{ data.PascoApplication.id }}" ng-disabled="data.PascoApplication.approve != 0" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.PascoApplication)"><i class="fa fa-trash"></i> DELETE</button>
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
