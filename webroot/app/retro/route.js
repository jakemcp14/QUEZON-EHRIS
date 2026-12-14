app.config(function($routeProvider) {

  $routeProvider
  .when('/retro', {
    templateUrl: tmp + 'retro__record',
    controller: 'RetroIndexController',
  })
  .when('/retro/add', {
	templateUrl: tmp + 'retro__add',
	controller: 'RetroAddController',
  })
  .when('/retro/edit/:id', {
	templateUrl: tmp + 'retro__edit',
	controller: 'RetroEditController',
  })
  .when('/retro/view/:id', {
	templateUrl: tmp + 'retro__view',
	controller: 'RetroViewController',
  });
});


