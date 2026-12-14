app.config(function($routeProvider) {

  $routeProvider

    .when('/opcr', {

    templateUrl: tmp + 'opcr__index',

    controller: 'OpcrController',

  })

  .when('/opcr/add', {

    templateUrl: tmp + 'opcr__add',

    controller: 'OpcrAddController',

  })

  .when('/opcr/view/:id', {

    templateUrl: tmp + 'opcr__view',

    controller: 'OpcrViewController',

  })

  .when('/opcr/edit/:id', {

    templateUrl: tmp + 'opcr__edit',

    controller: 'OpcrEditController',

  });

});


