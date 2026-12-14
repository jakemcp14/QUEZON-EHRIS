app.config(function($routeProvider) {

  $routeProvider

    .when('/payroll-certification', {

    templateUrl: tmp + 'payroll_certification__index',

    controller: 'PayrollCertificationController',

 })

 //    .when('/departments/add', {

 //     templateUrl: tmp + 'departments__add',

 //     controller: 'DepartmentAddController',

 // })

    .when('/payroll-certifcation/view/:id', {

    templateUrl: tmp + 'payroll_certification__view',

    controller: 'PayrollCertificationViewController',

  })

    .when('/departments/edit/:id', {

    templateUrl: tmp + 'departments__edit',

    controller: 'DepartmentEditController',

  })

;

});