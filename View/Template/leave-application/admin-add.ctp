<?php if (hasAccess('leave application approval/add', $currentUser)): ?>
  <style>
    .cs-form-header {
      background: #f5f5f5;
      border: 1px solid #000;
      padding: 10px;
      margin-bottom: 20px;
      position: relative;
    }

    .cs-form-header .row {
      position: relative;
    }

    .cs-form-logo-container {
      position: absolute;
      left: 29%;
      top: 50%;
      transform: translate(-50%, -50%);
      z-index: 1;
      pointer-events: none;
    }

    .cs-form-logo {
      max-width: 145px;
      width: 100%;
      height: auto;
      display: block;
    }

    .cs-form-header-content {
      position: relative;
      z-index: 2;
    }

    .cs-form-title {
      font-size: 18px;
      font-weight: bold;
      text-align: center;
      margin: 10px 0;
    }

    .cs-form-appleave {
      font-size: 50px;
      font-weight: bold;
      text-align: center;
      margin: 10px 0;
    }

    .cs-form-municipality {
      font-family: 'Cinzel', serif;
      font-weight: bold;
      text-align: center;
      margin: 10px 0;
      font-size: 22px;
    }

    .cs-form-republic {
      font-family: "Old English Text MT", "Goudy Text", serif;
      font-weight: bold;
      text-align: center;
      margin: 10px 0;
      font-size: 18px;
    }

    .cs-form-province {
      font-family: "Old English Text MT", "Goudy Text", serif;
      font-weight: bold;
      text-align: center;
      margin: 10px 0;
      font-size: 18px;
    }

    .cs-section-title {
      background: #e8e8e8;
      border: 1px solid #000;
      padding: 5px 10px;
      font-weight: bold;
      margin-top: 15px;
    }

    .cs-form-row {
      border: 1px solid #000;
      border-top: none;
      padding: 8px;
    }

    .cs-form-row:first-of-type {
      border-top: 1px solid #000;
    }

    .cs-label {
      font-weight: bold;
      display: inline-block;
      margin-bottom: 3px;
    }

    .cs-checkbox-group {
      display: inline-block;
      margin-right: 15px;
    }

    .cs-checkbox-label {
      margin-left: 5px;
      font-weight: normal;
    }

    .form-section {
      border: 1px solid #000;
      padding: 15px;
      margin-bottom: 15px;
    }

    .inline-field {
      display: inline-block;
      margin-right: 20px;
    }

    .underline-input {
      border: none;
      border-bottom: 1px solid #000;
      background: transparent;
      width: 100%;
    }

    .two-column {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    /* Tablet */
    @media (max-width: 992px) {
      .cs-form-logo {
        max-width: 120px;
      }

      .cs-form-municipality {
        font-size: 18px;
      }

      .cs-form-republic,
      .cs-form-province {
        font-size: 16px;
      }
    }

    /* Tablet - Stack Layout */
    @media (max-width: 768px) {
      .cs-form-header {
        padding: 15px 10px;
      }

      .cs-form-header .row {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center !important;
      }

      .cs-form-header .col-md-3,
      .cs-form-header .col-md-6 {
        width: 100%;
        text-align: center !important;
        margin-bottom: 10px;
      }

      .cs-form-logo-container {
        position: static;
        transform: none;
        margin: 15px 0;
      }

      .cs-form-logo {
        max-width: 100px;
        margin: 0 auto;
      }

      .cs-form-appleave {
        font-size: 36px;
      }
    }

    /* Mobile */
    @media (max-width: 480px) {
      .cs-form-header {
        padding: 10px 5px;
      }

      .cs-form-logo {
        max-width: 80px;
      }

      .cs-form-municipality {
        font-size: 16px;
      }

      .cs-form-republic,
      .cs-form-province {
        font-size: 14px;
        margin: 5px 0;
      }

      .cs-form-appleave {
        font-size: 28px;
      }

      .cs-form-header small {
        font-size: 10px;
      }
    }

    /* Extra small screens */
    @media (max-width: 360px) {
      .cs-form-logo {
        max-width: 70px;
      }

      .cs-form-municipality {
        font-size: 14px;
      }

      .cs-form-republic,
      .cs-form-province {
        font-size: 12px;
      }

      .cs-form-appleave {
        font-size: 24px;
      }
    }
  </style>

  <div class="panel panel-primary">
    <div class="panel-heading"><i class="fa fa-file-text-o"></i> APPLICATION FOR LEAVE (Civil Service Form No. 6 - Revised 2020)</div>
    <div class="panel-body">
      <div class="col-md-12">

        <!-- HEADER SECTION -->
        <div class="cs-form-header">
          <div class="cs-form-header-content">
            <div class="row align-items-center">
              <div class="col-md-3 text-left">
                <small>Civil Service Form No. 6</small><br>
                <small>Revised 2020</small>
              </div>
              <div class="col-md-6 text-center">
                <div class="cs-form-republic">Republic of the Philippines</div>
                <div class="cs-form-province">Province of Palawan</div>
                <div class="cs-form-municipality">MUNICIPALITY OF QUEZON</div>
              </div>
              <div class="col-md-3 text-right">
                <small>ANNEX A</small><br>
                <small>Stamp of Date of Receipt</small>
              </div>
            </div>
          </div>
       
            <img src="assets/img/quezonlogo.png" alt="Municipality Logo" class="cs-form-logo" style="position: absolute; left: 350px; top: 50%; transform: translateY(-50%); max-width: 190px; height: auto;">
       


          <!-- Logo - Centered and Behind Text -->

        </div>

        <div class="cs-form-row" style="border-top: 1px solid #000; display: inline-block; width: 100%; padding-top: 5px;">
          <div class="cs-form-appleave" style="margin-top: 15px;">APPLICATION FOR LEAVE</div>
        </div>
        <form id="form">




          <div class="cs-form-row">
            <!-- <label class="cs-label">2. NAME <i class="required">*</i></label> -->

            <!-- Employee Search -->
            <div class="row" style="margin-bottom: 10px;">
              <div class="col-md-6">
                <label style="font-size:10px;color:gray;">Search Employee - Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
              </div>
              <div class="col-md-6">
                <label style="font-size:10px;">Selected Employee</label>
                <table class="table table-bordered" style="margin-bottom: 0;">
                  <tr>
                    <td style="{{ data.LeaveApplication.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.LeaveApplication.employee_name }}</td>
                    <td style="{{ data.LeaveApplication.employee_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.LeaveApplication.employee_name == undefined">
                      <button class="btn btn-xs btn-sm btn-danger" ng-click="data.LeaveApplication.employee_name = null; data.LeaveApplication.employee_id = null; data.LeaveApplication.last_name = null; data.LeaveApplication.first_name = null; data.LeaveApplication.middle_name = null; data.LeaveApplication.position = null; data.LeaveApplication.emp_num = null;"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>
                </table>
              </div>
            </div>


            <!-- Employee Information Display -->
            <div class="row" style="margin-top: 10px;">
              <div class="col-md-12">
                <table class="table table-bordered table-condensed">
                  <tbody>
                    <tr>
                      <th style="width: 20%">EMPLOYEE NUMBER</th>
                      <td class="uppercase">{{ data.LeaveApplication.emp_num }}</td>
                    </tr>
                    <tr>
                      <th>POSITION</th>
                      <td class="uppercase">{{ data.LeaveApplication.position }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- 1. OFFICE/DEPARTMENT -->
            <!-- <div class="cs-form-row"> -->
            <!-- <div style="border-top: 1px solid #000; display: inline-block; width: 100%; padding-top: 5px;"> -->
            <div class="row">
              <div class="col-md-3">
                <label class="cs-label">1. OFFICE/DEPARTMENT</label>
                <input type="text" class="form-control" ng-model="data.LeaveApplication.office" readonly data-validation-engine="validate[required] ">

              </div>

              <div class="col-md-3">
                <label class="cs-label">2. LAST NAME <i class="required">*</i></label>
                <!-- <label style="font-size: 10px;">Last</label> -->
                <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.last_name" ng-value="data.LeaveApplication.last_name || (data.LeaveApplication.employee_name ? data.LeaveApplication.employee_name.split(',')[0] : '')" placeholder="Last Name" readonly  data-validation-engine="validate[required] ">
              </div>
              <div class="col-md-3">
                <label style="font-size: 10px;">First</label>
                <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.first_name" ng-value="data.LeaveApplication.first_name || (data.LeaveApplication.employee_name ? data.LeaveApplication.employee_name.split(',')[1] : '')" placeholder="First Name"readonly data-validation-engine="validate[required] readonly">
              </div>
              <div class="col-md-3">
                <label style="font-size: 10px;">Middle</label>
                <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.middle_name" placeholder="Middle Name" readonly="">
              </div>
              <!-- <div class="col-md-8"> -->
              <!-- Spacer for layout -->
              <!-- </div> -->
            </div>
            <!-- </div>   -->
            <!-- </div> -->
            <!-- <div class="cs-form-row"> -->
            <div class="row">
              <div class="col-md-4">
                <label class="cs-label">3. DATE OF FILING <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.LeaveApplication.date_filed" data-validation-engine="validate[required]">
              </div>
              <div class="col-md-4">
                <label class="cs-label">4. POSITION <i class="required">*</i></label>
                <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.position" data-validation-engine="validate[required]" readonly="">
              </div>
              <div class="col-md-4">
                <label class="cs-label">5. SALARY</label>
                <input type="text" class="form-control" ng-model="data.LeaveApplication.salary">
              </div>
            </div>
            <!-- </div>           -->

            <div class="row">
              <!-- <div class="col-md-4">
              <label style="font-size: 10px;">Last</label>
              <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.last_name" placeholder="Last Name" data-validation-engine="validate[required]" readonly="">
            </div>
            <div class="col-md-4">
              <label style="font-size: 10px;">First</label>
              <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.first_name" placeholder="First Name" data-validation-engine="validate[required]" readonly="">
            </div>
            <div class="col-md-4">
              <label style="font-size: 10px;">Middle</label>
              <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.middle_name" placeholder="Middle Name" readonly="">
            </div> -->
            </div>


          </div>

          <!-- 3. DATE OF FILING -->
          <!-- <div class="cs-form-row">
          <div class="row">
            <div class="col-md-4">
              <label class="cs-label">3. DATE OF FILING <i class="required">*</i></label>
              <input type="text" class="form-control datepicker" ng-model="data.LeaveApplication.date_filed" data-validation-engine="validate[required]">
            </div>
            <div class="col-md-4">
              <label class="cs-label">4. POSITION <i class="required">*</i></label>
              <input type="text" class="form-control uppercase" ng-model="data.LeaveApplication.position" data-validation-engine="validate[required]" readonly="">
            </div>
            <div class="col-md-4">
              <label class="cs-label">5. SALARY</label>
              <input type="text" class="form-control" ng-model="data.LeaveApplication.salary">
            </div>
          </div>
        </div> -->

          <!-- SECTION 6: DETAILS OF APPLICATION -->
          <div class="cs-section-title" style="text-align: center;">6. DETAILS OF APPLICATION</div>

          <div class="cs-form-row">
            <div class="row">
              <!-- 6.A) TYPE OF LEAVE -->
              <div class="col-md-6" style="border-right: 1px solid #000; min-height: 600px;">
                <label class="cs-label">6.A TYPE OF LEAVE TO BE AVAILED OF <i class="required">*</i></label>

                <!-- Dynamic Leave Types from Database -->
                <div style="margin-top: 10px;">
                  <div ng-repeat="opt in type_of_leaves" style="margin-bottom: 5px;">
                    <label class="cs-checkbox-group">
                      <input icheck type="radio" name="leave_type" ng-model="data.LeaveApplication.reason_id" value="{{opt.id}}" ng-change="getType(data.LeaveApplication.reason_id)">
                      <span class="cs-checkbox-label uppercase">{{ opt.value }}</span>

                    </label>
                  </div>
                </div>
                <!-- REASON/DETAILS commented out and replaced by attachment upload -->
                <div style="margin-top: 10px;" ng-show="(type_of_leaves | filter:{id: data.LeaveApplication.reason_id})[0] && ((type_of_leaves | filter:{id: data.LeaveApplication.reason_id})[0].value || '').toLowerCase().indexOf('sick') !== -1">
                  <label class="cs-label">ATTACHMENT / MEDICAL DOCUMENT</label>
                  <div class="cs-value" style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px; min-height: 60px;">
                    <div ng-if="data.LeaveApplication.attachment">
                      <a ng-href="<?php echo $this->request->webroot; ?>{{ data.LeaveApplication.attachment }}" target="_blank">Download attachment</a>
                    </div>
                    <div ng-if="!data.LeaveApplication.attachment">No attachment uploaded.</div>

                    <div style="margin-top:10px;">
                     <input type="file" class="form-control" name="leave_attachment" onchange="angular.element(this).scope().fileChanged(this); angular.element(this).scope().$apply();" file-model="leaveAttachmentFile" />
                      <input type="hidden" ng-model="data.LeaveApplication.attachment">
                    </div>
                  </div>
                </div>

                <!-- <div style="margin-top: 10px;">
                  <label class="cs-label">REASON/DETAILS <i class="required">*</i></label>
                  <textarea class="form-control" rows="3" ng-model="data.LeaveApplication.other_reason" placeholder="Indicate reason/details here" data-validation-engine="validate[required]"></textarea>
                </div>   -->
              </div>

              <!-- 6.B) DETAILS OF LEAVE -->
              <div class="col-md-6" style="min-height: 450px;">
                <label class="cs-label">6.B) DETAILS OF LEAVE</label>

                <!-- For Vacation/Special Privilege Leave -->

                <div style="margin-top: 10px;">
                  <em>In case of Vacation/Special Privilege Leave:</em>

                  <div style="margin-left: 20px; margin-top: 5px; display: flex; flex-direction: column; gap: 8px;">

                    <!-- Option 1: Within the Philippines -->
                    <label class="cs-checkbox-group" style="display: flex; align-items: center; gap: 8px;">
                      <input icheck type="radio"
                        name="vacation_location"
                        ng-model="data.LeaveApplication.vacation_location"
                        value="Within the Philippines"
                        ng-change="changeVacationLocation()">
                      <span class="cs-checkbox-label">Within the Philippines</span>
                      <input type="text"
                        class="form-control"
                        ng-model="data.LeaveApplication.vacation_location_specify"
                        placeholder=""
                        style="flex: 1;"
                        ng-disabled="data.LeaveApplication.vacation_location !== 'Within the Philippines'">
                    </label>

                    <!-- Option 2: Abroad -->
                    <label class="cs-checkbox-group" style="display: flex; align-items: center; gap: 8px;">
                      <input icheck type="radio"
                        name="vacation_location"
                        ng-model="data.LeaveApplication.vacation_location"
                        value="Abroad"
                        ng-change="changeVacationLocation()">
                      <span class="cs-checkbox-label">Abroad (Specify):</span>
                      <input type="text"
                        class="form-control"
                        ng-model="data.LeaveApplication.vacation_abroad"
                        placeholder=""
                        style="flex: 1;"
                        ng-disabled="data.LeaveApplication.vacation_location !== 'Abroad'">
                    </label>

                  </div>
                </div>



                <!-- <div style="margin-top: 10px;">
                <em>In case of Vacation/Special Privilege Leave:</em>
                <div style="margin-left: 20px; margin-top: 5px;">
                  <label class="cs-checkbox-group">
                    <input icheck type="radio" name="vacation_location" ng-model="data.LeaveApplication.vacation_location" value="Within the Philippines">
                    <span class="cs-checkbox-label">Within the Philippines</span>
                    <input type="text" class="form-control" ng-model="data.LeaveApplication.vacation_location_specify" placeholder="Specify location" style="margin-top: 5px;">
                  </label>
                  
                  
                  <label class="cs-checkbox-group" style="margin-top: 5px;">
                    <input icheck type="radio" name="vacation_location" ng-model="data.LeaveApplication.vacation_location" value="Abroad">
                    <span class="cs-checkbox-label">Abroad (Specify):</span>
                    <input type="text" class="form-control" ng-model="data.LeaveApplication.vacation_abroad" placeholder="Specify country" style="margin-top: 5px;">
                  </label>
                  
                </div>
              </div> -->
                <!-- For Sick Leave -->
                <div style="margin-top: 15px;">
                  <em>In case of Sick Leave:</em>
                  <div style="margin-left: 20px; margin-top: 5px; display: flex; flex-direction: column; gap: 8px;">

                    <label class="cs-checkbox-group" style="display: flex; align-items: center; gap: 8px;">
                      <input icheck type="radio" name="sick_location"
                        ng-model="data.LeaveApplication.sick_location"
                        value="In Hospital">
                      <span class="cs-checkbox-label">In Hospital (Specify Illness)</span>
                      <input type="text" class="form-control"
                        ng-model="data.LeaveApplication.sick_hospital_illness"
                        placeholder=""
                        style="flex: 1;"
                        ng-disabled="data.LeaveApplication.sick_location !== 'In Hospital'">
                    </label>

                    <label class="cs-checkbox-group" style="display: flex; align-items: center; gap: 8px;">
                      <input icheck type="radio" name="sick_location"
                        ng-model="data.LeaveApplication.sick_location"
                        value="Out Patient">
                      <span class="cs-checkbox-label">Out Patient (Specify Illness)</span>
                      <input type="text" class="form-control"
                        ng-model="data.LeaveApplication.sick_outpatient_illness"
                        placeholder=""
                        style="flex: 1;"
                        ng-disabled="data.LeaveApplication.sick_location !== 'Out Patient'">
                    </label>

                  </div>
                </div>

                <!-- For Sick Leave -->
                <!-- <div style="margin-top: 15px;">
                <em>In case of Sick Leave:</em>
                <div style="margin-left: 20px; margin-top: 5px;">
                  <label class="cs-checkbox-group">
                    <input icheck type="radio" name="sick_location" ng-model="data.LeaveApplication.sick_location" value="In Hospital">
                    <span class="cs-checkbox-label">In Hospital (Specify Illness)</span>
                  </label>
                  <input type="text" class="form-control" ng-model="data.LeaveApplication.sick_hospital_illness" placeholder="Specify illness" style="margin-top: 5px;">
                  
                  <label class="cs-checkbox-group" style="margin-top: 5px;">
                    <input icheck type="radio" name="sick_location" ng-model="data.LeaveApplication.sick_location" value="Out Patient">
                    <span class="cs-checkbox-label">Out Patient (Specify Illness)</span>
                  </label>
                  <input type="text" class="form-control" ng-model="data.LeaveApplication.sick_outpatient_illness" placeholder="Specify illness" style="margin-top: 5px;">
                </div>
              </div> -->

                <!-- For Special Leave Benefits for Women -->
                <div style="margin-top: 15px;">
                  <em>In case of Special Leave Benefits for Women:</em>
                  <div style="margin-left: 20px; margin-top: 5px;">
                    <input type="text" class="form-control" ng-model="data.LeaveApplication.women_special_illness" placeholder="Specify Illness">
                  </div>
                </div>

                <!-- For Study Leave -->
                <div style="margin-top: 15px;">
                  <em>In case of Study Leave:</em>
                  <div style="margin-left: 20px; margin-top: 5px;">
                    <label class="cs-checkbox-group">
                      <input icheck type="checkbox" ng-model="data.LeaveApplication.study_masters">
                      <span class="cs-checkbox-label">Completion of Master's Degree</span>
                    </label>

                    <label class="cs-checkbox-group" style="display: block;">
                      <input icheck type="checkbox" ng-model="data.LeaveApplication.study_bar_board">
                      <span class="cs-checkbox-label">BAR/Board Examination Review</span>
                    </label>
                  </div>
                </div>

                <!-- Other Purpose -->
                <div style="margin-top: 15px;">
                  <em>Other purpose:</em>
                  <div style="margin-left: 20px; margin-top: 5px;">
                    <label class="cs-checkbox-group">
                      <input icheck type="checkbox" ng-model="data.LeaveApplication.other_monetization">
                      <span class="cs-checkbox-label">Monetization of Leave Credits</span>
                    </label>

                    <label class="cs-checkbox-group" style="display: block;">
                      <input icheck type="checkbox" ng-model="data.LeaveApplication.other_terminal">
                      <span class="cs-checkbox-label">Terminal Leave</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 6.C) NUMBER OF WORKING DAYS APPLIED FOR -->
          <div class="cs-form-row">
            <div class="row">
              <div class="col-md-6" style="border-right: 1px solid #000;">
                <label class="cs-label">6.C) NUMBER OF WORKING DAYS APPLIED FOR <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.LeaveApplication.no_of_days" ng-change="computeDate()" placeholder="Enter number of days" data-validation-engine="validate[required]">

                <div style="margin-top: 10px;">
                  <label class="cs-label">INCLUSIVE DATES</label>
                  <div class="row">
                    <div class="col-md-6">
                      <input type="text" class="form-control datepicker" ng-model="data.LeaveApplication.date_from" ng-change="computeDate()" placeholder="From" data-validation-engine="validate[required]">
                    </div>
                    <div class="col-md-6">
                      <input type="text" class="form-control datepicker" ng-model="data.LeaveApplication.date_to" placeholder="To" data-validation-engine="validate[required]" disabled="">
                    </div>
                  </div>
                </div>
              </div>

              <!-- 6.D) COMMUTATION -->
              <div class="col-md-6">
                <label class="cs-label">6.D) COMMUTATION</label>
                <div style="margin-top: 10px;">
                  <label class="cs-checkbox-group">
                    <input icheck type="radio" name="commutation" ng-model="data.LeaveApplication.commutation" value="Not Requested">
                    <span class="cs-checkbox-label">Not Requested</span>
                  </label>

                  <label class="cs-checkbox-group" style="display: block; margin-top: 5px;">
                    <input icheck type="radio" name="commutation" ng-model="data.LeaveApplication.commutation" value="Requested">
                    <span class="cs-checkbox-label">Requested</span>
                  </label>
                </div>

                <div style="margin-top: 50px; text-align: center;">
                  <div style="border-top: 1px solid #000; display: inline-block; width: 70%; margin-top: 30px;">
                    <small>(Signature of Applicant)</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- <div class="cs-section-title" style="text-align: center;">7. DETAILS OF ACTION ON APPLICATION</div>
      
        <div class="cs-section-title" ng-show="data.status == 4 || data.status == 3 || data.status == 2 || data.status == 1">7. DETAILS OF ACTION ON APPLICATION</div>
        
        <div class="cs-form-row">
          <div class="row"> 
        
             <div class="col-md-6" style="border-right: 1px solid #000;">
              <label class="cs-label">7.A) CERTIFICATION OF LEAVE CREDITS</label>
              <div style="margin-top: 10px;">
                <label style="font-size: 11px;">As of __________________</label>
                <table class="table table-bordered table-condensed" style="margin-top: 5px;">
                  <thead>
                    <tr>
                      <th></th>
                      <th class="text-center">Vacation Leave</th>
                      <th class="text-center">Sick Leave</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><strong>Total Earned</strong></td>
                      <td><input type="text" class="form-control input-sm" ng-model="data.LeaveApplication.vacation_earned"></td>
                      <td><input type="text" class="form-control input-sm" ng-model="data.LeaveApplication.sick_earned"></td>
                    </tr>
                    <tr>
                      <td><strong>Less this application</strong></td>
                      <td><input type="text" class="form-control input-sm" ng-model="data.LeaveApplication.vacation_less"></td>
                      <td><input type="text" class="form-control input-sm" ng-model="data.LeaveApplication.sick_less"></td>
                    </tr>
                    <tr>
                      <td><strong>Balance</strong></td>
                      <td><input type="text" class="form-control input-sm" ng-model="data.LeaveApplication.vacation_balance"></td>
                      <td><input type="text" class="form-control input-sm" ng-model="data.LeaveApplication.sick_balance"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <div style="text-align: center; margin-top: 20px;">
                <div style="display: inline-block; width: 70%;"><br><br>
                  <div style="border-top: 1px solid #000; padding-top: 5px;">

                  </div>
                </div>
                <div style="margin-top: 10px;">
                  <small>(Authorized Official)</small>
                </div>
              </div>
            </div> 


             <div class="col-md-6">
              <label class="cs-label">7.B) RECOMMENDATION</label>
              <div style="margin-top: 10px;">
                <label class="cs-checkbox-group">
                  <input icheck type="radio" name="recommendation" ng-model="data.LeaveApplication.recommendation" value="For approval">
                  <span class="cs-checkbox-label">For approval</span>
                </label>
                
                <label class="cs-checkbox-group" style="display: block; margin-top: 5px;">
                  <input icheck type="radio" name="recommendation" ng-model="data.LeaveApplication.recommendation" value="For disapproval">
                  <span class="cs-checkbox-label">For disapproval due to</span>
                </label>
                <textarea class="form-control" ng-model="data.LeaveApplication.disapproval_reason" rows="3" placeholder="Specify reason for disapproval" style="margin-top: 5px;"></textarea>
              </div>
              
              <div style="text-align: center; margin-top: 20px;"><br><br>
                <div style="border-top: 1px solid #000; display: inline-block; width: 70%; margin-top: 30px; padding-top: 5px;">
                  <small>(Authorized Official)</small>
                </div>
              </div>
            </div>
          </div>
        </div> 


        <div class="cs-form-row">
          <div class="row">
            <div class="col-md-6" style="border-right: 1px solid #000;">
              <label class="cs-label">7.C) APPROVED FOR:</label>
              <div style="margin-top: 10px;">
                <div class="row">
                  <div class="col-md-12">
                    <input type="text" class="form-control" ng-model="data.LeaveApplication.days_with_pay" placeholder="_____________ Days with Pay">
                  </div>
                </div>
                <div class="row" style="margin-top: 5px;">
                  <div class="col-md-12">
                    <input type="text" class="form-control" ng-model="data.LeaveApplication.days_without_pay" placeholder="_____________ Days without Pay">
                  </div>
                </div>
                <div class="row" style="margin-top: 5px;">
                  <div class="col-md-12">
                    <input type="text" class="form-control" ng-model="data.LeaveApplication.others_specify" placeholder="_____________ Others (Specify)">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="cs-label">7.D) DISAPPROVED TO:</label>
              <div style="margin-top: 10px;">
                <textarea class="form-control" ng-model="data.LeaveApplication.disapproved_reason_final" rows="4" placeholder="Specify reason"></textarea>
              </div>
            </div>
          </div>
        </div> 


        <div class="cs-form-row">
          <div style="text-align: center; padding: 20px 0;"><br><br><br>
            <div style="border-top: 1px solid #000; display: inline-block; width: 50%; padding-top: 5px;">
    
              
              <small>(Authorized Official)</small> 
            </div>
          </div>
        </div>  -->

          <input type="hidden" ng-model="data.LeaveApplication.reference">
          <input type="hidden" ng-model="data.LeaveApplication.employee_id">
          <input type="hidden" ng-model="data.LeaveApplication.employee_name">
          <input type="hidden" ng-model="data.LeaveApplication.last_name">
          <input type="hidden" ng-model="data.LeaveApplication.first_name">
          <input type="hidden" ng-model="data.LeaveApplication.middle_name">
          <input type="hidden" ng-model="data.LeaveApplication.emp_num">
          <input type="hidden" ng-model="data.LeaveApplication.reason_id">
          <input type="hidden" ng-model="data.LeaveApplication.other_reason">
          <input type="hidden" ng-model="data.LeaveApplication.half_day">
          <input type="hidden" ng-model="data.LeaveApplication.date_halfday">
          <input type="hidden" ng-model="data.LeaveApplication.period">
          <input type="hidden" ng-model="data.LeaveApplication.salary">


          <div class="clearfix"></div>
          <hr>
          <div ng-show="data.LeaveApplication.reason_id == 32">
            <!-- SECTION II: FOR CHILD'S FATHER/ALTERNATE CAREGIVER -->
            <div class="section">
              <div class="section-title">II. FOR CHILD'S FATHER/ALTERNATE CAREGIVER</div>

              <div class="form-row">
                <div class="form-group">
                  <label>Name <span class="note">(Last Name, First Name, Name Extension, if any, and Middle Name)</span></label>
                  <input type="text" name="caregiverName" class="form-control" ng-model="data.LeaveApplication.caregiver.caregiver_name">
                </div>
                <div class="form-group">
                  <label>Position</label>
                  <input type="text" name="caregiverPosition" class="form-control" ng-model="data.LeaveApplication.caregiver.caregiver_position">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Home Address</label>
                  <textarea name="caregiverHomeAddress" rows="2" class="form-control" ng-model="data.LeaveApplication.caregiver.home_address"></textarea>
                </div>
                <div class="form-group">
                  <label>Agency and Address</label>
                  <textarea name="caregiverAgency" rows="2" class="form-control" ng-model="data.LeaveApplication.caregiver.agency_address"></textarea>
                </div>
              </div>

              <div class="form-group">
                <label>Contact Details <span class="note">(Phone number and e-mail address)</span></label>
                <input type="text" name="caregiverContact" class="form-control" ng-model="data.LeaveApplication.caregiver.contact_details">
              </div>

              <div class="checkbox-group">
                <label style="margin-bottom: 10px;">Relationship to the Female Employee <span class="note">(Please mark the box with "x")</span></label>

                <div class="checkbox-item">
                  <input type="radio" name="relationship" id="father" class="form-control" ng-model="data.LeaveApplication.caregiver.relationship" value="1">
                  <label for="father">Child's father</label>
                </div>

                <div class="checkbox-item">
                  <input type="radio" name="relationship" id="alternate" class="form-control" ng-model="data.LeaveApplication.caregiver.relationship" value="2">
                  <label for="alternate">Alternate caregiver</label>
                </div>

                <div class="indent">
                  <div class="checkbox-item">
                    <input type="checkbox" icheck id="relative" class="form-control" ng-model="data.LeaveApplication.caregiver.is_relative" value="3">
                    <label for="relative">Relative within fourth degree of consanguinity</label>
                  </div>
                  <div class="indent">
                    <label>(Specify: <input type="text" style="width: 200px; display: inline;" class="form-control" ng-model="data.LeaveApplication.caregiver.specify">)</label>
                  </div>

                  <div class="checkbox-item">
                    <input type="checkbox" icheck id="partner" class="form-control" ng-model="data.LeaveApplication.caregiver.current_partner" value="4">
                    <label for="partner">Current partner sharing the same household</label>
                  </div>
                </div>

                <div class="highlight-box" style="margin-top: 10px;">
                  I accept the allocated
                  <input type="text" min="1" max="7" style="width: 50px;" class="form-control" ng-model="data.LeaveApplication.caregiver.accepted_days">
                  days of the 105-days maternity leave from the abovementioned female employee and I/we submit the attached proof of our relationship. It is understood that the allocated maternity leave is for the care of our/her newborn child.
                </div>
              </div>

              <!-- <div class="signature-row">
                <div class="form-group">
                  <input type="text" class="form-control">
                  <div class="signature-label">SIGNATURE OVER PRINTED NAME</div>
                </div>
                <div class="form-group">
                  <input type="text" class="form-control datepicker">
                  <div class="signature-label">DATE</div>
                </div>
              </div> -->

              <div class="proof-section">
                <label style="margin-bottom: 10px;">Proof of Relationship <span class="note">(Please mark the box with "x" and attach a photocopy of the document)</span></label>

                <div class="grid-4">
                  <div class="checkbox-item">
                    <input type="radio" name="proof" id="birth" class="form-control" ng-model="data.LeaveApplication.caregiver.proof_of_relationship" value="1">
                    <label for="birth">Child's Birth Certificate</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="radio" name="proof" id="marriage" class="form-control" ng-model="data.LeaveApplication.caregiver.proof_of_relationship" value="2">
                    <label for="marriage">Marriage Certificate</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="radio" name="proof" id="barangay" class="form-control" ng-model="data.LeaveApplication.caregiver.proof_of_relationship" value="3">
                    <label for="barangay">Barangay Certificate</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="radio" name="proof" id="other" class="form-control" ng-model="data.LeaveApplication.caregiver.proof_of_relationship" value="4">
                    <label for="other">Other (pls. specify)</label>
                  </div>
                </div>
                <div class="note-text">*that can prove filial relationship</div>
              </div>
            </div>

            <!-- SECTION III: FOR HRMO AND HEAD OF OFFICE -->
            <div class="section">
              <div class="section-title">III. FOR THE HRMO AND THE HEAD OF OFFICE/AUTHORIZED OFFICIAL</div>

              <div style="margin-bottom: 15px;">
                <p style="font-size: 11px; margin-bottom: 8px;">
                  I certify that Mr./Mrs. <input type="text" style="width: 250px; display: inline;" class="form-control" ng-model="data.LeaveApplication.caregiver.authorize"> has a notarized leave.
                </p>
                <p style="font-size: 11px; margin-bottom: 8px;">
                  Advise of <input type="text" style="width: 80px; display: inline;" class="form-control"> days. Furthermore, I have reviewed and evaluated the attached supporting documents and I find the herein allocated leave as:
                </p>
                <div style="margin-left: 20px;">
                  <div class="checkbox-item">
                    <input type="radio" name="notorize" id="notarized" class="form-control" ng-model="data.LeaveApplication.caregiver.is_notarized" value="1">
                    <label for="notarized">Notarized</label>
                  </div>
                  <div class="checkbox-item">
                    <input type="radio" name="notorize" id="not-notarized" class="form-control" ng-model="data.LeaveApplication.caregiver.is_not_notarized" value="2">
                    <label for="not-notarized">Not Notarized</label>
                  </div>
                </div>
              </div>
              <!-- 
              <div class="signature-row">
                <div class="form-group">
                  <input type="text" class="form-control">
                  <div class="signature-label">SIGNATURE OVER PRINTED NAME<br>HRMO</div>
                </div>
                <div class="form-group">
                  <input type="text"  class="form-control datepicker">  
                  <div class="signature-label">DATE</div>
                </div>
              </div> -->


            </div>
          </div>

        </form>

        <div class="clearfix"></div>
        <hr>
        <div class="row">
          <div class="col-md-2 pull-right">
            <button class="btn btn-primary btn-sm btn-block" ng-click="save()">SAVE</button>
          </div>
          <div class="col-md-2 pull-right">
            <button class="btn btn-default btn-sm btn-block" ng-click="printForm()"><i class="fa fa-print"></i> PRINT</button>
          </div>
        </div>
      </div>
    </div>


  </div>


  <style>
    .section {
      border-bottom: 2px solid #000;
      padding: 15px;
    }

    .section:last-child {
      border-bottom: none;
    }

    .section-title {
      font-weight: bold;
      font-size: 14px;
      margin-bottom: 10px;
      padding: 5px;
      background-color: #e0e0e0;
      border: 1px solid #000;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 10px;
    }

    .form-group {
      margin-bottom: 10px;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    label {
      display: block;
      font-size: 11px;
      font-weight: bold;
      margin-bottom: 3px;
      text-transform: uppercase;
    }

    label .note {
      font-weight: normal;
      font-style: italic;
      text-transform: none;
      font-size: 9px;
    }

    input[type="text"],
    input[type="date"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 6px;
      border: 1px solid #000;
      font-size: 12px;
      font-family: Arial, sans-serif;
    }

    textarea {
      resize: vertical;
      min-height: 50px;
    }

    .checkbox-group {
      border: 1px solid #000;
      padding: 10px;
      margin-bottom: 10px;
    }

    .checkbox-item {
      display: flex;
      align-items: flex-start;
      margin-bottom: 8px;
    }

    .checkbox-item input[type="checkbox"],
    .checkbox-item input[type="radio"] {
      margin-right: 8px;
      margin-top: 2px;
      width: 15px;
      height: 15px;
    }

    .checkbox-item label {
      font-weight: normal;
      text-transform: none;
      font-size: 11px;
      margin-bottom: 0;
    }

    .indent {
      margin-left: 25px;
    }

    .highlight-box {
      background-color: #fffacd;
      border: 1px solid #000;
      padding: 10px;
      margin: 10px 0;
      font-size: 11px;
      font-style: italic;
    }

    .highlight-box input[type="text"],
    .highlight-box input[type="number"] {
      display: inline-block;
      width: auto;
      min-width: 50px;
      padding: 2px 5px;
      margin: 0 3px;
    }

    .signature-row {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 15px;
      margin-top: 15px;
    }

    .signature-box {
      border-top: 1px solid #000;
      padding-top: 5px;
    }

    .signature-label {
      font-size: 9px;
      font-weight: bold;
      text-align: center;
      margin-top: 3px;
    }

    .grid-4 {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
    }

    .proof-section {
      border-top: 1px solid #000;
      padding-top: 10px;
      margin-top: 10px;
    }

    .note-text {
      font-size: 9px;
      font-style: italic;
      color: #666;
      margin-top: 5px;
    }

    @media print {
      body {
        background: white;
        padding: 0;
      }

      .container {
        max-width: 100%;
        border: 2px solid #000;
      }
    }

    @media (max-width: 768px) {

      .form-row,
      .signature-row,
      .grid-4 {
        grid-template-columns: 1fr;
      }
    }
  </style>


<?php endif ?>

<!-- SEARCH EMPLOYEE MODAL -->
<div class="modal fade" id="searched-employee-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header primary">
        <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
        <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH RESULT - (keyword: {{ searchTxt }})</h4>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">ID NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="text-center w100px">TYPE</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td class="uppercase text-center">{{ employee.type }}</td>
                  <td>
                    <input icheck type="radio" name="employeeRadio" ng-model="selectedEmployee.id" value="{{employee.id}}" ng-change="selectEmployee(employee)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="5" class="text-center">
                    <ul class="pagination">
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&laquo;&laquo;</a>
                      </li>
                      <li class="prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="pagination-page {{ paginator.page == page.number ? 'active':''}}">
                        <a href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: page.number, search: searchTxt })">{{ page.number }}</a>
                      </li>
                      <li class="nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
                      </li>
                      <li class="pagination-page">
                        <a href="javascript:void(0)" ng-click="searchEmployee({ page: paginator.pageCount, search: searchTxt })">&raquo;&raquo;</a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <sup class="text-primary text-center">Page {{ paginator.page }} out of {{ paginator.pageCount }}</sup>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="confirmEmployee()" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- <div class="modal-footer">
        <div class="btn-group btn-group-sm pull-right btn-min">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div>
      </div> -->
</div>
</div>
</div>