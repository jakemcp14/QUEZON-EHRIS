app.config(function($routeProvider) {

  $routeProvider

  .when('/agency-level-award-beneficiary', {

    templateUrl: tmp + 'agency_level_award_beneficiary__index',

    controller: 'AgencyLevelAwardBeneficiaryController',

  })

      .when('/agency-level-award-beneficiary/add', {

    templateUrl: tmp + 'agency_level_award_beneficiary__add',

    controller: 'AgencyLevelAwardBeneficiaryAddController',

  })

    .when('/agency-level-award-beneficiary/view/:id', {

    templateUrl: tmp + 'agency_level_award_beneficiary__view',

    controller: 'AgencyLevelAwardBeneficiaryViewController',

  })

    .when('/agency-level-award-beneficiary/edit/:id', {

    templateUrl: tmp + 'agency_level_award_beneficiary__edit',

    controller: 'AgencyLevelAwardBeneficiaryEditController',

  })

;

});


