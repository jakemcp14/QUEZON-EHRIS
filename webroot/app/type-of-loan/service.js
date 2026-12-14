 app.factory("LoanType", function($resource) {

  return $resource( api + "loan_types/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

