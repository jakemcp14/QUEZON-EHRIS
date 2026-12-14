app.config(function($routeProvider) {

  $routeProvider

  .when('/rater-build-up', {

    templateUrl: tmp + 'rater_build_up__index',

    controller: 'RaterBuildUpController',

  })

 .when('/rater-build-up/add', {

   templateUrl: tmp + 'rater_build_up__add',

  controller: 'RaterBuildUpAddController',

 })

 .when('/rater-build-up/edit/:id', {

   templateUrl: tmp + 'rater_build_up__edit',

   controller: 'RaterBuildUpEditController',

  })

 .when('/rater-build-up/view/:id', {

    templateUrl: tmp + 'rater_build_up__view',

    controller: 'RaterBuildUpViewController',
    
  });

});


