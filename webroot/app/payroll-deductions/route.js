app.config(function($routeProvider) {

  $routeProvider

    .when('/payroll-deductions', {

    templateUrl: tmp + 'payroll_deductions__index',

    controller: 'PayrollDeductionController',

 });

});