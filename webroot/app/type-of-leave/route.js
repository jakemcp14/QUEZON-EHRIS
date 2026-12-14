app.config(function($routeProvider) {

  $routeProvider

  .when('/type-of-leave', {

    templateUrl: tmp + 'type_of_leave__index',

    controller: 'TypeOfLeaveController',

  })

  .when('/type-of-leave/view/:id', {

    templateUrl: tmp + 'type_of_leave__view',

    controller: 'TypeOfLeaveViewController',

  })

  .when('/type-of-leave/edit/:id', {

    templateUrl: tmp + 'type_of_leave__edit',

    controller: 'TypeOfLeaveEditController',

  })

  .when('/type-of-leave/add', {

    templateUrl: tmp + 'type_of_leave__add',

    controller: 'TypeOfLeaveAddController',

  });

});