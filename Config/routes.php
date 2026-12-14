<?php

Router::connect('/', array(

  'controller' => 'main',

  'action'     => 'index',

));

Router::connect('/', array(

  'controller' => 'main',

  'action'     => 'index',

));


Router::connect('/bio', array(

  'controller' => 'attendance_api',

  'action' => 'receive'
));

// All three ADMS endpoints → same controller action
Router::connect('/iclock/cdata',     array('controller' => 'attendance_api', 'action' => 'iclock'));
Router::connect('/iclock/getrequest',array('controller' => 'attendance_api', 'action' => 'iclock'));
Router::connect('/iclock/devicecmd', array('controller' => 'attendance_api', 'action' => 'iclock'));

Router::connect('/login', array(

  'controller' => 'main',

  'action' => 'login',

));

Router::connect('/logout', array(

  'controller' => 'main',

  'action'     => 'logout'

));
Router::connect('/attendances/receive', array(
    'controller' => 'attendances', 
    'action' => 'receive'
));
Router::connect('/attendances/receive_batch', array(
    'controller' => 'attendances', 
    'action' => 'receive_batch'
));

Router::connect('/employee_login', array(

  'controller' => 'main',

  'action'     => 'employee_login'

));

Router::connect('/registers', array(

  'controller' => 'main',

  'action'     => 'registers'

));
Router::connect('/timeLogs/fetch', array(

  'controller' => 'timeLogs',

  'action'     => 'fetch'

));
Router::connect('/receive', array(
  'controller' => 'TimeLogs', 
  'action'     => 'receive'
));

// ZKTeco device endpoints - add before default routes
Router::connect('/api/zkt/push', array(
  'controller' => 'zkteco',
  'action' => 'push'
));

// Fallback if device posts to root
Router::connect('/zkteco/push', array(
  'controller' => 'zkteco',
  'action' => 'push'
));

// Another common path devices use
Router::connect('/iclock/cdata', array(
  'controller' => 'zkteco',
  'action' => 'push'
));

Router::connect('/password_request', array(

  'controller' => 'main',

  'action'     => 'password_request'

));

Router::connect('/registers/resetpassword', array(

  'controller' => 'main',

  'action'     => 'resetpassword'

));

Router::connect('/install', array(

  'controller' => 'main',

  'action'     => 'install'

));

Router::connect('/reset', array(

  'controller' => 'main',

  'action'     => 'reset'

));

Router::connect('/test', array(

  'controller' => 'loans',

  'action'     => 'test'

));

Router::connect('/api/member/checkcode', array(

  'controller' => 'members',

  'action'     => 'checkcode'

));

Router::connect('/api/saving/checkcode', array(

  'controller' => 'savings',

  'action'     => 'checkcode'

));

Router::connect('/api/mas-saving/checkcode', array(

  'controller' => 'mas-savings',

  'action'     => 'checkcode'

));

Router::connect('/backup', array(

  'controller' => 'backups',

  'action'     => 'export'

));

Router::connect('/job-opportunity', array(

  'controller' => 'main',

  'action'     => 'job_opportunities'

));

Router::connect('/forgot-password', array(

  'controller' => 'main',

  'action'     => 'forgot_password'

));

Router::connect('/retrieve-password', array(

  'controller' => 'main',

  'action'     => 'retrieve_password'

));

Router::connect('/register', array(

  'controller' => 'main',

  'action'     => 'register'

));
Router::connect('/job-opportunity/apply/:id', array(

  'controller' => 'main',

  'action'     => 'job_opportunities_apply'

));


// api resources

