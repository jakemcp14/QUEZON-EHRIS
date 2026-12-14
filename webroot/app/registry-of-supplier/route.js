app.config(function($routeProvider) {

  $routeProvider

  .when('/registry-of-supplier', {

    templateUrl: tmp + 'registry_of_supplier__index',

    controller: 'SuppliersController',

  })

  .when('/registry-of-supplier/add', {

    templateUrl: tmp + 'registry_of_supplier__add',

    controller: 'SuppliersAddController',

  })

  .when('/registry-of-supplier/edit/:id', {

    templateUrl: tmp + 'registry_of_supplier__edit',

    controller: 'SuppliersEditController',

  })

  .when('/registry-of-supplier/view/:id', {

    templateUrl: tmp + 'registry_of_supplier__view',

    controller: 'SuppliersViewController',

  });

});