<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW EMPLOYMENT CERTIFICATE REQUEST </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 20%"> CONTROL NO. : </th>
            <td class="italic">{{ data.EmploymentCertificate.control_no }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NUMBER : </th>
            <td class="uppercase italic">{{ data.EmploymentCertificate.employee_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMPLOYEE NAME : </th>
            <td class="uppercase italic">{{ data.EmploymentCertificate.employee_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> OFFICE : </th>
            <td class="italic">{{ data.EmploymentCertificate.office }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION : </th>
            <td class="italic">{{ data.EmploymentCertificate.position }}</td>
          </tr>
          <tr>
            <th class="text-right"> TYPE : </th>
            <td class="italic">{{ data.EmploymentCertificate.type }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE REQUESTED : </th>
            <td class="italic">{{ data.EmploymentCertificate.date_requested }}</td>
          </tr>
          <tr>
            <th class="text-right"> STATUS: </th>
            <td class="uppercase italic">
              <span ng-if="data.EmploymentCertificate.approve == 4" class="label label-danger"> CANCELLED </span>
              <span ng-if="data.EmploymentCertificate.approve == 3" class="label label-danger"> DISAPPROVED </span>
              <span ng-if="data.EmploymentCertificate.approve == 2" class="label label-success"> APPROVED </span>
              <span ng-if="data.EmploymentCertificate.approve == 1" class="label label-success"> ENDORSED </span>
              <span ng-if="data.EmploymentCertificate.approve == 0" class="label label-warning"> PENDING </span>
            </td>
          </tr>         
        </table>
      </div>
      <div class="clearfix" ng-show="data.EmploymentCertificate.type == 'Certificate with gross'"></div><hr>
      <!-- <div class="col-md-12" ng-show="data.EmploymentCertificate.type == 'Certificate with gross'">
        <h3 class="table-top-title"> AMOUNT DETIALS </h3>
        <table class="table vcenter">
          <tr>
            <th class="text-right" style="width: 270px;"> BASIC SALARY : </th>
            <td style="width: 250px;"><input type="text" class="form-control" decimal ng-model="data.EmploymentCertificate.basic_salary" disabled></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> PERA : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.EmploymentCertificate.pera" disabled></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> UNIFORM ALLOWANCE : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.EmploymentCertificate.uniform_allowance" disabled></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> MID-YEAR BONUS : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.EmploymentCertificate.mid_year_bonus" disabled></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> YEAR-END BONUS : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.EmploymentCertificate.year_end_bonus" disabled></td>
            <td></td>
          </tr>
          <tr>
            <th class="text-right"> CASH GIFT : </th>
            <td><input type="text" class="form-control" decimal ng-model="data.EmploymentCertificate.cash_gift" disabled></td>
            <td></td>
          </tr>       
        </table>
      </div> -->
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <div class="pull-right">
          <a href="#/employment-certificate/edit/{{ data.EmploymentCertificate.id }}" ng-disabled="data.EmploymentCertificate.approve == 1 || data.EmploymentCertificate.approve == 2 || data.EmploymentCertificate.approve == 3 || data.EmploymentCertificate.approve == 4" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.EmploymentCertificate.id)" ng-disabled="data.EmploymentCertificate.approve != 2" ng-show="data.EmploymentCertificate.type == 'Certificate Only'"><i class="fa fa-print"></i> PRINT</button>
          <button type="button" class="btn btn-info btn-sm btn-min" ng-click="printWithAmount(data.EmploymentCertificate.id )" ng-disabled="data.EmploymentCertificate.approve != 2" ng-show="data.EmploymentCertificate.type == 'Certificate with gross'"><i class="fa fa-print"></i> PRINT W/ GROSS</button>
        </div>
      </div>     
    </div>
  </div>
</div>
