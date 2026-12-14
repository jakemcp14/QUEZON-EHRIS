<?php if (hasAccess('build-up of walk-in application/edit', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT BUILD-UP OF APPLICANT </div>
  <div class="panel-body">
    <div class="col-md-12">
      <form id="form">
        <div class="row">
          <div class="clearfix"></div>
          <div class="col-md-12">
            <div class="form-group">
              <label> REFERENCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.WalkInApplicant.reference" disabled="" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> FIRST NAME <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.WalkInApplicant.first_name" autocomplete="off" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label> MIDDLE NAME </label>
              <input type="text"  class="form-control" ng-model="data.WalkInApplicant.middle_name" autocomplete="off">
            </div>
          </div>  
          <div class="col-md-4">
            <div class="form-group">
              <label> LAST NAME <i class="required">*</i></label>
              <input type="text"  class="form-control" ng-model="data.WalkInApplicant.last_name" autocomplete="off" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> CONTACT # <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.WalkInApplicant.contact_number" autocomplete="off" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> EMAIL <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.WalkInApplicant.email" autocomplete="off" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> DATE OF BIRTH <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.WalkInApplicant.birthdate" autocomplete="off" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-4">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <select class="form-control" ng-model="data.WalkInApplicant.position_id" ng-options="opt.id as opt.value for opt in post_title" ng-change="getPosition(data.WalkInApplicant.position_id)" data-validation-engine="validate[required]">
              <option value=""></option>
              </select>
            </div>
          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label> ADDRESS <i class="required">*</i></label>
              <input type="text" autocomplete="off" class="form-control" ng-model="data.WalkInApplicant.address" autocomplete="off" data-validation-engine="validate[required]">
            </div>
          </div> 
          <div class="col-md-12">        
            <div class="panel-group" id="accordion3">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion3" data-target="#educational_background">
                  <h4 class="panel-title">
                    EDUCATIONAL BACKGROUND
                  </h4>
                </div>
                <div id="educational_background" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered text-center">
                        <tr>
                          <td rowspan="2" class="text-center"> LEVEL </td>
                          <td rowspan="2" class="text-center"> NAME OF SCHOOL<br>(Write in full) </td>
                          <td rowspan="2" class="text-center"> BASIC EDUCATION/DEGREE/COURSE<br>(Write in full) </td>
                          <td colspan="2" class="text-center"> PERIOD OF ATTENDANCE </td>
                          <td rowspan="2" class="text-center"> HIGHEST GRADE/<br>UNITS EARNED<br>(if not graduated)</td>
                          <td rowspan="2" class="text-center"> YEAR<br>GRADUATED </td>
                          <td rowspan="2" class="text-center"> SCHOLARSHIP/<br>ACADEMIC HONORS<br> RECEIVED </td>
                        </tr>
                        <tr>
                          <td class="w100px">From</td>
                          <td class="w100px">To</td>
                        </tr>
                        <tr>
                          <td class="text-left">ELEMENTARY</td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.elems[0]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.elems[1]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.elems[2]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.elems[3]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.elems[4]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.elems[5]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.elems[6]">
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left">SECONDARY</td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.sec[0]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.sec[1]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.sec[2]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.sec[3]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.sec[4]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.sec[5]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.sec[6]">
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left">VOCATIONAL/TRADE COURSE</td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.voc[0]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.voc[1]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.voc[2]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.voc[3]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.voc[4]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.voc[5]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.voc[6]">
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left">COLLEGE</td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model=" data.WalkInApplicantPds.col[0]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.col[1]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.col[2]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.col[3]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.col[4]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.col[5]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text"  class="form-control" ng-model="data.WalkInApplicantPds.col[6]">
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-left">GRADUATE STUDIES</td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.grad[0]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.grad[1]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.grad[2]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.grad[3]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.grad[4]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" onkeypress="return isNumber(event)" class="form-control" ng-model="data.WalkInApplicantPds.grad[5]">
                            </div>
                          </td>
                          <td>
                            <div class="form-group">
                              <input type="text" class="form-control" ng-model="data.WalkInApplicantPds.grad[6]">
                            </div>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12">        
            <div class="panel-group" id="accordion5">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#work">
                  <h4 class="panel-title">
                    WORK EXPERIENCE<br>(Include private employment.  Start from your recent work) Description of duties should be indicated in the attached Work Experience sheet.
                  </h4>
                </div>
                <div id="work" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-6" style="margin-bottom: 5px">
                      <button type="button" class="btn btn-sm btn-primary" ng-click="addWork()"> ADD EMPLOYER</button>
                    </div>
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;" rowspan="2">#</th>
                            <th class="text-center" colspan="2"> INCLUSIVE DATES<br>(mm/dd/yyyy) </th>
                            <th class="text-center" rowspan="2"> POSITION TITLE<br>(Write in full/Do not abbreviate) </th>
                            <th class="text-center" rowspan="2"> DEPARTMENT / AGENCY / OFFICE / COMPANY </th>
                            <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                            <th class="text-center" rowspan="2"> SALARY/ JOB/<br>PAY GRADE (if<br>applicable)&<br>STEP  (Format<br>"00-0")/<br>INCREMENT </th>
                            <th class="text-center" rowspan="2"> STATUS OF<br>APPOINTMENT </th>
                            <th class="text-center" rowspan="2"> GOV'T<br>SERVICE<br>(Y/ N)</th>
                            <th style="width: 100px" rowspan="2"></th>
                          </tr>
                          <tr class="bg-info">
                            <th class="text-center">From</th>
                            <th class="text-center">To</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.WalkInApplicantEmployer">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-center">{{ sub.start_date }}</td>
                            <td class="text-center">{{ sub.end_date }}</td>
                            <td class="text-left uppercase">{{ sub.name }}</td>
                            <td class="text-left uppercase">{{ sub.department }}</td>
                            <td class="text-right"> {{ sub.salary | number : 2 }} </td>
                            <td class="text-left uppercase">{{ sub.grade }}</td>
                            <td class="text-left uppercase">{{ sub.description }}</td>
                            <td class="text-center">{{ sub.service }}</td>
                             <td class="w90px text-center">
                              <div class="btn-group btn-group-xs"></div>
                              <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editWork($index, sub)"><i class="fa fa-edit"></i></a>
                              <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeWork($index)"><i class="fa fa-trash"></i></a>
                            </td>
                          </tr>
                          <tr ng-if="data.WalkInApplicantEmployer == ''">
                            <td class="text-center" colspan="10">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12">        
            <div class="panel-group" id="accordion6">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#learning">
                  <h4 class="panel-title">
                    LEARNING AND DEVELOPMENT (L&D) INTERVENTIONS/TRAINING PROGRAMS ATTENDED
                  </h4>
                </div>
                <div id="learning" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-6" style="margin-bottom: 5px">
                      <button type="button" class="btn btn-sm btn-primary" ng-click="addLearning()"> ADD LEARNING AND DEVT</button>
                    </div>
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;" rowspan="2">#</th>
                            <th class="text-center" rowspan="2"> 30. TITLE OF LEARNING AND DEVELOPMENT INTERVENTIONS/TRAINING PROGRAMS<br>(Write in full)</th>
                            <th class="text-center" colspan="2"> INCLUSIVE DATES OF<br>ATTENDANCE<br>(mm/dd/yyyy) </th>
                            <th class="text-center" rowspan="2"> NUMBER OF HOURS </th>
                            <th class="text-center" rowspan="2"> TYPE OF LD<br>(Manegerial/<br>Supervisory/<br>Technical/etc)</th>
                            <th class="text-center" rowspan="2"> CONDUCTED/ SPONSORED BY<br>(Write in full) </th>
                            <th style="width: 100px" rowspan="2"></th>
                          </tr>
                          <tr class="bg-info">
                            <th class="text-center">From</th>
                            <th class="text-center">To</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.WalkInApplicantLearning">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.name }}</td>
                            <td class="text-center">{{ sub.start_date }}</td>
                            <td class="text-center">{{ sub.end_date }}</td>
                            <td class="text-center">{{ sub.hours }}</td>
                            <td class="text-left">{{ sub.type }}</td>
                            <td class="text-left">{{ sub.conducted }}</td>
                            <td class="w90px text-center">
                              <div class="btn-group btn-group-xs"></div>
                              <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editLearning($index, sub)"><i class="fa fa-edit"></i></a>
                              <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeLearning($index)"><i class="fa fa-trash"></i></a>
                            </td>
                          </tr>
                          <tr ng-if="data.WalkInApplicantLearning == ''">
                            <td class="text-center" colspan="8">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12">        
            <div class="panel-group" id="accordion7">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion7" data-target="#service">
                  <h4 class="panel-title">
                    CIVIL SERVICE ELIGIBILITY
                  </h4>
                </div>
                <div id="service" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-6" style="margin-bottom: 5px">
                      <button type="button" class="btn btn-sm btn-primary" ng-click="addService()"> ADD SERVICE</button>
                    </div>
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;" rowspan="2">#</th>
                            <th class="text-center" rowspan="2"> 27. CAREER SERVICE/ RA 1080 (BOARD/ BAR) UNDER<br>SPECIAL LAWS/ CES/ CSEE<br>BARANGAY ELIGIBILITY / DRIVER'S LICENSE</th>
                            <th class="text-center" rowspan="2"> RATING<br>(If Applicable) </th>
                            <th class="text-center" rowspan="2"> DATE OF<br>EXAMINATION/<br>CONFERMENT </th>
                            <th class="text-center" rowspan="2"> PLACE OF EXAMINATION / CONFERMENT </th>
                            <th class="text-center" colspan="2"> LICENSE (if applicable) </th>
                            <th style="width: 100px" rowspan="2"></th>
                          </tr>
                          <tr class="bg-info">
                            <th class="text-center">NUMBER</th>
                            <th class="text-center">Date of<br>Validity</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.WalkInApplicantService">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.service }}</td>
                            <td class="text-center">{{ sub.rating }}</td>
                            <td class="text-center">{{ sub.date }}</td>
                            <td class="text-center">{{ sub.place }}</td>
                            <td class="text-left">{{ sub.license_number }}</td>
                            <td class="text-center">{{ sub.date_validity }}</td>
                            <td class="w90px text-center">
                              <div class="btn-group btn-group-xs"></div>
                              <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editService($index, sub)"><i class="fa fa-edit"></i></a>
                              <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeService($index)"><i class="fa fa-trash"></i></a>
                            </td>
                          </tr>
                          <tr ng-if="data.WalkInApplicantService == ''">
                            <td class="text-center" colspan="8">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12">        
            <div class="panel-group" id="accordion6">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#file">
                  <h4 class="panel-title">
                    ATTACH FILE
                  </h4>
                </div>
                <div id="file" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <div class="col-md-3">
                        <button type="button" class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImage()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                      </div>
                      <div class="clearfix"></div><hr>

                      <div class="col-md-12">
                        <table class="table table-bordered table-striped table-hover">
                          <thead>
                            <tr class="bg-info">
                              <th class = "text-left" colspan="4">UPLOADED FILES</th>
                            </tr>
                            <tr>
                              <th class="w30px text-center">#</th>
                              <th class="text-center">FILE NAME</th>
                              <th class="text-center" style="width: 100px"></th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr ng-repeat="data in applicantImage">
                              <td class="text-center">{{ $index + 1 }}</td>
                              <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                              <td class="uppercase text-center">
                                <button type="button" class="btn btn-danger modal-form no-border-radius" ng-click="removeImage($index,data)"><i class="fa fa-trash"></i></button>
                              </td>
                            </tr>
                            <tr ng-if = "applicantImage == ''">
                              <td class="text-center" colspan="3">No data available . . .</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="col-md-6">
            <div class="form-group">
              <label> DATE ADDED <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.WalkInApplicant.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> REMARKS <i class="required">*</i></label>
              <textarea type="text" class="form-control" ng-model="data.WalkInApplicant.remarks" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
          <div class="clearfix"></div><hr>
        </div>  
      </form>
      <div class="row">
        <div class="col-md-2 pull-right">
          <button type="button" class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<div class="modal fade" id="add-service-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD SERVICE </h4>
      </div>
      <div class="modal-body">
        <form id="service_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> CAREER SERVICE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.service" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RATING <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.rating" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="service.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PLACE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.place" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> LICENCE NO. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.license_number">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF VALIDITY </label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="service.date_validity">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveService(service)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  
<div class="modal fade" id="edit-service-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE SERVICE </h4>
      </div>
      <div class="modal-body">
        <form id="edit_service_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> CAREER SERVICE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.service" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> RATING <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.rating" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="service.date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PLACE OF EXAMINATION <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.place" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> LICENCE NO. </label>
              <input type="text" class="form-control" autocomplete="off" ng-model="service.license_number">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DATE OF VALIDITY </label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="service.date_validity">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateService(service)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div> 
<div class="modal fade" id="add-learning-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD LEARNING AND DEVT </h4>
      </div>
      <div class="modal-body">
        <form id="learning_form">  
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> TITLE OF LEARNING <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> FROM <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="learning.start_date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> TO <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="learning.end_date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> NUMBER OF HOURS <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.hours" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> TYPE OF LD <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.type" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CONDUCTED/ SPONSORED BY <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.conducted" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveLearning(learning)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  
<div class="modal fade" id="edit-learning-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE LEARNING AND DEVT </h4>
      </div>
      <div class="modal-body">
        <form id="edit_learning_form">  
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> TITLE OF LEARNING <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> FROM <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="learning.start_date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> TO <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="learning.end_date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> NUMBER OF HOURS <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.hours" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> TYPE OF LD <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.type" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CONDUCTED/ SPONSORED BY <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="learning.conducted" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateLearning(learning)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>  
<div class="modal fade" id="add-work-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> ADD EMPLOYER </h4>
      </div>
      <div class="modal-body">
        <form id="work_form">  
          <div class="col-md-6">
            <div class="form-group">
              <label> FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.start_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.end_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DEPARTMENT / AGENCY / OFFICE / COMPANY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.department" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MONTHLY SALARY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="work.salary" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PAY GRADE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.grade" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> STATUS OF APPOINTMENT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> GOV'T SERVICE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.service" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveWork(work)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-work-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title uppercase"> UPDATE EMPLOYER </h4>
      </div>
      <div class="modal-body">
        <form id="work_form">  
          <div class="col-md-6">
            <div class="form-group">
              <label> FROM <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.start_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label> TO <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" autocomplete="off" ng-model="work.end_date" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> POSITION TITLE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.name" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DEPARTMENT / AGENCY / OFFICE / COMPANY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.department" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> MONTHLY SALARY <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" decimal ng-model="work.salary" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> PAY GRADE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.grade" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> STATUS OF APPOINTMENT <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.description" data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> GOV'T SERVICE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="work.service" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateWork(work)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
  }
</script>

<style>
  .fileUpload {
    position: relative;
    overflow: hidden;
    margin: 10px 3px;
  }
  .fileUpload input.upload {
    position: absolute;
    top: 0;
    right: 0;
    margin: 0;
    padding: 0;
    font-size: 20px;
    cursor: pointer;
    opacity: 0;
    background-color:#fff;
    filter: alpha(opacity=0);
  }

  .filenameupload {
    width:50%;  
  }

  #upload_prev {
    font-size: 
    width: 50%;
    padding:0.5em 1em 1.5em 1em;
  }

  #upload_prev span {
    display: flex;
    padding: 0 5px;
    font-size:14px;
  }

  p.close {
    cursor: pointer;
  }
</style>
<script>

  $(document).on('click','#close',function(){

    $(this).parents('span').remove();

  })

  document.getElementById('applicantImage').onchange = uploadOnChange;
  function uploadOnChange() {
    // document.getElementById("uploadFile").value = this.value;
    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
        filename = filename.substring(lastIndex + 1);
    }
    var files = $('#applicantImage')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prev").append('<span><u>'+'<div class="filenameupload">'+files[i].name+'</u></div>'+'<p id = "close" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
}
</script>
<style>
  .imagewrap {display:inline-block;position:relative;}
</style>

<div class="modal fade" id="edit-upload-image" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">ADD FILE</h4>
      </div>
      <div class="modal-body">
        <div class="col-md-3">
          <center>
            <ul class="list-group">
              <span class="btn btn-primary btn-block btn-sm btn-file">
                UPLOAD FILE
                <input ng-file-model="files" id="applicantImage" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImages(files)">ADD</button>
      </div>
    </div>
  </div>
</div>