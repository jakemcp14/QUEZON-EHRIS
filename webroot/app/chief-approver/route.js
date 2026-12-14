app.config(function($routeProvider) {

  $routeProvider

  .when('/chief-approver', {

    templateUrl: tmp + 'chief_approver__index',

    controller: 'ChiefApproverController',

  })

  .when('/chief-approver/add', {

    templateUrl: tmp + 'chief_approver__add',

    controller: 'ChiefApproverAddController',

  })

  .when('/chief-approver/edit/:id', {

    templateUrl: tmp + 'chief_approver__edit',

    controller: 'ChiefApproverEditController',

  });

});


