app.config(function($routeProvider) {

  $routeProvider

  .when('/philhealth', {

    templateUrl: tmp + 'philhealth__index',

    controller: 'PhilHealthController',

  })

  .when('/philhealth/add', {

    templateUrl: tmp + 'philhealth__add',

    controller: 'PhilHealthAddController',

  })

  .when('/philhealth/edit/:id', {

    templateUrl: tmp + 'philhealth__edit',

    controller: 'PhilHealthEditController',

  });

});