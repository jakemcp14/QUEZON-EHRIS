app.config(function($routeProvider) {

  $routeProvider

    .when('/selection-process', {

    templateUrl: tmp + 'selection_process__index',

    controller: 'SelectionProcessController',

  })

  .when('/selection-process/add', {

     templateUrl: tmp + 'selection_process__add',

     controller: 'SelectionProcessAddController',

  })

  .when('/selection-process/view/:id', {

    templateUrl: tmp + 'selection_process__view',

    controller: 'SelectionProcessViewController',

  })

  .when('/selection-process/edit/:id', {

    templateUrl: tmp + 'selection_process__edit',

    controller: 'SelectionProcessEditController',

  });

});


