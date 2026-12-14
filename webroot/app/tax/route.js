app.config(function($routeProvider) {

  $routeProvider

  .when('/tax', {

    templateUrl: tmp + 'tax__index',

    controller: 'TaxController',

  })

  .when('/tax/add', {

    templateUrl: tmp + 'tax__add',

    controller: 'TaxAddController',

  })

  .when('/tax/edit/:id', {

    templateUrl: tmp + 'tax__edit',

    controller: 'TaxEditController',

  })

  .when('/tax/view/:id', {

    templateUrl: tmp + 'tax__view',

    controller: 'TaxViewController',

  });

});