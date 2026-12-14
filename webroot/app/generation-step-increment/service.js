 app.factory("GenerationStepIncrement", function($resource) {

  return $resource( api + "generation_step_increments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("GenerationStepIncrementMultiple", function($resource) {

  return $resource( api + 'generation_step_increments/multiple/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

 //Approval
app.factory("GenerationApprove", function($resource) {

  return $resource( api + 'generation_step_increments/approve/:id', {id:'@id'}, {

  });

});


//Disapproval
app.factory("GenerationDisapprove", function($resource) {  

  return $resource( api + 'generation_step_increments/disapprove/:id', {id:'@id'}, {

  });
  
});

