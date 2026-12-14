app.config(function($routeProvider) {

  $routeProvider

  .when('/employment-lawop', {

    templateUrl: tmp + 'employment_lawop__index',

    controller: 'EmploymentLawopController',

        resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

 .when('/employment-lawop/add', {

   templateUrl: tmp + 'employment_lawop__add',

  controller: 'EmploymentLawopAddController',

 })

 .when('/employment-lawop/edit/:id', {

   templateUrl: tmp + 'employment_lawop__edit',

   controller: 'EmploymentLawopEditController',

  })

 .when('/employment-lawop/view/:id', {

    templateUrl: tmp + 'employment_lawop__view',

    controller: 'EmploymentLawopViewController',

  })

  .when('/admin-employment-lawop', {

    templateUrl: tmp + 'employment_lawop__admin_index',

    controller: 'AdminEmploymentLawopController',

  })

  .when('/admin-employment-lawop/add', {

    templateUrl: tmp + 'employment_lawop__admin_add',

    controller: 'AdminEmploymentLawopAddController',

  })

  .when('/admin-employment-lawop/edit/:id', {

    templateUrl: tmp + 'employment_lawop__admin_edit',

    controller: 'AdminEmploymentLawopEditController',

  })

 .when('/admin-employment-lawop/view/:id', {

    templateUrl: tmp + 'employment_lawop__admin_view',

    controller: 'AdminEmploymentLawopViewController',
      
  });

});


