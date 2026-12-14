app.config(function($routeProvider) {

  $routeProvider

    .when('/allowances', {

    templateUrl: tmp + 'allowances__index',

    controller: 'AllowanceNewController',

  })

  .when('/allowances/add', {

    templateUrl: tmp + 'allowances__add',

    controller: 'AllowanceNewAddController',

  })

  .when('/allowances/add-multiple', {

    templateUrl: tmp + 'allowances__add_multiple',

    controller: 'AllowanceNewAddMultipleController',

  })

  .when('/allowances/view/:id', {

    templateUrl: tmp + 'allowances__view',

    controller: 'AllowanceNewViewController',

  })

  .when('/allowances/edit/:id', {

    templateUrl: tmp + 'allowances__edit',

    controller: 'AllowanceNewEditController',

  });

});


