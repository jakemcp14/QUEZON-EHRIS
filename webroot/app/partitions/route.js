app.config(function($routeProvider) {

  $routeProvider

  .when('/partitions', {

    templateUrl: tmp + 'partitions__index',

    controller: 'PartitionController',

  });

});


