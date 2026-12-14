
<style>
  .cs-form-header {
    background: #f5f5f5;
    border: 1px solid #000;
    padding: 10px;
    margin-bottom: 20px;
  }
  .cs-form-title {
    font-size: 18px;
    font-weight: bold;
    text-align: center;
    margin: 10px 0;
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
  .cs-value {
    display: block;
    padding: 5px 0;
    min-height: 25px;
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
  .status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 3px;
    font-weight: bold;
  }
</style>

  <script>
    // Attach a simple file change handler to expose filename into Angular model
    angular.element(document).ready(function(){
      var scope = angular.element(document).scope();
      if(scope){
        scope.fileChanged = function(input){
          var f = input.files && input.files[0];
          if(f){
            scope.data = scope.data || {};
            scope.data.LeaveApplication = scope.data.LeaveApplication || {};
            scope.data.LeaveApplication.attachment = 'uploads/leave_attachments/' + f.name;
            scope.$apply();
          }
        };
      }
    });
  </script>

<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-file-text-o"></i> VIEW APPLICATION FOR LEAVE (Civil Service Form No. 6 - Revised 2020)</div>
  <div class="panel-body">
    <div class="col-md-12">
      
      <!-- HEADER SECTION -->
      <div class="cs-form-header" style="position: relative;">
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
        <img src="assets/img/quezonlogo.png" alt="Municipality Logo" class="cs-form-logo" style="position: absolute; left: 350px; top: 50%; transform: translateY(-50%); max-width: 190px; height: auto;">
        <div class="cs-form-title" style="margin-top: 15px;">APPLICATION FOR LEAVE</div>
      </div>


      <!-- 1. OFFICE/DEPARTMENT -->
      <div class="cs-form-row">
        <div class="row">
          <div class="col-md-12">
            <label class="cs-label">1. OFFICE/DEPARTMENT</label>
            <div class="cs-value uppercase italic">{{ data.Employee.PlantillaOffice.name || data.LeaveApplication.office_department }}</div>
          </div>
        </div>
      </div>

      <!-- 2. NAME -->
      <div class="cs-form-row">
        <label class="cs-label">2. NAME</label>
        
        <div class="row" style="margin-top: 10px;">
          <div class="col-md-4">
            <label style="font-size: 10px;">Last</label>
            <div class="cs-value uppercase italic">{{ data.LeaveApplication.last_name }}</div>
          </div>
          <div class="col-md-4">
            <label style="font-size: 10px;">First</label>
            <div class="cs-value uppercase italic">{{ data.LeaveApplication.first_name }}</div>
          </div>
          <div class="col-md-4">
            <label style="font-size: 10px;">Middle</label>
            <div class="cs-value uppercase italic">{{ data.LeaveApplication.middle_name }}</div>
          </div>
        </div>
        
        <!-- Employee Information Display -->
        <div class="row" style="margin-top: 10px;">
          <div class="col-md-12">
            <table class="table table-bordered table-condensed">
              <tbody>
                <tr>
                  <th style="width: 20%">EMPLOYEE NUMBER</th>
                  <td class="uppercase italic">{{ data.LeaveApplication.emp_num }}</td>
                </tr>
                <tr>
                  <th>POSITION</th>
                  <td class="uppercase italic">{{ data.Employee.PlantillaPosition.name || data.LeaveApplication.position }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- 3. DATE OF FILING, 4. POSITION, 5. SALARY -->
      <div class="cs-form-row">
        <div class="row">
          <div class="col-md-4">
            <label class="cs-label">3. DATE OF FILING</label>
            <div class="cs-value italic">{{ data.LeaveApplication.date_filed }}</div>
          </div>
          <div class="col-md-4">
            <label class="cs-label">4. POSITION</label>
            <div class="cs-value uppercase italic">{{ data.Employee.PlantillaPosition.name || data.LeaveApplication.position }}</div>
          </div>
          <div class="col-md-4">
            <label class="cs-label">5. SALARY</label>
            <div class="cs-value italic">{{ data.LeaveApplication.salary }}</div>
          </div>
        </div>
      </div>

      <!-- SECTION 6: DETAILS OF APPLICATION -->
      <div class="cs-section-title">6. DETAILS OF APPLICATION</div>
      
      <div class="cs-form-row">
        <div class="row">
          <!-- 6.A) TYPE OF LEAVE -->
          <div class="col-md-6" style="border-right: 1px solid #000; min-height: 600px;">
            <label class="cs-label">6.A TYPE OF LEAVE TO BE AVAILED OF</label>
            
            <!-- Display All Leave Types with Checkbox Indicators -->
            <div style="margin-top: 10px;">
              <div ng-repeat="opt in type_of_leaves" style="margin-bottom: 5px;">
                <label class="cs-checkbox-group">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.reason_id == opt.id">✓</span>
                  </span>
                  <span class="cs-checkbox-label uppercase" ng-class="{'font-weight: bold': data.LeaveApplication.reason_id == opt.id}">{{ opt.value }}</span>
                </label>
              </div>
            </div>
            
            <!-- REASON/DETAILS commented out and replaced by attachment display -->
            <div style="margin-top: 15px;">
              <!-- <label class="cs-label">REASON/DETAILS</label>
              <div class="cs-value" style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px; min-height: 80px;">
                {{ data.LeaveApplication.other_reason }}
              </div> -->

              <label class="cs-label">ATTACHMENT / MEDICAL DOCUMENT</label>
              <div class="cs-value" style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px; min-height: 80px;">
                <div ng-if="data.LeaveApplication.attachment_url || data.LeaveApplication.attachment">
                  <div style="margin-bottom: 8px; display:flex; align-items:center; gap:8px;">
                    <i class="fa fa-file"></i>
                    <a ng-href="<?php echo $this->request->webroot; ?>{{ data.LeaveApplication.attachment_url || data.LeaveApplication.attachment }}" target="_blank">
                      {{ data.LeaveApplication.attachment_name || data.LeaveApplication.attachment }}
                    </a>
                  </div>
                  <div ng-if="((data.LeaveApplication.attachment_url || data.LeaveApplication.attachment || '').toLowerCase().indexOf('.jpg') !== -1 || (data.LeaveApplication.attachment_url || data.LeaveApplication.attachment || '').toLowerCase().indexOf('.jpeg') !== -1 || (data.LeaveApplication.attachment_url || data.LeaveApplication.attachment || '').toLowerCase().indexOf('.png') !== -1 || (data.LeaveApplication.attachment_url || data.LeaveApplication.attachment || '').toLowerCase().indexOf('.gif') !== -1)" style="margin-top: 10px;">
                    <img ng-src="<?php echo $this->request->webroot; ?>{{ data.LeaveApplication.attachment_url || data.LeaveApplication.attachment }}" alt="Attachment Preview" style="max-width: 300px; max-height: 200px; display: block; border: 1px solid #ccc; padding: 4px;" />
                  </div>
                </div>
                <div ng-if="!data.LeaveApplication.attachment_url && !data.LeaveApplication.attachment">No attachment uploaded.</div>
              </div>
            </div>
          </div>

          <!-- 6.B) DETAILS OF LEAVE -->
          <div class="col-md-6" style="min-height: 450px;">
            <label class="cs-label">6.B) DETAILS OF LEAVE</label>
            
            <!-- For Vacation/Special Privilege Leave -->
            <div style="margin-top: 10px;">
              <em>In case of Vacation/Special Privilege Leave:</em>
              <div style="margin-left: 20px; margin-top: 5px;">
                <label class="cs-checkbox-group">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.vacation_location == 'Within the Philippines'">✓</span>
                  </span>
                  <span class="cs-checkbox-label">Within the Philippines</span>
                </label>
                <input type="text" class="form-control" value="{{ data.LeaveApplication.vacation_location_specify }}" placeholder="Specify location" style="margin-top: 5px;" readonly>
                
                <label class="cs-checkbox-group" style="margin-top: 5px;">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.vacation_location == 'Abroad'">✓</span>
                  </span>
                  <span class="cs-checkbox-label">Abroad (Specify):</span>
                </label>
                <input type="text" class="form-control" value="{{ data.LeaveApplication.vacation_abroad }}" placeholder="Specify country" style="margin-top: 5px;" readonly>
              </div>
            </div>
            
            <!-- For Sick Leave -->
            <div style="margin-top: 15px;">
              <em>In case of Sick Leave:</em>
              <div style="margin-left: 20px; margin-top: 5px;">
                <label class="cs-checkbox-group">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.sick_location == 'In Hospital'">✓</span>
                  </span>
                  <span class="cs-checkbox-label">In Hospital (Specify Illness)</span>
                </label>
                <input type="text" class="form-control" value="{{ data.LeaveApplication.sick_hospital_illness }}" placeholder="Specify illness" style="margin-top: 5px;" readonly>
                
                <label class="cs-checkbox-group" style="margin-top: 5px;">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.sick_location == 'Out Patient'">✓</span>
                  </span>
                  <span class="cs-checkbox-label">Out Patient (Specify Illness)</span>
                </label>
                <input type="text" class="form-control" value="{{ data.LeaveApplication.sick_outpatient_illness }}" placeholder="Specify illness" style="margin-top: 5px;" readonly>
              </div>
            </div>
            
            <!-- For Special Leave Benefits for Women -->
            <div style="margin-top: 15px;">
              <em>In case of Special Leave Benefits for Women:</em>
              <div style="margin-left: 20px; margin-top: 5px;">
                <input type="text" class="form-control" value="{{ data.LeaveApplication.women_special_illness }}" placeholder="Specify Illness" readonly>
              </div>
            </div>
            
            <!-- For Study Leave -->
            <div style="margin-top: 15px;">
              <em>In case of Study Leave:</em>
              <div style="margin-left: 20px; margin-top: 5px;">
                <label class="cs-checkbox-group">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.study_masters">✓</span>
                  </span>
                  <span class="cs-checkbox-label">Completion of Master's Degree</span>
                </label>
                
                <label class="cs-checkbox-group" style="display: block; margin-top: 5px;">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.study_bar_board">✓</span>
                  </span>
                  <span class="cs-checkbox-label">BAR/Board Examination Review</span>
                </label>
              </div>
            </div>
            
            <!-- Other Purpose -->
            <div style="margin-top: 15px;">
              <em>Other purpose:</em>
              <div style="margin-left: 20px; margin-top: 5px;">
                <label class="cs-checkbox-group">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.other_monetization">✓</span>
                  </span>
                  <span class="cs-checkbox-label">Monetization of Leave Credits</span>
                </label>
                
                <label class="cs-checkbox-group" style="display: block; margin-top: 5px;">
                  <span style="display: inline-block; width: 15px; height: 15px; border: 1px solid #000; text-align: center; line-height: 13px; margin-right: 5px;">
                    <span ng-if="data.LeaveApplication.other_terminal">✓</span>
                  </span>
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
            <label class="cs-label">6.C) NUMBER OF WORKING DAYS APPLIED FOR</label>
            <div class="cs-value italic">
              {{ data.LeaveApplication.no_of_days }} day(s) 
              <span ng-show="data.LeaveApplication.half_day == 1">(with {{ data.LeaveApplication.period }} halfday on {{ data.LeaveApplication.date_halfday }})</span>
            </div>
            
            <div style="margin-top: 10px;">
              <label class="cs-label">INCLUSIVE DATES</label>
              <div class="row">
                <div class="col-md-6">
                  <label style="font-size: 10px;">From</label>
                  <div class="cs-value italic">{{ data.LeaveApplication.date_from }}</div>
                </div>
                <div class="col-md-6">
                  <label style="font-size: 10px;">To</label>
                  <div class="cs-value italic">{{ data.LeaveApplication.date_to }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- 6.D) COMMUTATION -->
          <div class="col-md-6">
            <label class="cs-label">6.D) COMMUTATION</label>
            <div class="cs-value" style="margin-top: 10px; background: #f9f9f9; border: 1px solid #ddd; padding: 10px;">
              <strong>{{ data.LeaveApplication.commutation || 'Not specified' }}</strong>
            </div>
            
            <div style="margin-top: 50px; text-align: center;">
              <div style="border-top: 1px solid #000; display: inline-block; width: 70%; margin-top: 30px; padding-top: 5px;">
                <strong class="uppercase">{{ data.LeaveApplication.employee_name }}</strong><br>
                <small>(Signature of Applicant)</small>
              </div>
            </div>
          </div>
        </div>
      </div>

     <!-- SECTION 7: DETAILS OF ACTION ON APPLICATION -->
      <div class="cs-section-title" ng-show="(data.LeaveApplication.approve == 5 || data.LeaveApplication.approve == 4 || data.LeaveApplication.approve == 3 || data.LeaveApplication.approve == 2 || data.LeaveApplication.approve == 1) && !showEndorseForm && !showApproveForm">
        7. DETAILS OF ACTION ON APPLICATION
      </div>

      <!-- EDITABLE ENDORSE FORM (Section 7.A) -->
      <div ng-show="showEndorseForm">
        <div class="cs-section-title" style="background: #d9edf7; border-color: #31708f;">
          7. DETAILS OF ACTION ON APPLICATION (ENDORSE MODE)
        </div>
        
        <div class="cs-form-row">
          <div class="row">
            <!-- 7.A) CERTIFICATION OF LEAVE CREDITS - EDITABLE -->
            <div class="col-md-6" style="border-right: 1px solid #000;">
              <label class="cs-label">7.A) CERTIFICATION OF LEAVE CREDITS</label>
              <div style="margin-top: 10px;">
                <label style="font-size: 11px;">As of {{ data.LeaveApplication.date_filed }}</label>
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
                      <td class="text-center">
                        <input type="number" class="form-control input-sm text-center" ng-model="endorseFormData.vacation_earned" ng-change="calculateVacationBalance()" step="0.5" style="display: inline-block; width: 80px;" readonly>
                      </td>
                      <td class="text-center">
                        <input type="number" class="form-control input-sm text-center" ng-model="endorseFormData.sick_earned" ng-change="calculateSickBalance()" step="0.5" style="display: inline-block; width: 80px;" readonly>
                      </td>
                    </tr>
                    <tr>
                      <td><strong>Less this application</strong></td>
                      <td class="text-center">
                        <input type="number" class="form-control input-sm text-center" ng-model="endorseFormData.vacation_less" ng-change="calculateVacationBalance()" step="0.5" style="display: inline-block; width: 80px;">
                      </td>
                      <td class="text-center">
                        <input type="number" class="form-control input-sm text-center" ng-model="endorseFormData.sick_less" ng-change="calculateSickBalance()" step="0.5" style="display: inline-block; width: 80px;">
                      </td>
                    </tr>
                    <tr>
                      <td><strong>Balance</strong></td>
                      <td class="text-center">
                        <input type="number" class="form-control input-sm text-center" ng-model="endorseFormData.vacation_balance" step="0.5" style="display: inline-block; width: 80px;" readonly>
                      </td>
                      <td class="text-center">
                        <input type="number" class="form-control input-sm text-center" ng-model="endorseFormData.sick_balance" step="0.5" style="display: inline-block; width: 80px;" readonly>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <div style="text-align: center; margin-top: 20px;">
                <div style="display: inline-block; width: 70%;">
                  <div style="padding-top: 5px;">
                     <strong>IMELDA R. MAHINAY</strong>
                     <br>
                    <small>MGDH I-MHRMO</small>
                  </div>
                </div>
                <div style="margin-top: 10px;">
                  <small>(Authorized Official)</small>
                </div>
              </div>
            </div>

            <!-- 7.B) RECOMMENDATION - DISPLAY ONLY -->
            <div class="col-md-6">
              <label class="cs-label">7.B) RECOMMENDATION</label>
              <div style="margin-top: 10px;">
                <div style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px; margin-bottom: 10px;">
                  <strong>✓ For approval</strong>
                </div>
              </div>
              
              <div style="text-align: center; margin-top: 20px;">
                <div style="border-top: 1px solid #000; display: inline-block; width: 70%; margin-top: 30px; padding-top: 5px;">
                  <strong>IMELDA R. MAHINAY</strong>
                  <br>
                  <small>MGDH I-MHRMO</small>
                </div>
              </div>
                <div style="margin-top: 10px;">
          <small>(Authorized Official)</small>
        </div>
            </div>
          </div>
        </div>

        <div class="cs-form-row" style="background: #d9edf7;">
          <div class="text-right">
            <button class="btn btn-default btn-sm" ng-click="cancelEndorse()"><i class="fa fa-times"></i> Cancel</button>
            <button class="btn btn-success btn-sm" ng-click="submitEndorse()"><i class="fa fa-check"></i> Submit Endorsement</button>
          </div>
        </div>
      </div>

      <!-- EDITABLE APPROVE FORM (Section 7.B, 7.C, 7.D) -->
      <div ng-show="showApproveForm">
        <div class="cs-section-title" style="background: #fcf8e3; border-color: #8a6d3b;">
          7. DETAILS OF ACTION ON APPLICATION (APPROVAL MODE)
        </div>
        
       <div class="cs-form-row">
  <div class="row">
    <!-- 7.A) CERTIFICATION OF LEAVE CREDITS - DISPLAY ONLY -->
    <div class="col-md-6" style="border-right: 1px solid #000;">
      <label class="cs-label">7.A) CERTIFICATION OF LEAVE CREDITS</label>
      <div style="margin-top: 10px;">
        <label style="font-size: 11px;">As of {{ data.Leave.date_filed }}</label>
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
              <td class="text-center">{{ data.Leave.vacation_earned || '0' }}</td>
              <td class="text-center">{{ data.Leave.sick_earned || '0' }}</td>
            </tr>
            <tr>
              <td><strong>Less this application</strong></td>
              <td class="text-center">{{ data.Leave.vacation_less || '0' }}</td>
              <td class="text-center">{{ data.Leave.sick_less || '0' }}</td>
            </tr>
            <tr>
              <td><strong>Balance</strong></td>
              <td class="text-center">{{ data.Leave.vacation_balance || '0' }}</td>
              <td class="text-center">{{ data.Leave.sick_balance || '0' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div style="text-align: center; margin-top: 20px;">
        <div style="display: inline-block; width: 70%;">
          <div style="border-top: 1px solid #000; padding-top: 5px;">
            <strong>IMELDA R. MAHINAY</strong><br>
            <small>MGDH I-MHRMO</small>
          </div>
        </div>
        <div style="margin-top: 10px;">
          <small>(Authorized Official)</small>
        </div>
      </div>
    </div>

    <!-- 7.B) RECOMMENDATION - EDITABLE -->
    <div class="col-md-6">
      <label class="cs-label">7.B) RECOMMENDATION</label>
      <div style="margin-top: 10px;">
        <label class="radio-inline">
          <input type="radio" ng-model="approveFormData.recommendation" value="approved" checked> For approval
        </label>
        <label class="radio-inline">
          <input type="radio" ng-model="approveFormData.recommendation" value="disapproved"> For disapproval
        </label>
        
        <div ng-show="approveFormData.recommendation == 'disapproved'" style="margin-top: 10px;">
          <label>Reason for Disapproval:</label>
          <textarea class="form-control" ng-model="approveFormData.disapproval_reason" rows="3"></textarea>
        </div>
      </div>
      
      <div style="text-align: center; margin-top: 20px;">
        <div style="padding-top: 5px;">
          <strong>NATIVIDAD ISABEL R. MAGBALON, M.D.</strong><br>
          <small>(Authorized Official)</small>
        </div>
      </div>
    </div>
  </div>
