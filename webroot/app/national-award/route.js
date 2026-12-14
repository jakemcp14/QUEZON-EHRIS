app.config(function($routeProvider) {

  $routeProvider

    .when('/national-award', {

    templateUrl: tmp + 'national_award__index',

    controller: 'NationalAwardController',

 })

    .when('/national-award/add', {

     templateUrl: tmp + 'national_award__add',

     controller: 'NationalAwardAddController',

 })

    .when('/national-award/view/:id', {

    templateUrl: tmp + 'national_award__view',

    controller: 'NationalAwardViewController',

  })

    .when('/national-award/edit/:id', {

    templateUrl: tmp + 'national_award__edit',

    controller: 'NationalAwardEditController',

  })

;

});


