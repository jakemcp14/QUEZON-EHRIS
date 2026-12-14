app.config(function ($routeProvider) {
  $routeProvider

    .when("/permanent", {
      templateUrl: tmp + "permanent__index",

      controller: "permanentController",
    })

    .when("/permanent/add", {
      templateUrl: tmp + "permanent__add",

      controller: "permanentAddController",
    })

    .when("/permanent/edit/:id", {
      templateUrl: tmp + "permanent__edit",

      controller: "permanentEditController",
    })

    .when("/permanent/view/:id", {
      templateUrl: tmp + "permanent__view",

      controller: "permanentViewController",
    });
});
