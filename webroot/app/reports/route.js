app.config(function($routeProvider) {

  $routeProvider

  .when('/employee-masterlists', {

    templateUrl: tmp + 'reports__employee_masterlists',

    controller: 'EmployeeMasterlistsController',

  })

  .when('/employee-demographics', {

    templateUrl: tmp + 'reports__employee_demographics',

    controller: 'EmployeeDemographicsController',

  })

  .when('/personnel-lists', {

    templateUrl: tmp + 'reports__personnel_lists',

    controller: 'PersonnelListsController',

  })

  .when('/regular-appointments', {

    templateUrl: tmp + 'reports__regular_appointments',

    controller: 'RegularAppointmentController',

  })

  .when('/casual-appointments', {

    templateUrl: tmp + 'reports__casual_appointments',

    controller: 'CasualAppointmentController',

  })

  .when('/jo-appointments', {

    templateUrl: tmp + 'reports__jo_appointments',

    controller: 'JoAppointmentController',

  })

  .when('/cos-appointments', {

    templateUrl: tmp + 'reports__cos_appointments',

    controller: 'CosAppointmentController',

  })

  .when('/nosa', {

    templateUrl: tmp + 'reports__nosa',

    controller: 'NosaController',

  })

  .when('/plantilla-template', {

    templateUrl: tmp + 'reports__plantilla_template',

    controller: 'PlantillaTemplateController',

  })

  .when('/step-increment-monitoring', {

    templateUrl: tmp + 'reports__step_increment_monitoring',

    controller: 'StepIncrementMonitoringController',

  })

  .when('/job-order-monitoring', {

    templateUrl: tmp + 'reports__job_order_monitoring',

    controller: 'JobOrderMonitoringController',

  })

  .when('/pay-register', {

    templateUrl: tmp + 'reports__pay_register',

    controller: 'PayRegisterController',

  })

  .when('/attendance-report', {

    templateUrl: tmp + 'reports__attendance_report',

    controller: 'AttendanceReportController',

  })

  .when('/monthly-attendance-report', {

    templateUrl: tmp + 'reports__monthly_attendance_report',

    controller: 'MonthlyAttendanceReportController',

  })

  .when('/monthly-leave-credits-accrual', {

    templateUrl: tmp + 'reports__monthly_leave_credits_accrual',

    controller: 'MonthlyLeaveCreditsAccrualController',

  })

  .when('/salaries-tax', {

    templateUrl: tmp + 'reports__salaries_tax',

    controller: 'SalariesTaxController',

  })

});