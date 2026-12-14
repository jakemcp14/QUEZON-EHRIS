app.config(function($routeProvider) {

  $routeProvider

    .when('/competencies-maintenance', {

    templateUrl: tmp + 'competencies_maintenance__index',

    controller: 'CompetenciesMaintenanceController',

  })

  .when('/competencies-maintenance/add', {

    templateUrl: tmp + 'competencies_maintenance__add',

    controller: 'CompetenciesMaintenanceAddController',

  })

  .when('/competencies-maintenance/view/:id', {

    templateUrl: tmp + 'competencies_maintenance__view',

    controller: 'CompetenciesMaintenanceViewController',

  })

  .when('/competencies-maintenance/edit/:id', {

    templateUrl: tmp + 'competencies_maintenance__edit',

    controller: 'CompetenciesMaintenanceEditController',

  });

});


