app.config(function($routeProvider) {

  $routeProvider

    .when('/post-comments', {

    templateUrl: tmp + 'post_comments__index',

    controller: 'PostCommentsController',

  })

});


