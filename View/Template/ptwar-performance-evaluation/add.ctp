<?php if (hasAccess('ptwar performance evaluation/add', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> NEW PERFORMANCE TARGET WORKSHEET AND APPRAISAL REPORT (PTWAR) Performance Evaluation </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PtwarPerformanceEvaluation.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PTWAR <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PtwarPerformanceEvaluation.ptwar_id" ng-change = "getPtwar(data.PtwarPerformanceEvaluation.ptwar_id)" ng-options="opt.id as opt.value for opt in ptwars" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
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
                  <td style="{{ data.PtwarPerformanceEvaluation.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.PtwarPerformanceEvaluation.employee_name }}</td>
                  <td style="{{ data.PtwarPerformanceEvaluation.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.PtwarPerformanceEvaluation.employee_name == undefined">
                    <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.PtwarPerformanceEvaluation.employee_name = null; data.PtwarPerformanceEvaluation.employee_id = null;" ng-init="data.PtwarPerformanceEvaluation.employee_id = null"><i class="fa fa-times"></i></button>
                  </td>
                </tr>  
              </table>  
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD FROM <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.PtwarPerformanceEvaluation.date_from" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> PERIOD TO <i class="required">*</i></label>
              <input  type="text" class="form-control datepicker" ng-model="data.PtwarPerformanceEvaluation.date_to" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <h4 class="table-top-title"> PART I. PERFORMANCE FACTOR (60%) </h4>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp; ADD RECORDS </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <td class="text-center" style="width: 100px"> <b>WEIGHT</b><br>(%)<br><i>(A)</i> </td>
                  <th class="text-center"> KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS </th>
                  <th class="text-center"> ACTUAL ACCOMPLISHMENTS </th>
                  <td class="text-center" style="width: 100px"> <b>RATING</b><br>(2,4,6,8,10)<br><i>(B)</i> </td>
                  <td class="text-center" style="width: 100px"> <b>WEIGHTED<br>SCORE</b><br><i>(A/100*B)</i> </td>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PtwarPerformanceEvaluationRecord">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center">{{ sub.weight }} %</td>
                  <td class="text-left">{{ sub.key_results }}</td>
                  <td class="text-left">{{ sub.actual }}</td>
                  <td class="text-center">{{ sub.rating }}</td>
                  <td class="text-center">{{ sub.score }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationRecord != ''">
                  <th class="text-center"></th>
                  <th class="text-center"> 100% </th>
                  <th class="text-right" colspan="2">Total Point Score (TPS)</th>
                  <th class="text-center"> SUM(Weighted Score) </th>
                  <th class="text-center"> {{ data.PtwarPerformanceEvaluation.tps | number : 2 }} </th>
                  <th class="text-center"></th>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationRecord != ''">
                  <th class="text-right" colspan="4">Equivalent Point Score (EPS)</th>
                  <th class="text-center"> TPS x 60%<br>SUM(Weighted Score) * 0.60<br>(C) </th>
                  <th class="text-center"> {{ data.PtwarPerformanceEvaluation.eps | number : 2 }} </th>
                  <th class="text-center"></th>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationRecord == ''">
                  <td class="text-center" colspan="7">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <h4 class="table-top-title"> PART II. CRITICAL FACTORS THAT AFFECT JOB PERFORMANCE (40%) </h4>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> FACTOR </th>
                  <td class="text-center" style="width: 100px"> <b>RATING</b><br>(2,4,6,8,10)<br> </td>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PtwarPerformanceEvaluationJob" ng-if="sub.optional == 0">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left"><b>{{ sub.value }}</b> - {{ sub.description }}<br><span style="color: red">{{ sub.description2 }}</span></td>
                  <td class="text-center">
                    <input type="text" class="form-control text-center" numbers-only ng-model="sub.rating" ng-change = "ComputeJob()">
                  </td>
                </tr>
                <tr>
                  <td class="text-center" colspan="2"><strong>OPTIONAL BONUS FACTOR (For all levels)</strong> <br> Rate the employee on either or both factors only with an absolute rating of 10.</td>
                </tr>
                <tr ng-repeat="sub in data.PtwarPerformanceEvaluationJob" ng-if="sub.optional == 1">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left"><b>{{ sub.value }}</b> - {{ sub.description }}<br><span style="color: red">{{ sub.description2 }}</span></td>
                  <td class="text-center">
                    <input type="text" class="form-control text-center" numbers-only ng-model="sub.rating" ng-change = "ComputeJob()">
                  </td>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationJob != ''">
                  <th class="text-right" colspan="2"> Total Point Score<br>SUM(Rating)<br>(D)</th>
                  <th class="text-center"> {{ data.PtwarPerformanceEvaluation.tps_job | number : 2 }} </th>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationJob != ''">
                  <th class="text-right" colspan="2">Average Point Score<br>(D) / Count (Rating)<br>(E) </th>
                  <th class="text-center"> {{ data.PtwarPerformanceEvaluation.aps | number : 2 }} </th>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationJob != ''">
                  <th class="text-right" colspan="2"> Equivalent Point Score<br>(APS x 40%)<br>(E) * 0.40<br>(F)</th>
                  <th class="text-center"> {{ data.PtwarPerformanceEvaluation.eps_job | number : 2 }} </th>
                </tr>
                <tr ng-if="data.PtwarPerformanceEvaluationJob == ''">
                  <td class="text-center" colspan="3">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE FILED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PtwarPerformanceEvaluation.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.PtwarPerformanceEvaluation.remarks" data-validation-engine="validate[required]"></textarea>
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
        <h4 class="modal-title"><i class="fa fa-plus"></i>&nbsp;ADD RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS <i class="required">*</i></label>
              <!-- <select class="form-control" ng-model="record.key_result_id" ng-change = "getSubData(record.key_result_id);Compute();" ng-options="opt.id as opt.key_results for opt in key_results" data-validation-engine="validate[required]">
                <option value=""></option>
              </select> -->
              <input type="text" class="form-control uppercase" ng-model="record.key_results" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> WEIGHT (%) <i class="required">*</i></label>
              <!-- <input type="text" disabled="" class="form-control uppercase" numbers-only ng-model="record.weight" data-validation-engine="validate[required]"> -->
              <input type="text" class="form-control uppercase" numbers-only ng-model="record.weight" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL ACCOMPLISHMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.actual" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RATING <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" ng-model="record.rating" ng-change = "Compute();" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> WEIGHTED SCORE <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control" decimal = "true" ng-model="record.score" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button  type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="saveRecord(record)"><i class="fa fa-save"></i>&nbsp;SAVE</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-edit"></i>&nbsp;EDIT RECORD </h4>
      </div>
      <div class="modal-body">
        <form id="edit-record-form">
          <div class="col-md-12">
            <div class="form-group">
              <label> KEY RESULTS AREAS DUTIES & PERFORMANCE TARGETS <i class="required">*</i></label>
              <!-- <select class="form-control" ng-model="record.key_result_id" ng-change = "getSubData(record.key_result_id);Compute();" ng-options="opt.id as opt.key_results for opt in key_results" data-validation-engine="validate[required]">
                <option value=""></option>
              </select> -->
              <input type="text" class="form-control uppercase" ng-model="record.key_results" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> WEIGHT (%) <i class="required">*</i></label>
              <!-- <input type="text" disabled="" class="form-control uppercase" numbers-only ng-model="record.weight" data-validation-engine="validate[required]"> -->
              <input type="text" class="form-control uppercase" numbers-only ng-model="record.weight" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL ACCOMPLISHMENTS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="record.actual" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RATING <i class="required">*</i></label>
              <input type="text" class="form-control" decimal = "true" ng-model="record.rating" ng-change = "Compute();" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> WEIGHTED SCORE <i class="required">*</i></label>
              <input type="text" disabled="" class="form-control" decimal = "true" ng-model="record.score" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
       </div>  
      <div class="modal-footer">
        <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-times"></i>&nbsp;CANCEL</button>
        <button type="button" class="btn btn-primary btn-sm btn-min"  ng-click="updateRecord(record)"><i class="fa fa-save"></i>&nbsp;UPDATE</button>
      </div>
    </div>
  </div>
</div>