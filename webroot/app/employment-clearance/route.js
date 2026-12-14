app.config(function($routeProvider) {

  $routeProvider

  .when('/employment-clearance', {

    templateUrl: tmp + 'employment_clearance__index',

    controller: 'EmploymentClearanceController',

        resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

 .when('/employment-clearance/add', {

   templateUrl: tmp + 'employment_clearance__add',

  controller: 'EmploymentClearanceAddController',

 })

 .when('/employment-clearance/edit/:id', {

   templateUrl: tmp + 'employment_clearance__edit',

   controller: 'EmploymentClearanceEditController',

  })

 .when('/employment-clearance/view/:id', {

    templateUrl: tmp + 'employment_clearance__view',

    controller: 'EmploymentClearanceViewController',

  })

  .when('/admin-employment-clearance', {

    templateUrl: tmp + 'employment_clearance__admin_index',

    controller: 'AdminEmploymentClearanceController',

  })

  .when('/admin-employment-clearance/add', {

    templateUrl: tmp + 'employment_clearance__admin_add',

    controller: 'AdminEmploymentClearanceAddController',

  })

  .when('/admin-employment-clearance/edit/:id', {

    templateUrl: tmp + 'employment_clearance__admin_edit',

    controller: 'AdminEmploymentClearanceEditController',

  })

 .when('/admin-employment-clearance/view/:id', {

    templateUrl: tmp + 'employment_clearance__admin_view',

    controller: 'AdminEmploymentClearanceViewController',
      
  });

});


