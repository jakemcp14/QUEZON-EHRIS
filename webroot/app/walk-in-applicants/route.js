app.config(function($routeProvider) {

  $routeProvider

    .when('/walk-in-applicants', {

    templateUrl: tmp + 'walk_in_applicant__index',

    controller: 'WalkInApplicantController',

  })

  .when('/walk-in-applicant/add', {

     templateUrl: tmp + 'walk_in_applicant__add',

     controller: 'WalkInApplicantAddController',

  })

  .when('/walk-in-applicant/view/:id', {

    templateUrl: tmp + 'walk_in_applicant__view',

    controller: 'WalkInApplicantViewController',

  })

  .when('/walk-in-applicant/edit/:id', {

    templateUrl: tmp + 'walk_in_applicant__edit',

    controller: 'WalkInApplicantEditController',

  });

});


