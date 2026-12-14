app.config(function($routeProvider) {

  $routeProvider

    .when('/salary', {

    templateUrl: tmp + 'salary__index',

    controller: 'SalaryController',

  })

  .when('/salary/add', {

    templateUrl: tmp + 'salary__add',

    controller: 'SalaryAddController',

  })

  .when('/salary/view/:id', {

    templateUrl: tmp + 'salary__view',

    controller: 'SalaryViewController',

  })

  .when('/salary/edit/:id', {

    templateUrl: tmp + 'salary__edit',

    controller: 'SalaryEditController',

  });

});


