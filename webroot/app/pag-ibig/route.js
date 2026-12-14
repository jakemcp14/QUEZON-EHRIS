app.config(function($routeProvider) {

  $routeProvider

  .when('/pag-ibig', {

    templateUrl: tmp + 'pag_ibig__index',

    controller: 'PagIbigController',

  })

  .when('/pag-ibig/add', {

    templateUrl: tmp + 'pag_ibig__add',

    controller: 'PagIbigAddController',

  })

  .when('/pag-ibig/edit/:id', {

    templateUrl: tmp + 'pag_ibig__edit',

    controller: 'PagIbigEditController',

  });

});