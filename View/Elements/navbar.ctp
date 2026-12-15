<div class="header">
  <div class="col-md-3">
    <div class="header-sub-wrapper">
      <a href="<?php echo Router::url(array('controller' => 'main', 'action' => 'index')) ?>" class="logo-link">
        <div id="logo"><img src="<?php echo $this->base ?>/assets/img/logo_index_prints.png" width="100" height="100"></div>
        <!-- <div id="title">Human Resource Management Information System</div>  -->
        <div id="title">Human Resource Information System</div>
      </a>
    </div>
  </div>

  <div class="col-md-9">
    <div class="header-sub-wrapper-2">
      <div class="navbar navbar-default" role="navigation">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>


        <div class="navbar-collapse collapse">
          <ul class="nav navbar-nav navbar-right">
            <?php if (hasAccess('employees/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-users"></i>
                  </div>
                  <div> EMPLOYEES </div>
                </a>
                <ul class="dropdown-menu closed" role="menu">
                  <?php if (hasAccess('employee management/index', $currentUser)): ?>
                    <li><a href="#/employees"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE MANAGEMENT </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('pds approval/index', $currentUser)): ?>
                    <li><a href="#/pds-approvals"><i class="fa fa-arrow-circle-right"></i> PDS APPROVAL </a></li>
                  <?php endif ?>
                  <hr>
                  <?php if (hasAccess('employee bank accounts/index', $currentUser)): ?>
                    <!--<li><a href="#/bank-accounts"><i class="fa fa-arrow-circle-right"></i> BANK ACCOUNT INFORMATION </a></li>-->
                  <?php endif ?>
                  <?php if (hasAccess('employee allowances/index', $currentUser)): ?>
                    <li><a href="#/allowances"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE ALLOWANCES </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('employee bonuses/index', $currentUser)): ?>
                    <li><a href="#/bonuses"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE BONUSES </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('employee deductions/index', $currentUser)): ?>
                    <li><a href="#personal-deductions"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE DEDUCTIONS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('employee leave credits/index', $currentUser)): ?>
                    <li><a href="#/leave-credit"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE LEAVE CREDITS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('loan management/index', $currentUser)): ?>
                    <li><a href="#/loans"><i class="fa fa-arrow-circle-right"></i> LOAN MANAGEMENT </a></li>
                  <?php endif ?>

                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('omm/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <span data-icon=""><i class="fa fa-clipboard fa-2x"></i></span>
                  </div>
                  <div class="menu-label"> APPOINTMENT </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('plantilla personnel/index', $currentUser)): ?>
                    <li><a href="#plantilla-personnels"><i class="fa fa-arrow-circle-right"></i> PLANTILLA PERSONNEL </a></li>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('contractual/index', $currentUser)): ?>
                  <li><a href="#contractual"><i class="fa fa-arrow-circle-right"></i> CONTRACTUAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('probationary/index', $currentUser)): ?>
                  <li><a href="#probationary"><i class="fa fa-arrow-circle-right"></i> PROBATIONARY </a></li>
                <?php endif ?>
                <?php if (hasAccess('outsource/index', $currentUser)): ?>
                  <li><a href="#outsource"><i class="fa fa-arrow-circle-right"></i> OUTSOURCE </a></li>
                <?php endif ?> -->
                  <?php if (hasAccess('permanent/index', $currentUser)): ?>
                    <li><a href="#permanent"><i class="fa fa-arrow-circle-right"></i> PERMANENT </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('coterminous/index', $currentUser)): ?>
                    <li><a href="#coterminous"><i class="fa fa-arrow-circle-right"></i> COTERMINOUS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('casual/index', $currentUser)): ?>
                  <li><a href="#casuals"><i class="fa fa-arrow-circle-right"></i> CASUAL </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('job order/index', $currentUser)): ?>
                  <li><a href="#job-orders"><i class="fa fa-arrow-circle-right"></i> JOB ORDER </a></li>
                <?php endif ?> -->
                  <?php if (hasAccess('contract of services/index', $currentUser)): ?>
                    <li><a href="#contract-service"><i class="fa fa-arrow-circle-right"></i> CONTRACT OF SERVICES </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('viewing of expired contracts/index', $currentUser)): ?>
                    <li><a href="#expired-contracts"><i class="fa fa-arrow-circle-right"></i> VIEWING OF EXPIRED CONTRACTS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('list of filled/unfilled positions/index', $currentUser)): ?>
                    <!-- <li><a href="#filled-unfilled-positions"><i class="fa fa-arrow-circle-right"></i> LIST OF FILLED/UNFILLED POSITIONS </a></li> -->
                  <?php endif ?>
                  <hr>
                  <?php if (hasAccess('nacc organizational chart/index', $currentUser)): ?>
                    <!-- <li><a href="#organizational-chart"><i class="fa fa-arrow-circle-right"></i> ORGANIZATIONAL CHART </a></li> -->
                  <?php endif ?>


                </ul>
              </li>
            <?php endif ?>
            <!-- <?php if (hasAccess('attendance/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-clock-o"></i>
                  </div>
                  <div> ATTENDANCE </div>
                </a>
                <ul class="dropdown-menu" role="menu"> -->
            <!-- <?php if (hasAccess('daily time record/index', $currentUser)): ?>
                    <li><a href="#/daily-time-records"><i class="fa fa-arrow-circle-right"></i> DAILY TIME RECORD </a></li>
                  <?php endif ?> -->
            <!-- <hr> -->
            <?php if (hasAccess('authority to render overtime approval/index', $currentUser)): ?>
              <!--- <li><a href="#/admin-authority-to-render-overtime"><i class="fa fa-arrow-circle-right"></i> AUTHORITY TO RENDER OVERTIME APPROVAL </a></li> -->
            <?php endif ?>
            <!-- <?php if (hasAccess('official travel instruction sheet authorization/index', $currentUser)): ?>
                    <li><a href="#/admin-official-travel-request"><i class="fa fa-arrow-circle-right"></i> OFFICIAL TRAVEL REQUEST </a></li>
                  <?php endif ?> -->
            <!-- <?php if (hasAccess('loyalty instruction sheet authorization/index', $currentUser)): ?>
                    <li><a href="#/admin-loyalty-request"><i class="fa fa-arrow-circle-right"></i> LOYALTY REQUEST</a></li>
                  <?php endif ?> -->
            <!-- <?php if (hasAccess('loan request/index', $currentUser)): ?>
                    <li><a href="#/admin-loan-request"><i class="fa fa-arrow-circle-right"></i> LOAN REQUESTS</a></li>
                  <?php endif ?> -->
            <?php if (hasAccess('accomplishment report approval/index', $currentUser)): ?>
              <!-- <li><a href="#/admin-accomplishment-reports"><i class="fa fa-arrow-circle-right"></i> ACCOMPLISHMENT REPORT </a></li> -->
            <?php endif ?>
            <!-- <?php if (hasAccess('compensatory time-off approval/index', $currentUser)): ?>
                    <li><a href="#/admin-compensatory-time-off"><i class="fa fa-arrow-circle-right"></i> COMPENSATORY TIME-OFF</a></li>
                  <?php endif ?> -->
            <?php if (hasAccess('vehicle requests approval/index', $currentUser)): ?>
              <!--<li><a href="#/admin-vehicle-requests"><i class="fa fa-arrow-circle-right"></i> VEHICLE REQUESTS</a></li>-->
            <?php endif ?>
            <?php if (hasAccess('locator slip approval/index', $currentUser)): ?>
              <!-- <li><a href="#/admin-locator-slip"><i class="fa fa-arrow-circle-right"></i> LOCATOR SLIP</a></li> -->
            <?php endif ?>
            <!-- <?php if (hasAccess('pass slip approval/index', $currentUser)): ?>
                    <li><a href="#/admin-pass-slip"><i class="fa fa-arrow-circle-right"></i> PASS SLIP APPROVAL </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('leave application approval/index', $currentUser)): ?>
                    <li><a href="#/admin-leave-application"><i class="fa fa-arrow-circle-right"></i> LEAVE APPLICATION</a></li>
                  <?php endif ?> -->
            <!-- <?php if (hasAccess('travel order application approval/index', $currentUser)): ?>
                  <li><a href="#/admin-travel-order-application"><i class="fa fa-arrow-circle-right"></i> TRAVEL ORDER APPLICATION APPROVAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('permit to leave station approval/index', $currentUser)): ?>
                  <li><a href="#/admin-leave-stations"><i class="fa fa-arrow-circle-right"></i> PERMIT TO LEAVE STATION APPROVAL </a></li>
                <?php endif ?> -->
            <!-- <?php if (hasAccess('dtr manual entry request approval/index', $currentUser)): ?>
                    <li><a href="#/admin-dtr-manual-entry-requests"><i class="fa fa-arrow-circle-right"></i> DTR MANUAL ENTRY REQUEST</a></li>
                  <?php endif ?>
                  <?php if (hasAccess('leave cancellation approval/index', $currentUser)): ?>
                    <li><a href="#/admin-leave-cancellation-requests"><i class="fa fa-arrow-circle-right"></i> LEAVE CANCELLATION REQUEST</a></li>
                  <?php endif ?>
                  <?php if (hasAccess('employment certificate request/index', $currentUser)): ?>
                    <li><a href="#/admin-employment-certificate"><i class="fa fa-arrow-circle-right"></i> EMPLOYMENT CERTIFICATE REQUEST </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('employment clearance request/index', $currentUser)): ?>
                    <li><a href="javascript:void(0);" maintenance-mode maintenance-title="Under Development" ><i class="fa fa-arrow-circle-right"></i> EMPLOYMENT CLEARANCE REQUEST </a></li>
                  <?php endif ?> -->
            <!-- </ul>
              </li>
            <?php endif ?> -->

            <?php if (hasAccess('attendance/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-clock-o"></i>
                  </div>
                  <div> ATTENDANCE
                    <?php if ($totalPendingRequests > 0): ?>
                      <span class="badge badge-danger"><?php echo $totalPendingRequests; ?></span>
                    <?php endif; ?>
                  </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('daily time record/index', $currentUser)): ?>
                    <li><a href="#/daily-time-records"><i class="fa fa-arrow-circle-right"></i> DAILY TIME RECORD </a></li>
                  <?php endif ?>
                  <hr>

                  <?php if (hasAccess('official travel instruction sheet authorization/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-official-travel-request">
                        <i class="fa fa-arrow-circle-right"></i> OFFICIAL TRAVEL REQUEST
                        <?php if ($pendingOfficialTravelRequests > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingOfficialTravelRequests; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('loyalty instruction sheet authorization/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-loyalty-request">
                        <i class="fa fa-arrow-circle-right"></i> LOYALTY REQUEST
                        <?php if ($pendingLoyaltyRequests > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingLoyaltyRequests; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('loan request/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-loan-request">
                        <i class="fa fa-arrow-circle-right"></i> LOAN REQUESTS
                        <?php if ($pendingLoanRequests > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingLoanRequests; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <!-- <?php if (hasAccess('compensatory time-off approval/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-compensatory-time-off">
                        <i class="fa fa-arrow-circle-right"></i> COMPENSATORY TIME-OFF
                        <?php if ($pendingCompensatoryTimeOffs > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingCompensatoryTimeOffs; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?> -->

                  <?php if (hasAccess('pass slip approval/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-pass-slip">
                        <i class="fa fa-arrow-circle-right"></i> PASS SLIP APPROVAL
                        <?php if ($pendingPassSlips > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingPassSlips; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('leave application approval/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-leave-application">
                        <i class="fa fa-arrow-circle-right"></i> LEAVE APPLICATION
                        <?php if ($pendingLeaveApplications > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingLeaveApplications; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('dtr manual entry request approval/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-dtr-manual-entry-requests">
                        <i class="fa fa-arrow-circle-right"></i> DTR MANUAL ENTRY REQUEST
                        <?php if ($pendingDtrManualEntryRequests > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingDtrManualEntryRequests; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('leave cancellation approval/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-leave-cancellation-requests">
                        <i class="fa fa-arrow-circle-right"></i> LEAVE CANCELLATION REQUEST
                        <?php if ($pendingLeaveCancellationRequests > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingLeaveCancellationRequests; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('employment certificate request/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-employment-certificate">
                        <i class="fa fa-arrow-circle-right"></i> COE REQUEST
                        <?php if ($pendingEmploymentCertificates > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingEmploymentCertificates; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>

                  <?php if (hasAccess('employment clearance request/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-employment-clearance">
                        <i class="fa fa-arrow-circle-right"></i> CLEARANCE REQUEST
                        <?php if ($pendingEmploymentClearances > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingEmploymentClearances; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>
                  <?php if (hasAccess('leave of absence without pay/index', $currentUser)): ?>
                    <li>
                      <a href="#/admin-employment-lawop">
                        <i class="fa fa-arrow-circle-right"></i> LAWOP REQUEST
                        <?php if ($pendingLawopRequests > 0): ?>
                          <span class="badge badge-danger pull-right"><?php echo $pendingLawopRequests; ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endif ?>
                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('payroll/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-money"></i>
                  </div>
                  <div> PAYROLL </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('payroll processing/index', $currentUser)): ?>
                    <li><a href="#/payrolls"><i class="fa fa-arrow-circle-right"></i> PAYROLL PROCESSING </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('retro/index', $currentUser)): ?>
                    <!--- <li><a href="#/retro"><i class="fa fa-arrow-circle-right"></i> RETRO</a></li> -->
                  <?php endif ?>
                  <?php if (hasAccess('payroll generation/index', $currentUser)): ?>
                    <li><a href="#/payroll-generation"><i class="fa fa-arrow-circle-right"></i> PAYROLL GENERATION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('disbursement voucher/index', $currentUser)): ?>
                    <li><a href="#/disbursement-voucher"><i class="fa fa-arrow-circle-right"></i> DISBURSEMENT VOUCHER </a></li>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('salary/index', $currentUser)): ?>
                    <li><a href="#/salary"><i class="fa fa-arrow-circle-right"></i> FIRST/LAST PAY </a></li>
                  <?php endif ?> -->
                  <?php if (hasAccess('hazrd pay/index', $currentUser)): ?>
                    <li><a href="#/hazard-pay"><i class="fa fa-arrow-circle-right"></i> HAZARD PAY</a></li>
                  <?php endif ?>
                  <?php if (hasAccess('s&l/index', $currentUser)): ?>
                    <li><a href="#/s-and-l"><i class="fa fa-arrow-circle-right"></i> S & L ALLOWANCE</a></li>
                  <?php endif ?>
                  <?php if (hasAccess('s&l/index', $currentUser)): ?>
                    <li><a href="#/longevity-pay"><i class="fa fa-arrow-circle-right"></i> LONGEVITY PAY </a></li>
                  <?php endif ?>
                  <hr>
                  <?php if (hasAccess('hdmf contributions/index', $currentUser)): ?>
                    <li><a href="#/contributions"><i class="fa fa-arrow-circle-right"></i> HDMF CONTRIBUTIONS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('philhealth contributions/index', $currentUser)): ?>
                    <li><a href="#/contributions/philhealth"><i class="fa fa-arrow-circle-right"></i> PHILHEALTH CONTRIBUTIONS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('sss contributions/index', $currentUser)): ?>
                    <li><a href="#/contributions/sss"><i class="fa fa-arrow-circle-right"></i> SSS CONTRIBUTIONS </a></li>
                  <?php endif ?>
                  <hr>
                  <?php if (hasAccess('bir computation/index', $currentUser)): ?>
                    <!--<li><a href="#/tax"><i class="fa fa-arrow-circle-right"></i> BIR COMPUTATION </a></li>-->
                  <?php endif ?>
                  <?php if (hasAccess('sss computation/index', $currentUser)): ?>
                    <li><a href="#/social-security-system"><i class="fa fa-arrow-circle-right"></i> SSS COMPUTATION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('gsis computation/index', $currentUser)): ?>
                    <li><a href="#/government-service"><i class="fa fa-arrow-circle-right"></i> GSIS COMPUTATION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('philhealth computation/index', $currentUser)): ?>
                    <li><a href="#/philhealth"><i class="fa fa-arrow-circle-right"></i> PHILHEALTH COMPUTATION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('pagibig computation/index', $currentUser)): ?>
                    <li><a href="#/pag-ibig"><i class="fa fa-arrow-circle-right"></i> PAGIBIG COMPUTATION </a></li>
                  <?php endif ?>
                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('plantilla/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-tasks"></i>
                  </div>
                  <div> PLANTILLA </div>
                </a>
                <ul class="dropdown-menu" role="menu">

                  <?php if (hasAccess('nacc functional chart/index', $currentUser)): ?>
                    <li><a href="#functional-chart"><i class="fa fa-arrow-circle-right"></i> FUNCTIONAL CHART </a></li>
                  <?php endif ?>

                  <?php if (hasAccess('ogranizational chart/index', $currentUser)): ?>
                    <li><a href="#/organizational-chart"><i class="fa fa-arrow-circle-right"></i> ORGANIZATIONAL CHART </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('nacc position chart/index', $currentUser)): ?>
                    <li><a href="#position-chart"><i class="fa fa-arrow-circle-right"></i> POSITION CHART </a></li>
                  <?php endif ?>

                  <?php if (hasAccess('nacc job description/index', $currentUser)): ?>
                    <li><a href="#job-descriptions"><i class="fa fa-arrow-circle-right"></i> JOB DESCRIPTION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('plantilla scheduling/index', $currentUser)): ?>
                    <li><a href="#/plantillas"><i class="fa fa-arrow-circle-right"></i> PLANTILLA SCHEDULING </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('notice of salary adjustments/index', $currentUser)): ?>
                    <li><a href="#/generation-salary-adjustment"><i class="fa fa-arrow-circle-right"></i> NOTICE OF SALARY ADJUSTMENTS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('notice of step increments/index', $currentUser)): ?>
                    <li><a href="#/generation-step-increment"><i class="fa fa-arrow-circle-right"></i> NOTICE OF STEP INCREMENTS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('promotion/index', $currentUser)): ?>
                    <li><a href="#/promotion"><i class="fa fa-arrow-circle-right"></i> PROMOTION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('saln/index', $currentUser)): ?>
                    <!-- <li><a href="#/saln"><i class="fa fa-arrow-circle-right"></i> SALN </a></li> -->
                  <?php endif ?>
                  <!--  <?php if (hasAccess('magna carta registration/index', $currentUser)): ?>
                <li><a href="#/magnacarta-registration"><i class="fa fa-arrow-circle-right"></i> MAGNA CARTA REGISTRATION </a></li>
                <?php endif ?> -->
                  <hr>
                  <?php if (hasAccess('item number/index', $currentUser)): ?>
                    <li><a href="#/plantilla-item"><i class="fa fa-arrow-circle-right"></i> ITEM NUMBER </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('position/index', $currentUser)): ?>
                    <li><a href="#/plantilla-position"><i class="fa fa-arrow-circle-right"></i> POSITION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('salary schedule/index', $currentUser)): ?>
                    <li><a href="#/plantilla-salary-schedule"><i class="fa fa-arrow-circle-right"></i> JOB GRADE </a></li>
                  <?php endif ?>
                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('recruitment/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-archive"></i>
                  </div>
                  <div> RECRUITMENT </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('publication of vacant positions/index', $currentUser)): ?>
                    <li><a href="#/publication-vacant-positions"><i class="fa fa-arrow-circle-right"></i> PUBLICATION OF VACANT POSITIONS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('build-up of walk-in application/index', $currentUser)): ?>
                    <li><a href="#/walk-in-applicants"><i class="fa fa-arrow-circle-right"></i> BUILD-UP OF APPLICANTS</a></li>
                  <?php endif ?>

                  <?php if (hasAccess('shortlist/index', $currentUser)): ?>
                    <!--<li><a href="#/short-lists"><i class="fa fa-arrow-circle-right"></i> SHORTLIST </a></li>-->
                  <?php endif ?>

                  <?php if (hasAccess('selection process maintenance/index', $currentUser)): ?>
                    <li><a href="#/selection-process"><i class="fa fa-arrow-circle-right"></i> SELECTION PROCESS MAINTENANCE </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('approval of chosen applicant/index', $currentUser)): ?>
                    <li><a href="#/approval-applicants"><i class="fa fa-arrow-circle-right"></i> APPROVAL OF CHOSEN APPLICANT </a></li>
                  <?php endif ?>
                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('compentency/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-paper-plane-o"></i>
                  </div>
                  <div> COMPETENCY </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('competencies maintenance/index', $currentUser)): ?>
                    <li><a href="#/competencies-maintenance"><i class="fa fa-arrow-circle-right"></i> COMPETENCIES MAINTENANCE </a></li>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('position profiling/index', $currentUser)): ?>
                    <li><a href="#/position-profiling"><i class="fa fa-arrow-circle-right"></i> POSITION PROFILING </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('rater build-up/index', $currentUser)): ?>
                    <li><a href="#/rater-build-up"><i class="fa fa-arrow-circle-right"></i> RATER BUILD-UP </a></li>
                  <?php endif ?> -->
                  <?php if (hasAccess('evaluation/index', $currentUser)): ?>
                    <li><a href="#/evaluations"><i class="fa fa-arrow-circle-right"></i> EVALUATION </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('generation of idp/index', $currentUser)): ?>
                    <li><a href="#/generation-idp"><i class="fa fa-arrow-circle-right"></i> GENERATION OF IDP </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('generation of odp/index', $currentUser)): ?>
                    <li><a href="#/generation-odp"><i class="fa fa-arrow-circle-right"></i> GENERATION OF ODP </a></li>
                  <?php endif ?>
                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('learning and development/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-signal"></i>
                  </div>
                  <div> L & D </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <!-- <?php if (hasAccess('training recomendations/index', $currentUser)): ?>
                <li><a href="#/training-recomendation"><i class="fa fa-arrow-circle-right"></i> TRAINING RECOMENDATIONS </a></li>
                <?php endif ?>
                <?php if (hasAccess('training providers/index', $currentUser)): ?>
                <li><a href="#/training-provider"><i class="fa fa-arrow-circle-right"></i> TRAINING PROVIDERS </a></li>
                <?php endif ?>
                <?php if (hasAccess('resource persons/index', $currentUser)): ?>
                <li><a href="#/resource-people"><i class="fa fa-arrow-circle-right"></i> RESOURCE PERSONS </a></li>
                <?php endif ?>
                <?php if (hasAccess('training facilities/index', $currentUser)): ?>
                <li><a href="#/training-facility"><i class="fa fa-arrow-circle-right"></i> TRAINING FACILITIES </a></li>
                <?php endif ?>
                <?php if (hasAccess('training titles/index', $currentUser)): ?>
                <li><a href="#/training-title"><i class="fa fa-arrow-circle-right"></i> TRAINING TITLES </a></li>
                <?php endif ?>
                <hr>
                <?php if (hasAccess('training calendar build-up/index', $currentUser)): ?>
                <li><a href="#/training-calendar"><i class="fa fa-arrow-circle-right"></i> TRAINING CALENDAR BUILD-UP </a></li>
                <?php endif ?>
                <?php if (hasAccess('training attendance/index', $currentUser)): ?>
                <li><a href="#/training-attendance"><i class="fa fa-arrow-circle-right"></i> TRAINING ATTENDANCE </a></li>
                <?php endif ?>
                <?php if (hasAccess('training summary/index', $currentUser)): ?>
                <li><a href="#/training-summary"><i class="fa fa-arrow-circle-right"></i> TRAINING SUMMARY </a></li>
                <?php endif ?> -->
                  <!-- <?php if (hasAccess('l & d action plan/index', $currentUser)): ?>
                    <li><a href="#/learning-action-plan"><i class="fa fa-arrow-circle-right"></i> LEARNING ACTION PLAN</a></li>
                  <?php endif ?> -->
                  <?php if (hasAccess('l & d titles/index', $currentUser)): ?>
                    <li><a href="#/training-title"><i class="fa fa-arrow-circle-right"></i> L & D TRAINING </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('l & d nomination/index', $currentUser)): ?>
                    <!-- <li><a href="#/training-nomination"><i class="fa fa-arrow-circle-right"></i> L & D NOMINATION </a></li> -->
                  <?php endif ?>
                  <?php if (hasAccess('training attendance/index', $currentUser)): ?>
                    <li><a href="#/training-attendance"><i class="fa fa-arrow-circle-right"></i> L & D ATTENDANCE </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('l & d evaluation report/index', $currentUser)): ?>
                    <li><a href="#/training-evaluation"><i class="fa fa-arrow-circle-right"></i> L & D EVALUATION REPORT </a></li>
                  <?php endif ?>
                  <!-- <?php if (hasAccess('l & d training questions/index', $currentUser)): ?>
                    <li><a href="#/training-recomendation/index-module-question"><i class="fa fa-arrow-circle-right"></i> LEARNING MATERIAL SET QUESTION </a></li>
                  <?php endif ?> -->
                </ul>
              </li>
            <?php endif ?>
            <?php if (hasAccess('rewards and recognition/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-line-chart"></i>
                  </div>
                  <div> R & R </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('build-up national award/index', $currentUser)): ?>
                    <li><a href="#/national-award"><i class="fa fa-arrow-circle-right"></i> AWARDS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('agency level award/index', $currentUser)): ?>
                    <li><a href="#/national-award-nomination"><i class="fa fa-arrow-circle-right"></i> NOMINATIONS </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('incentives/index', $currentUser)): ?>
                    <li><a href="#/national-award-beneficiary"><i class="fa fa-arrow-circle-right"></i> AWARDEES </a></li>
                  <?php endif ?>
                </ul>
              </li>
            <?php endif ?>
            <!-- <?php if (hasAccess('performance/module', $currentUser)): ?>
              <li>
                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                  <div class="menu-icon">
                    <i class="fa fa-cubes"></i>
                  </div>
                  <div> PERFORMANCE </div>
                </a>
                <ul class="dropdown-menu" role="menu">
                  <?php if (hasAccess('opcr/index', $currentUser)): ?>
                    <li><a href="#/admin-opcr-ipcr-request"><i class="fa fa-arrow-circle-right"></i> OPCR and IPCR</a></li>

                  <?php endif ?> -->

            <!-- <?php if (hasAccess('ipcr/index', $currentUser)): ?>
                    <li><a href="#/ipcr"><i class="fa fa-arrow-circle-right"></i>  </a></li>

                  <?php endif ?> -->


            <?php if (hasAccess('ptwar kras and kpis/index', $currentUser)): ?>
              <!--<li><a href="#/ptwar-kras-kpis"><i class="fa fa-arrow-circle-right"></i> PTWAR (KRAs AND KPIs) </a></li>-->
            <?php endif ?>
            <?php if (hasAccess('ptwar performance evaluation/index', $currentUser)): ?>
              <!--<li><a href="#/ptwar-performance-evaluation"><i class="fa fa-arrow-circle-right"></i> PTWAR (Performance Evaluation) </a></li>-->
            <?php endif ?>
            <?php if (hasAccess('factor management/index', $currentUser)): ?>
              <!--<li><a href="#/factors"><i class="fa fa-arrow-circle-right"></i> FACTOR MANAGEMENT </a></li>-->
            <?php endif ?>
            <?php if (hasAccess('edit access period/index', $currentUser)): ?>
              <!--<li><a href="#/edit-access-period"><i class="fa fa-arrow-circle-right"></i> EDIT ACCESS PERIOD </a></li>-->
            <?php endif ?>
            <!-- <?php if (hasAccess('performance monitoring/index', $currentUser)): ?>
                <li><a href="#/performance-monitoring"><i class="fa fa-arrow-circle-right"></i> PERFORMANCE MONITORING </a></li>
                <?php endif ?>
                <?php if (hasAccess('calendar of activities/index', $currentUser)): ?>
                <li><a href="#/calendar-activities"><i class="fa fa-arrow-circle-right"></i> CALENDAR OF ACTIVITIES </a></li>
                <?php endif ?> -->
            <!-- </ul>
              </li> -->
          <?php endif ?>
          <?php if (hasAccess('dibar/index', $currentUser)): ?>
            <li>
              <a href="#/dibar">
                <div class="menu-icon">
                  <i class="fa fa-folder"></i>
                </div>
                <div> DIBAR </div>
              </a>
            </li>
          <?php endif ?>
          <?php if (hasAccess('report/module', $currentUser)): ?>
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class="fa fa-folder"></i>
                </div>
                <div> REPORT </div>
              </a>
              <ul class="dropdown-menu" role="menu">
                <?php if (hasAccess('employee masterlist/index', $currentUser)): ?>
                  <li><a href="#/employee-masterlists"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE MASTERLIST </a></li>
                <?php endif ?>
                <li><a href="#/employee-demographics"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE DEMOGRAPHICS </a></li>
                <!-- <?php if (hasAccess('personnel list/index', $currentUser)): ?>
                <li><a href="#/personnel-lists"><i class="fa fa-arrow-circle-right"></i> PERSONNEL LIST </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('regular plantilla/index', $currentUser)): ?>
                  <li><a href="#/regular-appointments"><i class="fa fa-arrow-circle-right"></i> REGULAR PLANTILLA </a></li>
                <?php endif ?>
                <?php if (hasAccess('casual report/index', $currentUser)): ?>
                  <li><a href="#/casual-appointments"><i class="fa fa-arrow-circle-right"></i> CASUAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('job order report/index', $currentUser)): ?>
                  <!-- <li><a href="#/jo-appointments"><i class="fa fa-arrow-circle-right"></i> JOB ORDER </a></li>-->
                <?php endif ?>
                <?php if (hasAccess('contract of service report/index', $currentUser)): ?>
                  <li><a href="#/cos-appointments"><i class="fa fa-arrow-circle-right"></i> CONTRACT OF SERVICE </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('contract of service report/index', $currentUser)): ?>
                    <li><a href="#/cos-appointments"><i class="fa fa-arrow-circle-right"></i> COS MONITORING </a></li>
                  <?php endif ?> -->
                <?php if (hasAccess('notice of salary adjustment report/index', $currentUser)): ?>
                  <li><a href="#/nosa"><i class="fa fa-arrow-circle-right"></i> NOTICE OF SALARY ADJUSTMENT </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('notice of salary adjustment report/index', $currentUser)): ?>
                    <li><a href="#/nosa"><i class="fa fa-arrow-circle-right"></i> NOSI MONITORING </a></li>
                  <?php endif ?> -->
                <?php if (hasAccess('plantilla template/index', $currentUser)): ?>
                  <li><a href="#/plantilla-template"><i class="fa fa-arrow-circle-right"></i> PLANTILLA TEMPLATE </a></li>
                <?php endif ?>
                <?php if (hasAccess('pay register/index', $currentUser)): ?>
                  <!-- <li><a href="#/pay-register"><i class="fa fa-arrow-circle-right"></i> PAY REGISTER </a></li>-->
                <?php endif ?>
                <?php if (hasAccess('job order monitoring/index', $currentUser)): ?>
                  <li><a href="#/job-order-monitoring"><i class="fa fa-arrow-circle-right"></i> JOB ORDER MONITORING </a></li>
                <?php endif ?>
                <?php if (hasAccess('step increment monitoring/index', $currentUser)): ?>
                  <li><a href="#/step-increment-monitoring"><i class="fa fa-arrow-circle-right"></i> STEP INCREMENT MONITORING </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('attendance report/index', $currentUser)): ?>
                    <li><a href="#/attendance-report"><i class="fa fa-arrow-circle-right"></i> ATTENDANCE REPORT </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('monthly attendance report/index', $currentUser)): ?>
                    <li><a href="#/monthly-attendance-report"><i class="fa fa-arrow-circle-right"></i> MONTHLY ATTENDANCE REPORT </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('monthly leave credits accrual/index', $currentUser)): ?>
                    <li><a href="#/monthly-leave-credits-accrual"><i class="fa fa-arrow-circle-right"></i> MONTHLY LEAVE CREDITS ACCRUAL </a></li>
                  <?php endif ?>
                  <?php if (hasAccess('salaries tax/index', $currentUser)): ?>
                    <li><a href="#/salaries-tax"><i class="fa fa-arrow-circle-right"></i> SALARIES & TAX WITHHELD </a></li>
                  <?php endif ?> -->
              </ul>
            </li>
          <?php endif ?>
          <?php if (hasAccess('settings/module', $currentUser)): ?>
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class="fa fa-cog"></i>
                </div>
                <div> SETTINGS </div>
              </a>
              <ul class="dropdown-menu" role="menu" style="right: 0!important">
                <?php if (hasAccess('organization information/index', $currentUser)): ?>
                  <li><a href="#/settings"><i class="fa fa-arrow-circle-right"></i> ORGANIZATION INFORMATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('signatory/index', $currentUser)): ?>
                  <li><a href="#/signatory"><i class="fa fa-arrow-circle-right"></i> SIGNATORY MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('chart of accounts/index', $currentUser)): ?>
                  <li><a href="#/accounts"><i class="fa fa-arrow-circle-right"></i> UACS </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of deduction/index', $currentUser)): ?>
                  <li><a href="#/deduction"><i class="fa fa-arrow-circle-right"></i> TYPE OF DEDUCTION </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of allowance/index', $currentUser)): ?>
                  <li><a href="#/type-of-allowances"><i class="fa fa-arrow-circle-right"></i> TYPE OF ALLOWANCE </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of bonus/index', $currentUser)): ?>
                  <li><a href="#/type-of-bonus"><i class="fa fa-arrow-circle-right"></i> TYPE OF BONUS </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of leave management/index', $currentUser)): ?>
                  <li><a href="#/type-of-leave"><i class="fa fa-arrow-circle-right"></i> TYPE OF LEAVE MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of loan/index', $currentUser)): ?>
                  <li><a href="#/type-of-loan"><i class="fa fa-arrow-circle-right"></i> TYPE OF LOAN </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of national award/index', $currentUser)): ?>
                  <li><a href="#/type-of-national-award"><i class="fa fa-arrow-circle-right"></i> TYPE OF NATIONAL AWARD </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of agency level award/index', $currentUser)): ?>
                  <li><a href="#/type-of-agency-award"><i class="fa fa-arrow-circle-right"></i> TYPE OF AGENCY LEVEL AWARD </a></li>
                <?php endif ?>
                <?php if (hasAccess('type of incentive/index', $currentUser)): ?>
                  <li><a href="#/type-of-incentive"><i class="fa fa-arrow-circle-right"></i> TYPE OF INCENTIVE </a></li>
                <?php endif ?>
                <?php if (hasAccess('holiday management/index', $currentUser)): ?>
                  <li><a href="#/holiday-management"><i class="fa fa-arrow-circle-right"></i> HOLIDAY MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('pay types/index', $currentUser)): ?>
                  <li><a href="#/pay-type"><i class="fa fa-arrow-circle-right"></i> PAY TYPE MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('cse/index', $currentUser)): ?>
                  <!-- <li><a href="#/cse"><i class="fa fa-arrow-circle-right"></i> CSE MANAGEMENT </a></li>-->
                <?php endif ?>
                <?php if (hasAccess('office/index', $currentUser)): ?>
                  <li><a href="#/partitions"><i class="fa fa-arrow-circle-right"></i> OFFICE/DIVISION/SECTION/SERVICE/UNIT </a></li>
                <?php endif ?>
                <?php if (hasAccess('employment status management/index', $currentUser)): ?>
                  <li><a href="#/employment-status-management"><i class="fa fa-arrow-circle-right"></i> EMPLOYEMENT STATUS MANAGEMENT </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('office/index', $currentUser)): ?>
                  <li><a href="#/plantilla-office"><i class="fa fa-arrow-circle-right"></i> OFFICE </a></li>
                <?php endif ?>
                <?php if (hasAccess('division/index', $currentUser)): ?>
                  <li><a href="#/plantilla-division"><i class="fa fa-arrow-circle-right"></i> DIVISION </a></li>
                <?php endif ?>
                <?php if (hasAccess('section/index', $currentUser)): ?>
                  <li><a href="#/plantilla-section"><i class="fa fa-arrow-circle-right"></i> SECTION </a></li>
                <?php endif ?>
                <?php if (hasAccess('service/index', $currentUser)): ?>
                  <li><a href="#/plantilla-service"><i class="fa fa-arrow-circle-right"></i> SERVICE </a></li>
                <?php endif ?>
                <?php if (hasAccess('unit/index', $currentUser)): ?>
                  <li><a href="#/plantilla-unit"><i class="fa fa-arrow-circle-right"></i> UNIT </a></li>
                <?php endif ?> -->
                <!-- <hr> -->

                <?php if (hasAccess('announcement/index', $currentUser)): ?>
                  <li><a href="#/posts"><i class="fa fa-arrow-circle-right"></i> ANNOUNCEMENT MANAGEMENT </a></li>
                <?php endif ?>

                <?php if (hasAccess('work suspension/index', $currentUser)): ?>
                  <li><a href="#/work-suspension-management"><i class="fa fa-arrow-circle-right"></i> WORK SUSPENSION MANAGEMENT </a></li>
                <?php endif ?>

                <?php if (hasAccess('employee assignment/index', $currentUser)): ?>
                  <!--<li><a href="#/employee-assignment"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE TIME IN & OUT ASSIGNMENT </a></li>-->
                <?php endif ?>

                <!-- <?php if (hasAccess('section/index', $currentUser)): ?>
                <li><a href="#/posts"><i class="fa fa-arrow-circle-right"></i> POSTS </a></li>
                <?php endif ?>
                <?php if (hasAccess('office/index', $currentUser)): ?>
                <li><a href="#/post-category"><i class="fa fa-arrow-circle-right"></i> POST CATEGORY </a></li>
                <?php endif ?>
                <?php if (hasAccess('division/index', $currentUser)): ?>
                <li><a href="#/post-subcategory"><i class="fa fa-arrow-circle-right"></i> POST SUB CATEGORY </a></li>
                <?php endif ?>
                <?php if (hasAccess('service/index', $currentUser)): ?>
                <li><a href="#/post-comments"><i class="fa fa-arrow-circle-right"></i> POST COMMENTS </a></li>
                <?php endif ?> -->
                <hr>
                <?php if (hasAccess('permission management/index', $currentUser)): ?>
                  <li><a href="#/permissions"><i class="fa fa-arrow-circle-right"></i> PERMISSION MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('role management/index', $currentUser)): ?>
                  <li><a href="#/roles"><i class="fa fa-arrow-circle-right"></i> ROLE MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('user management/index', $currentUser)): ?>
                  <li><a href="#/users"><i class="fa fa-arrow-circle-right"></i> USER MANAGEMENT</a></li>
                <?php endif ?>
                <?php if (hasAccess('user logs/index', $currentUser)): ?>
                  <li><a href="#/user-logs"><i class="fa fa-arrow-circle-right"></i> USER LOGS</a></li>
                <?php endif ?>
                <!-- <?php if (hasaccess('backup manager/index', $currentUser)): ?>
                    <li><a href="#/backup"><i class="fa fa-arrow-circle-right"></i> BACKUP MANAGER</a></li>
                  <?php endif ?> -->
              </ul>
            </li>
          <?php endif ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
 

  <div class="clearfix"></div>
   <div>
    <?php echo $this->element('nav_profile') ?>
  </div>
</div>


<style type="text/css">
  a {
    text-decoration: none;
  }

  li:hover,
  li:focus-within {
    cursor: pointer;
  }

  li:focus-within a {
    outline: none;
  }

  ul li ul {
    visibility: hidden;
    opacity: 0;
    min-width: 5rem;
    position: absolute;
    /*transition: all 0.5s ease;*/
    margin-top: 1rem;
    left: 0;
    display: none;
  }

  ul li ul li {
    clear: both;
    width: 100%;
  }

  ul li ul.dropdown-menu.closed {
    display: none;
  }

  ul li ul.dropdown-menu.open {
    display: block;
  }

  ul li ul.dropdown li {
    display: block;
  }
</style>

<script type="text/javascript">
  $('ul.dropdown-menu a').on('click', function(e) {
    e.stopPropagation();
  });
</script>