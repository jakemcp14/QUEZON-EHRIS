app.config(function($routeProvider) {

  $routeProvider

  .when('/training-activity', {

    templateUrl: tmp + 'training_activity__index',

    controller: 'TrainingActivityController',

  })

      .when('/training-activity/add', {

    templateUrl: tmp + 'training_activity__add',

    controller: 'TrainingActivityAddController',

  })

    .when('/training-activity/view/:id', {

    templateUrl: tmp + 'training_activity__view',

    controller: 'TrainingActivityViewController',

  })

    .when('/training-activity/edit/:id', {

    templateUrl: tmp + 'training_activity__edit',

    controller: 'TrainingActivityEditController',

  })

;

});


