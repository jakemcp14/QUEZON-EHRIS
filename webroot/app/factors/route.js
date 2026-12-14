app.config(function($routeProvider) {

  $routeProvider

    .when('/factors', {

    templateUrl: tmp + 'factors__index',

    controller: 'FactorController',

  })

  .when('/factors/add', {

    templateUrl: tmp + 'factors__add',

    controller: 'FactorAddController',

  })

  .when('/factors/edit/:id', {

    templateUrl: tmp + 'factors__edit',

    controller: 'FactorEditController',

  });

});


