app.config(function($routeProvider) {

  $routeProvider

  .when('/inventory-custodian-slip', {

    templateUrl: tmp + 'inventory_custodian_slip__index',

    controller: 'InventoryCustodianSlipController',

  })

 .when('/inventory-custodian-slip/view/:id', {

   templateUrl: tmp + 'inventory_custodian_slip__view',

   controller: 'InventoryCustodianSlipViewController',

 })

  .when('/inventory-custodian-slip/edit/:id', {

   templateUrl: tmp + 'inventory_custodian_slip__edit',

   controller: 'InventoryCustodianSlipEditController',

 })

  .when('/inventory-custodian-slip/add', {

    templateUrl: tmp + 'inventory_custodian_slip__add',

    controller: 'InventoryCustodianSlipAddController',

  });

});