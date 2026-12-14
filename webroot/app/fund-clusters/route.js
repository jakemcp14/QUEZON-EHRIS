app.config(function($routeProvider) {

  $routeProvider

  .when('/fund-clusters', {

    templateUrl: tmp + 'fund_clusters__index',

    controller: 'FundclusterController',

  })

  .when('/fund-cluster/add', {

    templateUrl: tmp + 'fund_clusters__add',

    controller: 'FundclusterAddController',

  })

  .when('/fund-cluster/edit/:id', {

    templateUrl: tmp + 'fund_clusters__edit',

    controller: 'FundclusterEditController',

  })

  .when('/fund-cluster/view/:id', {

    templateUrl: tmp + 'fund_clusters__view',

    controller: 'FundclusterViewController',

  });

});


