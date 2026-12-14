app.config(function($routeProvider) {

  $routeProvider

    .when('/build-opcr', {

    templateUrl: tmp + 'build_opcr__index',

    controller: 'BuildOpcrController',

  })

  .when('/build-opcr/add', {

    templateUrl: tmp + 'build_opcr__add',

    controller: 'BuildOpcrAddController',

  })

  .when('/build-opcr/view/:id', {

    templateUrl: tmp + 'build_opcr__view',

    controller: 'BuildOpcrViewController',

  })

  .when('/build-opcr/edit/:id', {

    templateUrl: tmp + 'build_opcr__edit',

    controller: 'BuildOpcrEditController',

  });

});


