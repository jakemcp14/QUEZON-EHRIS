app.config(function($routeProvider) {

  $routeProvider

  .when('/national-award-nomination', {

    templateUrl: tmp + 'national_award_nomination__index',

    controller: 'NationalAwardNominationController',

  })

  .when('/national-award-nomination/add', {

    templateUrl: tmp + 'national_award_nomination__add',

    controller: 'NationalAwardNominationAddController',

  })

    .when('/national-award-nomination/view/:id', {

    templateUrl: tmp + 'national_award_nomination__view',

    controller: 'NationalAwardNominationViewController',

  })

    .when('/national-award-nomination/edit/:id', {

    templateUrl: tmp + 'national_award_nomination__edit',

    controller: 'NationalAwardNominationEditController',

  })

;

});


