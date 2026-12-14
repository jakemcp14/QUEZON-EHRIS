app.config(function($routeProvider) {

  $routeProvider

    .when('/leave-credit', {

    templateUrl: tmp + 'leave_credit__index',

    controller: 'LeaveCreditController',

 })

    .when('/leave-credit/add', {

     templateUrl: tmp + 'leave_credit__add',

     controller: 'LeaveCreditAddController',

 })

    .when('/leave-credit/view/:id', {

    templateUrl: tmp + 'leave_credit__view',

    controller: 'LeaveCreditViewController',

  })

  .when('/leave-credit/edit/:id', {

    templateUrl: tmp + 'leave_credit__edit',

    controller: 'LeaveCreditEditController',

  })

  .when('/leave-credit/employee', {

    templateUrl: tmp + 'leave_credit__employee',

    controller: 'LeaveCreditEmployeeController',

  })

  .when('/leave-credit/coc', {

    templateUrl: tmp + 'leave_credit__coc',

    controller: 'CocEmployeeController',

  });

});