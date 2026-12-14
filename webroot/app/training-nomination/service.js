 app.factory("TrainingNomination", function($resource) {

  return $resource( api + "training_nominations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("TrainingNominationApprove", function($resource) {

  return $resource( api + "training_nominations/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("TrainingNominationDisapprove", function($resource) {

  return $resource( api + "training_nominations/disapproved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});



