app.config(function($routeProvider) {

  $routeProvider

    .when('/training-provider', {

    templateUrl: tmp + 'training_provider__index',

    controller: 'TrainingProviderController',

 })

    .when('/training-provider/add', {

     templateUrl: tmp + 'training_provider__add',

     controller: 'TrainingProviderAddController',

 })

    .when('/training-provider/view/:id', {

    templateUrl: tmp + 'training_provider__view',

    controller: 'TrainingProviderViewController',

  })

    .when('/training-provider/edit/:id', {

    templateUrl: tmp + 'training_provider__edit',

    controller: 'TrainingProviderEditController',

  })

;

});


