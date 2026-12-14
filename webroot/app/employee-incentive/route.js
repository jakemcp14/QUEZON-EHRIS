app.config(function($routeProvider) {

  $routeProvider

  .when('/employee-incentive', {

    templateUrl: tmp + 'employee_incentive__index',

    controller: 'EmployeeIncentivesController',

  })

  .when('/employee-incentive/add', {

    templateUrl: tmp + 'employee_incentive__add',

    controller: 'EmployeeIncentivesAddController',

  })

  .when('/employee-incentive/add-multiple', {

    templateUrl: tmp + 'employee_incentive__add_multiple',

    controller: 'EmployeeIncentivesAddMultipleController',

  })

  .when('/employee-incentive/view/:id', {

    templateUrl: tmp + 'employee_incentive__view',

    controller: 'EmployeeIncentivesViewController',

  })

  .when('/employee-incentive/edit/:id', {

    templateUrl: tmp + 'employee_incentive__edit',

    controller: 'EmployeeIncentivesEditController',

  });

});


