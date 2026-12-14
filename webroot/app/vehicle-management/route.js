app.config(function($routeProvider) {

  $routeProvider

  .when('/vehicle-management', {

    templateUrl: tmp + 'vehicle_management__index',

    controller: 'VehicleManagementController',

  })

 .when('/vehicle-management/add', {

   templateUrl: tmp + 'vehicle_management__add',

  controller: 'VehicleManagementAddController',
 
 })

 .when('/vehicle-management/edit/:id', {

   templateUrl: tmp + 'vehicle_management__edit',

   controller: 'VehicleManagementEditController',

  })

 .when('/vehicle-management/view/:id', {

    templateUrl: tmp + 'vehicle_management__view',

    controller: 'VehicleManagementViewController',

  });

});


