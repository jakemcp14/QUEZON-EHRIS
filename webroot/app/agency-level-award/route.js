app.config(function($routeProvider) {

  $routeProvider

    .when('/agency-level-award', {

    templateUrl: tmp + 'agency_level_award__index',

    controller: 'AgencyLevelAwardController',

 })

    .when('/agency-level-award/add', {

     templateUrl: tmp + 'agency_level_award__add',

     controller: 'AgencyLevelAwardAddController',

 })

    .when('/agency-level-award/view/:id', {

    templateUrl: tmp + 'agency_level_award__view',

    controller: 'AgencyLevelAwardViewController',

  })

    .when('/agency-level-award/edit/:id', {

    templateUrl: tmp + 'agency_level_award__edit',

    controller: 'AgencyLevelAwardEditController',

  });

});


