app.config(function($routeProvider) {

  $routeProvider

  .when('/incentive-beneficiary', {

    templateUrl: tmp + 'incentive_beneficiary__index',

    controller: 'IncentiveBeneficiaryController',

  })

  .when('/incentive-beneficiary/add', {

    templateUrl: tmp + 'incentive_beneficiary__add',

    controller: 'IncentiveBeneficiaryAddController',

  })

    .when('/incentive-beneficiary/view/:id', {

    templateUrl: tmp + 'incentive_beneficiary__view',

    controller: 'IncentiveBeneficiaryViewController',

  })

    .when('/incentive-beneficiary/edit/:id', {

    templateUrl: tmp + 'incentive_beneficiary__edit',

    controller: 'IncentiveBeneficiaryEditController',

  })

;

});


