<?php if (hasAccess('online job application/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW ONLINE JOB APPLICANTS INFORMATION </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width:20%"> REFERENCE : </th>
            <td class="italic">{{ data.OnlineJobApplicant.reference }}</td>
          </tr>
          <tr>
            <th class="text-right"> FULL NAME : </th>
            <td class="italic">{{ data.OnlineJobApplicant.full_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.OnlineJobApplicant.contact_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.OnlineJobApplicant.email }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE OF BIRTH : </th>
            <td class="italic">{{ data.OnlineJobApplicant.birthdate }}</td>
          </tr>
          <tr>
            <th class="text-right"> POSITION TITLE : </th>
            <td class="italic">{{ data.OnlineJobApplicant.position_name }}</td>
          </tr>
          <tr>
            <th class="text-right"> ADDRESS : </th>
            <td class="italic">{{ data.OnlineJobApplicant.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE ADDED : </th>
            <td class="italic">{{ data.OnlineJobApplicant.date }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.OnlineJobApplicant.remarks }}</td>
          </tr>
        </table>
      </div>
      <div class="clearfix"></div><hr>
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
                      <td rowspan="2" class="text-left">LEVEL</td>
                      <td rowspan="2" class="w250px">NAME OF SCHOOL </td>
                      <td rowspan="2" class="w130px">DEGREE COURSE </td>
                      <td rowspan="2" class="w100px">YEAR GRADUATED </td>
                      <td rowspan="2" class="w130px">HIGHEST GRADE/LEVEL/UNITS EARNED</td>
                      <td colspan="2"class="w120px">INCLUSIVE DATES OF ATTENDANCE</td>
                      <td rowspan="2" class="w100px">SCHOLARSHIP/ACADEMIC HONORS RECEIVED</td>
                    </tr>
                    <tr>
                      <td class="w100px">From</td>
                      <td class="w100px">To</td>
                    </tr>
                    <tr>
                      <td class="text-left">ELEMENTARY</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[0] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[1] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[2] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[3] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[4] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[5] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.elems[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">SECONDARY</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[0] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[1] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[2] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[3] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[4] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[5] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.sec[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">VOCATIONAL/TRADE COURSE</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[0] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[1] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[2] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[3] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[4] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[5] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.voc[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">COLLEGE</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[0] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[1] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[2] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[3] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[4] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[5] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.col[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">GRADUATE STUDIES</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[0] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[1] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[2] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[3] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[4] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[5] }}</td>
                      <td class="text-left">{{ data.OnlineJobApplicantPds.grad[6] }}</td>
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
                      </tr>
                      <tr class="bg-info">
                        <th class="text-center">From</th>
                        <th class="text-center">To</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="sub in data.OnlineJobApplicantEmployer">
                        <td style="width: 15px;"> {{ $index + 1 }} </td>
                        <td class="text-center">{{ sub.start_date }}</td>
                        <td class="text-center">{{ sub.end_date }}</td>
                        <td class="text-left uppercase">{{ sub.name }}</td>
                        <td class="text-left uppercase">{{ sub.department }}</td>
                        <td class="text-right"> {{ sub.salary | number : 2 }} </td>
                        <td class="text-left uppercase">{{ sub.grade }}</td>
                        <td class="text-left uppercase">{{ sub.description }}</td>
                        <td class="text-center">{{ sub.service }}</td>
                      </tr>
                      <tr ng-if="data.OnlineJobApplicantEmployer == ''">
                        <td class="text-center" colspan="9">No data available.</td>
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
                  <table class="table table-bordered table-striped table-hover">
                    <thead>
                      <tr class="bg-info">
                        <th class = "text-left" colspan="2">UPLOADED FILES</th>
                      </tr>
                      <tr>
                        <th class="w30px text-center">#</th>
                        <th class="text-center">FILE NAME</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="image in onlineImage">
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="uppercase text-left">
                          <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                      </tr>
                      <tr ng-if = "onlineImage == ''">
                        <td class="text-center" colspan="2">No data available . . .</td>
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

    <div class="row">
      <div class="col-md-12">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <?php if (hasAccess('online job application/shortlist', $currentUser)): ?>
          <a href="javascript:void(0)" ng-click="shortlist(data.OnlineJobApplicant)" ng-disabled="data.OnlineJobApplicant.shortlisted != 0" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> SHORTLIST </a>
          <?php endif ?>
          <?php if (hasAccess('online job application/edit', $currentUser)): ?>
          <a href="#/online-job-applicants/edit/{{ data.OnlineJobApplicant.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT</a>
          <?php endif ?> 
          <?php if (hasAccess('online job application/delete', $currentUser)): ?>
          <button class="btn btn-danger btn-min" ng-click="remove(data.OnlineJobApplicant)"><i class="fa fa-trash"></i> DELETE</button>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?>


<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
