app.config(function($routeProvider) {

  $routeProvider

  .when('/employees', {

    templateUrl: tmp + 'employees__index',

    controller: 'EmployeeController',

  })

  .when('/employees/add', {

    templateUrl: tmp + 'employees__add',

    controller: 'EmployeeAddController',

  })

  .when('/employees/edit/:id', {

    templateUrl: tmp + 'employees__edit',

    controller: 'EmployeeEditController',

  })

  .when('/employees/view/:id', {

    templateUrl: tmp + 'employees__view',

    controller: 'EmployeeViewController',

  });

});