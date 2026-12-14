app.config(function($routeProvider) {

  $routeProvider

  .when('/government-service', {

    templateUrl: tmp + 'government_service__index',

    controller: 'GsisController',

  })

  .when('/government-service/add', {

    templateUrl: tmp + 'government_service__add',

    controller: 'GsisAddController',

  })

  .when('/government-service/edit/:id', {

    templateUrl: tmp + 'government_service__edit',

    controller: 'GsisEditController',

  });

});