<?php if (hasAccess('premiliminary evaluation/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT PRELIMINARY EVALUATION (PE) </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.PreliminaryEvaluation.reference" disabled="" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.PreliminaryEvaluation.position_id" ng-options="opt.id as opt.value for opt in post_title" ng-change="getPosition(data.PreliminaryEvaluation.position_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-12" style="width:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class = "text-center" colspan="4">VACANT POSITION INFORMATION</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> Plantilla Item No. </th>
                  <td class="text-left uppercase" style="width: 35%">{{ data.PreliminaryEvaluation.item_num }}</td>   
                  <th class="text-left" style="width: 15%"> Eligibility </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.eligibility }}</td>  
                </tr>
                <tr>
                  <th class="text-left"> Position Title </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.position_name }}</td> 
                  <th class="text-left"> Education </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.education }}</td>    
                </tr>
                <tr>
                  <th class="text-left"> Place of Assignment </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.office_name }}</td>  
                  <th class="text-left"> Training </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.training }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> Salary Grade </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.salary_grade }}</td>  
                  <th class="text-left"> Work Experience </th>
                  <td class="text-left uppercase">{{ data.PreliminaryEvaluation.experience }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6" style="margin-bottom: 5px">
            <button type="button" class="btn btn-sm btn-primary" ng-click="addApplicant()"> ADD APPLICANT </button>
          </div>
          <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
            <table class="table table-bordered table-striped table-hover">
              <thead>
                <tr class="bg-info">
                  <th class="text-center" colspan = "8">APPLICANTS RELATED INFORMATION</th>
                  <th class="text-center" colspan = "4">QUALIFICATION STANDARDS REQUIRED BY THE POSITION</th>
                  <th class="text-center" colspan = "3">PRELIMINARY EVALUATION (PE) RESULTS</th>
                  <th>REMARKS</th>
                  <th>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center">#</th>
                  <th class="text-center">CODE</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center">POSITION<br>APPLIED</th>
                  <th class="text-center">EMAIL</th>
                  <th class="text-center">CONTACT<br>NUMBER</th>
                  <th class="text-center">MODE OF SUBMISSION (HC, C & Email)</th>
                  <th class="text-center">DATE<br>SUBMITTED</th>
                  <th class="text-center">EDUCATION<br>{{ data.PreliminaryEvaluation.education }}</th>
                  <th class="text-center">TRAININGS<br>{{ data.PreliminaryEvaluation.training }}</th>
                  <th class="text-center">WORK<br>EXPIRIENCE<br>{{ data.PreliminaryEvaluation.expirience }}</th>
                  <th class="text-center">ELIGIBILITY <br>{{ data.PreliminaryEvaluation.eligibility }}</th>
                  <th class="text-center">QUALIFICATION<br>STANDARD</th>
                  <th class="text-center">REQUIRED<br>DOCUMENTARY<br>REQUIREMENT<br>FOR<br>PUBLICATION</th>
                  <th class="text-center">FINAL<br>EVALUATION</th>
                  <th></th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="sub in data.PreliminaryEvaluationApplicant">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-center">{{ sub.reference }}</td>
                  <td class="text-left uppercase">{{ sub.applicant_name }}</td>
                  <td class="text-left uppercase">{{ sub.position_name }}</td>
                  <td class="text-left">{{ sub.email }}</td>
                  <td class="text-left"> {{ sub.contact_number }} </td>
                  <td class="text-center">{{ sub.mode_submission }}</td>
                  <td class="text-center">{{ sub.date }}</td>
                  <td class="text-left uppercase">{{ sub.education }}</td>
                  <td class="text-left uppercase">{{ sub.training }}</td>
                  <td class="text-left uppercase">{{ sub.experience }}</td>
                  <td class="text-left uppercase">{{ sub.eligibility }}</td>
                  <td class="text-center">{{ sub.qualification }}</td>
                  <td></td>
                  <td class="text-center">{{ sub.final }}</td>
                  <th></th>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editApplicant($index, sub)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeApplicant($index)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.PreliminaryEvaluationApplicant == ''">
                  <td class="text-center" colspan="17">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.PreliminaryEvaluation.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.PreliminaryEvaluation.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </div>  
      </form>
      <div class="clearfix"></div><hr>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" ng-click="saveImages(files);save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<div class="modal fade" id="add-applicant-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class="fa fa-plus"></i>ADD APPLICANT </h4>
      </div>
      <div class="modal-body">
        <form id="applicant_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> APPLICANT <i class="required">*</i></label>
              <select selectize ng-model="applicant.applicant_id" ng-options="opt.id as opt.value for opt in applicants" ng-change="getApplicant(applicant.applicant_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> CODE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION APPLIED <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.position_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMAIL <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.email" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTACT NUMBER <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.contact_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> MODE OF SUBMISSION <i class="required">*</i></label>
              <select class="form-control" ng-model="applicant.mode_submission"  data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="HC">HC</option>
                <option value="C">C</option>
                <option value="Email">Email</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE SUBMITTED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" disabled="" autocomplete="off" ng-model="applicant.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EDUCATION <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.education" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TRAININGS <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.training" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> WORK EXPIRIENCE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.experience" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ELIGIBILITY  <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.eligibility" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> QUALIFICATION STANDARD <i class="required">*</i></label>
              <select class="form-control" ng-model="applicant.qualification"  data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="PENDING">PENDING</option>
                <option value="PASSED">PASSED</option>
                <option value="FAILED">FAILED</option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> FINAL EVALUATION <i class="required">*</i></label>
              <select class="form-control" ng-model="applicant.final"  data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="PENDING">PENDING</option>
                <option value="PASSED">PASSED</option>
                <option value="FAILED">FAILED</option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveApplicant(applicant)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-applicant-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"><i class="fa fa-edit"></i>EDIT APPLICANT </h4>
      </div>
      <div class="modal-body">
        <form id="edit_applicant_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> APPLICANT <i class="required">*</i></label>
              <select selectize ng-model="applicant.applicant_id" ng-options="opt.id as opt.value for opt in applicants" ng-change="getApplicant(applicant.applicant_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> CODE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.reference" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> POSITION APPLIED <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.position_name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> EMAIL <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.email" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> CONTACT NUMBER <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.contact_number" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> MODE OF SUBMISSION <i class="required">*</i></label>
              <select class="form-control" ng-model="applicant.mode_submission"  data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="HC">HC</option>
                <option value="C">C</option>
                <option value="Email">Email</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE SUBMITTED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" disabled="" autocomplete="off" ng-model="applicant.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> EDUCATION <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.education" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> TRAININGS <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.training" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> WORK EXPIRIENCE <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.experience" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ELIGIBILITY  <i class="required">*</i></label>
              <input type="text" class="form-control" disabled="" autocomplete="off" ng-model="applicant.eligibility" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> QUALIFICATION STANDARD <i class="required">*</i></label>
              <select class="form-control" ng-model="applicant.qualification"  data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="PENDING">PENDING</option>
                <option value="PASSED">PASSED</option>
                <option value="FAILED">FAILED</option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> FINAL EVALUATION <i class="required">*</i></label>
              <select class="form-control" ng-model="applicant.final"  data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="PENDING">PENDING</option>
                <option value="PASSED">PASSED</option>
                <option value="FAILED">FAILED</option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateApplicant(applicant)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