$resources = array(

  'register',

  'dashboard',

  'zkteco',

  'action_plans',

  'loan_request',

  'lawop',

  'opcr_ipcr',

  //OMM

  'filled_unfilled_positions',

  'work_suspension_managements',


  'organizational_charts',

  'functional_charts',

  'position_charts',

  'job_descriptions',

  // SETTINGS

  'settings',

  'signatories',

  'accounts',

  'type_of_leaves',

  'permissions',

  'user_logs',

  'users',

  'user_permissions',

  'backups',

  'select',

  'employees',

  'dibars',

  'employee_pds',

  'employee_childrens',

  'employee_positions',

  'employee_seminars',

  'employee_trainings',

  'employee_performances',

  'seminars',

  'trainings',

  'leaves',

  'employee_documents',

  'advances',

  'cash_advances',

  'meals',

  'vales',

  'stores',

  'overtime_requests',

  'loans',

  'employment_certificates',

  'employment_clearance',

  'employment_statuses',

  'loyalty_requests',

  'loan_types',

  'outside_services',

  'self_daily_time_records',

  'daily_time_records',

  'daily_time_record_subs',

  'employee_performances',

  'philhealths',

  'social_security_systems',

  'government_services',

  'pag_ibigs',

  'social_security_systems',

  'reports',

  'payrolls',

  'payroll_records',

  'bank_accounts',

  'membership_policies',

  'allowances',

  'appointments',

  'payroll_requests',

  'disbursement_vouchers',

  'salaries',

  'other_income_registries',

  'or_postings',

  'rewards',

  'competency_maintenances',

  'position_profilings',

  'rater_build_ups',

  'evaluations',

  'individual_plans',

  'organization_plans',

  'build_opcrs',

  'build_ipcrs',


  'opcrs',

  'ipcrs',
  
  'ptwar_performance_evaluations',

  'ptwar_kras_kpis',

  'factors',

  'edit_access_periods',

  'provincial_developments',

  'investment_programs',

  'el_agendas',

  'balance_scorecards',

  'annual_investments',

  'pcc',

  'posting_dars',

  'pers',

  'activities',

  'calendar_activities',

  'descriptions',

  'categories',

  'learning_developments',

  'performance_managements',

  'new_applicants',

  'plantillas',

  'training_providers',

  'resources',

  'training_facilities',

  'training_titles',

  'training_recomendations',

  'training_activities',

  'training_evaluation_sheets',

  'training_scholarship_sheets',

  'training_evaluations',

  'training_nominations',

  'training_attendances',

  'laps',

  'national_awards',

  'national_award_nominations',

  'national_award_beneficiaries',

  'agency_level_awards',

  'agency_level_award_nominations',

  'agency_level_award_beneficiaries',

  'incentives',

  'incentive_nominations',

  'incentive_beneficiaries',

  'laps',

  'laps',

  'plantilla_offices',

  'plantilla_divisions',

  'plantilla_sections',

  'plantilla_positions',

  'plantilla_items',

  'plantilla_salary_schedules',

  'plantilla_services',

  'plantilla_units',

  'registers',

  'password_requests',

  'publication_vacant_positions',

  'walk_in_applicants',

  'online_job_applicants',

  'selection_processes',

  'approval_applicants',

  'plantilla_personels',

  'compensatory_time_offs',

  'vehicle_requests',

  'locator_slips',

  'leave_applications',

  'accomplishment_reports',

  'travel_applications',

  'leave_permit_applications',

  'service_records',

  'salns',

  'leave_indexs',

  'personal_pds_indexes',

  'id_requests',

  'payroll_certifications',

  'payroll_deductions',

  'casuals',

  'job_orders',

  'leave_credits',

  'application_leaves',

  'tardiness_build_ups',

  'authority_to_render_overtimes',

  'official_travel_requests',

  'generation_salary_adjustments',

  'generation_step_increments',

  'promotions',

  'magnacarta_registrations',

  'leave_without_pays',

  'expired_contracts',

  'plantilla_personnels',

  'contractuals',

  'probationaries',

  'outsources',

  'job_orders',

  'coterminous',

  'permanents',

  'personal_deductions',

  'remittance_repayments',

  'special_payroll_generations',

  'leave_stations',

  'self_leave_stations',

  'obas_applications',

  'obas_sub_applications',

  'id_print_requests',

  'self_id_print_requests',

  'pass_slips',

  'self_pass_slips',

  'self_pasco_applications',

  'pasco_applications',

  'service_records',

  'contract_services',

  'deductions',

  'type_of_allowances',

  'type_of_national_awards',

  'type_of_agency_awards',

  'type_of_incentives',

  'holiday_managements',

  'pay_types',

  'cse',

  'shortlisted_applicants',

  'tax',

  // PROPERTY

  'purchase_requests',

  'canvasses',

  'purchase_orders',

  'property_acknowledgement_receipts',

  'inventory_custodian_slips',

  'acceptance_and_inspection_reports',

  'requisition_and_issuance_slips',

  'fund_clusters',

  'suppliers',

  'purchase_managements',

  'news_and_events',

  'posts',

  'post_categories',

  'post_subcategories',

  'post_comments',

  'roles',

  'bonuses',

  'type_of_bonuses',

  'dtr_manual_entry_requests',

  'leave_cancellation_requests',

  'contributions',

  'profiles',

  'self_calendars',

  'forgot_password',

  'retrieve_password',

  'employee_assignments',

  'retros'

);



Router::connect('/uploads', array('controller' => 'uploads', 'action' => 'index'));
Router::connect('/uploads/*', array('controller' => 'uploads', 'action' => 'file'));

Router::mapResources($resources, array('prefix' => 'api'));

Router::connect('/api/dashboard/pending_counts', array(
  'controller' => 'dashboard',
  'action' => 'api_pending_counts',
  'prefix' => 'api'
));

Router::connect('/api/dashboard/pending_counts.:ext', array(
  'controller' => 'dashboard',
  'action' => 'api_pending_counts',
  'prefix' => 'api'
), array('ext' => 'json'));

Router::parseExtensions('json');

Router::parseExtensions('pdf');



CakePlugin::routes();

require CAKE . 'Config' . DS . 'routes.php';
