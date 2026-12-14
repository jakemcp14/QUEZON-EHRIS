app.config(function($routeProvider) {

  $routeProvider

    .when('/ptwar-kras-kpis', {

    templateUrl: tmp + 'ptwar_kras_kpis__index',

    controller: 'PtwarKrasKpisController',

  })

  .when('/ptwar-kras-kpis/add', {

    templateUrl: tmp + 'ptwar_kras_kpis__add',

    controller: 'PtwarKrasKpisAddController',

  })

  .when('/ptwar-kras-kpis/view/:id', {

    templateUrl: tmp + 'ptwar_kras_kpis__view',

    controller: 'PtwarKrasKpisViewController',

  })

  .when('/ptwar-kras-kpis/edit/:id', {

    templateUrl: tmp + 'ptwar_kras_kpis__edit',

    controller: 'PtwarKrasKpisEditController',

  });

});


