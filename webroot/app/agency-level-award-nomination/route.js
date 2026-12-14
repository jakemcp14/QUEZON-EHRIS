app.config(function($routeProvider) {

  $routeProvider

    .when('/agency-level-award-nomination', {

    templateUrl: tmp + 'agency_level_award_nomination__index',

    controller: 'AgencyLevelAwardNominationController',

 })

    .when('/agency-level-award-nomination/add', {

     templateUrl: tmp + 'agency_level_award_nomination__add',

     controller: 'AgencyLevelAwardNominationAddController',

 })

    .when('/agency-level-award-nomination/view/:id', {

    templateUrl: tmp + 'agency_level_award_nomination__view',

    controller: 'AgencyLevelAwardNominationViewController',

  })

    .when('/agency-level-award-nomination/edit/:id', {

    templateUrl: tmp + 'agency_level_award_nomination__edit',

    controller: 'AgencyLevelAwardNominationEditController',

  });

});


