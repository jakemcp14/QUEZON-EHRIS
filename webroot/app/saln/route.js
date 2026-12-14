app.config(function($routeProvider) {

  $routeProvider

  .when('/saln', {
    templateUrl: tmp + 'saln__list',   // your list template name
    controller: 'SalnListController',
  })

  .when('/saln/:id', {

    templateUrl: tmp + 'saln__index',

    controller: 'SalnController',

  })

  .when('/saln/edit/:id', {

    templateUrl: tmp + 'saln__edit',

    controller: 'SalnEditController',

  });

});


