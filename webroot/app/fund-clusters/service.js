 app.factory("Fundcluster", function($resource) {
  return $resource( api + "fund_clusters/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});