</div>

        <!-- 7.C) APPROVED FOR & 7.D) DISAPPROVED - EDITABLE -->
        <div class="cs-form-row">
          <div class="row">
            <div class="col-md-6" style="border-right: 1px solid #000;">
              <label class="cs-label">7.C) APPROVED FOR:</label>
              <div style="margin-top: 10px;">
                <div class="form-group">
                  <label>Days with Pay:</label>
                  <input type="number" class="form-control" ng-model="approveFormData.days_with_pay" step="0.5">
                </div>
                <div class="form-group">
                  <label>Days without Pay:</label>
                  <input type="number" class="form-control" ng-model="approveFormData.days_without_pay" step="0.5">
                </div>
                <div class="form-group">
                  <label>Others (Specify):</label>
                  <input type="text" class="form-control" ng-model="approveFormData.others_specify">
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="cs-label">7.D) DISAPPROVED DUE TO:</label>
              <div style="margin-top: 10px;">
                <textarea class="form-control" ng-model="approveFormData.disapproved_reason_final" rows="6" placeholder="If disapproved, state reason here"></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- MUNICIPAL MAYOR SIGNATURE - EDITABLE -->
        <!-- <div class="cs-form-row">
          <div style="text-align: center; padding: 20px 0;">
            <div style="display: inline-block; width: 50%;">
              <input type="text" class="form-control text-center" ng-model="approveFormData.confirmed_by_name" placeholder="Municipal Mayor Name" value="NATIVIDAD ISABEL R. MAGBALON, M.D.">
              <small>Municipal Mayor</small>
            </div>
          </div>
        </div> -->

        <div class="cs-form-row" style="background: #fcf8e3;">
          <div class="text-right">
            <button class="btn btn-default btn-sm" ng-click="cancelApprove()"><i class="fa fa-times"></i> Cancel</button>
            <button class="btn btn-warning btn-sm" ng-click="submitApprove()"><i class="fa fa-check"></i> Approve Application</button>
          </div>
        </div>
      </div>

      <!-- ORIGINAL VIEW MODE (when no form is shown) -->
      <div ng-show="(data.LeaveApplication.approve == 5 || data.LeaveApplication.approve == 4 || data.LeaveApplication.approve == 3 || data.LeaveApplication.approve == 2 || data.LeaveApplication.approve == 1) && !showEndorseForm && !showApproveForm">
        <div class="cs-form-row">
          <div class="row">
            <!-- 7.A) CERTIFICATION OF LEAVE CREDITS -->
            <div class="col-md-6" style="border-right: 1px solid #000;">
              <label class="cs-label">7.A) CERTIFICATION OF LEAVE CREDITS</label>
              <div style="margin-top: 10px;">
                <label style="font-size: 11px;">As of {{ data.LeaveApplication.date_filed }}</label>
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
                      <td class="text-center">{{ data.Leave.vacation_earned || '0' }}</td>
                      <td class="text-center">{{ data.Leave.sick_earned || '0' }}</td>
                    </tr>
                    <tr>
                      <td><strong>Less this application</strong></td>
                      <td class="text-center">{{ data.Leave.vacation_less || '0' }}</td>
                      <td class="text-center">{{ data.Leave.sick_less || '0' }}</td>
                    </tr>
                    <tr>
                      <td><strong>Balance</strong></td>
                      <td class="text-center">{{ data.Leave.vacation_balance || '0' }}</td>
                      <td class="text-center">{{ data.Leave.sick_balance || '0' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <div style="text-align: center; margin-top: 20px;">
                <div style="display: inline-block; width: 70%;">
                  <div style="border-top: 1px solid #000; padding-top: 5px;">
                    <strong ng-show="data.LeaveApplication.certify_by_name">IMELDA R. MAHINAY</strong>
                      <br>
                    <small>MGDH I-MHRMO</small>
                  </div>
                </div>
                <div style="margin-top: 10px;">
                  <small>(Authorized Official)</small>
                </div>
              </div>
            </div>

            <!-- 7.B) RECOMMENDATION -->
            <div class="col-md-6">
              <label class="cs-label">7.B) RECOMMENDATION</label>
              <div style="margin-top: 10px;">
                <div ng-show="data.LeaveApplication.approve >= 1" style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px; margin-bottom: 10px;">
                  <strong>✓ For approval</strong>
                </div>
                
                <div ng-show="data.LeaveApplication.approve == 2" style="background: #f9f9f9; border: 1px solid #ddd; padding: 10px;">
                  <strong>✓ For disapproval due to:</strong>
                  <div class="cs-value" style="margin-top: 5px;">{{ data.LeaveApplication.disapproved_reason }}</div>
                </div>
              </div>
              
              <div style="text-align: center; margin-top: 20px;">
                <div style="border-top: 1px solid #000; display: inline-block; width: 70%; margin-top: 30px; padding-top: 5px;">
                  <br>
                  <small>(Authorized Official)</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 7.C) APPROVED FOR & 7.D) DISAPPROVED -->
        <div class="cs-form-row" ng-show="data.LeaveApplication.approve == 5 || data.LeaveApplication.approve == 3 || data.LeaveApplication.approve == 2 || data.LeaveApplication.approve == 1">
          <div class="row">
            <div class="col-md-6" style="border-right: 1px solid #000;">
              <label class="cs-label">7.C) APPROVED FOR:</label>
              <div style="margin-top: 10px; background: #f9f9f9; border: 1px solid #ddd; padding: 10px;">
                <div class="cs-value">
                  <strong>Days with Pay:</strong> {{ data.LeaveApplication.days_with_pay || 'N/A' }}
                </div>
                <div class="cs-value">
                  <strong>Days without Pay:</strong> {{ data.LeaveApplication.days_without_pay || 'N/A' }}
                </div>
                <div class="cs-value">
                  <strong>Others:</strong> {{ data.LeaveApplication.others_specify || 'N/A' }}
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="cs-label">7.D) DISAPPROVED DUE TO:</label>
              <div style="margin-top: 10px; background: #f9f9f9; border: 1px solid #ddd; padding: 10px; min-height: 100px;">
                {{ data.LeaveApplication.disapproved_reason_final || (data.LeaveApplication.approve == 2 ? data.LeaveApplication.disapproved_reason : 'N/A') }}
              </div>
            </div>
          </div>
        </div>

        <!-- MUNICIPAL MAYOR SIGNATURE -->
        <div class="cs-form-row" ng-show="data.LeaveApplication.approve == 5 || data.LeaveApplication.approve == 3 || data.LeaveApplication.approve == 2 || data.LeaveApplication.approve == 1">
          <div style="text-align: center; padding: 20px 0;">
            <div style="border-top: 1px solid #000; display: inline-block; width: 50%; padding-top: 5px;">
              <strong ng-show="data.LeaveApplication.confirmed_by_name">NATIVIDAD ISABEL R. MAGBALON, M.D.</strong><br>
              <small>Municipal Mayor</small>
            </div>
          </div>
        </div>
      </div>

      <!-- STATUS SECTION -->
      <div class="cs-form-row" style="background: #f0f0f0;">
        <div class="row">
          <div class="col-md-6">
            <label class="cs-label">CURRENT STATUS:</label>
            <div style="margin-top: 5px;">
              <span ng-if="data.LeaveApplication.approve == 5" class="label label-success" style="font-size: 12px; padding: 6px 15px;"> APPROVED </span>
              <span ng-if="data.LeaveApplication.approve == 4" class="label label-success" style="font-size: 12px; padding: 6px 15px;"> ENDORSED </span>
              <span ng-if="data.LeaveApplication.approve == 3" class="label label-danger" style="font-size: 12px; padding: 6px 15px;"> CANCELLED </span>
              <span ng-if="data.LeaveApplication.approve == 2" class="label label-danger" style="font-size: 12px; padding: 6px 15px;"> DISAPPROVED </span>
              <span ng-if="data.LeaveApplication.approve == 1" class="label label-info" style="font-size: 12px; padding: 6px 15px;"> NOTED </span>
              <span ng-if="data.LeaveApplication.approve == 0" class="label label-warning" style="font-size: 12px; padding: 6px 15px;"> PENDING </span>
            </div>
          </div>
          
          <div class="col-md-6" ng-show="data.LeaveApplication.cancelled_by_name">
            <label class="cs-label">CANCELLATION DETAILS:</label>
            <div style="margin-top: 5px; background: #fff; border: 1px solid #ddd; padding: 10px;">
              <strong>Cancelled by:</strong> {{ data.LeaveApplication.cancelled_by_name }}<br>
              <strong>Reason:</strong> {{ data.LeaveApplication.cancelled_reason }}
            </div>
          </div>
        </div>
      </div>

      

      <div class="clearfix"></div><hr>
      
      <!-- ACTION BUTTONS -->
      <!-- <div class="row">
        <div class="col-md-12">
          <div class="pull-right">
            <?php if (hasAccess('leave application approval/certify', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="certify(data.LeaveApplication)" ng-disabled="data.LeaveApplication.approve == 3 || data.LeaveApplication.approve == 4 || data.LeaveApplication.approve == 1 || data.LeaveApplication.approve == 5" class="btn btn-success btn-sm btn-min" ><i class="fa fa-check"></i> ENDORSE </a>
            <?php endif ?> 
            <?php if (hasAccess('leave application approval/confirm', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="approve(data.LeaveApplication)" ng-disabled="data.LeaveApplication.approve == 3 || data.LeaveApplication.approve == 0 || data.LeaveApplication.approve == 1 || data.LeaveApplication.approve == 5" class="btn btn-warning btn-sm btn-min" ><i class="fa fa-check"></i> APPROVE </a>
            <?php endif ?> 
            <?php if (hasAccess('leave application approval/disapprove', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="disapprove(data.LeaveApplication)" ng-disabled="data.LeaveApplication.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-close"></i> DISAPPROVE </a>
            <?php endif ?> 
            <?php if (hasAccess('leave application approval/edit', $currentUser)): ?>
              <a href="#/admin-leave-application/edit/{{ data.LeaveApplication.id }}" ng-disabled="data.LeaveApplication.approve != 0 && data.LeaveApplication.approve != 2" class="btn btn-primary btn-sm btn-min"><i class="fa fa-pencil"></i> EDIT </a>
            <?php endif ?> 
            <?php if (hasAccess('leave application approval/print leave application', $currentUser)): ?>
              <button type="button" class="btn btn-info btn-sm btn-min" ng-click="print(data.LeaveApplication.id )"><i class="fa fa-print"></i> PRINT</button>
            <?php endif ?> 
            <?php if (hasAccess('leave application approval/cancel', $currentUser)): ?>
              <a href="javascript:void(0)" ng-click="cancel(data.LeaveApplication)" ng-disabled="data.LeaveApplication.approve == 3" class="btn btn-danger btn-sm btn-min" ><i class="fa fa-warning"></i> CANCEL </a> 
            <?php endif ?> 
          </div>
        </div>     
      </div> -->
    </div>
  </div>
</div>
