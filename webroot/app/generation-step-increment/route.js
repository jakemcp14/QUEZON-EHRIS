app.config(function($routeProvider) {

  $routeProvider

  .when('/generation-step-increment', {

    templateUrl: tmp + 'generation_step_increment__index',

    controller: 'GenerationStepIncrementController',

  })

  .when('/generation-step-increment/add', {

    templateUrl: tmp + 'generation_step_increment__add',

    controller: 'GenerationStepIncrementAddController',

  })

  .when('/generation-step-increment/add-multiple', {

    templateUrl: tmp + 'generation_step_increment__add_multiple',

    controller: 'GenerationStepIncrementAddMultipleController',

  })

  .when('/generation-step-increment/view/:id', {

    templateUrl: tmp + 'generation_step_increment__view',

    controller: 'GenerationStepIncrementViewController',

  })

  .when('/generation-step-increment/edit/:id', {

    templateUrl: tmp + 'generation_step_increment__edit',

    controller: 'GenerationStepIncrementEditController',

  });

});