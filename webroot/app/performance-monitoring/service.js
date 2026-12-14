 app.factory("AnnualInvestment", function($resource) {

  return $resource( api + "annual_investments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

