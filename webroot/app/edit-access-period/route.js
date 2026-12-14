app.config(function($routeProvider) {

  $routeProvider

    .when('/edit-access-period', {

    templateUrl: tmp + 'edit_access_period__index',

    controller: 'EditAccessPeriodController',

  })

  .when('/edit-access-period/add', {

    templateUrl: tmp + 'edit_access_period__add',

    controller: 'EditAccessPeriodAddController',

  })

  .when('/edit-access-period/edit/:id', {

    templateUrl: tmp + 'edit_access_period__edit',

    controller: 'EditAccessPeriodEditController',

  });

});


