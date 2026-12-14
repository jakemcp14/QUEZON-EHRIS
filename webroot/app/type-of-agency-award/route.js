app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-agency-award', {

    templateUrl: tmp + 'type_of_agency_award__index',

    controller: 'TypeOfAgencyAwardController',

  })

 .when('/type-of-agency-award/add', {

   templateUrl: tmp + 'type_of_agency_award__add',

  controller: 'TypeOfAgencyAwardAddController',

 })

 .when('/type-of-agency-award/edit/:id', {

   templateUrl: tmp + 'type_of_agency_award__edit',

   controller: 'TypeOfAgencyAwardEditController',

  })

 .when('/type-of-agency-award/view/:id', {

    templateUrl: tmp + 'type_of_agency_award__view',

    controller: 'TypeOfAgencyAwardViewController',

  });

});


