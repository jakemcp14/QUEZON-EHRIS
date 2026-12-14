<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> SWORN STATEMENT OF ASSETS, LIABILITIES AND NET WORTH </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-bordered table-striped table-hover">
          <thead>
            <tr class="bg-info">
              <th class = "text-center" colspan="2">EMPLOYEE INFORMATION</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="text-left" style="width: 15%"> EMPLOYEE NUMBER </th>
              <td class="text-left uppercase">{{ data.Employee.employeeNumber }}</td>   
            </tr>
            <tr>
              <th class="text-left"> EMPLOYEE NAME </th>
              <td class="text-left uppercase">{{ data.Employee.full_name }}</td>   
            </tr>
            <tr>
              <th class="text-left"> BIRTH DATE </th>
              <td class="text-left uppercase">{{ data.Employee.date_of_birth }}</td>   
            </tr>
            <tr>
              <th class="text-left"> SEX </th>
              <td class="text-left uppercase">{{ data.Employee.gender }}</td>   
            </tr>
            <tr>
              <th class="text-left"> CIVIL STATUS </th>
              <td class="text-left uppercase">{{ data.Employee.civilStatus }}</td>   
            </tr>
            <tr>
              <th class="text-left"> POSITION </th>
              <td class="text-left uppercase">{{ data.Employee.PlantillaPosition.name }}</td>   
            </tr>
          </tbody>
        </table>
      </div>
      <div class="clearfix"></div><hr>  
      <div class="col-md-12">           
        <div>
          <button class="btn btn-info btn-sm btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
          <a href="#/saln/edit/{{ data.Saln.employee_id }}" class="btn btn-success btn-sm btn-min"><i class="fa fa-edit"></i> EDIT </a>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-3">
        <div class="form-group">
          <label> TYPE OF FILLING </label>
          <select class="form-control" ng-model="data.Saln.type" data-validation-engine="validate[required]" disabled>
            <option value=""></option>
            <option value="Joint Filing">Joint Filing</option>
            <option value="Separate Filing">Separate Filing</option>
            <option value="Not Applicable">Not Applicable</option>
          </select>
        </div>
      </div>
      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> UNMARRIED CHILDREN BELOW EIGHTEEN (18) YEARS OF AGE LIVING IN DECLARANT’S HOUSEHOLD </h3>
      </div>
      <div class="col-md-12" >
        <div style="width:100%; height:100%; overflow-y:auto;">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> NAME </th>
                  <th class="text-center"> DATE OF BIRTH </th>
                  <th class="text-center"> AGE </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnChildren">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.name }}</td>
                  <td class="text-center">{{ sub.bdate }}</td>
                  <td class="text-left">{{ sub.age }}</td>
                </tr>
                <tr ng-if="data.SalnChildren == ''">
                  <td class="text-center" colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> ASSETS (REAL PROPERTIES) </h3>
      </div>
      <div class="col-md-12" >
        <div style="width:100%; height:100%; overflow-y:auto;">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;" rowspan="2"> # </th>
                  <th class="text-center" rowspan="2"> DESCRIPTION  </th>
                  <th class="text-center" rowspan="2"> KIND </th>
                  <th class="text-center" rowspan="2"> EXACT<br>LOCATION </th>
                  <th class="text-center"> ASSET<br>VALUE </th>
                  <th class="text-center"> CURRENT FAIR<br>MARKET VALUE </th>
                  <th class="text-center" colspan="2"> ACQUISITION </th>
                  <th class="text-center" rowspan="2"> ACQUISITION<br>COST </th>
                </tr>
                <tr class="bg-info">
                  <td class="text-center" colspan="2">(As found in the Tax Declaration of<br>Real Property)</td>
                  <th class="text-center">YEAR</th>
                  <th class="text-center">MODE</th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnReal">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.description }}</td>
                  <td class="text-left">{{ sub.kind }}</td>
                  <td class="text-left">{{ sub.location }}</td>
                  <td class="text-right">{{ sub.assesed_value | number : 2 }}</td>
                  <td class="text-right">{{ sub.market_value  | number : 2}}</td>
                  <td class="text-center">{{ sub.year }}</td>
                  <td class="text-left">{{ sub.mode }}</td>
                  <td class="text-right">{{ sub.cost | number : 2 }}</td>
                </tr>
                <tr ng-if="data.SalnReal != ''">
                  <th class="text-right" colspan="8">SUB TOTAL</th>
                  <th class="text-right">{{ data.Saln.real_cost | number : 2 }}</th>
                </tr>
                <tr ng-if="data.SalnReal == ''">
                  <td class="text-center" colspan="9">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> ASSETS (PERSONAL PROPERTIES) </h3>
      </div>
      <div class="col-md-12" >
        <div style="width:100%; height:100%; overflow-y:auto;">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;"> # </th>
                  <th class="text-center"> DESCRIPTION  </th>
                  <th class="text-center"> YEAR ACQUIRED </th>
                  <th class="text-center"> ACQUISITION<br>COST </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnPersonal">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.description }}</td>
                  <td class="text-center">{{ sub.year }}</td>
                  <td class="text-right">{{ sub.cost | number : 2 }}</td>
                </tr>
                <tr ng-if="data.SalnPersonal != ''">
                  <th class="text-right" colspan="3">SUB TOTAL</th>
                  <th class="text-right">{{ data.Saln.personal_cost | number : 2 }}</th>
                </tr>
                <tr ng-if="data.SalnPersonal == ''">
                  <td class="text-center" colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> LIABILITIES </h3>
      </div>
      <div class="clearfix"></div>
      <div class="col-md-12" >
        <div style="width:100%; height:100%; overflow-y:auto;">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;"> # </th>
                  <th class="text-center"> NATURE  </th>
                  <th class="text-center"> NAME OF CREDITORS </th>
                  <th class="text-center"> OUTSTANDING BALANCE </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnLiability">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.nature }}</td>
                  <td class="text-center">{{ sub.name }}</td>
                  <td class="text-right">{{ sub.balance | number : 2 }}</td>
                </tr>
                <tr ng-if="data.SalnLiability != ''">
                  <th class="text-right" colspan="3">SUB TOTAL</th>
                  <th class="text-right">{{ data.Saln.liability_cost | number : 2 }}</th>
                </tr>
                <tr ng-if="data.SalnLiability != ''">
                  <th class="text-right" colspan="3">NET WORTH : Total Assets less Total Liabilities</th>
                  <th class="text-right">{{ data.Saln.total_asset | number : 2 }}</th>
                </tr>
                <tr ng-if="data.SalnLiability == ''">
                  <td class="text-center" colspan="4">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> BUSINESS INTERESTS AND FINANCIAL CONNECTIONS </h3>
      </div>
      <div class="col-md-12" >
        <div style="width:100%; height:100%; overflow-y:auto;">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;"> # </th>
                  <th class="text-center"> NAME OF ENTITY/BUSINESS<br>ENTERPRISE  </th>
                  <th class="text-center"> BUSINESS ADDRESS </th>
                  <th class="text-center"> NATURE OF BUSINESS<br>INTEREST &/OR FINANCIAL<br>CONNECTION </th>
                  <th class="text-center"> DATE OF ACQUISITION OF<br>INTEREST OR CONNECTION </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnEntity">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.name }}</td>
                  <td class="text-left">{{ sub.address }}</td>
                  <td class="text-left">{{ sub.nature }}</td>
                  <td class="text-center">{{ sub.date }}</td>
                </tr>
                <tr ng-if="data.SalnEntity == ''">
                  <td class="text-center" colspan="5">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="clearfix"></div><hr>
      <div class="col-md-12">
        <h3 class="table-top-title"> RELATIVES IN THE GOVERNMENT SERVICE </h3>
      </div>
      <div class="col-md-12" >
        <div style="width:100%; height:100%; overflow-y:auto;">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;"> # </th>
                  <th class="text-center"> NAME OF RELATIVE </th>
                  <th class="text-center"> RELATIONSHIP </th>
                  <th class="text-center"> POSITION </th>
                  <th class="text-center"> NAME OF AGENCY/OFFICE AND ADDRESS </th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnRelative">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.name }}</td>
                  <td class="text-left">{{ sub.relationship }}</td>
                  <td class="text-left">{{ sub.position }}</td>
                  <td class="text-left">{{ sub.agency }}</td>
                </tr>
                <tr ng-if="data.SalnRelative == ''">
                  <td class="text-center" colspan="5">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>