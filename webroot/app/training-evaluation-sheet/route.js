app.config(function($routeProvider) {

  $routeProvider

  .when('/training-evaluation-sheet', {

    templateUrl: tmp + 'training_evaluation_sheet__index',

    controller: 'TrainingEvaluationSheetController',

  })

  .when('/training-evaluation-sheet/add', {

    templateUrl: tmp + 'training_evaluation_sheet__add',

    controller: 'TrainingEvaluationSheetAddController',

  })

    .when('/training-evaluation-sheet/view/:id', {

    templateUrl: tmp + 'training_evaluation_sheet__view',

    controller: 'TrainingEvaluationSheetViewController',

  })

  .when('/training-evaluation-sheet/edit/:id', {

    templateUrl: tmp + 'training_evaluation_sheet__edit',

    controller: 'TrainingEvaluationSheetEditController',

  });

});


