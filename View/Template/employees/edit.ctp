<?php if (hasAccess('employee management/edit', $currentUser)): ?>
  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EDIT EMPLOYEE PROFILE </div>
    <div class="panel-body">
      <div class="row" id="reg_form">
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li class="active"><a data-target="#c1" role="tab" data-toggle="tab"> C1 </a></li>
            <li><a data-target="#c2" role="tab" data-toggle="tab"> C2 </a></li>
            <li><a data-target="#c3" role="tab" data-toggle="tab"> C3 </a></li>
            <li><a data-target="#c4" role="tab" data-toggle="tab"> C4 </a></li>
            <li><a data-target="#c5" role="tab" data-toggle="tab"> 201 FILE MANAGER </a></li>
            <li><a data-target="#employment" role="tab" data-toggle="tab"> EMPLOYMENT </a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="c1">
              <div class="clearfix"></div>
              <hr>

              <div class="col-md-12">
                <div class="row">
                  <form id="c1form">
                    <div class="col-md-3 pull-right">
                      <div class="form-group">
                        <label> 1. CS ID NO. </label>
                        <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.cs_no">
                      </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-12">
                      <div class="panel-group" id="accordion1">
                        <div class="panel panel-default">
                          <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion1" data-target="#personal_information">
                            <h4 class="panel-title">
                              I. PERSONAL INFORMATION
                            </h4>
                          </div>
                          <div id="personal_information" class="panel-collapse collapse">
                            <div class="panel-body">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label> 2. SURNAME <i class="required">*</i></label>
                                  <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.lastName" data-validation-engine="validate[required]">
                                </div>
                              </div>
                              <div class="col-md-9">
                                <div class="form-group">
                                  <label> FIRST NAME <i class="required">*</i></label>
                                  <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.firstName" data-validation-engine="validate[required]">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label> NAME EXTENSION (JR., SR) </label>
                                  <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.extension">
                                </div>
                              </div>
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label> MIDDLE NAME </label>
                                  <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.middleName">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 3. DATE OF BIRTH <sub>(mm/dd/yyyy)</sub><i class="required">*</i></label>
                                  <input type="text" class="form-control datepicker" ng-model="data.Employee.date_of_birth" data-validation-engine="validate[required]">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 4. PLACE OF BIRTH </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.place_of_birth">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 5. SEX </label>
                                  <select class="form-control" ng-model="data.Employee.gender">
                                    <option value=""></option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="Disaggregated">Disaggregated</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 6. CIVIL STATUS <i class="required">*</i></label>
                                  <select class="form-control uppercase" ng-model="data.Employee.civilStatus" data-validation-engine="validate[required]">
                                    <option value=""></option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Annulled">Annulled</option>
                                    <option value="Widowed">Widowed</option>
                                    <option value="Separated">Separated</option>
                                    <option value="others">Other/s</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 7. HEIGHT <sub>(m)</sub></label>
                                  <input type="text" class="form-control" ng-model="data.Employee.height">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 8. WEIGHT <sub>(kg)</sub></label>
                                  <input type="text" class="form-control" ng-model="data.Employee.weight">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 9. BLOOD TYPE </label>
                                  <select class="form-control" ng-model="data.Employee.blood_type">
                                    <option value=""></option>
                                    <option value="A+">A+</option>
                                    <option value="O+">O+</option>
                                    <option value="B+">B+</option>
                                    <option value="AB+">AB+</option>
                                    <option value="A-">A-</option>
                                    <option value="O-">O-</option>
                                    <option value="B-">B-</option>
                                    <option value="AB-">AB-</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 10. GSIS ID NO. </label>
                                  <input type="text" class="form-control" ng-model="data.EmployeePds.gsis">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 11. PAG-IBIG ID NO. </label>
                                  <input type="text" class="form-control" ng-model="data.EmployeePds.pagIbig">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 12. PHILHEALTH NO. </label>
                                  <input type="text" class="form-control" ng-model="data.EmployeePds.philHealth">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 13. SSS NO. </label>
                                  <input type="text" class="form-control" ng-model="data.EmployeePds.sss">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 14. TIN </label>
                                  <input type="text" class="form-control" ng-model="data.EmployeePds.tin">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label> 15. AGENCY EMPLOYEE NO. </label>
                                  <input type="text" class="form-control" ng-model="data.EmployeePds.agencyEmployeeNumber">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label> 16. CITIZENSHIP </label>
                                  <select class="form-control" ng-model="data.EmployeePds.citizenship">
                                    <option value=""></option>
                                    <option value="FILIPINO">FILIPINO</option>
                                    <option value="DUAL CITIZENSHIP">DUAL CITIZENSHIP</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3" ng-show="data.EmployeePds.citizenship == 'DUAL CITIZENSHIP'">
                                <div class="form-group">
                                  <label> DUAL CITIZENSHIP <sub>by</sub></label>
                                  <select class="form-control" ng-model="data.EmployeePds.citizenship_by">
                                    <option value=""></option>
                                    <option value="by birth">by birth</option>
                                    <option value="by naturalization">by naturalization</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3" ng-show="data.EmployeePds.citizenship == 'DUAL CITIZENSHIP'">
                                <div class="form-group">
                                  <label> DUAL CITIZENSHIP <sub>country</sub></label>
                                  <select class="form-control" ng-model="data.EmployeePds.country_id" ng-options="opt.id as opt.value for opt in countries">
                                    <option value=""></option>
                                  </select>
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label> 17. RESIDENTIAL ADDRESS </label>
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> HOUSE/BLOCK/LOT NO. </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_house_no">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> STREET </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_street">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> SUBDIVISION/VILLAGE </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_subdivision">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> BARANGAY </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_barangay">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> CITY/MUNICIPALITY </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_city">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> PROVINCE </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_province">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> ZIP CODE </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.residential_zip">
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label> 18. PERMANENT ADDRESS </label>&nbsp;&nbsp;
                                  <input type="checkbox" value="" ng-click="transfer()">
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> HOUSE/BLOCK/LOT NO. </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_house_no">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> STREET </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_street">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> SUBDIVISION/VILLAGE </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_subdivision">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> BARANGAY </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_barangay">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> CITY/MUNICIPALITY </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_city">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> PROVINCE </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_province">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> ZIP CODE </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.permanent_zip">
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 19. TELEPHONE NO. </label>
                                  <input type="text" class="form-control" ng-model="data.Employee.telephone_no">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 20. MOBILE NO. <i class="required">*</i></label>
                                  <input type="text" class="form-control" ng-model="data.Employee.contact_no" data-validation-engine="validate[required]">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 21. E-MAIL ADDRESS (if any) <i class="required">*</i></label>
                                  <input type="text" class="form-control" ng-model="data.Employee.personal_email" data-validation-engine="validate[required]">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="panel-group" id="accordion2">
                        <div class="panel panel-default">
                          <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion2" data-target="#family_background">
                            <h4 class="panel-title">
                              II. FAMILY BACKGROUND
                            </h4>
                          </div>
                          <div id="family_background" class="panel-collapse collapse">
                            <div class="panel-body">
                              <div class="col-md-7">
                                <div class="row">
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> 22. SPOUSE SURNAME </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.spouselastName">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> FIRST NAME </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.spousefirstName">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> MIDDLE NAME </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.spousemiddleName">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> NAME EXTENSION (JR., SR) </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.spouseExtension">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> OCCUPATION </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.spouseOccupation">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> EMPLOYER/BUSINESS NAME </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.businessName">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> BUSINESS ADDRESS </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.businessAddress">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> TELEPHONE NO. </label>
                                      <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.spouseContact">
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <div class="form-group">
                                      <label> # OF CHILD(REN) </label>
                                      <input disabled number type="text" class="form-control" ng-model="data.EmployeePds.numberOfChildren" ng-init="countChildren()">
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <div class="col-md-5">
                                <div class="row">
                                  <div class="col-md-12">
                                    <div class="form-group">
                                      <label> 23. NAME of CHILDREN (Write full name and list all) </label>
                                    </div>
                                  </div>

                                  <div class="col-md-12">
                                    <table class="table table-bordered text-center">
                                      <tr>
                                        <td class="w5px"></td>
                                        <td class="text-left">NAME OF CHILD</td>
                                        <td class="text-left">DATE OF BIRTH</td>
                                        <td class="w20px"></td>
                                      </tr>
                                      <tr ng-repeat="child in data.EmployeeChildren">
                                        <td>{{ $index +1 }}</td>
                                        <td class="uppercase text-left">{{ child.name }}</td>
                                        <td class="text-left">{{ child.birthDate }}</td>
                                        <td>
                                          <a class="btn btn-danger btn-xs" title="DELETE" ng-click="removeChild($index)"><i class="fa fa-trash"></i></a>
                                        </td>
                                      </tr>
                                      <tr ng-if="data.EmployeeChildren == ''">
                                        <td colspan="4">No data available.</td>
                                      </tr>
                                    </table>
                                  </div>
                                  <div class="col-md-3">
                                    <button type="button" class="btn btn-primary btn-xs btn-block" ng-click="addChild()"><i class="fa fa-plus"></i> ADD</button>
                                  </div>
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <hr>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> 24. FATHER'S SURNAME </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.fatherlastName">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> FIRST NAME </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.fatherfirstName">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> MIDDLE NAME </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.fathermiddleName">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> NAME EXTENSION (JR., SR) </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.fatherExtension">
                                </div>
                              </div>
                              <div class="clearfix"></div>
                              <hr>
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label> 25. MOTHER'S MAIDEN NAME </label>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> SURNAME </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.motherlastName">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> FIRST NAME </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.motherfirstName">
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label> MIDDLE NAME </label>
                                  <input type="text" class="form-control" autocomplete="off" ng-model="data.EmployeePds.mothermiddleName">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="panel-group" id="accordion3">
                        <div class="panel panel-default">
                          <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion3" data-target="#educational_background">
                            <h4 class="panel-title">
                              III. EDUCATIONAL BACKGROUND
                            </h4>
                          </div>
                          <div id="educational_background" class="panel-collapse collapse">
                            <div class="panel-body">
                              <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                                <table class="table table-bordered text-center">
                                  <tr>
                                    <td rowspan="2" class="text-center"> 26. LEVEL </td>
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
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.elems[0]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.elems[1]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.elems[2]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.elems[3]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.elems[4]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.elems[5]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.elems[6]">
                                      </div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-left">SECONDARY</td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.sec[0]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.sec[1]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.sec[2]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.sec[3]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.sec[4]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.sec[5]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.sec[6]">
                                      </div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-left">VOCATIONAL/TRADE COURSE</td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.voc[0]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.voc[1]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.voc[2]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.voc[3]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.voc[4]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.voc[5]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.voc[6]">
                                      </div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-left">COLLEGE</td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model=" data.EmployeePds.col[0]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.col[1]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.col[2]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.col[3]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.col[4]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.col[5]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.col[6]">
                                      </div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="text-left">GRADUATE STUDIES</td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.grad[0]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.grad[1]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.grad[2]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control text-center yearpicker" ng-model="data.EmployeePds.grad[3]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.grad[4]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.grad[5]">
                                      </div>
                                    </td>
                                    <td>
                                      <div class="form-group">
                                        <input type="text" class="form-control" ng-model="data.EmployeePds.grad[6]">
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
                  </form>
                </div>
                <div class="clearfix"></div>
                <hr>
                <div class="col-md-12">
                  <div class="pull-right">
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveAppointmentImages(files);saveAssumptionImages(files);saveEligibilityImages(files);saveDiplomaImages(files);saveDisciplinaryImages(files);saveMarriageImages(files);saveDesignationImages(files);saveMedicalImages(files);saveNbiImages(files);saveAdjustmentImages(files);saveIncrementImages(files);saveOathsImages(files);saveDescriptionImages(files);saveOthersImages(files);saveService(service);save();"> SAVE </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="c2">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-12">
                    <div class="panel-group" id="accordion4">
                      <div class="panel panel-default">
                        <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion4" data-target="#service">
                          <h4 class="panel-title">
                            IV. CIVIL SERVICE ELIGIBILITY
                          </h4>
                        </div>
                        <div id="service" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button type="button" class="btn btn-sm btn-primary" ng-click="addService()"><i class="fa fa-plus"></i>&nbsp; ADD SERVICE </button>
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
                                  <tr ng-repeat="sub in data.EmployeeService | orderBy: customSort : true">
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
                                  <tr ng-if="data.EmployeeService == ''">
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
                    <div class="panel-group" id="accordion5">
                      <div class="panel panel-default">
                        <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#work">
                          <h4 class="panel-title">
                            V. WORK EXPERIENCE<br>(Include private employment. Start from your recent work) Description of duties should be indicated in the attached Work Experience sheet.
                          </h4>
                        </div>
                        <div id="work" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button type="button" class="btn btn-sm btn-primary" ng-click="addWork()"><i class="fa fa-plus"></i>&nbsp;ADD EMPLOYER</button>
                            </div>
                            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                              <table class="table table-bordered table-striped table-hover">
                                <thead>
                                  <tr class="bg-info">
                                    <th style="width: 15px;" rowspan="2">#</th>
                                    <th class="text-center" colspan="2"> 28. INCLUSIVE DATES<br>(mm/dd/yyyy) </th>
                                    <th class="text-center" rowspan="2"> POSITION TITLE<br>(Write in full/Do not abbreviate) </th>
                                    <th class="text-center" rowspan="2"> DEPARTMENT / AGENCY / OFFICE / COMPANY </th>
                                    <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                                    <th class="text-center" rowspan="2"> SALARY/ JOB/<br>PAY GRADE (if<br>applicable)&<br>STEP (Format<br>"00-0")/<br>INCREMENT </th>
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
                                  <tr ng-repeat="sub in data.EmployeePreviousEmployer | orderBy: customSortEmployer : true">>
                                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                                    <td class="text-center">{{ sub.start_date }}</td>
                                    <td class="text-center">{{ sub.end_date | date: 'MM/dd/yyyy'}}</td>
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
                                  <tr ng-if="data.EmployeePreviousEmployer == ''">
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
                </div>
                <div class="clearfix"></div>
                <hr>
                <div class="col-md-12">
                  <div class="pull-right">
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveAppointmentImages(files);saveAssumptionImages(files);saveEligibilityImages(files);saveDiplomaImages(files);saveDisciplinaryImages(files);saveMarriageImages(files);saveDesignationImages(files);saveMedicalImages(files);saveNbiImages(files);saveAdjustmentImages(files);saveIncrementImages(files);saveOathsImages(files);saveDescriptionImages(files);saveOthersImages(files);saveService(service);save();"> SAVE </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="c3">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-12">
                    <div class="panel-group" id="accordion6">
                      <div class="panel panel-default">
                        <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#voluntary">
                          <h4 class="panel-title">
                            VI. VOLUNTARY WORK OR INVOLVEMENT IN CIVIC / NON-GOVERNMENT / PEOPLE / VOLUNTARY ORGANIZATION/S
                          </h4>
                        </div>
                        <div id="voluntary" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button type="button" class="btn btn-sm btn-primary" ng-click="addVoluntary()"><i class="fa fa-plus"></i>&nbsp; ADD VOLUNTARY WORK </button>
                            </div>
                            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                              <table class="table table-bordered table-striped table-hover">
                                <thead>
                                  <tr class="bg-info">
                                    <th style="width: 15px;" rowspan="2">#</th>
                                    <th class="text-center" rowspan="2"> 29. NAME & ADDRESS OF ORGANIZATION<br>(Write in full)</th>
                                    <th class="text-center" colspan="2"> INCLUSIVE DATES<br>(mm/dd/yyyy) </th>
                                    <th class="text-center" rowspan="2"> NUMBER OF HOURS </th>
                                    <th class="text-center" rowspan="2"> POSITION / NATURE OF WORK </th>
                                    <th style="width: 100px" rowspan="2"></th>
                                  </tr>
                                  <tr class="bg-info">
                                    <th class="text-center">From</th>
                                    <th class="text-center">To</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr ng-repeat="sub in data.EmployeeVoluntary | orderBy: customSortVoluntary : true">
                                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                                    <td class="text-left">{{ sub.name }}</td>
                                    <td class="text-center">{{ sub.start_date }}</td>
                                    <td class="text-center">{{ sub.end_date }}</td>
                                    <td class="text-center">{{ sub.hours }}</td>
                                    <td class="text-left">{{ sub.position }}</td>
                                    <td class="w90px text-center">
                                      <div class="btn-group btn-group-xs"></div>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editVoluntary($index, sub)"><i class="fa fa-edit"></i></a>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeVoluntary($index)"><i class="fa fa-trash"></i></a>
                                    </td>
                                  </tr>
                                  <tr ng-if="data.EmployeeVoluntary == ''">
                                    <td class="text-center" colspan="7">No data available.</td>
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
                        <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion7" data-target="#learning">
                          <h4 class="panel-title">
                            VII. LEARNING AND DEVELOPMENT (L&D) INTERVENTIONS/TRAINING PROGRAMS ATTENDED
                          </h4>
                        </div>
                        <div id="learning" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button type="button" class="btn btn-sm btn-primary" ng-click="addLearning()"><i class="fa fa-plus"></i>&nbsp; ADD LEARNING AND DEVT </button>
                            </div>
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
                                    <th style="width: 100px" rowspan="2"></th>
                                  </tr>
                                  <tr class="bg-info">
                                    <th class="text-center">From</th>
                                    <th class="text-center">To</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr ng-repeat="sub in data.EmployeeLearning | orderBy: customSortLearning : true">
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
                                  <tr ng-if="data.EmployeeLearning == ''">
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
                        <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#other">
                          <h4 class="panel-title">
                            VIII. OTHER INFORMATION
                          </h4>
                        </div>
                        <div id="other" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button type="button" class="btn btn-sm btn-primary" ng-click="addOther()"><i class="fa fa-plus"></i>&nbsp; ADD OTHER INFORMATION </button>
                            </div>
                            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                              <table class="table table-bordered table-striped table-hover">
                                <thead>
                                  <tr class="bg-info">
                                    <th style="width: 15px;">#</th>
                                    <th class="text-center"> 31. SPECIAL SKILLS and HOBBIES </th>
                                    <th class="text-center"> 32. NON-ACADEMIC DISTINCTIONS / RECOGNITION<br>(Write in full)</th>
                                    <th class="text-center"> 33. MEMBERSHIP IN ASSOCIATION/ORGANIZATION<br>(Write in full)</th>
                                    <th style="width: 100px"></th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr ng-repeat="sub in data.EmployeeOther | orderBy : '-skills'">
                                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                                    <td class="text-left">{{ sub.skills }}</td>
                                    <td class="text-left">{{ sub.recognition }}</td>
                                    <td class="text-left">{{ sub.membership }}</td>
                                    <td class="w90px text-center">
                                      <div class="btn-group btn-group-xs"></div>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editOther($index, sub)"><i class="fa fa-edit"></i></a>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeOther($index)"><i class="fa fa-trash"></i></a>
                                    </td>
                                  </tr>
                                  <tr ng-if="data.EmployeeOther == ''">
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
                </div>
                <div class="clearfix"></div>
                <hr>
                <div class="col-md-12">
                  <div class="pull-right">
                    <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveAppointmentImages(files);saveAssumptionImages(files);saveEligibilityImages(files);saveDiplomaImages(files);saveDisciplinaryImages(files);saveMarriageImages(files);saveDesignationImages(files);saveMedicalImages(files);saveNbiImages(files);saveAdjustmentImages(files);saveIncrementImages(files);saveOathsImages(files);saveDescriptionImages(files);saveOthersImages(files);saveService(service);save();"> SAVE </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="c4">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-2 pull-right">
                <div>
                  <img src="{{ data.Employee.imageSrc }}" ng-src="{{ data.Employee.imageSrc }}" class="img-responsive employeeImage img-thumbnail">
                </div>
                <ul class="list-group">
                  <li class="list-group-item" style="padding: 0px">
                    <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                      CHOOSE IMAGE
                      <input id="fileImage" onchange="readURL(this)" type="file" accept="image/gif, image/jpeg, image/png" ng-file>
                    </span>
                  </li>
                  <li class="list-group-item">
                    {{ (data.Employee.image.file.name.length > 10)?  ((data.Employee.image.file.name | limitTo:10) + '...') : data.Employee.image.file.name }}
                  </li>
                </ul>
                <div>
                  <img src="{{ data.Employee.signatureSrc }}" ng-src="{{ data.Employee.signatureSrc }}" class="img-responsive employeeSignature img-thumbnail">
                </div>
                <ul class="list-group">
                  <li class="list-group-item" style="padding: 0px">
                    <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                      CHOOSE SIGNATURE
                      <input id="fileSignature" onchange="readURL1(this)" type="file" accept="image/gif, image/jpeg, image/png" ng-file>
                    </span>
                  </li>
                  <li class="list-group-item">
                    {{ (data.Employee.image.file.name.length > 10)?  ((data.Employee.image.file.name | limitTo:10) + '...') : data.Employee.image.file.name }}
                  </li>
                </ul>
                <div>
                  <img src="{{ data.Employee.markSrc }}" ng-src="{{ data.Employee.markSrc }}" class="img-responsive employeeMark img-thumbnail">
                </div>
                <ul class="list-group">
                  <li class="list-group-item" style="padding: 0px">
                    <span class="btn btn-primary btn-block btn-xs btn-file no-border-radius">
                      CHOOSE THUMB MARK
                      <input id="fileMark" onchange="readURL2(this)" type="file" accept="image/gif, image/jpeg, image/png" ng-file>
                    </span>
                  </li>
                  <li class="list-group-item">
                    {{ (data.Employee.image.file.name.length > 10)?  ((data.Employee.image.file.name | limitTo:10) + '...') : data.Employee.image.file.name }}
                  </li>
                </ul>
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
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.34A_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> b. within the fourth degree (for Local Government Unit - Career Employees)? </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.34B_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">If YES, give details:</td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.34_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center">35.</td>
                          <td class="text-left"> a. Have you ever been found guilty of any administrative offense? </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.35A_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">If YES, give details:</td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.35_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> b. Have you been criminally charged before any court? </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.35B_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">If YES, give details:</td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-right">Date Filed: </td>
                          <td class="text-left">
                            <input type="text" class="form-control datepicker" ng-model="data.EmployeePds.35_date">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-right">Status of Case/s:</td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.35_status">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center">36.</td>
                          <td class="text-left"> Have you ever been convicted of any crime or violation of any law, decree, ordinance or</td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.36_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> regulation by any court or tribunal? </td>
                          <td class="text-left"> If YES, give details : </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.36_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center">37.</td>
                          <td class="text-left"> Have you ever been separated from the service in any of the following modes: resignation,</td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.37_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> retirement, dropped from the rolls, dismissal, termination, end of term, finished contract or phased out </td>
                          <td class="text-left"> If YES, give details : </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> (abolition) in the public or private sector? </td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.37_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center">38.</td>
                          <td class="text-left"> a. Have you ever been a candidate in a national or local election held within the last year (except </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.38A_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> Barangay election)? </td>
                          <td class="text-left">If YES, give details:</td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.38A_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> b. Have you resigned from the government service during the three (3)-month period before the </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.38B_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left">last election to promote/actively campaign for a national or local candidate?</td>
                          <td class="text-left">If YES, give details:</td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-right"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.38B_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center">39.</td>
                          <td class="text-left"> Have you acquired the status of an immigrant or permanent resident of another country? </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.39_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left"> If YES, give details (country): </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.39_details">
                          </td>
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
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.40A_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left"> If YES, please specify : </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.40A_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> b. Are you a person with disability? </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.40B_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left"> If YES, please specify ID No : </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.40B_details">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"> c. Are you a solo parent? </td>
                          <td class="text-center">
                            <select class="form-control" ng-model="data.EmployeePds.40C_answer">
                              <option value=""></option>
                              <option value="YES">YES</option>
                              <option value="NO">NO</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left"> If YES, please specify ID No : </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-left"></td>
                          <td class="text-left">
                            <input type="text" class="form-control " ng-model="data.EmployeePds.40C_details">
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="clearfix"></div>
                  <hr>
                </div>
              </div>
              <div class="clearfix"></div>
              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#reference">
                      <h4 class="panel-title">
                        41. REFERENCES (Person not related by consanguinity or affinity to applicant /appointee)
                      </h4>
                    </div>
                    <div id="reference" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-6" style="margin-bottom: 5px">
                          <button type="button" class="btn btn-sm btn-primary" ng-click="addReference()"><i class="fa fa-plus"></i>&nbsp; ADD REFERENCE </button>
                        </div>
                        <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th style="width: 15px;">#</th>
                                <th class="text-center"> NAME </th>
                                <th class="text-center"> ADDRESS </th>
                                <th class="text-center"> TEL. NO. </th>
                                <th style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="sub in data.EmployeeReference">
                                <td style="width: 15px;"> {{ $index + 1 }} </td>
                                <td class="text-left">{{ sub.name }}</td>
                                <td class="text-left">{{ sub.address }}</td>
                                <td class="text-left">{{ sub.tel_no }}</td>
                                <td class="w90px text-center">
                                  <div class="btn-group btn-group-xs"></div>
                                  <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editReference($index, sub)"><i class="fa fa-edit"></i></a>
                                  <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeReference($index)"><i class="fa fa-trash"></i></a>
                                </td>
                              </tr>
                              <tr ng-if="data.EmployeeReference == ''">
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
              <div class="col-md-12">
                <p class="text-left">
                  <strong>42.</strong> I declare under oath that I have personally accomplished this Personal Data Sheet which is a true, correct and complete statement pursuant to the provisions of pertinent laws, rules and regulations of the Republic of the Philippines. I authorize the agency head/authorized representative to verify/validate the contents stated herein. I agree that any misrepresentation made in this document and its attachments shall cause the filing of administrative/criminal case/s against me.
                </p>
              </div>
              <div class="clearfix"></div>
              <div class="col-md-12">
                <div class="form-group">
                  <label> Government Issued ID : </label>
                  <input type="text" class="form-control" ng-model="data.EmployeePds.government_issued">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label> ID/License/Passport No.: </label>
                  <input type="text" class="form-control" ng-model="data.EmployeePds.license">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label> Date/Place of Issuance : </label>
                  <label>Check if place
                    <input type="checkbox" id="checkPlace" icheck class="iCheck ng-pristine ng-valid" ng-change="inputPlace()" ng-model="isPlace">
                  </label>
                  <input type="text" id="date_issuance" class="form-control datepicker" ng-show="!isPlace" ng-model="data.EmployeePds.date_of_issuance">
                  <input type="text" class="form-control" autocomplete="off" ng-show="isPlace" ng-model="data.EmployeePds.date_of_issuance" data-validation-engine="validate[required]">
                </div>
              </div>
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <div class="pull-right">
                  <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveAppointmentImages(files);saveAssumptionImages(files);saveEligibilityImages(files);saveDiplomaImages(files);saveDisciplinaryImages(files);saveMarriageImages(files);saveDesignationImages(files);saveMedicalImages(files);saveNbiImages(files);saveAdjustmentImages(files);saveIncrementImages(files);saveOathsImages(files);saveDescriptionImages(files);saveOthersImages(files);saveService(service);save();"> SAVE </button>
                </div>
              </div>
            </div>
            <div class="tab-pane" id="c5">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#apointments">
                      <h4 class="panel-title">
                        APPOINTMENTS
                      </h4>
                    </div>
                    <div id="apointments" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageAppointment()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageAppointment">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageApppointment($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageAppointment == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#assumption">
                      <h4 class="panel-title">
                        ASSUMPTION TO DUTY
                      </h4>
                    </div>
                    <div id="assumption" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageAssumption()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageAssumption">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageAssumption($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageAssumption == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#eligibility">
                      <h4 class="panel-title">
                        CERTIFICATE OF ELIGIBILITIES
                      </h4>
                    </div>
                    <div id="eligibility" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageEligibility()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageEligibility">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageEligibility($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageEligibility == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#diploma">
                      <h4 class="panel-title">
                        TOR,DIPLOMAS, COMMENDATIONS AND AWARDS
                      </h4>
                    </div>
                    <div id="diploma" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageDiploma()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageDiploma">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageDiploma($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageDiploma == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#disciplinary">
                      <h4 class="panel-title">
                        DISCIPLINARY ACTIONS
                      </h4>
                    </div>
                    <div id="disciplinary" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageDisciplinary()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageDisciplinary">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageDisciplinary($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageDisciplinary == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#marriage">
                      <h4 class="panel-title">
                        MARRIAGE CONTRACT
                      </h4>
                    </div>
                    <div id="marriage" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageMarriage()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageMarriage">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageMarriage($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageMarriage == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#designation">
                      <h4 class="panel-title">
                        DESIGNATIONS
                      </h4>
                    </div>
                    <div id="designation" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageDesignation()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageDesignation">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageDesignation($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageDesignation == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#medical">
                      <h4 class="panel-title">
                        MEDICAL CERTIFICATE
                      </h4>
                    </div>
                    <div id="medical" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageMedical()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageMedical">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageMedical($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageMedical == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#nbi">
                      <h4 class="panel-title">
                        NBI CLEARANCE
                      </h4>
                    </div>
                    <div id="nbi" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageNbi()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageNbi">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageNbi($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageNbi == ''">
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
              <div class="col-md-12">
                <div class="panel-group" id="accordion11">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion11" data-target="#serviceRecord">
                      <h4 class="panel-title">
                        SERVICE RECORD
                      </h4>
                    </div>
                    <div id="serviceRecord" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageService()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageService">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}" target="_blank" rel="noopener">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageService($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageService == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#adjustment">
                      <h4 class="panel-title">
                        NOTICE OF SALARY ADJUSMENT
                      </h4>
                    </div>
                    <div id="adjustment" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageAdjustment()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageAdjustment">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageAdjustment($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageAdjustment == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#increment">
                      <h4 class="panel-title">
                        NOTICE OF SALARY INCREMENT
                      </h4>
                    </div>
                    <div id="increment" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageIncrement()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageIncrement">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageIncrement($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageIncrement == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#oath">
                      <h4 class="panel-title">
                        OATH
                      </h4>
                    </div>
                    <div id="oath" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageOath()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageOaths">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageOath($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageOaths == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#description">
                      <h4 class="panel-title">
                        POSITION DESCRIPTION
                      </h4>
                    </div>
                    <div id="description" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageDescription()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageDescription">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageDescription($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageDescription == ''">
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

              <div class="col-md-12">
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#others">
                      <h4 class="panel-title">
                        OTHERS
                      </h4>
                    </div>
                    <div id="others" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-3">
                          <button class="btn btn-primary btn-sm btn-min btn-file" ng-click="addImageOther()"><i class="fa fa-plus"></i>UPLOAD FILE </button>
                        </div>
                        <div class="clearfix"></div>
                        <hr>
                        <div class="col-md-12">
                          <table class="table table-bordered table-striped table-hover">
                            <thead>
                              <tr class="bg-info">
                                <th class="text-left" colspan="4">UPLOADED FILES</th>
                              </tr>
                              <tr>
                                <th class="w30px text-center">#</th>
                                <th class="text-center">FILE NAME</th>
                                <th class="text-center" style="width: 100px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="data in fileImageOther">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="uppercase text-left"> <a href="{{ data.imageSrc }}">{{ data.name }}</a></td>
                                <td class="uppercase text-center">
                                  <button class="btn btn-danger modal-form no-border-radius" ng-click="removeImageOther($index,data)"><i class="fa fa-trash"></i></button>
                                </td>
                              </tr>
                              <tr ng-if="fileImageOther == ''">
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
              <div class="col-md-12">
                <div class="pull-right">
                  <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveAppointmentImages(files);saveAssumptionImages(files);saveEligibilityImages(files);saveDiplomaImages(files);saveDisciplinaryImages(files);saveMarriageImages(files);saveDesignationImages(files);saveMedicalImages(files);saveNbiImages(files);saveAdjustmentImages(files);saveIncrementImages(files);saveOathsImages(files);saveDescriptionImages(files);saveOthersImages(files);saveService(service);saveServiceImages(files);save();"> SAVE </button>
                </div>
              </div>

            </div>
            <div class="tab-pane " id="employment">
              <div class="clearfix"></div>
              <hr>
              <div class="col-md-12">
                <div class="row">
                  <form id="form">

                    <div class="clearfix"></div>
                    <h3 class="table-top-title"> WORK INFORMATION </h3>
                    <div class="clearfix"></div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label> EMPLOYEE ID <i class="required">*</i></label>
                        <input type="text" class="form-control" ng-model="data.Employee.employeeNumber" data-validation-engine="validate[required]">
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label> EMPLOYEE STATUS <i class="required">*</i></label>
                        <select class="form-control" ng-model="data.Employee.status" data-validation-engine="validate[required]">
                          <option value=""></option>
                          <option value="E">E</option>
                          <option value="CO">CO</option>
                          <option value="P">P</option>
                          <option value="N/A">N/A</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label> ON FIELD </label>
                        <select class="form-control" ng-model="data.Employee.on_field">
                          <option value=""></option>
                          <option value="YES">YES</option>
                          <option value="NO">NO</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label> DATE OF ORIGINAL APPOINTMENT <i class="required">*</i></label>
                        <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.Employee.dateHired" data-validation-engine="validate[required]">
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label> DTR INCLUSION <i class="required">*</i></label>
                        <select class="form-control" ng-model="data.Employee.dtr_inclusion" data-validation-engine="validate[required]">
                          <option value=""></option>
                          <option value="YES">YES</option>
                          <option value="NO">NO</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label> EMPLOYEE TYPE <i class="required">*</i></label>
                        <select class="form-control" ng-model="data.Employee.employmentStatusId" ng-change="getEmployeeType(data.Employee.employmentStatusId)" ng-options="opt.id as opt.value for opt in status" data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label> OFFICE <i class="required">*</i></label>
                        <select class="form-control" ng-model="data.Employee.officeId" ng-options="opt.id as opt.value for opt in offices" data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label> POSITION <i class="required">*</i></label>
                        <select selectize ng-model="data.Employee.PlantillaPositionId" ng-options="opt.id as opt.value for opt in positions" data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3" ng-show="data.Employee.employmentStatusId == 13">
                      <div class="form-group">
                        <label> DATE RESIGNED <i class="required">*</i></label>
                        <input type="text" class="form-control datepicker" ng-model="data.Employee.date_resigned" data-validation-engine="validate[required]">
                      </div>
                    </div>
                  </form>
                  <div class="clearfix"></div>
                  <hr>


                  <div class="col-md-12">
                    <div class="panel-group" id="accordion81">
                      <div class="panel panel-default">
                        <div class="panel-heading" style="cursor: pointer" data-toggle="collapse" data-parent="#accordion81" data-target="#history">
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
                                    {{history.EmploymentHistory.date_from}}

                                  </td>
                                  <td class="uppercase text-center">
                                    {{history.EmploymentHistory.date_to}}

                                  </td>
                                  <td class="uppercase text-center">
                                    {{history.EmploymentHistory.position}}

                                  </td>
                                  <td class="uppercase text-center">
                                    {{history.EmploymentHistory.status}}

                                  </td>
                                </tr>
                                <tr ng-if="data.EmploymentHistory == ''">
                                  <td class="text-center" colspan="5">No data available . . .</td>
                                </tr>
                              </tbody>
                            </table>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="pull-right">
                      <button type="button" class="btn btn-danger btn-sm btn-min" ng-click="backSheetC5()"><i class="fa fa-arrow-left"></i> BACK </button>
                      <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="save()"> SAVE </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif ?>

<?php echo $this->element('modals/employee-pds/add-child-modal') ?>
<?php echo $this->element('modals/employee-pds/add-bonus-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-bonus-modal') ?>
<?php echo $this->element('modals/employee-pds/add-salary-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-salary-modal') ?>
<?php echo $this->element('modals/employee-pds/add-service-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-service-modal') ?>
<?php echo $this->element('modals/employee-pds/add-work-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-work-modal') ?>
<?php echo $this->element('modals/employee-pds/add-voluntary-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-voluntary-modal') ?>
<?php echo $this->element('modals/employee-pds/add-learning-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-learning-modal') ?>
<?php echo $this->element('modals/employee-pds/add-other-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-other-modal') ?>
<?php echo $this->element('modals/employee-pds/add-reference-modal') ?>
<?php echo $this->element('modals/employee-pds/edit-reference-modal') ?>

<script>
  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('.employeeImage')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius", " 3px")
          .css("margin-bottom", " 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<script>
  function readURL1(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('.employeeSignature')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius", " 3px")
          .css("margin-bottom", " 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<script>
  function readURL2(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('.employeeMark')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius", " 3px")
          .css("margin-bottom", " 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<style type="text/css">
  th {
    white-space: nowrap;
  }

  td {
    white-space: nowrap;
  }
</style>
<style>
  #select-department,
  #select-position,
  #select-type,
  #select-category,
  #select-status,
  #select-rate,
  #select-gender {
    display: block !important;
    height: 0px;
    visibility: hidden;
    border: none;
  }
</style>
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
    background-color: #fff;
    filter: alpha(opacity=0);
  }

  .filenameupload {
    width: 100%;
    overflow-y: auto;
  }

  .upload_prev {
    font-size:
      width: 50%;
    padding: 0.5em 1em 1.5em 1em;
  }

  .upload_prev span {
    display: flex;
    padding: 0 5px;
    font-size: 14px;
  }

  p.close {
    cursor: pointer;
  }
</style>
<script>
  $(document).on('click', '#closeAppointment', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileAppointment').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileAppointment')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevAppointment").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeAppointment" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeAssumption', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileAssumption').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileAssumption')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevAssumption").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeAssumption" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeEligibility', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileEligibility').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileEligibility')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevEligibility").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeEligibility" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeDiploma', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileDiploma').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileDiploma')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevDiploma").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeDiploma" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeDisciplinary', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileDisciplinary').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileDisciplinary')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevDisciplinary").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeDisciplinary" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeMarriage', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileMarriage').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileMarriage')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevMarriage").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeMarriage" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeDesignation', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileDesignation').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileDesignation')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevDesignation").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeDesignation" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeMedical', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileMedical').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileMedical')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevMedical").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeMedical" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeNbi', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileNbi').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileNbi')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevNbi").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeNbi" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>

