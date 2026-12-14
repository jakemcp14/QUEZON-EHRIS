app.config(function($routeProvider) {

  $routeProvider

  .when('/position-chart', {

    templateUrl: tmp + 'position_chart__index',

    controller: 'PositionChartController',

  })

  .when('/position-chart/add', {

    templateUrl: tmp + 'position_chart__add',

    controller: 'PositionChartAddController',

  })

  .when('/position-chart/edit/:id', {

    templateUrl: tmp + 'position_chart__edit',

    controller: 'PositionChartEditController',

  })

  .when('/position-chart/view/:id', {

    templateUrl: tmp + 'position_chart__view',

    controller: 'PositionChartViewController',

  });

});