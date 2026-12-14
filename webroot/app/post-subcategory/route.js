app.config(function($routeProvider) {

  $routeProvider

  .when('/post-subcategory', {

    templateUrl: tmp + 'post_subcategory__index',

    controller: 'PostSubCategoryController',

  })

 .when('/post-subcategory/add', {

   templateUrl: tmp + 'post_subcategory__add',

  controller: 'PostSubCategoryAddController',

 })

 .when('/post-subcategory/edit/:id', {

   templateUrl: tmp + 'post_subcategory__edit',

   controller: 'PostSubCategoryEditController',

  })

 .when('/post-subcategory/view/:id', {

    templateUrl: tmp + 'post_subcategory__view',

    controller: 'PostSubCategoryViewController',

  });

});


