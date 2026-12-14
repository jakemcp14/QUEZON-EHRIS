<?php if (hasAccess('dibar/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT DIBAR </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH EMPLOYEE </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMPLOYEE <i class="required">*</i></label>
              <table class="table table-bordered">
                <tr>
                  <td style="{{ data.Dibar.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.Dibar.employee_name }}</td>
                  <td style="{{ data.Dibar.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.Dibar.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.Dibar.employee_name = null; data.Dibar.employee_id = null;" ng-init="data.Dibar.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> OCCUPATION CATEGORY <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Dibar.category" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> AGENCY <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Dibar.agency" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE & PLACE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Dibar.date_of_examination" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ELIGIBILITY / RATING <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.Dibar.rating" data-validation-engine="validate[required]">
            </div>
          </div>
          
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD DECISION </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr>
                  <th class="bg-info" colspan="9"> DECISION INFORMATION </th>
                </tr>
                <tr>
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> DOCUMENT TYPE/NO./DATE </th>
                  <th class="text-center"> SIGNATORY </th>
                  <th class="text-center"> POSITION </th>
                  <th class="text-center"> AGENCY </th>
                  <th class="text-center"> OFFENSE </th>
                  <th class="text-center"> PENALTY </th>
                  <th class="text-center"> REMARKS </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.DibarDecision">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ sub.document }}</td>
                  <td class="text-left">{{ sub.signatory }}</td>
                  <td class="text-center">{{ sub.position }}</td>
                  <td class="text-left">{{ sub.agency }}</td>
                  <td class="text-center">{{ sub.offense }}</td>
                  <td class="text-center">{{ sub.penalty }}</td>
                  <td class="text-center">{{ sub.remarks }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.DibarDecision == ''">
                  <td class="text-center" colspan="9">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.Dibar.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.Dibar.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button class="btn btn-primary btn-sm btn-block" id = "save" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<?php echo $this->element('modals/employee/searched-employee-modal') ?>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DOCUMENT TYPE/ NO./ DATE <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.document" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> SIGNATORY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.signatory" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION <i class="required">*</i></label>
              <select class="form-control" ng-model="record.position_id" ng-options="opt.id as opt.value for opt in positions" ng-change = "getPosition(record.position_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AGENCY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.agency" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OFFENSE <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.offense" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PENALTY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.penalty" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"> EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> DOCUMENT TYPE/ NO./ DATE <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.document" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">
            <div class="form-group">
              <label> SIGNATORY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.signatory" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION <i class="required">*</i></label>
              <select class="form-control" ng-model="record.position_id" ng-options="opt.id as opt.value for opt in positions" ng-change = "getPosition(record.position_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> AGENCY <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="record.agency" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OFFENSE <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.offense" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PENALTY <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.penalty" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control uppercase" ng-model="record.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateRecord(record)">SAVE</button>
      </div>
    </div>
  </div>
</div>
