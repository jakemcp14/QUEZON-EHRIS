app.factory("CustomerLog", function($resource) {
  return $resource( api + "customer_logs/:id", { id: '@id' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});