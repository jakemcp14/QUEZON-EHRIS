 app.factory("VehicleManagement", function($resource) {
 
  return $resource( api + "vehicles/:id", { id: '@id', search: '@search' }, {
 
    query: { method: 'GET', isArray: false },
 
    update: { method: 'PUT' },
 
    search: { method: 'GET' },
 
  });

});

