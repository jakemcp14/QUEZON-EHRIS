app.config(function($routeProvider) {

  $routeProvider

    .when('/training-title', {

    templateUrl: tmp + 'training_title__index',

    controller: 'TrainingTitleController',

 })

    .when('/training-title/add', {

     templateUrl: tmp + 'training_title__add',

     controller: 'TrainingTitleAddController',

 })

    .when('/training-title/view/:id', {

    templateUrl: tmp + 'training_title__view',

    controller: 'TrainingTitleViewController',

  })

    .when('/training-title/edit/:id', {

    templateUrl: tmp + 'training_title__edit',

    controller: 'TrainingTitleEditController',

  })

;

});





