app.factory("Contribution", function($resource) { // PAGIBIG

  return $resource( api + "contributions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

app.factory("PagibigPayable", function($resource) {

  return $resource( api + "contributions/pagibig_payable/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

app.factory("PhilhealthContribution", function($resource) {

  return $resource( api + "contributions/philhealth/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

app.factory("SssContribution", function($resource) {

  return $resource( api + "contributions/sss/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});

app.factory("SssPayable", function($resource) {

  return $resource( api + "contributions/sss_payable/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

  });

});