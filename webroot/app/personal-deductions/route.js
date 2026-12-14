app.config(function($routeProvider) {

  $routeProvider

  .when('/personal-deductions', {

    templateUrl: tmp +'personal_deductions__index',

    controller: 'PersonalDeductionsController',

  })

  .when('/personal-deductions/add', {

    templateUrl: tmp + 'personal_deductions__add',

    controller: 'PersonalDeductionsAddController',

  })

  .when('/personal-deductions/add-multiple', {

    templateUrl: tmp + 'personal_deductions__add_multiple',

    controller: 'PersonalDeductionsMultipleController',

  })

  .when('/personal-deductions/edit/:id', {

    templateUrl: tmp + 'personal_deductions__edit',

    controller: 'PersonalDeductionsEditController',

  })

  .when('/personal-deductions/view/:id', {

    templateUrl: tmp + 'personal_deductions__view',

    controller: 'PersonalDeductionsViewController',

  });

});