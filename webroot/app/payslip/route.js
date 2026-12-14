app.config(function($routeProvider) {

  $routeProvider

  .when('/payslip', {

    templateUrl: tmp + 'payslip__index',

    controller: 'PayslipController',

  })

  .when('/payslip/add', {

    templateUrl: tmp + 'payslip__add',

    controller: 'PayslipAddController',

  })

  .when('/payslip/edit/:id', {

   templateUrl: tmp + 'payslip__edit',

   controller: 'PayslipEditController',

  })

  .when('/payslip/view/:id', {

    templateUrl: tmp + 'payslip__view',

    controller: 'PayslipViewController',

  })

  .when('/admin-payslip', {

    templateUrl: tmp + 'payslip__admin_index',

    controller: 'AdminPayslipController',

  })

  .when('/admin-payslip/add', {

    templateUrl: tmp + 'payslip__admin_add',

    controller: 'AdminPayslipAddController',

  })

  .when('/admin-payslip/edit/:id', {

   templateUrl: tmp + 'payslip__admin_edit',

   controller: 'AdminPayslipEditController',

  })

  .when('/admin-payslip/view/:id', {

    templateUrl: tmp + 'payslip__admin_view',

    controller: 'AdminPayslipViewController',

  });

});


