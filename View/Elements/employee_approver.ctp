<script type="text/javascript">
  
  function myFunction(){

    var url = window.location.href;
    var parts = url.split('/').splice(2);

    if(parts[3] != 'view-national-award' && parts[3] != 'view-agency-level-award' && parts[3] != 'view-incentives' && parts[3] != 'view'){

      // window.location.href = "#/news-and-events";

    }

  }

</script>

<script type="text/javascript">
  myFunction();
</script>

<div class="header"  > <!-- style="background-color:#6200EE" -->
  
  <div class="col-md-3">
    <div class="header-sub-wrapper">
      <a href="#/news-and-events" class="logo-link">
               <div id="logo"><img src="<?php echo $this->base ?>/assets/img/milagros.png" width="100" height="100"></div>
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
            <li>
              <a href="#/self-calendar">
                <div class="menu-icon">
                  <i class="fa fa-calendar"></i>
                </div>
                <div> CALENDAR </div>
              </a>
            </li>
            <li>
              <a href="#/personal-pds-index/edit">
                <div class="menu-icon">
                  <i class="fa fa-male"></i>
                </div>
                <div> P.D.S. </div>
              </a>
            </li>
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class = "fa fa-users"></i>
                </div>
                <div> LEAVE </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <li><a href="#/leave-application"><i class="fa fa-arrow-circle-right"></i> LEAVE APPLICATION </a></li>
                <li><a href="#/leave-credit/employee"><i class="fa fa-arrow-circle-right"></i> LEAVE CREDITS </a></li>
                <li><a href="#/leave-credit/coc"><i class="fa fa-arrow-circle-right"></i> COC </a></li>
              </ul>
            </li> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class = "fa fa-files-o"></i>
                </div>
                <div> REQUEST </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <li><a href="#/compensatory-time-off"><i class="fa fa-arrow-circle-right"></i> COMPENSATORY TIME-OFF (CTO) </a></li>
                <li><a href="#/vehicle-requests"><i class="fa fa-arrow-circle-right"></i> VEHICLE REQUEST </a></li>
                <li><a href="#/locator-slip"><i class="fa fa-arrow-circle-right"></i> LOCATOR SLIP </a></li>
                <li><a href="#/payslip"><i class="fa fa-arrow-circle-right"></i> PAYSLIP </a></li>
                <li><a href="#/dtr-manual-entry-requests"><i class="fa fa-arrow-circle-right"></i> DTR MANUAL ENTRY REQUEST </a></li>
                <!-- <li><a href="#/pass-slip"><i class="fa fa-arrow-circle-right"></i> PASS SLIP </a></li> -->
                <!-- <li><a href="#/travel-order-application"><i class="fa fa-arrow-circle-right"></i> TRAVEL ORDER </a></li> -->
                <!-- <li><a href="#/leave-stations"><i class="fa fa-arrow-circle-right"></i> PERMIT TO LEAVE STATION </a></li> -->
              </ul>
            </li>
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class = "fa fa-money"></i>
                </div>
                <div> COMPENSATION </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <li><a href="#/self-daily-time-records"><i class="fa fa-arrow-circle-right"></i> DTR </a></li>
                <li><a href="#/payroll-certification"><i class="fa fa-arrow-circle-right"></i> PAYROLL </a></li>
                <li><a href="#/self-loans"><i class="fa fa-arrow-circle-right"></i> LOAN MANAGEMENT </a></li>
              </ul>
            </li>
            <li>
              <a href="#/accomplishment-reports">
                <div class="menu-icon">
                  <i class="fa fa-book"></i>
                </div>
                <div> ACCOMPLISHMENT REPORT </div>
              </a>
            </li> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class = "fa fa-paper-plane-o"></i>
                </div>
                <div> COMPETENCY </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <li><a href="#/competencies-assessment"><i class="fa fa-arrow-circle-right"></i> COMPETENCY ASSESSMENTS </a></li>
                <li><a href="#/evaluations"><i class="fa fa-arrow-circle-right"></i> EVALUATION </a></li>
              </ul>
            </li>
            <li>
              <a href="#/ipcr">
                <div class="menu-icon">
                  <i class="fa fa-cubes"></i>
                </div>
                <div> IPCR </div>
              </a>
            </li> 
            
            <li>
              <a href="#/service-records">
                <div class="menu-icon">
                  <i class="fa fa-archive"></i>
                </div>
                <div> SERVICE RECORD </div>
              </a>
            </li>
            <?php  

            if($permissionCount > 0){

              echo '<div class="clearfix"></div><hr>';

            }

            ?>
            <?php if (hasAccess('employees/module', $currentUser)): ?>           
            <li>
              <a class="text-center" href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <i class = "fa fa-users"></i>
                </div>
                <div> EMPLOYEES WELFARE ADMINISTRATION </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('employee management/index', $currentUser)): ?>
                  <li><a href="#/employees"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE MANAGEMENT </a></li>
                <?php endif ?> 
                <?php if (hasAccess('pds approval/index', $currentUser)): ?>
                  <li><a href="#/pds-approvals"><i class="fa fa-arrow-circle-right"></i> PDS APPROVAL </a></li>
                <?php endif ?> 
                <hr>
                <?php if (hasAccess('employee bank accounts/index', $currentUser)): ?>
                  <li><a href="#/bank-accounts"><i class="fa fa-arrow-circle-right"></i> BANK ACCOUNT INFORMATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('employee allowances/index', $currentUser)): ?>
                  <li><a href="#/allowances"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE ALLOWANCES </a></li>
                <?php endif ?>
                <?php if (hasAccess('employee bonuses/index', $currentUser)): ?>
                  <li><a href="#/bonuses"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE BONUSES </a></li>
                <?php endif ?>
                <?php if (hasAccess('employee incentives/index', $currentUser)): ?>
                  <li><a href="#/employee-incentive"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE INCENTIVES </a></li>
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
              <a class="text-center" href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                <div class="menu-icon">
                  <span data-icon=""><i class="fa fa-clipboard fa-2x"></i></span>
                </div>
                <div> ORGANIZATIONAL MANAGEMENT </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('plantilla personnel/index', $currentUser)): ?>
                  <li><a href="#plantilla-personnels"><i class="fa fa-arrow-circle-right"></i> PLANTILLA PERSONNEL </a></li>
                <?php endif ?>
                <?php if (hasAccess('casual/index', $currentUser)): ?>
                  <!-- <li><a href="#casuals"><i class="fa fa-arrow-circle-right"></i> CASUAL </a></li> -->
                <?php endif ?>
                <?php if (hasAccess('job order/index', $currentUser)): ?>
                  <li><a href="#job-orders"><i class="fa fa-arrow-circle-right"></i> JOB ORDER </a></li>
                <?php endif ?>
                <?php if (hasAccess('contract of services/index', $currentUser)): ?>
                  <li><a href="#contract-service"><i class="fa fa-arrow-circle-right"></i> CONTRACT OF SERVICES </a></li>
                <?php endif ?>
                <?php if (hasAccess('viewing of expired contracts/index', $currentUser)): ?>
                  <li><a href="#expired-contracts"><i class="fa fa-arrow-circle-right"></i> VIEWING OF EXPIRED CONTRACTS </a></li>
                <?php endif ?>
                <?php if (hasAccess('list of filled/unfilled positions/index', $currentUser)): ?>
                <li><a href="#filled-unfilled-positions"><i class="fa fa-arrow-circle-right"></i> LIST OF FILLED/UNFILLED POSITIONS </a></li>
                <?php endif ?>
                <hr>
                <?php if (hasAccess('nlp organizational chart/index', $currentUser)): ?>
                <li><a href="#organizational-chart"><i class="fa fa-arrow-circle-right"></i> NLP ORGANIZATIONAL CHART </a></li>
                <?php endif ?>
                <?php if (hasAccess('nlp functional chart/index', $currentUser)): ?>
                <li><a href="#functional-chart"><i class="fa fa-arrow-circle-right"></i> NLP FUNCTIONAL CHART </a></li>
                <?php endif ?>
                <?php if (hasAccess('nlp position chart/index', $currentUser)): ?>
                <li><a href="#position-chart"><i class="fa fa-arrow-circle-right"></i> NLP POSITION CHART </a></li>
                <?php endif ?>
                <?php if (hasAccess('nlp job description/index', $currentUser)): ?>
                <li><a href="#job-descriptions"><i class="fa fa-arrow-circle-right"></i> NLP JOB DESCRIPTION </a></li>
                <?php endif ?>
              </ul>
            </li>
            <?php endif ?>
            <?php if (hasAccess('attendance/module', $currentUser)): ?>   
            <li>
              <a class="text-center" href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-clock-o"></i>
                </div>
                <div> TIME KEEPING </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('daily time record/index', $currentUser)): ?>
                  <li><a href="#/daily-time-records"><i class="fa fa-arrow-circle-right"></i> DAILY TIME RECORD </a></li>
                <?php endif ?>
                <hr>
                <?php if (hasAccess('accomplishment report approval/index', $currentUser)): ?>
                  <li><a href="#/admin-accomplishment-reports"><i class="fa fa-arrow-circle-right"></i> ACCOMPLISHMENT REPORT APPROVAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('compensatory time-off approval/index', $currentUser)): ?>
                  <li><a href="#/admin-compensatory-time-off"><i class="fa fa-arrow-circle-right"></i> COMPENSATORY TIME-OFF APPROVAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('vehicle requests approval/index', $currentUser)): ?>
                <li><a href="#/admin-vehicle-requests"><i class="fa fa-arrow-circle-right"></i> VEHICLE REQUESTS APPROVAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('locator slip approval/index', $currentUser)): ?>
                  <li><a href="#/admin-locator-slip"><i class="fa fa-arrow-circle-right"></i> LOCATOR SLIP APPROVAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('payslip approval/index', $currentUser)): ?>
                  <li><a href="#/admin-payslip"><i class="fa fa-arrow-circle-right"></i> PAYSLIP APPROVAL </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('pass slip approval/index', $currentUser)): ?>
                  <li><a href="#/admin-pass-slip"><i class="fa fa-arrow-circle-right"></i> PASS SLIP APPROVAL </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('leave application approval/index', $currentUser)): ?>
                  <li><a href="#/admin-leave-application"><i class="fa fa-arrow-circle-right"></i> LEAVE APPLICATION APPROVAL </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('travel order application approval/index', $currentUser)): ?>
                  <li><a href="#/admin-travel-order-application"><i class="fa fa-arrow-circle-right"></i> TRAVEL ORDER APPLICATION APPROVAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('permit to leave station approval/index', $currentUser)): ?>
                  <li><a href="#/admin-leave-stations"><i class="fa fa-arrow-circle-right"></i> PERMIT TO LEAVE STATION APPROVAL </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('dtr manual entry request approval/index', $currentUser)): ?>
                 <li><a href="#/admin-dtr-manual-entry-requests"><i class="fa fa-arrow-circle-right"></i> DTR MANUAL ENTRY REQUEST </a></li>
                <?php endif ?>
              </ul>
            </li>
            <?php endif ?>
            <?php if (hasAccess('payroll/module', $currentUser)): ?> 
            <li>
              <a class="text-center" href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown" >
                <div class="menu-icon">
                  <i class="fa fa-money"></i>
                </div>
                <div> PAYROLL MANAGEMENT </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('payroll processing/index', $currentUser)): ?>
                  <li><a href="#/payrolls"><i class="fa fa-arrow-circle-right"></i> PAYROLL PROCESSING </a></li>
                <?php endif ?>
                <?php if (hasAccess('payroll generation/index', $currentUser)): ?>
                  <li><a href="#/payroll-generation"><i class="fa fa-arrow-circle-right"></i> PAYROLL GENERATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('disbursement voucher/index', $currentUser)): ?>
                  <li><a href="#/disbursement-voucher"><i class="fa fa-arrow-circle-right"></i> DISBURSEMENT VOUCHER </a></li>
                <?php endif ?>
                
                <hr>
                <?php if (hasAccess('salary/index', $currentUser)): ?>
                  <li><a href="#/salary"><i class="fa fa-arrow-circle-right"></i> FIRST/LAST SALARY </a></li>
                <?php endif ?>
                <?php if (hasAccess('pay register/index', $currentUser)): ?>
                  <li><a href="#/pay-register"><i class="fa fa-arrow-circle-right"></i> PAY REGISTER </a></li>
                <?php endif ?>
                <?php if (hasAccess('bir computation/index', $currentUser)): ?>
                <li><a href="#/tax"><i class="fa fa-arrow-circle-right"></i> BIR COMPUTATION </a></li>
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
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown" >
                <div class="menu-icon">
                  <i class="fa fa-tasks"></i>
                </div>
                <div> PLANTILLA </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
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
               <!--  <?php if (hasAccess('magna carta registration/index', $currentUser)): ?>
                <li><a href="#/magnacarta-registration"><i class="fa fa-arrow-circle-right"></i> MAGNA CARTA REGISTRATION </a></li>
                <?php endif ?> -->
                <hr>
                <?php if (hasAccess('item number/index', $currentUser)): ?>
                <li><a href="#/plantilla-item"><i class="fa fa-arrow-circle-right"></i> ITEM NUMBER </a></li>
                <?php endif ?>
                <?php if (hasAccess('salary schedule/index', $currentUser)): ?>
                <li><a href="#/plantilla-salary-schedule"><i class="fa fa-arrow-circle-right"></i> SALARY SCHEDULE </a></li>
                <?php endif ?>
                <?php if (hasAccess('position/index', $currentUser)): ?>
                <li><a href="#/plantilla-position"><i class="fa fa-arrow-circle-right"></i> POSITION </a></li>
                <?php endif ?>
              </ul>
            </li>
            <?php endif ?>
            <?php if (hasAccess('recruitment/module', $currentUser)): ?> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-archive"></i>
                </div>
                <div> RECRUITMENT </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('publication of vacant positions/index', $currentUser)): ?>
                  <li><a href="#/publication-vacant-positions"><i class="fa fa-arrow-circle-right"></i> PUBLICATION OF VACANT POSITIONS </a></li>
                <?php endif ?> 
                <?php if (hasAccess('build-up of application/index', $currentUser)): ?>
                  <li><a href="#/walk-in-applicants"><i class="fa fa-arrow-circle-right"></i> BUILD-UP OF APPLICATIONS </a></li>
                <?php endif ?>
                <?php if (hasAccess('premiliminary evaluation/index', $currentUser)): ?>
                  <li><a href="#/preliminary-evaluations"><i class="fa fa-arrow-circle-right"></i> PRELIMINARY EVALUATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('shortlist pet/index', $currentUser)): ?>
                  <li><a href="#/shortlist-pet"><i class="fa fa-arrow-circle-right"></i> SHORTLIST (PRE EMPLOYMENT TEST) </a></li>
                <?php endif ?>
                <?php if (hasAccess('shortlist/index', $currentUser)): ?>
                  <li><a href="#/short-lists"><i class="fa fa-arrow-circle-right"></i> SHORTLIST (FOR INTERVIEW) </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('selection process maintenance/index', $currentUser)): ?>
                  <li><a href="#/selection-process"><i class="fa fa-arrow-circle-right"></i> SELECTION PROCESS MAINTENANCE </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('final selection line up/index', $currentUser)): ?>
                  <li><a href="#/approval-applicants"><i class="fa fa-arrow-circle-right"></i> FINAL SELECTION LINE UP </a></li>
                <?php endif ?>
              </ul>
            </li>
            <?php endif ?>
            <?php if (hasAccess('learning and development/module', $currentUser)): ?>   
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-signal"></i>
                </div>
                <div> L & D </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('l & d titles/index', $currentUser)): ?>
                  <li><a href="#/training-title"><i class="fa fa-arrow-circle-right"></i> L & D TRAINING </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('resource persons/index', $currentUser)): ?>
                  <li><a href="#/resource-people"><i class="fa fa-arrow-circle-right"></i> RESOURCE PERSONS </a></li>
                <?php endif ?> -->
                <!-- <?php if (hasAccess('l & d activity proposals/index', $currentUser)): ?>
                  <li><a href="#/training-recomendation"><i class="fa fa-arrow-circle-right"></i> L & D ACTIVITY PROPOSALS </a></li>
                <?php endif ?> -->
                <!-- <?php if (hasAccess('l & d activity plan/index', $currentUser)): ?>
                  <li><a href="#/training-activity"><i class="fa fa-arrow-circle-right"></i> L & D ACTIVITY PLAN </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('l & d nomination/index', $currentUser)): ?>
                  <li><a href="#/training-nomination"><i class="fa fa-arrow-circle-right"></i> L & D NOMINATION </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('l & d local training evaluation sheet/index', $currentUser)): ?>
                  <li><a href="#/training-evaluation-sheet"><i class="fa fa-arrow-circle-right"></i> L & D LOCAL TRAINING EVAULATION SHEET </a></li>
                <?php endif ?>
                <?php if (hasAccess('l & d scholarship evaluation sheet/index', $currentUser)): ?>
                  <li><a href="#/training-scholarship-sheet"><i class="fa fa-arrow-circle-right"></i> L & D SCHOLARSHIP EVAULATION SHEET </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('training attendance/index', $currentUser)): ?>
                  <li><a href="#/training-attendance"><i class="fa fa-arrow-circle-right"></i> L & D ATTENDANCE </a></li>
                <?php endif ?>
                <?php if (hasAccess('l & d evaluation report/index', $currentUser)): ?>
                  <li><a href="#/training-evaluation"><i class="fa fa-arrow-circle-right"></i> L & D EVALUATION REPORT </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('training providers/index', $currentUser)): ?>
                <li><a href="#/training-provider"><i class="fa fa-arrow-circle-right"></i> TRAINING PROVIDERS </a></li>
                <?php endif ?>
                <?php if (hasAccess('training facilities/index', $currentUser)): ?>
                <li><a href="#/training-facility"><i class="fa fa-arrow-circle-right"></i> TRAINING FACILITIES </a></li>
                <?php endif ?> -->
                <!-- <?php if (hasAccess('training calendar build-up/index', $currentUser)): ?>
                <li><a href="#/training-calendar"><i class="fa fa-arrow-circle-right"></i> L & D CALENDAR </a></li>
                <?php endif ?> -->
                <?php if (hasAccess('training summary/index', $currentUser)): ?>
                <!-- <li><a href="#/training-summary"><i class="fa fa-arrow-circle-right"></i> TRAINING SUMMARY </a></li> -->
                <?php endif ?>
                <!-- <?php if (hasAccess('lap/index', $currentUser)): ?>
                <li><a href="#/lap"><i class="fa fa-arrow-circle-right"></i> LAP </a></li>
                <?php endif ?> -->
              </ul>
            </li> 
            <?php endif ?>
            <?php if (hasAccess('rewards and recognition/module', $currentUser)): ?> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-line-chart"></i>
                </div>
                <div> REWARDS & RECOGNITION </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('national award proposals/index', $currentUser)): ?>
                  <li><a href="#/national-award"><i class="fa fa-arrow-circle-right"></i> AWARDS </a></li>
                <?php endif ?>
                <?php if (hasAccess('national award nomination/index', $currentUser)): ?>
                  <li><a href="#/national-award-nomination"><i class="fa fa-arrow-circle-right"></i> NOMINATIONS </a></li>
                <?php endif ?>
                <?php if (hasAccess('national award beneficiary/index', $currentUser)): ?>
                  <li><a href="#/national-award-beneficiary"><i class="fa fa-arrow-circle-right"></i> AWARDEES </a></li>
                <?php endif ?>
                <!-- <hr>
                <?php if (hasAccess('agency level award/index', $currentUser)): ?>
                  <li><a href="#/agency-level-award"><i class="fa fa-arrow-circle-right"></i> AGENCY LEVEL AWARD  NOMINATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('agency level award beneficiary/index', $currentUser)): ?>
                  <li><a href="#/agency-level-award-beneficiary"><i class="fa fa-arrow-circle-right"></i> AGENCY LEVEL AWARD BENEFICIARY </a></li>
                <?php endif ?>
                <hr>
                <?php if (hasAccess('incentives/index', $currentUser)): ?>
                  <li><a href="#/incentives"><i class="fa fa-arrow-circle-right"></i> INCENTIVES NOMINATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('incentives beneficiary/index', $currentUser)): ?>
                  <li><a href="#/incentive-beneficiary"><i class="fa fa-arrow-circle-right"></i> INCENTIVES BENEFICIARY </a></li>
                <?php endif ?> -->
              </ul>
            </li>
            <?php endif ?>
            <?php if (hasAccess('performance/module', $currentUser)): ?>
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-cubes"></i>
                </div>
                <div> PERFORMANCE </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('opcr/index', $currentUser)): ?>
                  <li><a href="#/opcr"><i class="fa fa-arrow-circle-right"></i> OPCR </a></li>
                <?php endif ?>
                <?php if (hasAccess('dpcr/index', $currentUser)): ?>
                  <li><a href="#/dpcr"><i class="fa fa-arrow-circle-right"></i> DPCR </a></li>
                <?php endif ?>
                <?php if (hasAccess('ipcr/index', $currentUser)): ?>
                  <li><a href="#/admin-ipcr"><i class="fa fa-arrow-circle-right"></i> IPCR </a></li>
                <?php endif ?>
                <?php if (hasAccess('office performance indicator/index', $currentUser)): ?>
                  <li><a href="#/office-performance-indicator"><i class="fa fa-arrow-circle-right"></i> OFFICE PERFORMANCE INDICATOR </a></li>
                <?php endif ?>
                <?php if (hasAccess('spms calendar/index', $currentUser)): ?>
                  <li><a href="#/spms-calendar"><i class="fa fa-arrow-circle-right"></i> SPMS CALENDAR </a></li>
                <?php endif ?>
                <?php if (hasAccess('performance monitoring/index', $currentUser)): ?>
                  <li><a href="#/performance-monitoring"><i class="fa fa-arrow-circle-right"></i> PERFORMANCE MONITORING AND COACHING </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('performance monitoring written tasks/index', $currentUser)): ?>
                  <li><a href="#/performance-monitoring-written-tasks"><i class="fa fa-arrow-circle-right"></i> PERFORMANCE MONITORING OF TRAGETS(WRITTEN TASKS) </a></li>
                <?php endif ?>
                <?php if (hasAccess('performance monitoring - non written tasks/index', $currentUser)): ?>
                  <li><a href="#/performance-monitoring-non-written-tasks"><i class="fa fa-arrow-circle-right"></i> PERFORMANCE MONITORING OF TRAGETS(NON-WRITTEN TASKS) </a></li>
                <?php endif ?>
                <?php if (hasAccess('performance monitoring customer satisfaction/index', $currentUser)): ?>
                  <li><a href="#/performance-monitoring-customer-satisfaction"><i class="fa fa-arrow-circle-right"></i> PERFORMANCE MONITORING OF CUSTOMER SATISFACTION </a></li>
                <?php endif ?> -->
                <!-- <?php if (hasAccess('calendar of activities/index', $currentUser)): ?>
                <li><a href="#/calendar-activities"><i class="fa fa-arrow-circle-right"></i> CALENDAR OF ACTIVITIES </a></li>
                <?php endif ?> -->
              </ul>
            </li>
            <?php endif ?> 
            
            <?php if (hasAccess('compentency/module', $currentUser)): ?> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-paper-plane-o"></i>
                </div>
                <div> COMPETENCY </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('competencies maintenance/index', $currentUser)): ?>
                <li><a href="#/competencies-maintenance"><i class="fa fa-arrow-circle-right"></i> COMPETENCIES MAINTENANCE </a></li>
                <?php endif ?>
                <?php if (hasAccess('position profiling/index', $currentUser)): ?>
                <li><a href="#/position-profiling"><i class="fa fa-arrow-circle-right"></i> POSITION PROFILING </a></li>
                <?php endif ?>
                <?php if (hasAccess('rater build-up/index', $currentUser)): ?>
                <li><a href="#/rater-build-up"><i class="fa fa-arrow-circle-right"></i> RATER BUILD-UP </a></li>
                <?php endif ?>
                <?php if (hasAccess('comptencies assessment/index', $currentUser)): ?>
                <li><a href="#/admin-competencies-assessment"><i class="fa fa-arrow-circle-right"></i> COMPETENCY ASSESSMENTS </a></li>
                <?php endif ?>
                <?php if (hasAccess('evaluation/index', $currentUser)): ?>
                <li><a href="#/admin-evaluations"><i class="fa fa-arrow-circle-right"></i> EVALUATION </a></li>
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
            <?php if (hasAccess('report/module', $currentUser)): ?> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-folder"></i>
                </div>
                <div> REPORT </div>
              </a>
              <ul class="dropdown-menu" role="menu" >
                <?php if (hasAccess('employee masterlist/index', $currentUser)): ?>
                <li><a href="#/employee-masterlists"><i class="fa fa-arrow-circle-right"></i> EMPLOYEE MASTERLIST </a></li>
                <?php endif ?>
                <?php if (hasAccess('regular plantilla/index', $currentUser)): ?>
                <li><a href="#/regular-appointments"><i class="fa fa-arrow-circle-right"></i> REGULAR PLANTILLA </a></li>
                <?php endif ?>
                <?php if (hasAccess('casual report/index', $currentUser)): ?>
                <li><a href="#/casual-appointments"><i class="fa fa-arrow-circle-right"></i> CASUAL </a></li>
                <?php endif ?>
                <?php if (hasAccess('job order report/index', $currentUser)): ?>
                <li><a href="#/jo-appointments"><i class="fa fa-arrow-circle-right"></i> JOB ORDER </a></li>
                <?php endif ?>
                <?php if (hasAccess('contract of service report/index', $currentUser)): ?>
                <li><a href="#/cos-appointments"><i class="fa fa-arrow-circle-right"></i> CONTRACT OF SERVICE </a></li>
                <?php endif ?>
                <?php if (hasAccess('notice of salary adjustment report/index', $currentUser)): ?>
                <li><a href="#/nosa"><i class="fa fa-arrow-circle-right"></i> NOTICE OF SALARY ADJUSTMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('plantilla template/index', $currentUser)): ?>
                <li><a href="#/plantilla-template"><i class="fa fa-arrow-circle-right"></i> PLANTILLA TEMPLATE </a></li>
                <?php endif ?>
                <?php if (hasAccess('ces report/index', $currentUser)): ?>
                  <li><a href="#/ces"><i class="fa fa-arrow-circle-right"></i> CES REPORTS </a></li>
                <?php endif ?>
                <?php if (hasAccess('pwd report/index', $currentUser)): ?>
                  <li><a href="#/pwd"><i class="fa fa-arrow-circle-right"></i> PWD REPORT </a></li>
                <?php endif ?>
                <?php if (hasAccess('rees report/index', $currentUser)): ?>
                  <li><a href="#/rees"><i class="fa fa-arrow-circle-right"></i> REPORT ON SEPARATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('ropa report/index', $currentUser)): ?>
                  <li><a href="#/ropa"><i class="fa fa-arrow-circle-right"></i> REPORT ON ABSORPTION RATE </a></li>
                <?php endif ?>
                <?php if (hasAccess('job order monitoring/index', $currentUser)): ?>
                  <li><a href="#/job-order-monitoring"><i class="fa fa-arrow-circle-right"></i> JOB ORDER MONITORING </a></li>
                <?php endif ?>
                <?php if (hasAccess('step increment monitoring/index', $currentUser)): ?>
                  <li><a href="#/step-increment-monitoring"><i class="fa fa-arrow-circle-right"></i> STEP INCREMENT MONITORING </a></li>
                <?php endif ?>
                <?php if (hasAccess('attendance report/index', $currentUser)): ?>
                  <li><a href="#/attendance-report"><i class="fa fa-arrow-circle-right"></i> ATTENDANCE REPORT </a></li>
                <?php endif ?>
              </ul>
            </li>   
            <?php endif ?>
            <?php if (hasAccess('settings/module', $currentUser)): ?> 
            <li>
              <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown"  >
                <div class="menu-icon">
                  <i class = "fa fa-cog"></i>
                </div>
                <div> SETTINGS </div>
              </a>
              <ul class="dropdown-menu" role="menu" style="right: 0!important">
                <?php if (hasAccess('organization information/index', $currentUser)): ?>
                  <li><a href="#/settings"><i class="fa fa-arrow-circle-right"></i> ORGANIZATION INFORMATION </a></li>
                <?php endif ?>
                <?php if (hasAccess('chart of accounts/index', $currentUser)): ?>
                  <li><a href="#/accounts"><i class="fa fa-arrow-circle-right"></i> UACS </a></li>
                <?php endif ?>
                <?php if (hasAccess('signatory/index', $currentUser)): ?>
                  <li><a href="#/signatory"><i class="fa fa-arrow-circle-right"></i> SIGNATORY MANAGEMENT </a></li>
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
                  <li><a href="#/cse"><i class="fa fa-arrow-circle-right"></i> CSE MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('work suspension management/index', $currentUser)): ?>
                  <li><a href="#/work-suspension-management"><i class="fa fa-arrow-circle-right"></i> WORK SUSPENSION MANAGEMENT </a></li>
                <?php endif ?>
                <?php if (hasAccess('vehicle management/index', $currentUser)): ?>
                  <li><a href="#/vehicle-management"><i class="fa fa-arrow-circle-right"></i> VEHICLE MANAGEMENT </a></li>
                <?php endif ?>

                <?php if (hasAccess('overtime management/index', $currentUser)): ?>
                  <li><a href="#/overtime"><i class="fa fa-arrow-circle-right"></i> OVERTIME MANAGEMENT </a></li>
                <?php endif ?>

                <hr>
                <?php if (hasAccess('office/index', $currentUser)): ?>
                <li><a href="#/plantilla-office"><i class="fa fa-arrow-circle-right"></i> OFFICE </a></li>
                <?php endif ?>
                <?php if (hasAccess('division/index', $currentUser)): ?>
                <li><a href="#/plantilla-division"><i class="fa fa-arrow-circle-right"></i> DIVISION </a></li>
                <?php endif ?>
                <?php if (hasAccess('section/index', $currentUser)): ?>
                <li><a href="#/plantilla-section"><i class="fa fa-arrow-circle-right"></i> SECTION </a></li>
                <?php endif ?>
                <!-- <?php if (hasAccess('service/index', $currentUser)): ?>
                <li><a href="#/plantilla-service"><i class="fa fa-arrow-circle-right"></i> SERVICE </a></li>
                <?php endif ?>
                <?php if (hasAccess('unit/index', $currentUser)): ?>
                <li><a href="#/plantilla-unit"><i class="fa fa-arrow-circle-right"></i> UNIT </a></li>
                <?php endif ?> -->
                <hr>
                <?php if (hasAccess('announcement/index', $currentUser)): ?>
                  <li><a href="#/posts"><i class="fa fa-arrow-circle-right"></i> ANNOUNCEMENT </a></li>
                <?php endif ?>
                <li><a href="#/post-category"><i class="fa fa-arrow-circle-right"></i> ANNOUNCEMENT CATEGORY </a></li>
                <li><a href="#/post-subcategory"><i class="fa fa-arrow-circle-right"></i> ANNOUNCEMENT SUB CATEGORY </a></li>
                <li><a href="#/post-comments"><i class="fa fa-arrow-circle-right"></i> ANNOUNCEMENT COMMENTS </a></li>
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
                <?php if (hasaccess('backup manager/index', $currentUser)): ?>
                <li><a href="#/backup"><i class="fa fa-arrow-circle-right"></i> BACKUP MANAGER</a></li>
                <?php endif ?>
              </ul>
            </li>
            <?php endif ?>  
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="clearfix"></div>
</div>
