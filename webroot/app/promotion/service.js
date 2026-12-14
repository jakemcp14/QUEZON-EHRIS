 app.factory("Promotion", function($resource) {

  return $resource( api + "promotions/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

 //Approval
app.factory("PromotionApprove", function($resource) {

  return $resource( api + 'promotions/approve/:id', {id:'@id'}, {

  });

});


//Disapproval
app.factory("PromotionDisapprove", function($resource) {  

  return $resource( api + 'promotions/disapprove/:id', {id:'@id'}, {

  });
  
});

