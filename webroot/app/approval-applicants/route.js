app.config(function($routeProvider) {

  $routeProvider

  .when('/approval-applicants', {

    templateUrl: tmp + 'approval_applicants__index',

    controller: 'ApprovalApplicantController',

  })

  .when('/approval-applicants/add', {

    templateUrl: tmp + 'approval_applicants__add',

    controller: 'ApprovalApplicantAddController',

  })

    .when('/approval-applicants/view/:id', {

    templateUrl: tmp + 'approval_applicants__view',

    controller: 'ApprovalApplicantViewController',

  })

    .when('/approval-applicants/edit/:id', {

    templateUrl: tmp + 'approval_applicants__edit',

    controller: 'ApprovalApplicantEditController',

  })

;

});


