app.factory("PurchaseOrder", function($resource) {
 
  return $resource( api + "purchase_orders/:id", { id: '@id'}, {
 
    query: { method: 'GET', isArray: false },
 
    update: { method: 'PUT' },
 
  });

});

app.factory("PurchaseOrderApprove", function($resource) {

  return $resource( api + "purchase_orders/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PurchaseOrderConfirm", function($resource) {

  return $resource( api + "purchase_orders/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PurchaseOrderDisapproved", function($resource) {

  return $resource( api + "purchase_orders/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PurchaseOrderCancel", function($resource) {

  return $resource( api + "purchase_orders/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


