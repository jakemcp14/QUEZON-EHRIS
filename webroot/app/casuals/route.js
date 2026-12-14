app.config(function($routeProvider) {

  $routeProvider

  .when('/casuals', {

    templateUrl: tmp +'casuals__index',

    controller: 'CasualsController',

  })

  .when('/casuals/add', {

    templateUrl: tmp + 'casuals__add',

    controller: 'CasualsAddController',

  })

  .when('/casuals/edit/:id', {

    templateUrl: tmp + 'casuals__edit',

    controller: 'CasualsEditController',

  })

  .when('/casuals/view/:id', {

    templateUrl: tmp + 'casuals__view',

    controller: 'CasualsViewController',

  });

});