 app.factory("TravelOrderApplication", function($resource) {

  return $resource( api + "travel_order_applications/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TravelOrderApplicationApprove", function($resource) {

  return $resource( api + "travel_order_applications/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TravelOrderApplicationConfirm", function($resource) {

  return $resource( api + "travel_order_applications/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TravelOrderApplicationDisapproved", function($resource) {

  return $resource( api + "travel_order_applications/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TravelOrderApplicationCancel", function($resource) {

  return $resource( api + "travel_order_applications/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


