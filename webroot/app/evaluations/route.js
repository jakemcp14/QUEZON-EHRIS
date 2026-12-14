app.config(function($routeProvider) {

  $routeProvider

    .when('/evaluations', {

    templateUrl: tmp + 'evaluations__index',

    controller: 'EvaluationsController',

  })

  .when('/evaluations/add', {

    templateUrl: tmp + 'evaluations__add',

    controller: 'EvaluationsAddController',

  })

  .when('/evaluations/view/:id', {

    templateUrl: tmp + 'evaluations__view',

    controller: 'EvaluationsViewController',

  })

  .when('/evaluations/edit/:id', {

    templateUrl: tmp + 'evaluations__edit',

    controller: 'EvaluationsEditController',

  });

});


