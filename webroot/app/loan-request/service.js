app.factory("LoanRequest", function($resource) {

  return $resource( api + "loan_request/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

// app.factory("Closed", function($resource) {

//   return $resource( api + "loans/closed/:id", { id: '@id' }, {

//     query: { method: 'GET', isArray: false },

//     update: { method: 'PUT' },

//     search: { method: 'GET' },

//   });

// });

// app.factory("LoanHold", function($resource) {

//   return $resource( api + "loans/hold/:id", { id: '@id' }, {

//     query: { method: 'GET', isArray: false },

//     update: { method: 'PUT' },

//     search: { method: 'GET' },

//   });

// });

// app.factory("LoanPaymentDelete", function($resource) {

//   return $resource( api + "loans/LoanPaymentDelete/:id", { id: '@id' }, {

//     query: { method: 'GET', isArray: false },

//     update: { method: 'PUT' },

//     search: { method: 'GET' },

//   });

// });