<script>
  $(document).on('click', '#closeService', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileService').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileService')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevService").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeService" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeAdjusment', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileAdjustment').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileAdjustment')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevAdjustment").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeAdjusment" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeIncrement', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileIncrement').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileIncrement')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevIncrement").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeIncrement" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeOath', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileOath').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileOath')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevOath").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeOath" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeDescription', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileDescription').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileDescription')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevDescription").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeDescription" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>
<script>
  $(document).on('click', '#closeOther', function() {

    $(this).parents('span').remove();

  })

  document.getElementById('employeefileOther').onchange = uploadOnChange;

  function uploadOnChange() {

    var filename = this.value;
    var lastIndex = filename.lastIndexOf("\\");
    if (lastIndex >= 0) {
      filename = filename.substring(lastIndex + 1);
    }
    var files = $('#employeefileOther')[0].files;
    for (var i = 0; i < files.length; i++) {
      $("#upload_prevOther").append('<span><u>' + '<div class="filenameupload">' + files[i].name + '</u></div>' + '<p id = "closeOther" class="btn btn-danger xbutton fa fa-times" style "background-color :red !important"></p></span>');
    }
  }
</script>



<style>
  .imagewrap {
    display: inline-block;
    position: relative;
  }
</style>

