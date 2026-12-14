app.config(function($routeProvider) {

  $routeProvider

  .when('/payroll-generation', {

    templateUrl: tmp + 'payroll_generation__index',

    controller: 'PayrollGenerationController',

  })

   .when('/payroll-generation/add', {

     templateUrl: tmp + 'payroll_generation__add',

     controller: 'PayrollGenerationAddController',

   })

  .when('/payroll-generation/edit/:id', {

    templateUrl: tmp + 'payroll_generation__edit',

    controller: 'PayrollGenerationEditController',

  })

  .when('/payroll-generation/view/:id', {

    templateUrl: tmp + 'payroll_generation__view',

    controller: 'PayrollGenerationViewController',

  });

});