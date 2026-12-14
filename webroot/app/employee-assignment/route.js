app.config(function($routeProvider) {

  $routeProvider

  .when('/employee-assignment', {

    templateUrl: tmp + 'employee_assignment__index',

    controller: 'EmployeeAssignmentController',

  })

  .when('/employee-assignment/add', {

    templateUrl: tmp + 'employee_assignment__add',

    controller: 'EmployeeAssignmentAddController',

 })

  .when('/employee-assignment/edit/:id', {

    templateUrl: tmp + 'employee_assignment__edit',

    controller: 'EmployeeAssignmentEditController',

  });

});


