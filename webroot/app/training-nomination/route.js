app.config(function($routeProvider) {

  $routeProvider

  .when('/training-nomination', {

    templateUrl: tmp + 'training_nomination__index',

    controller: 'TrainingNominationController',

  })

  .when('/training-nomination/add', {

    templateUrl: tmp + 'training_nomination__add',

    controller: 'TrainingNominationAddController',

  })

    .when('/training-nomination/view/:id', {

    templateUrl: tmp + 'training_nomination__view',

    controller: 'TrainingNominationViewController',

  })

    .when('/training-nomination/edit/:id', {

    templateUrl: tmp + 'training_nomination__edit',

    controller: 'TrainingNominationEditController',

  })

;

});


