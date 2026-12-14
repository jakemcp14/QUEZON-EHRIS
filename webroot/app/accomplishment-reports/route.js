app.config(function($routeProvider) {

  $routeProvider

  .when('/accomplishment-reports', {

    templateUrl: tmp + 'accomplishment_reports__index',

    controller: 'AccomplishmentReportController',

  })

  .when('/accomplishment-reports/add', {

    templateUrl: tmp + 'accomplishment_reports__add',

    controller: 'AccomplishmentReportAddController',

  })

  .when('/accomplishment-reports/edit/:id', {

   templateUrl: tmp + 'accomplishment_reports__edit',

   controller: 'AccomplishmentReportEditController',

  })

  .when('/accomplishment-reports/view/:id', {

    templateUrl: tmp + 'accomplishment_reports__view',

    controller: 'AccomplishmentReportViewController',

  })

  .when('/admin-accomplishment-reports', {

    templateUrl: tmp + 'accomplishment_reports__admin_index',

    controller: 'AdminAccomplishmentReportController',

  })

  .when('/admin-accomplishment-reports/add', {

    templateUrl: tmp + 'accomplishment_reports__admin_add',

    controller: 'AdminAccomplishmentReportAddController',

  })

  .when('/admin-accomplishment-reports/edit/:id', {

   templateUrl: tmp + 'accomplishment_reports__admin_edit',

   controller: 'AdminAccomplishmentReportEditController',

  })

  .when('/admin-accomplishment-reports/view/:id', {

    templateUrl: tmp + 'accomplishment_reports__admin_view',

    controller: 'AdminAccomplishmentReportViewController',

  });

});


