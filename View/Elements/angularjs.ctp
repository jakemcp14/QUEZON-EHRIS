<!-- angularjs library -->
<script type="text/javascript" src="<?php echo $serverUrl ?>assets/plugins/angular/angular.min.js"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>assets/plugins/angular/angular-route.min.js"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>assets/plugins/angular/angular-resource.min.js"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>assets/plugins/angular-loading/loading-bar.js"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>assets/plugins/angular/angular-selectize.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script type="text/javascript" src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<!-- angularjs app -->
<script type="text/javascript" src="<?php echo $serverUrl ?>app/app.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>app/directives.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>app/filters.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>app/services.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $serverUrl ?>app/controllers.js?version=<?php echo time() ?>"></script>

<!-- angularjs scripts -->
<?php
$scripts = array(

  // EMPLOYEES MODULE

  'employees',

  'employment-status-management',

  'bank-accounts',

  'allowances',

  'action-plan',


  'bonuses',

  'personal-deductions',

  'leave-credit',

  'loans',

  'loan-payments',

  's-and-l',

  'hazard-pay',

  'longevity-pay',

  'employment-certificate',

  'employment-clearance',

  'employment-lawop',



  //OMM

  'plantilla-personnels',

  'contractual',

  'probationary',

  'loan-request',

  'outsource',

  'permanent',

  'coterminous',

  'casuals',

  'job-orders',

  'contract-service',

  'expired-contracts',

  'filled-unfilled-positions',

  'organizational-chart',

  'functional-chart',

  'position-chart',

  'job-descriptions',

  // ATTENDANCE MODULE

  'daily-time-records',

  'compensatory-time-off',

  'accomplishment-reports',

  'vehicle-requests',

  'locator-slip',

  'pass-slip',

  'leave-application',

  'authority-to-render-overtime',

  'official-travel-request',

  'loyalty-request',

  'leave-stations',

  // PAYROLL MODULE

  'payrolls',

  'payroll-generation',

  'disbursement-voucher',

  'salary',

  'contributions',

  'tax',

  'social-security-system',

  'government-service',

  'philhealth',

  'pag-ibig',

  // PLANTILLA MODULE

  'plantillas',

  'generation-salary-adjustment',

  'generation-step-increment',

  'promotion',

  'plantilla-item',

  'plantilla-salary-schedule',

  'plantilla-position',

  //RECRUITMENT MODULE

  'publication-vacant-positions',

  'walk-in-applicants',

  'online-job-applicants',

  'short-lists',

  'selection-process',

  'approval-applicants',

  //COMPETENCY MODULE

  'competencies-maintenance',

  'position-profiling',

  'rater-build-up',

  'evaluations',

  'generation-idp',

  'generation-odp',

  // L & D MODULE

  'training-recomendation',

  'training-activity',

  'training-provider',

  'resource-people',

  'training-facility',

  'training-title',

  'training-calendar',

  'training-nomination',

  'training-attendance',

  'training-evaluation-sheet',

  'training-scholarship-sheet',

  'training-evaluation',

  'training-summary',

  // R & R MODULE

  'national-award',

  'national-award-nomination',

  'national-award-beneficiary',

  'agency-level-award',

  'agency-level-award-nomination',


  'agency-level-award-beneficiary',

  'incentives',

  'incentives-nomination',

  'incentive-beneficiary',

  // PERFORMANCE MODULE

  'opcr',

  'ipcr',

  'opcr-ipcr',

  'ptwar-performance-evaluation',

  'ptwar-kras-kpis',

  'factors',

  'edit-access-period',

  'performance-monitoring',

  'calendar-activities',

  'activities',

  // PROPERTY MODULE

  'purchase-requests',

  'canvass',

  'purchase-order',

  'property-acknowledgement-receipt',

  'inventory-custodian-slip',

  'acceptance-and-inspection-report',

  'requisition-and-issuance-slip',

  'fund-clusters',

  'registry-of-supplier',

  'purchase-management',

  'stock-card',

  'property-card',

  // REPORTS MODULE

  'dibar',

  'reports',

  // SETTINGS MODULE

  'employee-assignment',

  'settings',

  'work-suspension-management',

  'signatory',

  'accounts',

  'deduction',

  'type-of-allowances',

  'type-of-bonus',

  'type-of-leave',

  'type-of-loan',

  'type-of-national-award',

  'type-of-agency-award',

  'type-of-incentive',

  'holiday-management',

  'pay-type',

  'cse',

  'partitions',

  'plantilla-office',

  'plantilla-division',

  'plantilla-section',

  'plantilla-service',

  'plantilla-unit',

  'posts',

  'post-category',

  'post-subcategory',

  'post-comments',

  'permissions',

  'users',

  'user-logs',

  'backups',


  // SELF SERVICE MODULE

  'attendance',

  'self-calendar',

  'payroll-certification',

  'dtr-manual-entry-requests',

  'leave-cancellation-requests',

  'payroll-deductions',

  'self-daily-time-records',

  'personal-pds-index',

  'service-records',

  'saln',

  'news-and-events',

  'roles',

  'profile',

  'retro'

);

?>

<?php foreach ($scripts as $script): ?>

  <script type="text/javascript" src="<?php echo $serverUrl ?>app/<?php echo $script ?>/service.js<?php echo '?version=' . time() ?>"></script>

  <script type="text/javascript" src="<?php echo $serverUrl ?>app/<?php echo $script ?>/route.js<?php echo '?version=' . time() ?>"></script>

  <script type="text/javascript" src="<?php echo $serverUrl ?>app/<?php echo $script ?>/controller.js<?php echo '?version=' . time() ?>"></script>

<?php endforeach ?>