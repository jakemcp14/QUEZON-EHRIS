<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT SALN </div>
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
      <div class="col-md-3">
        <div class="form-group">
          <label> TYPE OF FILLING </label>
          <select class="form-control" ng-model="data.Saln.type">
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
      <div class="clearfix"></div>
      <div class="col-md-12" style="margin-bottom: 5px">
        <button class="btn btn-sm btn-primary" ng-click="addChildren()"><i class="fa fa-plus"></i>&nbsp;ADD CHILDREN</button>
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
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnChildren">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.name }}</td>
                  <td class="text-center">{{ sub.bdate }}</td>
                  <td class="text-left">{{ sub.age }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editChildren($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeChildren($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalnChildren == ''">
                  <td class="text-center" colspan="5">No data available.</td>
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
      <div class="clearfix"></div>
      <div class="col-md-12" style="margin-bottom: 5px">
        <button class="btn btn-sm btn-primary" ng-click="addReal()"><i class="fa fa-plus"></i>&nbsp;ADD PROPERTY</button>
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
                  <th style="width: 100px" rowspan="2"></th>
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
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editReal($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeReal($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalnReal != ''">
                  <th class="text-right" colspan="8">SUB TOTAL</th>
                  <th class="text-right">{{ data.Saln.real_cost | number : 2 }}</th>
                  <th></th>
                </tr>
                <tr ng-if="data.SalnReal == ''">
                  <td class="text-center" colspan="10">No data available.</td>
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
      <div class="clearfix"></div>
      <div class="col-md-12" style="margin-bottom: 5px">
        <button class="btn btn-sm btn-primary" ng-click="addPersonal()"><i class="fa fa-plus"></i>&nbsp;ADD PROPERTY</button>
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
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnPersonal">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.description }}</td>
                  <td class="text-center">{{ sub.year }}</td>
                  <td class="text-right">{{ sub.cost | number : 2 }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editPersonal($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removePersonal($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalnPersonal != ''">
                  <th class="text-right" colspan="3">SUB TOTAL</th>
                  <th class="text-right">{{ data.Saln.personal_cost | number : 2 }}</th>
                  <th></th>
                </tr>
                <tr ng-if="data.SalnPersonal == ''">
                  <td class="text-center" colspan="5">No data available.</td>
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
      <div class="col-md-12" style="margin-bottom: 5px">
        <button class="btn btn-sm btn-primary" ng-click="addLiability()"><i class="fa fa-plus"></i>&nbsp;ADD LIABILITY</button>
      </div>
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
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnLiability">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.nature }}</td>
                  <td class="text-center">{{ sub.name }}</td>
                  <td class="text-right">{{ sub.balance | number : 2}}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editLiability($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeLiability($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalnLiability != ''">
                  <th class="text-right" colspan="3">SUB TOTAL</th>
                  <th class="text-right">{{ data.Saln.liability_cost | number : 2 }}</th>
                  <th></th>
                </tr>
                <tr ng-if="data.SalnLiability != ''">
                  <th class="text-right" colspan="3">NET WORTH : Total Assets less Total Liabilities</th>
                  <th class="text-right">{{ data.Saln.total_asset | number : 2 }}</th>
                  <th></th>
                </tr>
                <tr ng-if="data.SalnLiability == ''">
                  <td class="text-center" colspan="5">No data available.</td>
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
      <div class="clearfix"></div>
      <div class="col-md-12" style="margin-bottom: 5px">
        <button class="btn btn-sm btn-primary" ng-click="addEntity()"><i class="fa fa-plus"></i>&nbsp;ADD ENTITY</button>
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
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnEntity">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.name }}</td>
                  <td class="text-left">{{ sub.address }}</td>
                  <td class="text-left">{{ sub.nature }}</td>
                  <td class="text-center">{{ sub.date }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editEntity($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeEntity($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalnEntity == ''">
                  <td class="text-center" colspan="6">No data available.</td>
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
      <div class="clearfix"></div>
      <div class="col-md-12" style="margin-bottom: 5px">
        <button class="btn btn-sm btn-primary" ng-click="addRelative()"><i class="fa fa-plus"></i>&nbsp;ADD RELATIVE</button>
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
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.SalnRelative">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.name }}</td>
                  <td class="text-left">{{ sub.relationship }}</td>
                  <td class="text-left">{{ sub.position }}</td>
                  <td class="text-left">{{ sub.agency }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRelative($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRelative($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.SalnRelative == ''">
                  <td class="text-center" colspan="6">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
    <div class="clearfix"></div><hr>
    <div class="row">
      <div class="col-md-2 pull-right">
        <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="update()">UPDATE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="add-children-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD CHILDREN </h4>
      </div>
      <div class="modal-body">
        <form id="children_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="children.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF BIRTH <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-change="getAge(children.bdate)" ng-model="children.bdate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AGE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="children.age" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveChildren(children)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-children-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> EDIT CHILDREN </h4>
      </div>
      <div class="modal-body">
        <form id="edit_children_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="children.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF BIRTH <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-change="getAge(children.bdate)" ng-model="children.bdate" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AGE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="children.age" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateChildren(children)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-real-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD REAL PROPERTY </h4>
      </div>
      <div class="modal-body">
        <form id="real_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> KIND <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.kind" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EXACT LOCATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.location" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ASSESED VALUE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="real.assesed_value" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CURRENT FAIR MARKET VALUE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="real.market_value" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION YEAR <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" autocomplete="off" ng-model="real.year" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION MODE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.mode" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION COST <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="real.cost" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveReal(real)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-real-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> EDIT REAL PROPERTY </h4>
      </div>
      <div class="modal-body">
        <form id="edit_real_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> KIND <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.kind" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EXACT LOCATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.location" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ASSESED VALUE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="real.assesed_value" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CURRENT FAIR MARKET VALUE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="real.market_value" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION YEAR <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" autocomplete="off" ng-model="real.year" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION MODE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="real.mode" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION COST <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="real.cost" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateReal(real)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-personal-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD PERSONAL PROPERTIES </h4>
      </div>
      <div class="modal-body">
        <form id="personal_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="personal.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> YEAR ACQUIRED <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" autocomplete="off" ng-model="personal.year" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION COST/AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="personal.cost" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="savePersonal(personal)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-personal-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> EDIT PERSONAL PROPERTIES </h4>
      </div>
      <div class="modal-body">
        <form id="edit_personal_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="personal.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> YEAR ACQUIRED <i class="required">*</i></label>
              <input type="text" class="form-control yearpicker" autocomplete="off" ng-model="personal.year" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACQUISITION COST/AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="personal.cost" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updatePersonal(personal)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-liability-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD LIABILITY </h4>
      </div>
      <div class="modal-body">
        <form id="liability_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NATURE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="liability.nature" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="liability.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTSTANDING BALANCE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="liability.balance" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveLiability(liability)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-liability-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> EDIT LIABILITY </h4>
      </div>
      <div class="modal-body">
        <form id="edit_liability_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NATURE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="liability.nature" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="liability.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTSTANDING BALANCE <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" autocomplete="off" ng-model="liability.balance" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateLiability(liability)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-entity-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD ENTITY </h4>
      </div>
      <div class="modal-body">
        <form id="entity_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF ENTITY/BUSINESS ENTERPRISE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="entity.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> BUSINESS ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="entity.address" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NATURE OF BUSINESS INTEREST &/OR FINANCIAL CONNECTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="entity.nature" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF ACQUISITION OF INTEREST OR CONNECTION <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="entity.date" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveEntity(entity)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-entity-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> EDIT ENTITY </h4>
      </div>
      <div class="modal-body">
        <form id="edit_entity_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF ENTITY/BUSINESS ENTERPRISE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="entity.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> BUSINESS ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="entity.address" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NATURE OF BUSINESS INTEREST &/OR FINANCIAL CONNECTION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="entity.nature" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF ACQUISITION OF INTEREST OR CONNECTION <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="entity.date" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateEntity(entity)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="add-relative-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD RELATIVE </h4>
      </div>
      <div class="modal-body">
        <form id="entity_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF RELATIVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RELATIONSHIP <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.relationship" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.position" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF AGENCY/OFFICE AND ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.agency" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRelative(relative)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-relative-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> EDIT RELATIVE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_relative_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF RELATIVE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RELATIONSHIP <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.relationship" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.position" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> NAME OF AGENCY/OFFICE AND ADDRESS <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="relative.agency" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRelative(relative)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>