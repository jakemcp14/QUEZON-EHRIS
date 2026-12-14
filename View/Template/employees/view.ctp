<?php if (hasAccess('employee management/view', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> VIEW EMPLOYEE PROFILE </div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#c1" role="tab" data-toggle="tab"> C1 </a></li>
          <li><a data-target="#c2" role="tab" data-toggle="tab"> C2 </a></li>
          <li><a data-target="#c3" role="tab" data-toggle="tab"> C3 </a></li>
          <li><a data-target="#c4" role="tab" data-toggle="tab"> C4 </a></li>
          <li><a data-target="#c5" role="tab" data-toggle="tab"> 201 FILE MANAGER </a></li>
          <li><a data-target="#employment" role="tab" data-toggle="tab"> EMPLOYMENT </a></li>
          <li><a data-target="#qr" role="tab" data-toggle="tab"> QR CODE </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane active" id="c1">
            <div class="clearfix"></div><hr>
            <h4 class="table-top-title"> I. PERSONAL INFORMATION </h4>
            <div class="col-md-12">
              <table class="table vcenter">
                <tr>
                  <th style="width: 15%" class="text-right"> CS ID NO. : </th>
                  <td class="uppercase italic" style="width: 25%">{{ data.Employee.cs_no }}</td>
                  <th style="width: 15%" class="text-right"> EMPLOYEE NAME : </th>
                  <td class="uppercase italic" style="width: 45%">{{ data.Employee.full_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE OF BIRTH : </th>
                  <td class="uppercase italic">{{ data.Employee.date_of_birth }}</td>
                  <th class="text-right"> PLACE OF BIRTH : </th>
                  <td class="uppercase italic">{{ data.Employee.place_of_birth }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> SEX : </th>
                  <td class="uppercase italic">{{ data.Employee.gender }}</td>
                  <th class="text-right"> CIVIL STATUS : </th>
                  <td class="uppercase italic">{{ data.Employee.civilStatus }}</td>
                </tr>
                <tr>
                  <th class="text-right"> HEIGHT <sub>(m)</sub> : </th>
                  <td class="uppercase italic">{{ data.Employee.height }}</td>
                  <th class="text-right"> WEIGHT <sub>(kg)</sub> : </th>
                  <td class="uppercase italic">{{ data.Employee.weight }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SEX : </th>
                  <td class="uppercase italic">{{ data.Employee.gender }}</td>
                  <th class="text-right"> CIVIL STATUS : </th>
                  <td class="uppercase italic">{{ data.Employee.civilStatus }}</td>
                </tr>
                <tr>
                  <th class="text-right"> BLOOD TYPE : </th>
                  <td class="uppercase italic">{{ data.Employee.blood_type }}</td>
                  <th class="text-right"> GSIS ID NO. : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.gsis }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PAG-IBIG ID NO. : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.pagIbig }}</td>
                  <th class="text-right"> PHILHEALTH NO. : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.philHealth }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SSS NO. : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.sss }}</td>
                  <th class="text-right"> TIN : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.tin }}</td>
                </tr>
                <tr>
                  <th class="text-right"> AGENCY EMPLOYEE NO. : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.agencyEmployeeNumber }}</td>
                  <th class="text-right"> CITIZENSHIP : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.citizenship }}</td>
                </tr>
                <tr>
                  <th class="text-right"> RESIDENTIAL ADDRESS : </th>
                  <td class="uppercase italic">{{ data.Employee.residential_address }}</td>
                  <th class="text-right"> PERMANENT ADDRESS : </th>
                  <td class="uppercase italic">{{ data.Employee.permanent_address }}</td>
                </tr>
                <tr>
                  <th class="text-right"> TELEPHONE NO. : </th>
                  <td class="uppercase italic">{{ data.Employee.telephone_no }}</td>
                  <th class="text-right"> MOBILE NO. : </th>
                  <td class="uppercase italic">{{ data.Employee.contact_no }}</td>
                </tr>
                <tr>
                  <th class="text-right"> E-MAIL ADDRESS (if any) : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.personal_email }}</td>
                </tr>
              </table> 
            </div>
            <div class="clearfix"></div>
            <h4 class="table-top-title"> II. FAMILY BACKGROUND </h4>
            <div class="clearfix"></div>
            <div class="col-md-12">
              <table class="table vcenter">
                <tr>
                  <th style="width: 15%" class="text-right"> SPOUSE NAME : </th>
                  <td class="uppercase italic" style="width: 25%">{{ data.EmployeePds.spouseName }}</td>
                  <th style="width: 15%" class="text-right"> OCCUPATION : </th>
                  <td class="uppercase italic" style="width: 45%">{{ data.EmployeePds.spouseOccupation }}</td>
                </tr>
                <tr>
                  <th class="text-right"> EMPLOYER/BUSINESS NAME : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.businessName }}</td>
                  <th class="text-right"> BUSINESS ADDRESS : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.businessAddress }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> TELEPHONE NO. : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.spouseContact }}</td>
                  <th class="text-right"> # OF CHILD(REN) : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.numberOfChildren }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> FATHER'S NAME : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.fatherName }}</td>
                  <th class="text-right"> MOTHER'S MAIDEN NAME : </th>
                  <td class="uppercase italic">{{ data.EmployeePds.motherName }}</td>
                </tr>   
              </table>
            </div>
            <div class="col-md-12">
              <table class="table table-bordered text-center">
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">NAME OF CHILD</th>
                  <th class="text-center">DATE OF BIRTH</th>
                </tr>
                <tr ng-repeat="child in data.EmployeeChildren">
                  <td>{{ $index +1 }}</td>
                  <td class="uppercase text-left">{{ child.name }}</td>
                  <td class="text-left">{{ child.birthDate }}</td>
                </tr>
                <tr ng-if="data.EmployeeChildren == ''">
                  <td colspan="3">No data available.</td>
                </tr>
              </table>
            </div>
            <div class="clearfix"></div><hr>
            <h4 class="table-top-title"> III. EDUCATIONAL BACKGROUND</h4>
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
                  <td class="text-left">{{ data.EmployeePds.elems[0] }}</td>
                  <td class="text-left">{{ data.EmployeePds.elems[1] }}</td>
                  <td class="text-center">{{ data.EmployeePds.elems[2] }}</td>
                  <td class="text-center">{{ data.EmployeePds.elems[3] }}</td>
                  <td class="text-left">{{ data.EmployeePds.elems[4] }}</td>
                  <td class="text-left">{{ data.EmployeePds.elems[5] }}</td>
                  <td class="text-left">{{ data.EmployeePds.elems[6] }}</td>
                </tr>
                <tr>
                  <td class="text-left">SECONDARY</td>
                  <td class="text-left">{{ data.EmployeePds.sec[0] }}</td>
                  <td class="text-left">{{ data.EmployeePds.sec[1] }}</td>
                  <td class="text-center">{{ data.EmployeePds.sec[2] }}</td>
                  <td class="text-center">{{ data.EmployeePds.sec[3] }}</td>
                  <td class="text-left">{{ data.EmployeePds.sec[4] }}</td>
                  <td class="text-left">{{ data.EmployeePds.sec[5] }}</td>
                  <td class="text-left">{{ data.EmployeePds.sec[6] }}</td>
                </tr>
                <tr>
                  <td class="text-left">VOCATIONAL/TRADE COURSE</td>
                  <td class="text-left">{{ data.EmployeePds.voc[0] }}</td>
                  <td class="text-left">{{ data.EmployeePds.voc[1] }}</td>
                  <td class="text-center">{{ data.EmployeePds.voc[2] }}</td>
                  <td class="text-center">{{ data.EmployeePds.voc[3] }}</td>
                  <td class="text-left">{{ data.EmployeePds.voc[4] }}</td>
                  <td class="text-left">{{ data.EmployeePds.voc[5] }}</td>
                  <td class="text-left">{{ data.EmployeePds.voc[6] }}</td>
                </tr>
                <tr>
                  <td class="text-left">COLLEGE</td>
                  <td class="text-left">{{ data.EmployeePds.col[0] }}</td>
                  <td class="text-left">{{ data.EmployeePds.col[1] }}</td>
                  <td class="text-center">{{ data.EmployeePds.col[2] }}</td>
                  <td class="text-center">{{ data.EmployeePds.col[3] }}</td>
                  <td class="text-left">{{ data.EmployeePds.col[4] }}</td>
                  <td class="text-left">{{ data.EmployeePds.col[5] }}</td>
                  <td class="text-left">{{ data.EmployeePds.col[6] }}</td>
                </tr>
                <tr>
                  <td class="text-left">GRADUATE STUDIES</td>
                  <td class="text-left">{{ data.EmployeePds.grad[0] }}</td>
                  <td class="text-left">{{ data.EmployeePds.grad[1] }}</td>
                  <td class="text-center">{{ data.EmployeePds.grad[2] }}</td>
                  <td class="text-center">{{ data.EmployeePds.grad[3] }}</td>
                  <td class="text-left">{{ data.EmployeePds.grad[4] }}</td>
                  <td class="text-left">{{ data.EmployeePds.grad[5] }}</td>
                  <td class="text-left">{{ data.EmployeePds.grad[6] }}</td>
                </tr>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="c2">
            <div class="clearfix"></div><hr>    
            <div class="panel-group" id="accordion4">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion4" data-target="#service">
                  <h4 class="panel-title">
                    IV.  CIVIL SERVICE ELIGIBILITY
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
                          <tr ng-repeat="sub in data.EmployeeService | orderBy : '-sub.date_validity'">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.service }}</td>
                            <td class="text-center">{{ sub.rating }}</td>
                            <td class="text-center">{{ sub.date }}</td>
                            <td class="text-center">{{ sub.place }}</td>
                            <td class="text-left">{{ sub.license_number }}</td>
                            <td class="text-center">{{ sub.date_validity }}</td>
                          </tr>
                          <tr ng-if="data.EmployeeService == ''">
                            <td class="text-center" colspan="7">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clearfix"></div><hr>
            <div class="panel-group" id="accordion5">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#work">
                  <h4 class="panel-title">
                    V. WORK EXPERIENCE<br>(Include private employment.  Start from your recent work) Description of duties should be indicated in the attached Work Experience sheet.
                  </h4>
                </div>
                <div id="work" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;" rowspan="2">#</th>
                            <th class="text-center" colspan="2"> 28. INCLUSIVE DATES<br>(mm/dd/yyyy) </th>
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
                          <tr ng-repeat="sub in data.EmployeePreviousEmployer | orderBy : '-sub.end_date'">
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
                          <tr ng-if="data.EmployeePreviousEmployer == ''">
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

          <div class="tab-pane" id="c3">
            <div class="clearfix"></div><hr>    
            <div class="panel-group" id="accordion6">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#voluntary">
                  <h4 class="panel-title">
                    VI. VOLUNTARY WORK OR INVOLVEMENT IN CIVIC / NON-GOVERNMENT / PEOPLE / VOLUNTARY ORGANIZATION/S
                  </h4>
                </div>
                <div id="voluntary" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;" rowspan="2">#</th>
                            <th class="text-center" rowspan="2"> 29. NAME & ADDRESS OF ORGANIZATION<br>(Write in full)</th>
                            <th class="text-center" colspan="2"> INCLUSIVE DATES<br>(mm/dd/yyyy) </th>
                            <th class="text-center" rowspan="2"> NUMBER OF HOURS </th>
                            <th class="text-center" rowspan="2"> POSITION / NATURE OF WORK </th>
                          </tr>
                          <tr class="bg-info">
                            <th class="text-center">From</th>
                            <th class="text-center">To</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.EmployeeVoluntary | orderBy : '-sub.end_date'">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.name }}</td>
                            <td class="text-center">{{ sub.start_date }}</td>
                            <td class="text-center">{{ sub.end_date }}</td>
                            <td class="text-center">{{ sub.hours }}</td>
                            <td class="text-left">{{ sub.position }}</td>
                          </tr>
                          <tr ng-if="data.EmployeeVoluntary == ''">
                            <td class="text-center" colspan="6">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clearfix"></div><hr> 
            <div class="panel-group" id="accordion7">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion7" data-target="#learning">
                  <h4 class="panel-title">
                    VII. LEARNING AND DEVELOPMENT (L&D) INTERVENTIONS/TRAINING PROGRAMS ATTENDED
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
                            <th class="text-center" rowspan="2"> TYPE OF LD<br>(Managerial/<br>Supervisory/<br>Technical/etc)</th>
                            <th class="text-center" rowspan="2"> CONDUCTED/ SPONSORED BY<br>(Write in full) </th>
                          </tr>
                          <tr class="bg-info">
                            <th class="text-center">From</th>
                            <th class="text-center">To</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.EmployeeLearning | orderBy : '-sub.end_date'">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.name }}</td>
                            <td class="text-center">{{ sub.start_date }}</td>
                            <td class="text-center">{{ sub.end_date }}</td>
                            <td class="text-center">{{ sub.hours }}</td>
                            <td class="text-left">{{ sub.type }}</td>
                            <td class="text-left">{{ sub.conducted }}</td>
                          </tr>
                          <tr ng-if="data.EmployeeLearning == ''">
                            <td class="text-center" colspan="7">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="clearfix"></div><hr>
            <div class="panel-group" id="accordion8">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#other">
                  <h4 class="panel-title">
                    VIII.  OTHER INFORMATION
                  </h4>
                </div>
                <div id="other" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;">#</th>
                            <th class="text-center"> 31. SPECIAL SKILLS and HOBBIES </th>
                            <th class="text-center"> 32. NON-ACADEMIC DISTINCTIONS / RECOGNITION<br>(Write in full)</th>
                            <th class="text-center"> 33. MEMBERSHIP IN ASSOCIATION/ORGANIZATION<br>(Write in full)</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.EmployeeOther | orderBy : '-sub.skills'">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.skills }}</td>
                            <td class="text-left">{{ sub.recognition }}</td>
                            <td class="text-left">{{ sub.membership }}</td>
                          </tr>
                          <tr ng-if="data.EmployeeOther == ''">
                            <td class="text-center" colspan="4">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id = "c4">

            <div class="clearfix"></div><hr>
            <div class="col-md-2 pull-right">
              <div>
                <img src="{{ data.Employee.imageSrc }}" ng-src="{{ data.Employee.imageSrc }}" class="img-responsive employeeImage img-thumbnail">
              </div>
              <div>
                <img src="{{ data.Employee.signatureSrc }}" ng-src="{{ data.Employee.signatureSrc }}" class="img-responsive employeeSignature img-thumbnail">
              </div>
              <div>
                <img src="{{ data.Employee.markSrc }}" ng-src="{{ data.Employee.markSrc }}" class="img-responsive employeeMark img-thumbnail">
              </div>
            </div>
            <div class="col-md-10">  
              <div class="row">
                <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                  <table class="table table-bordered table-striped table-hover">
                    <tbody>
                      <tr>
                        <td class="text-center" style="width: 20px"> 34. </td>
                        <td class="text-left" style="width: 70%"> Are you related by consanguinity or affinity to the appointing or recommending authority, or to the </td>
                        <td class="text-center"></td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> chief of bureau or office or to the person who has immediate supervision over you in the Office, </td>
                        <td class="text-center"></td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> Bureau or Department where you will be apppointed, </td>
                        <td class="text-center"></td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> a. within the third degree? </td>
                        <td class="text-left">{{ data.EmployeePds.34A_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> b. within the fourth degree (for Local Government Unit - Career Employees)? </td>
                        <td class="text-left">{{ data.EmployeePds.34B_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">If YES, give details:</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.34_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center">35.</td>
                        <td class="text-left"> a. Have you ever been found guilty of any administrative offense? </td>
                        <td class="text-left">{{ data.EmployeePds.35A_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">If YES, give details:</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.35_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> b. Have you been criminally charged before any court? </td>
                        <td class="text-left">{{ data.EmployeePds.35B_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">If YES, give details:</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-right">Date Filed: </td>
                        <td class="text-left">{{ data.EmployeePds.35_date }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-right">Status of Case/s:</td>
                        <td class="text-left">{{ data.EmployeePds.35_status }}</td>
                      </tr>
                      <tr>
                        <td class="text-center">36.</td>
                        <td class="text-left"> Have you ever been convicted of any crime or violation of any law, decree, ordinance or</td>
                        <td class="text-left">{{ data.EmployeePds.36_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> regulation by any court or tribunal? </td>
                        <td class="text-left"> If YES, give details : </td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.36_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center">37.</td>
                        <td class="text-left"> Have you ever been separated from the service in any of the following modes: resignation,</td>
                        <td class="text-left">{{ data.EmployeePds.37_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> retirement, dropped from the rolls, dismissal, termination, end of term, finished contract or phased out </td>
                        <td class="text-left"> If YES, give details : </td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> (abolition) in the public or private sector? </td>
                        <td class="text-left">{{ data.EmployeePds.37_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center">38.</td>
                        <td class="text-left"> a. Have you ever been a candidate in a national or local election held within the last year (except </td>
                        <td class="text-left">{{ data.EmployeePds.38A_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> Barangay election)? </td>
                        <td class="text-left">If YES, give details:</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.38A_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> b. Have you resigned from the government service during the three (3)-month period before the </td>
                        <td class="text-left">{{ data.EmployeePds.38B_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left">last election to promote/actively campaign for a national or local candidate?</td>
                        <td class="text-left">If YES, give details:</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-right"></td>
                        <td class="text-left">{{ data.EmployeePds.38B_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center">39.</td>
                        <td class="text-left"> Have you acquired the status of an immigrant or permanent resident of another country? </td>
                        <td class="text-left">{{ data.EmployeePds.39_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left"> If YES, give details (country): </td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.39_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"> 40. </td>
                        <td class="text-left"> Pursuant to: (a) Indigenous People's Act (RA 8371); (b) Magna Carta for Disabled Persons (RA </td>
                        <td class="text-center"></td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> 7277); and (c) Solo Parents Welfare Act of 2000 (RA 8972), please answer the following items: </td>
                        <td class="text-center"></td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> a. Are you a member of any indigenous group? </td>
                        <td class="text-left">{{ data.EmployeePds.40A_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left"> If YES, please specify : </td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.40A_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> b. Are you a person with disability? </td>
                        <td class="text-left">{{ data.EmployeePds.40B_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left"> If YES, please specify ID No : </td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.40B_details }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"> c. Are you a solo parent? </td>
                        <td class="text-left">{{ data.EmployeePds.40C_answer }}</td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left"> If YES, please specify ID No : </td>
                      </tr>
                      <tr>
                        <td class="text-center"></td>
                        <td class="text-left"></td>
                        <td class="text-left">{{ data.EmployeePds.40C_details }}</td>
                      </tr>
                      <tr>
                        <th class="text-right" colspan="2">Government Issued ID</th>
                        <td class="text-left">{{ data.EmployeePds.government_issued }}</td>
                      </tr>
                      <tr>
                        <th class="text-right" colspan="2">ID/License/Passport No</th>
                        <td class="text-left">{{ data.EmployeePds.license }}</td>
                      </tr>
                      <tr>
                        <th class="text-right" colspan="2">Date/Place of Issuance</th>
                        <td class="text-left">{{ data.EmployeePds.date_of_issuance }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="clearfix"></div><hr>
            <div class="panel-group" id="accordion8">
              <div class="panel panel-default">
                <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#reference">
                  <h4 class="panel-title">
                    41. REFERENCES (Person not related by consanguinity or affinity to applicant /appointee)
                  </h4>
                </div>
                <div id="reference" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th style="width: 15px;">#</th>
                            <th class="text-center"> NAME </th>
                            <th class="text-center"> ADDRESS </th>
                            <th class="text-center"> TEL. NO. </th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="sub in data.EmployeeReference">
                            <td style="width: 15px;"> {{ $index + 1 }} </td>
                            <td class="text-left">{{ sub.name }}</td>
                            <td class="text-left">{{ sub.address }}</td>
                            <td class="text-left">{{ sub.tel_no }}</td>
                          </tr>
                          <tr ng-if="data.EmployeeReference == ''">
                            <td class="text-center" colspan="4">No data available.</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="c5">
            <div class="clearfix"></div><hr>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#apointments">
                    <h4 class="panel-title">
                      APPOINTMENTS
                    </h4>
                  </div>
                  <div id="apointments" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageAppointment">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageAppointment == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#assumption">
                    <h4 class="panel-title">
                      ASSUMPTION TO DUTY
                    </h4>
                  </div>
                  <div id="assumption" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageAssumption">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageAssumption == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#eligibility">
                    <h4 class="panel-title">
                      CERTIFICATE OF ELIGIBILITIES 
                    </h4>
                  </div>
                  <div id="eligibility" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageEligibility">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageEligibility == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#diploma">
                    <h4 class="panel-title">
                      TOR,DIPLOMAS, COMMENDATIONS AND AWARDS 
                    </h4>
                  </div>
                  <div id="diploma" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageDiploma">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageDiploma == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#disciplinary">
                    <h4 class="panel-title">
                      DISCIPLINARY ACTIONS 
                    </h4>
                  </div>
                  <div id="disciplinary" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageDisciplinary">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageDisciplinary == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#marriage">
                    <h4 class="panel-title">
                      MARRIAGE CONTRACT
                    </h4>
                  </div>
                  <div id="marriage" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageMarriage">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageMarriage == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#designation">
                    <h4 class="panel-title">
                      DESIGNATIONS 
                    </h4>
                  </div>
                  <div id="designation" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageDesignation">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageDesignation == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#medical">
                    <h4 class="panel-title">
                      MEDICAL CERTIFICATE
                    </h4>
                  </div>
                  <div id="medical" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageMedical">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageMedical == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#nbi">
                    <h4 class="panel-title">
                      NBI CLEARANCE 
                    </h4>
                  </div>
                  <div id="nbi" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageNbi">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageNbi == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#nbi">
                    <h4 class="panel-title">
                      NBI CLEARANCE 
                    </h4>
                  </div>
                  <div id="nbi" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageNbi">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageNbi == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#sevice">
                    <h4 class="panel-title">
                      SERVICE RECORD
                    </h4>
                  </div>
                  <div id="sevice" class="panel-collapse collapse">
                    <div class="panel-body">
                     
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <tr class="bg-info">
                            <th class = "text-left" colspan="3">UPLOADED FILES</th>
                          </tr>
                          <tr>
                            <th class="w30px text-center">#</th>
                            <th class="text-center">FILE NAME</th>
                            <th class="text-center">ACTION</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="image in fileImageService">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}" download="{{ image.name }}">{{ image.name }}</a>
                            </td>
                            <td class="uppercase text-center">
                              <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageService($index,image)"><i class="fa fa-trash"></i></button>
                            </td>
                          </tr>
                          <tr ng-if = "fileImageService == ''">
                            <td class="text-center" colspan="3">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#adjustment">
                    <h4 class="panel-title">
                      NOTICE OF SALARY ADJUSMENT
                    </h4>
                  </div>
                  <div id="adjustment" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageAdjustment">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageAdjustment == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#increment">
                    <h4 class="panel-title">
                      NOTICE OF SALARY INCREMENT
                    </h4>
                  </div>
                  <div id="increment" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageIncrement">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageIncrement == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#oaths">
                    <h4 class="panel-title">
                      OATH
                    </h4>
                  </div>
                  <div id="oaths" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageOaths">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageOaths == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#description">
                    <h4 class="panel-title">
                      POSITION DESCRIPTION
                    </h4>
                  </div>
                  <div id="description" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageDescription">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageDescription == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">        
              <div class="panel-group" id="accordion8">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#others">
                    <h4 class="panel-title">
                      OTHERS 
                    </h4>
                  </div>
                  <div id="others" class="panel-collapse collapse">
                    <div class="panel-body">
                     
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
                          <tr ng-repeat="image in fileImageOther">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-left">
                              <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                          </tr>
                          <tr ng-if = "fileImageOther == ''">
                            <td class="text-center" colspan="2">No data available . . .</td>
                          </tr>
                        </tbody>
                      </table>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>



            <!-- <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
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
                  <tr ng-repeat="image in fileImage">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="uppercase text-left">
                      <a href="{{ image.imageSrc }}">{{ image.name }}</a>
                  </tr>
                  <tr ng-if = "fileImage == ''">
                    <td class="text-center" colspan="2">No data available . . .</td>
                  </tr>
                </tbody>
              </table>
            </div> -->

            <div class="clearfix"></div>
          </div>
          
          <div class="tab-pane" id="employment">
            <div class="clearfix"></div><hr>
            <h4 class="table-top-title"> WORK INFORMATION </h4>
            <div class="col-md-12">
              <table class="table vcenter">
                <tr>
                  <th style="width: 15%" class="text-right"> EMPLOYEE ID : </th>
                  <td class="uppercase italic" style="width: 25%">{{ data.Employee.employeeNumber }}</td>
                  <th style="width: 15%" class="text-right"> EMPLOYEE STATUS : </th>
                  <td class="uppercase italic" style="width: 45%">{{ data.Employee.status }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE OF ORIGINAL APPOINTMENT : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.dateHired }}</td>
                </tr>  
                <!-- <tr>
                  <th class="text-right"> ACCESSIONAS : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.accessionas }}</td>
                </tr>   -->
                <tr>
                  <th class="text-right"> PROBATIONARY : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.probationary }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> REGULAR : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.regular }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> EMPLOYEE TYPE : </th>
                  <td class="uppercase italic" colspan="3">{{ data.EmploymentStatus.name }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> DTR INCLUSION : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.dtr_inclusion }}</td>
                </tr>
                <tr>
                  <th class="text-right"> OFFICE : </th>
                  <td class="uppercase italic" colspan="3">{{ data.PlantillaOffice.name }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> POSITION : </th>
                  <td class="uppercase italic" colspan="3">{{ data.PlantillaPosition.name }}</td>
                </tr>  
                <tr>
                  <th class="text-right"> ON FIELD : </th>
                  <td class="uppercase italic" colspan="3">{{ data.Employee.on_field }}</td>
                </tr>      
              </table>
            </div>
            <div class="clearfix"></div><hr>

            <div class="col-md-12">
            <div class="col-md-12">        
              <div class="panel-group" id="accordion81">
                <div class="panel panel-default">
                  <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion81" data-target="#history">
                    <h4 class="panel-title">
                     EMPLOYMENT HISTORY
                    </h4>
                  </div>
                  <div id="history" class="panel-collapse collapse">
                    <div class="panel-body">
                     
                      <table class="table table-bordered table-striped table-hover">
                        <thead>
                          <!-- <tr class="bg-info">
                            <th class = "text-left" colspan="2">UPLOADED FILES</th>
                          </tr> -->
                          <tr class="bg-info">
                            <th class="w30px text-center">#</th>
                            <th class="text-center">DATE FROM</th>
                            <th class="text-center">DATE TO</th>
                            <th class="text-center">POSITION</th>
                            <th class="text-center">STATUS</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr ng-repeat="history in data.EmploymentHistory">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="uppercase text-center">
                                  {{history.EmploymentHistory.date_from | date: 'MM/d/y'}}
                                 
                              </td>
                            <td class="uppercase text-center">
                                  {{history.EmploymentHistory.date_to  | date: 'MM/d/y'}}
                                 
                              </td>
                            <td class="uppercase text-center">
                                  {{history.EmploymentHistory.position}}
                                 
                              </td>
                            <td class="uppercase text-center">
                                  {{history.EmploymentHistory.status}}
                                 
                              </td>
                          </tr>
                          <tr ng-if = "data.EmploymentHistory == ''">
                            <td class="text-center" colspan="5">No data available . . .</td>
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

          <div class="tab-pane" id="qr">
            <div class="clearfix"></div><hr>
            <div class="col-md-3">
              <div>
                <img src="{{ data.Employee.qrSrc }}" ng-src="{{ data.Employee.qrSrc }}" class="img-responsive employeeImage img-thumbnail">
              </div>
            </div>
          </div>

        </div>
        <div class="clearfix"></div><hr>
      </div>
      <div class="col-md-12">
        <div class="pull-right">
          <?php if (hasAccess('employee management/print pds', $currentUser)): ?>    
            <a title="PRINT PDS" class="btn btn-primary btn-min btn-sm" ng-click="printPds(data.Employee.id)"><i class="fa fa-print"></i> PRINT PDS </a>   
          <?php endif ?> 
          <?php if (hasAccess('employee management/print employment', $currentUser)): ?>    
            <a title="PRINT EMPLOYMENT" class="btn btn-info btn-min btn-sm" ng-click="printEmployment(data.Employee.id)"><i class="fa fa-print"></i> PRINT EMPLOYMENT </a>   
          <?php endif ?> 
          <?php if (hasAccess('employee management/print view', $currentUser)): ?>    
            <!-- <a title="PRINT COE" class="btn btn-warning btn-min btn-sm" ng-click="printCoe(data.Employee.id)"><i class="fa fa-print"></i> PRINT EMPLOYMENT </a>    -->
          <?php endif ?> 
          <?php if (hasAccess('employee management/edit', $currentUser)): ?>
            <a href="#/employees/edit/{{ data.Employee.id }}" class="btn btn-success btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
          <?php endif ?>
          <?php if (hasAccess('employee management/delete', $currentUser)): ?> 
            <a href="javascript:void(0)" ng-click="remove(data.Employee)" class="btn btn-danger btn-min btn-sm" title="DELETE"><i class="fa fa-trash"></i> DELETE </a>
          <?php endif ?>
        </div> 
      </div>
    </div>
  </div>
</div>
<?php endif ?> 
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>