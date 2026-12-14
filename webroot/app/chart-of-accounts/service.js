app.factory("ChartOfAccount", function($resource) {
  return $resource( api + "accounts/:id", { id: '@id' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});