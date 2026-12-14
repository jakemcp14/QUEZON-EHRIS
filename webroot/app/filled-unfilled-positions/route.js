app.config(function($routeProvider) {

  $routeProvider

    .when('/filled-unfilled-positions', {

    templateUrl: tmp + 'filled_unfilled_positions__index',

    controller: 'FilledUnfilledPositionsController',

  });

});


