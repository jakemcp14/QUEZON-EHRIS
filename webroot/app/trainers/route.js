app.config(function($routeProvider) {

  $routeProvider

    .when('/trainers', {

    templateUrl: tmp + 'trainers__index',

    controller: 'TrainerController',

 })

    .when('/trainers/add', {

     templateUrl: tmp + 'trainers__add',

     controller: 'TrainerAddController',

 })

    .when('/trainers/view/:id', {

    templateUrl: tmp + 'trainers__view',

    controller: 'TrainerViewController',

  })

    .when('/trainers/edit/:id', {

    templateUrl: tmp + 'trainers__edit',

    controller: 'TrainerEditController',

  })

;

});


