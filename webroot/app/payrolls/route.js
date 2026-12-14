app.config(function($routeProvider) {

  $routeProvider
  .when('/payrolls', {
    templateUrl: tmp + 'payrolls__record',
    controller: 'PayrollsIndexController',
  })
  .when('/payrolls/add', {
	templateUrl: tmp + 'payrolls__add',
	controller: 'PayrollsAddController',
  })
  .when('/payrolls/edit/:id', {
	templateUrl: tmp + 'payrolls__edit',
	controller: 'PayrollsEditController',
  })
  .when('/payrolls/view/:id', {
	templateUrl: tmp + 'payrolls__view',
	controller: 'PayrollsViewController',
  });
});


