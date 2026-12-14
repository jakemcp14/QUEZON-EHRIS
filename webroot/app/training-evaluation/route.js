app.config(function($routeProvider) {

  $routeProvider

  .when('/training-evaluation', {

    templateUrl: tmp + 'training_evaluation__index',

    controller: 'TrainingEvaluationController',

  })

  .when('/training-evaluation/add', {

    templateUrl: tmp + 'training_evaluation__add',

    controller: 'TrainingEvaluationAddController',

  })

    .when('/training-evaluation/view/:id', {

    templateUrl: tmp + 'training_evaluation__view',

    controller: 'TrainingEvaluationViewController',

  })

    .when('/training-evaluation/edit/:id', {

    templateUrl: tmp + 'training_evaluation__edit',

    controller: 'TrainingEvaluationEditController',

  })

;

});


