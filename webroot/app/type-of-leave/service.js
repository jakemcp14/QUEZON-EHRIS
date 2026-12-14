app.factory("TypeOfLeave", function($resource) {

  return $resource( api + 'type_of_leaves/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });
  
});
