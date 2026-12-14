app.factory("LoanPayment", function($resource) {

  return $resource( api + "loan_payments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});