app.config(function($routeProvider) {

  $routeProvider

  .when('/holiday-management', {

    templateUrl: tmp + 'holiday_management__index',

    controller: 'HolidayManagementController',

  })

 .when('/holiday-management/add', {

   templateUrl: tmp + 'holiday_management__add',

  controller: 'HolidayManagementAddController',

 })

 .when('/holiday-management/edit/:id', {

   templateUrl: tmp + 'holiday_management__edit',

   controller: 'HolidayManagementEditController',

  })

 .when('/holiday-management/view/:id', {

    templateUrl: tmp + 'holiday_management__view',

    controller: 'HolidayManagementViewController',

  });

});


