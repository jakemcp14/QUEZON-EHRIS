app.config(function($routeProvider) {

  $routeProvider

  .when('/employment-certificate', {

    templateUrl: tmp + 'employment_certificate__index',

    controller: 'EmploymentCertificateController',

       resolve: {
        passwordCheck: function (PasswordGuard) {
          return PasswordGuard.check();
        }
      }

  })

 .when('/employment-certificate/add', {

   templateUrl: tmp + 'employment_certificate__add',

  controller: 'EmploymentCertificateAddController',

 })

 .when('/employment-certificate/edit/:id', {

   templateUrl: tmp + 'employment_certificate__edit',

   controller: 'EmploymentCertificateEditController',

  })

 .when('/employment-certificate/view/:id', {

    templateUrl: tmp + 'employment_certificate__view',

    controller: 'EmploymentCertificateViewController',

  })

  .when('/admin-employment-certificate', {

    templateUrl: tmp + 'employment_certificate__admin_index',

    controller: 'AdminEmploymentCertificateController',

  })

  .when('/admin-employment-certificate/add', {

    templateUrl: tmp + 'employment_certificate__admin_add',

    controller: 'AdminEmploymentCertificateAddController',

  })

  .when('/admin-employment-certificate/edit/:id', {

    templateUrl: tmp + 'employment_certificate__admin_edit',

    controller: 'AdminEmploymentCertificateEditController',

  })

 .when('/admin-employment-certificate/view/:id', {

    templateUrl: tmp + 'employment_certificate__admin_view',

    controller: 'AdminEmploymentCertificateViewController',
      
  });

});


