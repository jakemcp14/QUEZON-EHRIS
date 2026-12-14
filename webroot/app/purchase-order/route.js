app.config(function($routeProvider) {

  $routeProvider

  .when('/purchase-order', {

    templateUrl: tmp + 'purchase_order__index',

    controller: 'PurchaseOrdersController',

  })

  .when('/purchase-order/add', {

    templateUrl: tmp + 'purchase_order__add',

    controller: 'PurchaseOrdersAddController',

  })

  .when('/purchase-order/edit/:id', {

    templateUrl: tmp + 'purchase_order__edit',

    controller: 'PurchaseOrdersEditController',

  })

  .when('/purchase-order/view/:id', {

    templateUrl: tmp + 'purchase_order__view',

    controller: 'PurchaseOrdersViewController',
    
  });

});


