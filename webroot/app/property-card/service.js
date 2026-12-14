 app.factory("PurchaseManagement", function($resource) {

  return $resource( api + "purchase_managements/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});
