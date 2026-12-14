app.config(function($routeProvider) {

  $routeProvider

  .when('/work-suspension-management', {

    templateUrl: tmp + 'work_suspension_management__index',

    controller: 'WorkSuspensionManagementController',

  })

  .when('/work-suspension-management/view/:id', {

    templateUrl: tmp + 'work_suspension_management__view',

    controller: 'WorkSuspensionManagementViewController',

  })

  .when('/work-suspension-management/add', {

    templateUrl: tmp + 'work_suspension_management__add',

    controller: 'WorkSuspensionManagementAddController',

  })

  .when('/work-suspension-management/edit/:id', {

    templateUrl: tmp + 'work_suspension_management__edit',

    controller: 'WorkSuspensionManagementEditController',

  });

});