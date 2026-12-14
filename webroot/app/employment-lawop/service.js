 app.factory("LawopRequest", function($resource) {

  return $resource( api + "lawop/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("EmploymentClearanceSaveAmount", function($resource) {

  return $resource( api + 'lawop/save_amount/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Certify

app.factory("LawopRequestEndorse", function($resource) {

  return $resource( api + 'lawop/endorse/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Approval

app.factory("LawopRequestApprove", function($resource) {

  return $resource( api + 'lawop/approve/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

//Disapproval

app.factory("LawopRequestDisapprove", function($resource) {  

  return $resource( api + 'lawop/disapprove/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("LawopRequestCancel", function($resource) {

  return $resource( api + "lawop/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

