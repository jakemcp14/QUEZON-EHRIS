app.config(function($routeProvider) {

  $routeProvider

  .when('/probationary', {

    templateUrl: tmp +'probationary__index',

    controller: 'ProbationaryController',

  })

  .when('/probationary/add', {

    templateUrl: tmp + 'probationary__add',

    controller: 'ProbationaryAddController',

  })

  .when('/probationary/edit/:id', {

    templateUrl: tmp + 'probationary__edit',

    controller: 'ProbationaryEditController',

  })

  .when('/probationary/view/:id', {

    templateUrl: tmp + 'probationary__view',

    controller: 'ProbationaryViewController',

  });

});