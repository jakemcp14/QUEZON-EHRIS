app.config(function($routeProvider) {

  $routeProvider

  .when('/drivers', {

    templateUrl: tmp + 'drivers__index',

    controller: 'DriverController',

  })

  .when('/drivers/add', {

    templateUrl: tmp + 'drivers__add',

    controller: 'DriverAddController',

 })

  .when('/drivers/edit/:id', {

    templateUrl: tmp + 'drivers__edit',

    controller: 'DriverEditController',

  })

  .when('/drivers/view/:id', {

    templateUrl: tmp + 'drivers__view',

    controller: 'DriverViewController',

  });

});


