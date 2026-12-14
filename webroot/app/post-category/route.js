app.config(function($routeProvider) {

  $routeProvider

  .when('/post-category', {

    templateUrl: tmp + 'post_category__index',

    controller: 'PostCategoryController',

  })

 .when('/post-category/add', {

   templateUrl: tmp + 'post_category__add',

  controller: 'PostCategoryAddController',

 })

 .when('/post-category/edit/:id', {

   templateUrl: tmp + 'post_category__edit',

   controller: 'PostCategoryEditController',

  })

 .when('/post-category/view/:id', {

    templateUrl: tmp + 'post_category__view',

    controller: 'PostCategoryViewController',

  });

});


