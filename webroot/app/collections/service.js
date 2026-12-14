app.factory("Collection", function($resource) {
  return $resource( api + "collections/:id", { id: '@id' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
  });
});

app.factory("CollectionSub", function($resource) {
  return $resource( api + "collection_subs/:id", { id: '@id' }, {
    query: { method: 'GET', isArray: false },
    update: { method: 'PUT' },
  });
});