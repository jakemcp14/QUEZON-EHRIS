app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-national-award', {

    templateUrl: tmp + 'type_of_national_award__index',

    controller: 'TypeOfNationalAwardController',

  })

 .when('/type-of-national-award/add', {

   templateUrl: tmp + 'type_of_national_award__add',

  controller: 'TypeOfNationalAwardAddController',

 })

 .when('/type-of-national-award/edit/:id', {

   templateUrl: tmp + 'type_of_national_award__edit',

   controller: 'TypeOfNationalAwardEditController',

  })

 .when('/type-of-national-award/view/:id', {

    templateUrl: tmp + 'type_of_national_award__view',

    controller: 'TypeOfNationalAwardViewController',

  });

});


