 app.factory("Plantillas", function($resource) {
  return $resource( api + "plantillas/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

