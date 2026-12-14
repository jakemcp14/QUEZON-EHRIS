app.config(function($routeProvider) {

  $routeProvider

  .when('/personal-pds-index', {

    templateUrl: tmp + 'personal_pds_index__index',

    controller: 'PersonalPdsIndexController',

  })

  .when('/personal-pds-index/view/:id', {

    templateUrl: tmp + 'personal_pds_index__view',

    controller: 'PersonalPdsIndexViewController',

  })

  .when('/pds-approvals', {

    templateUrl: tmp + 'personal_pds_index__admin_index',

    controller: 'PersonalPdsAdminIndexController',

  })

  .when('/pds-approvals/view/:id', {

    templateUrl: tmp + 'personal_pds_index__admin_view',

    controller: 'PersonalPdsAdminViewController',

  })

   .when('/personal-pds-index/edit/', {

    templateUrl: tmp + 'personal_pds_index__edit',

    controller: 'PersonalPdsIndexEditController',

  });

});