app.config(function($routeProvider) {

  $routeProvider

    .when('/preliminary-evaluations', {

    templateUrl: tmp + 'preliminary_evaluations__index',

    controller: 'PreliminaryEvaluationController',

  })

  .when('/preliminary-evaluations/add', {

     templateUrl: tmp + 'preliminary_evaluations__add',

     controller: 'PreliminaryEvaluationAddController',

  })

  .when('/preliminary-evaluations/view/:id', {

    templateUrl: tmp + 'preliminary_evaluations__view',

    controller: 'PreliminaryEvaluationViewController',

  })

  .when('/preliminary-evaluations/edit/:id', {

    templateUrl: tmp + 'preliminary_evaluations__edit',

    controller: 'PreliminaryEvaluationEditController',

  });

});


