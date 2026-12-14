app.config(function($routeProvider) {

  $routeProvider

  .when('/travel-order-application', {

    templateUrl: tmp + 'travel_order_application__index',

    controller: 'TravelOrderApplicationController',

   

  })

  .when('/travel-order-application/add', {

     templateUrl: tmp + 'travel_order_application__add',

     controller: 'TravelOrderApplicationAddController',

  })

  .when('/travel-order-application/view/:id', {

    templateUrl: tmp + 'travel_order_application__view',

    controller: 'TravelOrderApplicationViewController',

  })

  .when('/travel-order-application/edit/:id', {

    templateUrl: tmp + 'travel_order_application__edit',

    controller: 'TravelOrderApplicationEditController',

  })

  .when('/admin-travel-order-application', {

    templateUrl: tmp + 'travel_order_application__admin_index',

    controller: 'AdminTravelOrderApplicationController',

  })

  .when('/admin-travel-order-application/add', {

     templateUrl: tmp + 'travel_order_application__admin_add',

     controller: 'AdminTravelOrderApplicationAddController',

  })

  .when('/admin-travel-order-application/view/:id', {

    templateUrl: tmp + 'travel_order_application__admin_view',

    controller: 'AdminTravelOrderApplicationViewController',

  })

  .when('/admin-travel-order-application/edit/:id', {

    templateUrl: tmp + 'travel_order_application__admin_edit',

    controller: 'AdminTravelOrderApplicationEditController',

  });

});