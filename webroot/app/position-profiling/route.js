app.config(function($routeProvider) {

  $routeProvider

    .when('/position-profiling', {

    templateUrl: tmp + 'position_profiling__index',

    controller: 'PositionProfilingController',

  })

  .when('/position-profiling/add', {

    templateUrl: tmp + 'position_profiling__add',

    controller: 'PositionProfilingAddController',

  })

  .when('/position-profiling/view/:id', {

    templateUrl: tmp + 'position_profiling__view',

    controller: 'PositionProfilingViewController',

  })

  .when('/position-profiling/edit/:id', {

    templateUrl: tmp + 'position_profiling__edit',

    controller: 'PositionProfilingEditController',

  });

});


