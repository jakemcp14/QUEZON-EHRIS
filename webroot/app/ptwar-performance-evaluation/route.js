app.config(function($routeProvider) {

  $routeProvider

    .when('/ptwar-performance-evaluation', {

    templateUrl: tmp + 'ptwar_performance_evaluation__index',

    controller: 'PtwarPerformanceEvaluationController',

  })

  .when('/ptwar-performance-evaluation/add', {

    templateUrl: tmp + 'ptwar_performance_evaluation__add',

    controller: 'PtwarPerformanceEvaluationAddController',

  })

  .when('/ptwar-performance-evaluation/view/:id', {

    templateUrl: tmp + 'ptwar_performance_evaluation__view',

    controller: 'PtwarPerformanceEvaluationViewController',

  })

  .when('/ptwar-performance-evaluation/edit/:id', {

    templateUrl: tmp + 'ptwar_performance_evaluation__edit',

    controller: 'PtwarPerformanceEvaluationEditController',

  });

});


