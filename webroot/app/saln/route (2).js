app.config(function($routeProvider) {

  $routeProvider

  .when('/saln/:id', {

    templateUrl: tmp + 'saln__index',

    controller: 'SalnController',

  })

  .when('/saln/edit/:id', {

    templateUrl: tmp + 'saln__edit',

    controller: 'SalnEditController',

  });

});


