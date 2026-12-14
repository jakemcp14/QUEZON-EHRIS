// app.config(function($stateProvider, $urlRouterProvider, $locationProvider) {
// 	$stateProvider
// 	.state('user-logs', {
// 		url: "/user-logs",
// 		templateUrl: tmp + 'user_logs__index',
// 		controller: 'UserLogController'
// 	})
// // 	.state('user-logs', {
// // 		url: "/members/view/:id",
// // 		templateUrl: tmp + 'members__view',
// // 		controller: 'MemberViewController',
// // 	})
// 	;
// });
app.config(function($routeProvider) {
  $routeProvider
  .when('/user-logs', {
    templateUrl: tmp + 'user_logs__index',
    controller: 'UserLogController',
  })
  // .when('/settings/view/:id', {
  //   templateUrl: tmp + 'settings__view',
  //   controller: 'SettingViewController',
  // })
  // .when('/settings/add', {
  //   templateUrl: tmp + 'settings__add',
  //   controller: 'SettingAddController',
  // })
  // .when('/settings/edit/:id', {
  //   templateUrl: tmp + 'settings__edit',
  //   controller: 'SettingEditController',
  // })
  ;
});