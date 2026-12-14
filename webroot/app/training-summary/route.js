app.config(function($routeProvider) {

  $routeProvider

  .when('/training-summary', {

    templateUrl: tmp + 'training_summary__index',

    controller: 'TrainingSummaryController',

  });

});


