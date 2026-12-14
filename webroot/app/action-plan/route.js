app.config(function($routeProvider) {

  $routeProvider

    .when('/learning-action-plan', {

    templateUrl: tmp + 'action_plan__index',

    controller: 'ActionPlanContoller',

  })

  .when('/learning-action-plan/add', {

    templateUrl: tmp + 'action_plan__add',

    controller: 'ActionPlanAddContoller',

  })

  .when('/learning-action-plan/view/:id', {

    templateUrl: tmp + 'action_plan__view',

    controller: 'ActionPlanViewContoller',

  })

  .when('/learning-action-plan/edit/:id', {

    templateUrl: tmp + 'action_plan__edit',

    controller: 'ActionPlanEditContoller',

  });

});