<div class="modal fade" id="edit-upload-imageAppointment" role="dialog">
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
                <input ng-file-model="files" id="employeefileAppointment" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevAppointment" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesAppointment(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageAssumption" role="dialog">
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
                <input ng-file-model="files" id="employeefileAssumption" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevAssumption" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesAssumption(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageEligibility" role="dialog">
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
                <input ng-file-model="files" id="employeefileEligibility" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevEligibility" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesEligibility(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageDiploma" role="dialog">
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
                <input ng-file-model="files" id="employeefileDiploma" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevDiploma" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesDiploma(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageDisciplinary" role="dialog">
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
                <input ng-file-model="files" id="employeefileDisciplinary" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevDisciplinary" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesDisciplinary(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageMarriage" role="dialog">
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
                <input ng-file-model="files" id="employeefileMarriage" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevMarriage" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesMarriage(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageDesignation" role="dialog">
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
                <input ng-file-model="files" id="employeefileDesignation" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevDesignation" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesDesignation(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageMedical" role="dialog">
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
                <input ng-file-model="files" id="employeefileMedical" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevMedical" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesMedical(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageNbi" role="dialog">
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
                <input ng-file-model="files" id="employeefileNbi" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevNbi" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesNbi(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageService" role="dialog">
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
                <input ng-file-model="files" id="employeefileService" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevService" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesService(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageAdjustment" role="dialog">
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
                <input ng-file-model="files" id="employeefileAdjustment" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevAdjustment" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesAdjustment(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageIncrement" role="dialog">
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
                <input ng-file-model="files" id="employeefileIncrement" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevIncrement" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesIncrement(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageOath" role="dialog">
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
                <input ng-file-model="files" id="employeefileOath" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevOath" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesOath(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageDescription" role="dialog">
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
                <input ng-file-model="files" id="employeefileDescription" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevDescription" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesDescription(files)">ADD</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-upload-imageOther" role="dialog">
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
                <input ng-file-model="files" id="employeefileOther" multiple="multiple" name="picture" class="form-control" type="file">
              </span>
            </ul>
          </center>
        </div>
        <div class="clearfix"></div>
        <div id="upload_prevOther" class="upload_prev"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveImagesOther(files)">ADD</button>
      </div>
    </div>
  </div>
</div>