app.config(function($routeProvider) {

  $routeProvider

  .when('/national-award-beneficiary', {

    templateUrl: tmp + 'national_award_beneficiary__index',

    controller: 'NationalAwardBeneficiaryController',

  })

      .when('/national-award-beneficiary/add', {

    templateUrl: tmp + 'national_award_beneficiary__add',

    controller: 'NationalAwardBeneficiaryAddController',

  })

    .when('/national-award-beneficiary/view/:id', {

    templateUrl: tmp + 'national_award_beneficiary__view',

    controller: 'NationalAwardBeneficiaryViewController',

  })

    .when('/national-award-beneficiary/edit/:id', {

    templateUrl: tmp + 'national_award_beneficiary__edit',

    controller: 'NationalAwardBeneficiaryEditController',

  })

;

});


