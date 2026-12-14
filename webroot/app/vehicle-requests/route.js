app.config(function($routeProvider) {

  $routeProvider

  .when('/vehicle-requests', {

    templateUrl: tmp + 'vehicle_requests__index',

    controller: 'VehicleRequestController',

  })

  .when('/vehicle-requests/add', {

    templateUrl: tmp + 'vehicle_requests__add',

    controller: 'VehicleRequestAddController',

  })

  .when('/vehicle-requests/edit/:id', {

   templateUrl: tmp + 'vehicle_requests__edit',

   controller: 'VehicleRequestEditController',

  })

  .when('/vehicle-requests/view/:id', {

    templateUrl: tmp + 'vehicle_requests__view',

    controller: 'VehicleRequestViewController',

  })

  .when('/admin-vehicle-requests', {

    templateUrl: tmp + 'vehicle_requests__admin_index',

    controller: 'AdminVehicleRequestController',

  })

  .when('/admin-vehicle-requests/add', {

    templateUrl: tmp + 'vehicle_requests__admin_add',

    controller: 'AdminVehicleRequestAddController',

  })

  .when('/admin-vehicle-requests/edit/:id', {

   templateUrl: tmp + 'vehicle_requests__admin_edit',

   controller: 'AdminVehicleRequestEditController',

  })

  .when('/admin-vehicle-requests/view/:id', {

    templateUrl: tmp + 'vehicle_requests__admin_view',

    controller: 'AdminVehicleRequestViewController',

  });

});


