app.config(function($routeProvider) {

  $routeProvider

  .when('/purchase-requests', {

    templateUrl: tmp + 'purchase_requests__index',

    controller: 'PurchaseRequestsController',

  })

  .when('/purchase-requests/add', {

    templateUrl: tmp + 'purchase_requests__add',

    controller: 'PurchaseRequestsAddController',

  })

  .when('/purchase-requests/edit/:id', {

    templateUrl: tmp + 'purchase_requests__edit',

    controller: 'PurchaseRequestsEditController',

  })

  .when('/purchase-requests/view/:id', {

    templateUrl: tmp + 'purchase_requests__view',

    controller: 'PurchaseRequestsViewController',

  });

});


