app.config(function($routeProvider) {

  $routeProvider

  .when('/purchase-management', {

    templateUrl: tmp + 'purchase_management__index',

    controller: 'PurchaseManagementsController',

  })

  .when('/purchase-management/add', {

    templateUrl: tmp + 'purchase_management__add',

    controller: 'PurchaseManagementsAddController',

  })

  .when('/purchase-management/equipment-add', {

    templateUrl: tmp + 'purchase_management__equipment_add',

    controller: 'PurchaseManagementsEquipmentAddController',

  })

  .when('/purchase-management/fixture-add', {

    templateUrl: tmp + 'purchase_management__fixture_add',

    controller: 'PurchaseManagementsAddFixtureController',

  })

  .when('/purchase-management/marketing-add', {

    templateUrl: tmp + 'purchase_management__repair_add',

    controller: 'PurchaseManagementsAddMarketingController',

  })

  .when('/purchase-management/vehicle-add', {

    templateUrl: tmp + 'purchase_management__vehicle_add',

    controller: 'PurchaseManagementsAddVehicleController',

  })

  .when('/purchase-management/benefit-add', {

    templateUrl: tmp + 'purchase_management__benefit_add',

    controller: 'PurchaseManagementsAddBenefitController',

  })

  .when('/purchase-management/edit/:id', {

    templateUrl: tmp + 'purchase_management__edit',

    controller: 'PurchaseManagementsEditController',

  })

  .when('/purchase-management/view/:id', {

    templateUrl: tmp + 'purchase_management__view',

    controller: 'PurchaseManagementsViewController',

  })

  .when('/purchase-management/irsupplies-add', {

    templateUrl: tmp + 'purchase_management__irsupplies_add',

    controller: 'PurchaseManagementsAddIrsuppliesController',

  });

});


