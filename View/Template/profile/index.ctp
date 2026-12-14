<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> MANAGE YOUR PROFILE </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <div class="row">
          <div class="col-md-12">
            <a href="#/profile/edit" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT PROFILE </a>
          </div>
        </div>
        <div class="clearfix"></div><br>
        <table class="table table-striped">
          <tr>
            <th class="text-right" style="width: 15%"> FULL NAME : </th>
            <td class="italic">{{ data.User.name }}</td>
          </tr>
          <tr>
            <th class="text-right"> CONTACT NUMBER : </th>
            <td class="italic">{{ data.ProfilePds.contact_number }}</td>
          </tr>
          <tr>
            <th class="text-right"> EMAIL ADDRESS : </th>
            <td class="italic">{{ data.User.email }}</td>
          </tr>
          <tr>
            <th class="text-right"> DATE OF BIRTH : </th>
            <td class="italic">{{ data.ProfilePds.birthdate }}</td>
          </tr>
          <tr>
            <th class="text-right"> ADDRESS : </th>
            <td class="italic">{{ data.ProfilePds.address }}</td>
          </tr>
          <tr>
            <th class="text-right"> REMARKS : </th>
            <td class="italic">{{ data.ProfilePds.remarks }}</td>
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
                      <td class="text-left">{{ data.ProfilePds.elems[0] }}</td>
                      <td class="text-left">{{ data.ProfilePds.elems[1] }}</td>
                      <td class="text-left">{{ data.ProfilePds.elems[2] }}</td>
                      <td class="text-left">{{ data.ProfilePds.elems[3] }}</td>
                      <td class="text-left">{{ data.ProfilePds.elems[4] }}</td>
                      <td class="text-left">{{ data.ProfilePds.elems[5] }}</td>
                      <td class="text-left">{{ data.ProfilePds.elems[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">SECONDARY</td>
                      <td class="text-left">{{ data.ProfilePds.sec[0] }}</td>
                      <td class="text-left">{{ data.ProfilePds.sec[1] }}</td>
                      <td class="text-left">{{ data.ProfilePds.sec[2] }}</td>
                      <td class="text-left">{{ data.ProfilePds.sec[3] }}</td>
                      <td class="text-left">{{ data.ProfilePds.sec[4] }}</td>
                      <td class="text-left">{{ data.ProfilePds.sec[5] }}</td>
                      <td class="text-left">{{ data.ProfilePds.sec[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">VOCATIONAL/TRADE COURSE</td>
                      <td class="text-left">{{ data.ProfilePds.voc[0] }}</td>
                      <td class="text-left">{{ data.ProfilePds.voc[1] }}</td>
                      <td class="text-left">{{ data.ProfilePds.voc[2] }}</td>
                      <td class="text-left">{{ data.ProfilePds.voc[3] }}</td>
                      <td class="text-left">{{ data.ProfilePds.voc[4] }}</td>
                      <td class="text-left">{{ data.ProfilePds.voc[5] }}</td>
                      <td class="text-left">{{ data.ProfilePds.voc[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">COLLEGE</td>
                      <td class="text-left">{{ data.ProfilePds.col[0] }}</td>
                      <td class="text-left">{{ data.ProfilePds.col[1] }}</td>
                      <td class="text-left">{{ data.ProfilePds.col[2] }}</td>
                      <td class="text-left">{{ data.ProfilePds.col[3] }}</td>
                      <td class="text-left">{{ data.ProfilePds.col[4] }}</td>
                      <td class="text-left">{{ data.ProfilePds.col[5] }}</td>
                      <td class="text-left">{{ data.ProfilePds.col[6] }}</td>
                    </tr>
                    <tr>
                      <td class="text-left">GRADUATE STUDIES</td>
                      <td class="text-left">{{ data.ProfilePds.grad[0] }}</td>
                      <td class="text-left">{{ data.ProfilePds.grad[1] }}</td>
                      <td class="text-left">{{ data.ProfilePds.grad[2] }}</td>
                      <td class="text-left">{{ data.ProfilePds.grad[3] }}</td>
                      <td class="text-left">{{ data.ProfilePds.grad[4] }}</td>
                      <td class="text-left">{{ data.ProfilePds.grad[5] }}</td>
                      <td class="text-left">{{ data.ProfilePds.grad[6] }}</td>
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
                  <table class="table table-bordered text-center">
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
                      <tr ng-repeat="sub in data.ProfileEmployer">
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
                      <tr ng-if="data.ProfileEmployer == ''">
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
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#learning">
              <h4 class="panel-title">
                LEARNING AND DEVELOPMENT (L&D) INTERVENTIONS/TRAINING PROGRAMS ATTENDED
              </h4>
            </div>
            <div id="learning" class="panel-collapse collapse">
              <div class="panel-body">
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
                      </tr>
                      <tr class="bg-info">
                        <th class="text-center">From</th>
                        <th class="text-center">To</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="sub in data.ProfileLearning">
                        <td style="width: 15px;"> {{ $index + 1 }} </td>
                        <td class="text-left">{{ sub.name }}</td>
                        <td class="text-center">{{ sub.start_date }}</td>
                        <td class="text-center">{{ sub.end_date }}</td>
                        <td class="text-center">{{ sub.hours }}</td>
                        <td class="text-left">{{ sub.type }}</td>
                        <td class="text-left">{{ sub.conducted }}</td>
                      </tr>
                      <tr ng-if="data.ProfileLearning == ''">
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
                      </tr>
                      <tr class="bg-info">
                        <th class="text-center">NUMBER</th>
                        <th class="text-center">Date of<br>Validity</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="sub in data.ProfileService">
                        <td style="width: 15px;"> {{ $index + 1 }} </td>
                        <td class="text-left">{{ sub.service }}</td>
                        <td class="text-center">{{ sub.rating }}</td>
                        <td class="text-center">{{ sub.date }}</td>
                        <td class="text-center">{{ sub.place }}</td>
                        <td class="text-left">{{ sub.license_number }}</td>
                        <td class="text-center">{{ sub.date_validity }}</td>
                      </tr>
                      <tr ng-if="data.ProfileService == ''">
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
        <div class="panel-group" id="accordion8">
          <div class="panel panel-default">
            <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#file">
              <h4 class="panel-title">
                ATTACH FILE
              </h4>
            </div>
            <div id="file" class="panel-collapse collapse">
              <div class="panel-body">
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                   <table class="table table-bordered text-center">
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
                      <tr ng-repeat="image in profileImage">
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="uppercase text-left">
                          <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                      </tr>
                      <tr ng-if = "profileImage == ''">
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
  </div>
</div>



<style>
  .table-wrapper{
    width:100%;
    height:500px;
    overflow-y:auto;
  }
</style>
