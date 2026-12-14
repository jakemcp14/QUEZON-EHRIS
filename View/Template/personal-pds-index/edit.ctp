<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> EMPLOYEE PROFILE </div>
  <div class="panel-body">
    <div class="row" id="reg_form">
      <div class="col-md-12">
        <a title="PRINT PDS" class="btn btn-danger btn-min btn-sm" ng-click="printPds(data.Employee.id)"><i class="fa fa-print"></i> PRINT PDS </a> 
      </div>   
      <div class="clearfix"></div><hr>
      <form id = "form">
        <div class="col-md-12">
          <ul class="nav nav-tabs" role="tablist">
            <li class="active"><a data-target="#c1" role="tab" data-toggle="tab"> C1 </a></li>
            <li><a data-target="#c2" role="tab" data-toggle="tab"> C2 </a></li>
            <li><a data-target="#c3" role="tab" data-toggle="tab"> C3 </a></li>
            <li><a data-target="#C4" role="tab" data-toggle="tab"> C4 </a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="c1">
              <div class="clearfix"></div><hr>

              <div class="col-md-12">  
                <div class="row">

                  <!-- <div class="col-md-3 pull-right">
                    <div class="form-group">
                      <label> 1. CS ID NO. <i class="required">*</i></label>
                      <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.cs_no" >
                    </div>
                  </div> -->
                  <div class="col-md-12">        
                    <div class="panel-group" id="accordion1">
                      <div class="panel panel-default">
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion1" data-target="#personal_information">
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
                                </select>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label> 6. CIVIL STATUS <i class="required">*</i></label>
                                <select class="form-control uppercase" ng-model="data.Employee.civilStatus" data-validation-engine="validate[required]">
                                  <option value=""></option>
                                  <option value="single">Single</option>
                                  <option value="married">Married</option>
                                  <option value="annulled">Annulled</option>
                                  <option value="widowed">Widowed</option>
                                  <option value="separated">Separated</option>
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
                                <label> 14. TIN NO. </label>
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
                            <div class="col-md-3" ng-show = "data.EmployeePds.citizenship == 'DUAL CITIZENSHIP'">
                              <div class="form-group">
                                <label> DUAL CITIZENSHIP <sub>by</sub></label>
                                <select class="form-control" ng-model="data.EmployeePds.citizenship_by">
                                  <option value=""></option>
                                  <option value="by birth">by birth</option>
                                  <option value="by naturalization">by naturalization</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-3" ng-show = "data.EmployeePds.citizenship == 'DUAL CITIZENSHIP'">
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
                                <label> 20. MOBILE NO. </label>
                                <input type="text" class="form-control" ng-model="data.Employee.contact_no">
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="form-group">
                                <label> 21. E-MAIL ADDRESS (if any) </label>
                                <input type="text" class="form-control" ng-model="data.Employee.personal_email">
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
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion2" data-target="#family_background">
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
                                    <label> 23. NAME of CHILDREN  (Write full name and list all) </label>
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
                            <div class="clearfix"></div><hr>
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
                            <div class="clearfix"></div><hr>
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
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion3" data-target="#educational_background">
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
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.elems[2]">
                                    </div>
                                  </td>
                                  <td>
                                    <div class="form-group">
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.elems[3]">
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
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.sec[2]">
                                    </div>
                                  </td>
                                  <td>
                                    <div class="form-group">
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.sec[3]">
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
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.voc[2]">
                                    </div>
                                  </td>
                                  <td>
                                    <div class="form-group">
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.voc[3]">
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
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.col[2]">
                                    </div>
                                  </td>
                                  <td>
                                    <div class="form-group">
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.col[3]">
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
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.grad[2]">
                                    </div>
                                  </td>
                                  <td>
                                    <div class="form-group">
                                      <input type="text" class="form-control" ng-model="data.EmployeePds.grad[3]">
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
                </div>    
              </div>
            </div>
            <div class="tab-pane" id="c2">
              <div class="clearfix"></div><hr>
              <div class="col-md-12">  
                <div class="row">
                  <div class="col-md-12">        
                    <div class="panel-group" id="accordion4">
                      <div class="panel panel-default">
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion4" data-target="#service">
                          <h4 class="panel-title">
                            IV.  CIVIL SERVICE ELIGIBILITY
                          </h4>
                        </div>
                        <div id="service" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button class="btn btn-sm btn-primary" ng-click="addService()"><i class="fa fa-plus"></i>&nbsp; ADD SERVICE </button>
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
                                  <tr ng-repeat="sub in data.EmployeeService">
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
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeService(sub)"><i class="fa fa-trash"></i></a>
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
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion5" data-target="#work">
                          <h4 class="panel-title">
                            V. WORK EXPERIENCE<br>(Include private employment.  Start from your recent work) Description of duties should be indicated in the attached Work Experience sheet.
                          </h4>
                        </div>
                        <div id="work" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button class="btn btn-sm btn-primary" ng-click="addWork()"><i class="fa fa-plus"></i>&nbsp;ADD EMPLOYER</button>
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
                                  <tr ng-repeat="sub in data.EmployeePreviousEmployer">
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
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeWork(sub)"><i class="fa fa-trash"></i></a>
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
              </div>
            </div>
            <div class="tab-pane" id="c3">
              <div class="clearfix"></div><hr>
              <div class="col-md-12">  
                <div class="row">
                  <div class="col-md-12">        
                    <div class="panel-group" id="accordion6">
                      <div class="panel panel-default">
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion6" data-target="#voluntary">
                          <h4 class="panel-title">
                            VI. VOLUNTARY WORK OR INVOLVEMENT IN CIVIC / NON-GOVERNMENT / PEOPLE / VOLUNTARY ORGANIZATION/S
                          </h4>
                        </div>
                        <div id="voluntary" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button class="btn btn-sm btn-primary" ng-click="addVoluntary()"><i class="fa fa-plus"></i>&nbsp; ADD VOLUNTARY WORK </button>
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
                                  <tr ng-repeat="sub in data.EmployeeVoluntary">
                                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                                    <td class="text-left">{{ sub.name }}</td>
                                    <td class="text-center">{{ sub.start_date }}</td>
                                    <td class="text-center">{{ sub.end_date }}</td>
                                    <td class="text-center">{{ sub.hours }}</td>
                                    <td class="text-left">{{ sub.position }}</td>
                                    <td class="w90px text-center">
                                      <div class="btn-group btn-group-xs"></div>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editVoluntary($index, sub)"><i class="fa fa-edit"></i></a>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeVoluntary(sub)"><i class="fa fa-trash"></i></a>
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
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion7" data-target="#learning">
                          <h4 class="panel-title">
                            VII. LEARNING AND DEVELOPMENT (L&D) INTERVENTIONS/TRAINING PROGRAMS ATTENDED
                          </h4>
                        </div>
                        <div id="learning" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button class="btn btn-sm btn-primary" ng-click="addLearning()"><i class="fa fa-plus"></i>&nbsp; ADD LEARNING AND DEVT </button>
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
                                  <tr ng-repeat="sub in data.EmployeeLearning">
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
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeLearning(sub)"><i class="fa fa-trash"></i></a>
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
                        <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#other">
                          <h4 class="panel-title">
                            VIII.  OTHER INFORMATION
                          </h4>
                        </div>
                        <div id="other" class="panel-collapse collapse">
                          <div class="panel-body">
                            <div class="col-md-6" style="margin-bottom: 5px">
                              <button class="btn btn-sm btn-primary" ng-click="addOther()"><i class="fa fa-plus"></i>&nbsp; ADD OTHER INFORMATION </button>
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
                                  <tr ng-repeat="sub in data.EmployeeOther">
                                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                                    <td class="text-left">{{ sub.skills }}</td>
                                    <td class="text-left">{{ sub.recognition }}</td>
                                    <td class="text-left">{{ sub.membership }}</td>
                                    <td class="w90px text-center">
                                      <div class="btn-group btn-group-xs"></div>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editOther($index, sub)"><i class="fa fa-edit"></i></a>
                                      <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeOther(sub)"><i class="fa fa-trash"></i></a>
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
              </div>
            </div>
            <div class="tab-pane" id="C4">
              <div class="clearfix"></div><hr>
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
                            <input type="text" class="form-control " ng-model="data.EmployeePds.35_date">
                          </td>
                        </tr>
                        <tr>
                          <td class="text-center"></td>
                          <td class="text-right">Status of Case/s:</td>
                          <td class="text-left">
                            <input type="text" class="form-control datepicker" ng-model="data.EmployeePds.35_status">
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
                  <div class="clearfix"></div><hr>
                </div>
              </div>
              <div class="clearfix"></div>
              <div class="col-md-12">        
                <div class="panel-group" id="accordion8">
                  <div class="panel panel-default">
                    <div class="panel-heading"  style="cursor: pointer" data-toggle="collapse" data-parent="#accordion8" data-target="#reference">
                      <h4 class="panel-title">
                        41. REFERENCES (Person not related by consanguinity or affinity to applicant /appointee)
                      </h4>
                    </div>
                    <div id="reference" class="panel-collapse collapse">
                      <div class="panel-body">
                        <div class="col-md-6" style="margin-bottom: 5px">
                          <button class="btn btn-sm btn-primary" ng-click="addReference()"><i class="fa fa-plus"></i>&nbsp; ADD REFERENCE </button>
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
                                  <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeReference(sub)"><i class="fa fa-trash"></i></a>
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
                  <label> ID/License/Passport No.:  </label>
                  <input type="text" class="form-control" ng-model="data.EmployeePds.license">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                <label> Date/Place of Issuance : </label>
                <label>Check if place
                  <input type="checkbox" id="checkPlace" icheck class="iCheck ng-pristine ng-valid" ng-change="inputPlace()" ng-model="isPlace">
                </label>
                <input type="text" id="date_issuance" class="form-control datepicker" ng-show = "!isPlace" ng-model="data.EmployeePds.date_of_issuance">
                <input type="text" class="form-control" autocomplete="off" ng-show = "isPlace" ng-model="data.EmployeePds.date_of_issuance" data-validation-engine="validate[required]">
              </div>
              </div>
            </div>
            <!-- <div class="tab-pane" id="employment">
              <div class="clearfix"></div><hr>
              <div class="col-md-12">  
                <div class="row">
                  <div class="clearfix"></div>
                  <h3 class="table-top-title"> WORK INFORMATION </h3>
                  <div class="clearfix"></div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> EMPLOYEE ID <i class="required">*</i></label>
                      <input type="text" disabled class="form-control" ng-model="data.Employee.employeeNumber" data-validation-engine="validate[required]">
                    </div>
                  </div> 
                  <div class="col-md-6" >
                    <div class="form-group">
                      <label> EMPLOYEE STATUS <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Employee.status" data-validation-engine="validate[required]">
                        <option value=""></option>
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="INACTIVE">INACTIVE</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>DATE HIRED<i class="required">*</i></label>
                      <input type="text" autocomplete="off" class="form-control datepicker" ng-model="data.Employee.dateHired" data-validation-engine="validate[required]">
                    </div>
                  </div> 
                  <div class="col-md-6" >
                    <div class="form-group">
                      <label> EMPLOYEE TYPE <i class="required">*</i></label>
                      <select  class="form-control" ng-model="data.Employee.employmentStatusId" ng-options="opt.id as opt.value for opt in status" data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                    <label>DEPARTMENT <i class="required">*</i></label>
                      <select class="form-control" ng-change="getPosition(data.Employee.departmentId)" ng-model="data.Employee.departmentId" ng-options="opt.id as opt.value for opt in departments" data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6" >
                    <div class="form-group">
                      <label> DESIGNATION/TITLE <i class="required">*</i></label>
                      <input type="text" autocomplete="off" class="form-control" ng-model="data.Employee.designation" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="clearfix"></div><hr>
                  <h3 class="table-top-title"> SALARY </h3>
                  <div class="clearfix"></div>
                  <div class="col-md-6" style="margin-bottom: 5px">
                    <button class="btn btn-sm btn-primary" ng-click="addSalary()"><i class="fa fa-plus"></i>&nbsp;ADD COMPENSATION</button>
                  </div>
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                    <table class="table table-bordered table-striped table-hover">
                      <thead>
                        <tr class="bg-info">
                          <th style="width: 15px;">#</th>
                          <th class="text-center"> EFFECTIVE DATE </th>
                          <th class="text-center"> DAILY RATE </th>
                          <th class="text-center"> ANNUAL SALARY </th>
                          <th class="text-center"> DESCRIPTION </th>
                          <th class="text-center"> NOTE </th>
                          <th style="width: 100px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="sub in data.EmployeeSalary">
                          <td style="width: 15px;"> {{ $index + 1 }} </td>
                          <td class="text-center uppercase">{{ sub.date }}</td>
                          <td class="text-right">{{ sub.daily_rate | number : 2 }}</td>
                          <td class="text-right">{{ sub.annual_salary | number : 2 }}</td>
                          <td class="text-left uppercase">{{ sub.description }}</td>
                          <td class="text-left uppercase">{{ sub.note }}</td>
                          <td class="w90px text-center">
                            <div class="btn-group btn-group-xs"></div>
                            <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editSalary($index, sub)"><i class="fa fa-edit"></i></a>
                            <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeSalary(sub)"><i class="fa fa-trash"></i></a>
                          </td>
                        </tr>
                        <tr ng-if="data.EmployeeSalary == ''">
                          <td class="text-center" colspan="7">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="clearfix"></div>
                  <h3 class="table-top-title"> BONUSES </h3>
                  <div class="clearfix"></div>
                  <div class="col-md-6" style="margin-bottom: 5px">
                    <button class="btn btn-sm btn-primary" ng-click="addBonus()"><i class="fa fa-plus"></i>&nbsp;ADD BONUS</button>
                  </div>
                  <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                    <table class="table table-bordered table-striped table-hover">
                      <thead>
                        <tr class="bg-info">
                          <th style="width: 15px;">#</th>
                          <th class="text-center"> EFFECTIVE DATE </th>
                          <th class="text-center"> BONUS TYPE </th>
                          <th class="text-center"> AMOUNT </th>
                          <th class="text-center"> NOTE </th>
                          <th style="width: 100px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="sub in data.EmployeeBonus">
                          <td style="width: 15px;"> {{ $index + 1 }} </td>
                          <td class="text-center uppercase">{{ sub.date }}</td>
                          <td class="text-left uppercase">{{ sub.type }}</td>
                          <td class="text-right">{{ sub.amount | number : 2 }}</td>
                          <td class="text-left uppercase">{{ sub.note }}</td>
                          <td class="w90px text-center">
                            <div class="btn-group btn-group-xs"></div>
                            <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editBonus($index, sub)"><i class="fa fa-edit"></i></a>
                            <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeBonus(sub)"><i class="fa fa-trash"></i></a>
                          </td>
                        </tr>
                        <tr ng-if="data.EmployeeBonus == ''">
                          <td class="text-center" colspan="6">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
        </div> 

        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="pull-right btn btn-group btn-sm">
            <!-- <button class="btn btn-danger btn-sm btn-min" ng-click="cancel()">CANCEL</button> -->
            <button class="btn btn-primary btn-sm btn-min" ng-if="data.Employee.flag == 1" ng-click="update()"><i class="fa fa-save"></i> REQUEST CHANGES </button>
            <button class="btn btn-warning btn-sm btn-min"  ng-if="data.Employee.flag == 0" ng-click="update()"><i class="fa fa-edit"></i> REQUEST ENABLE </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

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
      reader.onload = function (e) {
          $('.employeeImage')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius"," 3px")
          .css("margin-bottom"," 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<script>
  function readURL1(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
          $('.employeeSignature')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius"," 3px")
          .css("margin-bottom"," 5px");
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
<script>
  function readURL2(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
          $('.employeeMark')
          .attr('src', e.target.result)
          .width(147)
          .height(127)
          .css("border-radius"," 3px")
          .css("margin-bottom"," 5px");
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
 #select-department, #select-position, #select-type, #select-category,
 #select-status, #select-rate, #select-gender
 {
  display: block !important;
  height: 0px;
  visibility: hidden;
  border: none;
 }

input[type=checkbox] {
    transform: scale(1.5);
}
</style>
<!-- <script>
    const fields = document.querySelectorAll('input, select');

    fields.forEach(field => {
        field.disabled = true;
    });
</script> -->


