 app.factory("PlantillaItem", function($resource) {
  return $resource( api + "plantilla_items/:id", { id: '@id', search: '@search' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
    search: { method: 'GET' },
  });
});

