 app.factory("IndividualPlan", function($resource) {

  return $resource( api + "individual_plans/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

