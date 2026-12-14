app.config(function($routeProvider) {

  $routeProvider

    .when('/activities', {

    templateUrl: tmp + 'activities__index',

    controller: 'ActivityController',

  })

  .when('/activities/add', {

    templateUrl: tmp + 'activities__add',

    controller: 'ActivityAddController',

  })

  .when('/activities/view/:id', {

    templateUrl: tmp + 'activities__view',

    controller: 'ActivityViewController',

  })

  .when('/activities/edit/:id', {

    templateUrl: tmp + 'activities__edit',

    controller: 'ActivityEditController',

  });

});


