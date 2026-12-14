app.config(function($routeProvider) {

  $routeProvider

  .when('/news-and-events', {

    templateUrl: tmp + 'news_and_events__index',

    controller: 'NewsAndEventsController',

  })

 .when('/type-of-allowances/add', {

   templateUrl: tmp + 'type_of_allowances__add',

  controller: 'TypeOfAllowanceAddController',

 })

 .when('/type-of-allowances/edit/:id', {

   templateUrl: tmp + 'type_of_allowances__edit',

   controller: 'TypeOfAllowanceEditController',

  })

 .when('/news-and-events/view/:id', {

    templateUrl: tmp + 'news_and_events__view',

    controller: 'NewsAndEventsViewController',

  });

});


