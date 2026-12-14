app.config(function($routeProvider) {

  $routeProvider

    .when('/training-facility', {

    templateUrl: tmp + 'training_facility__index',

    controller: 'TrainingFacilityController',

 })

    .when('/training-facility/add', {

     templateUrl: tmp + 'training_facility__add',

     controller: 'TrainingFacilityAddController',

 })

    .when('/training-facility/view/:id', {

    templateUrl: tmp + 'training_facility__view',

    controller: 'TrainingFacilityViewController',

  })

    .when('/training-facility/edit/:id', {

    templateUrl: tmp + 'training_facility__edit',

    controller: 'TrainingFacilityEditController',

  })

;

});


