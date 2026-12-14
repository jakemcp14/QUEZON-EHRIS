<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ID PRINTING REQUEST </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 22%"> REFERENCE NUMBER : </th>
            <td class="italic">{{ data.IdPrintRequest.ref_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.employee_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> DESIGNATION : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.designation }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.contact_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> BIRTH DATE : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.birth_date }}</td>
          </tr>
          <tr>
            <th class="text-right"> GSIS : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.sss }}</td>
          </tr>
          <tr>
            <th class="text-right"> TIN : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.tin }}</td>
          </tr>
          <tr>
            <th class="text-right"> PAG-IBIG : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.pag_ibig }}</td>
          </tr>
          <tr>
            <th class="text-right"> PHILHEALTH : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.philhealth }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER IN CASE OF EMERGENCY : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.emergency_contact }}</td>
          </tr>
          <tr>
            <th class="text-right"> PERMANENT ADDRESS : </th>
            <td class="uppercase italic">{{ data.IdPrintRequest.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS : </th>
            <td class="uppercase italic">
              <span ng-if="data.IdPrintRequest.approve == 2" class="label label-danger"> DISAPPROVED </span>
              <span ng-if="data.IdPrintRequest.approve == 1" class="label label-info"> APPROVED </span>
              <span ng-if="data.IdPrintRequest.approve == 0" class="label label-warning"> PENDING </span>
            </td>
          </tr>  
        </table> 
        <div class="clearfix"></div><hr>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/self-id-print-requests/edit/{{ data.IdPrintRequest.id }}" ng-disabled="data.IdPrintRequest.approve != 0" class="btn btn-primary btn-sm btn-min"><i class="fa fa-edit"></i> EDIT</a> 
          <button class="btn btn-danger btn-sm btn-min" ng-click="remove(data.IdPrintRequest)"><i class="fa fa-trash"></i> DELETE</button>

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
