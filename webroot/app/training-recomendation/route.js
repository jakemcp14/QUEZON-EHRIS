app.config(function($routeProvider) {

  $routeProvider

  .when('/training-recomendation', {

    templateUrl: tmp + 'training_recomendation__index',

    controller: 'TrainingRecomendationController',

  })

      .when('/training-recomendation/add', {

    templateUrl: tmp + 'training_recomendation__add',

    controller: 'TrainingRecomendationAddController',

  })

    .when('/training-recomendation/view/:id', {

    templateUrl: tmp + 'training_recomendation__view',

    controller: 'TrainingRecomendationViewController',

  })

    .when('/training-recomendation/edit/:id', {

    templateUrl: tmp + 'training_recomendation__edit',

    controller: 'TrainingRecomendationEditController',

  })

;

});


