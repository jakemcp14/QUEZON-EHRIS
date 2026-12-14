app.config(function($routeProvider) {

  $routeProvider

  .when('/compensatory-time-off', {

    templateUrl: tmp + 'compensatory_time_off__index',

    controller: 'CompensatoryTimeOffController',


     resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }
      

  })

 .when('/compensatory-time-off/add', {

   templateUrl: tmp + 'compensatory_time_off__add',

  controller: 'CompensatoryTimeOffAddController',

 })

 .when('/compensatory-time-off/edit/:id', {

   templateUrl: tmp + 'compensatory_time_off__edit',

   controller: 'CompensatoryTimeOffEditController',

  })

 .when('/compensatory-time-off/view/:id', {

    templateUrl: tmp + 'compensatory_time_off__view',

    controller: 'CompensatoryTimeOffViewController',

  })

  .when('/admin-compensatory-time-off', {

    templateUrl: tmp + 'compensatory_time_off__admin_index',

    controller: 'AdminCompensatoryTimeOffController',

  })

  .when('/admin-compensatory-time-off/add', {

    templateUrl: tmp + 'compensatory_time_off__admin_add',

    controller: 'AdminCompensatoryTimeOffAddController',

  })

  .when('/admin-compensatory-time-off/edit/:id', {

    templateUrl: tmp + 'compensatory_time_off__admin_edit',

    controller: 'AdminCompensatoryTimeOffEditController',

  })

 .when('/admin-compensatory-time-off/view/:id', {

    templateUrl: tmp + 'compensatory_time_off__admin_view',

    controller: 'AdminCompensatoryTimeOffViewController',
      
  });

});


