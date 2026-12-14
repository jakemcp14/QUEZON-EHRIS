app.config(function($routeProvider) {

  $routeProvider

  .when('/organizational-chart', {

    templateUrl: tmp + 'organizational_chart__index',

    controller: 'OrganizationalChartController',

  })

  .when('/organizational-chart/add', {

    templateUrl: tmp + 'organizational_chart__add',

    controller: 'OrganizationalChartAddController',

  })

  .when('/organizational-chart/edit/:id', {

    templateUrl: tmp + 'organizational_chart__edit',

    controller: 'OrganizationalChartEditController',

  })

  .when('/organizational-chart/view/:id', {

    templateUrl: tmp + 'organizational_chart__view',

    controller: 'OrganizationalChartViewController',

  });

});