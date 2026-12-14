app.config(function($routeProvider) {

  $routeProvider

  .when('/acceptance-and-inspection-report', {

    templateUrl: tmp + 'acceptance_and_inspection_report__index',

    controller: 'AcceptanceAndInspectionReportController',

  })

  .when('/acceptance-and-inspection-report/add', {

    templateUrl: tmp + 'acceptance_and_inspection_report__add',

    controller: 'AcceptanceAndInspectionReportAddController',

  })

  .when('/acceptance-and-inspection-report/edit/:id', {

    templateUrl: tmp + 'acceptance_and_inspection_report__edit',

    controller: 'AcceptanceAndInspectionReportEditController',

  })

  .when('/acceptance-and-inspection-report/view/:id', {

    templateUrl: tmp + 'acceptance_and_inspection_report__view',

    controller: 'AcceptanceAndInspectionReportViewController',

  });

});


