 app.factory("Permission", function($resource) {
  return $resource( api + "permissions/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});