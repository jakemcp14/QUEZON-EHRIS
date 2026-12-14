app.config(function($routeProvider) {

  $routeProvider

  .when('/employment-status-management', {

    templateUrl: tmp + 'employment_status_management__index',

    controller: 'EmploymentStatusController',

  })

 .when('/employment-status-management/add', {

   templateUrl: tmp + 'employment_status_management__add',

  controller: 'EmploymentStatusAddController',

 })

 .when('/employment-status-management/edit/:id', {

   templateUrl: tmp + 'employment_status_management__edit',

   controller: 'EmploymentStatusEditController',

  })

 .when('/employment-status-management/view/:id', {

    templateUrl: tmp + 'employment_status_management__view',

    controller: 'EmploymentStatusViewController',

  });

});


