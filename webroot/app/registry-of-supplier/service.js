app.factory("Supplier", function($resource) {

  return $resource( api + "suppliers/:id", { id: '@id', search: '@search' }, {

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

app.factory("SupplierDeleteImage", function($resource) {
  return $resource( api + "suppliers/deleteImage/:id", { id: '@id' }, {
  });
});

app.factory("SupplierImage", function($resource) {

  return $resource( api + "supplier_images/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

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

        var count = prImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', prImage.files[i]);

        }

        return formData;

      }

    }

  });

});
