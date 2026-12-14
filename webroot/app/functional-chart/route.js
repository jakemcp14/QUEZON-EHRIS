app.config(function($routeProvider) {

  $routeProvider

  .when('/functional-chart', {

    templateUrl: tmp + 'functional_chart__index',

    controller: 'FunctionalChartController',

  })

  .when('/functional-chart/add', {

    templateUrl: tmp + 'functional_chart__add',

    controller: 'FunctionalChartAddController',

  })

  .when('/functional-chart/edit/:id', {

    templateUrl: tmp + 'functional_chart__edit',

    controller: 'FunctionalChartEditController',

  })

  .when('/functional-chart/view/:id', {

    templateUrl: tmp + 'functional_chart__view',

    controller: 'FunctionalChartViewController',

  });

});