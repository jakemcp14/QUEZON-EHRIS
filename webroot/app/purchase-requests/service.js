app.factory("PurchaseRequest", function($resource) {

  return $resource( api + "purchase_requests/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        prImage = document.getElementById('prImage');

        if (prImage != null && prImage.files.length > 0)

        var count = prImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', prImage.files[i]);

        }

        return formData;

      }

    },

    save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        prImage = document.getElementById('prImage');

        if (prImage != null && prImage.files.length > 0)

        var count = prImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', prImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("PRApprove", function($resource) {

  return $resource( api + "purchase_requests/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PRConfirm", function($resource) {

  return $resource( api + "purchase_requests/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PRDisapprove", function($resource) {

  return $resource( api + "purchase_requests/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PRCancel", function($resource) {

  return $resource( api + "purchase_requests/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});