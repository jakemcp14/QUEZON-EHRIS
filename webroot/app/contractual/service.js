app.factory("Contractual", function($resource) {

  return $resource( api + "contractuals/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        contractualImage = document.getElementById('contractualImage');

        if (contractualImage != null && contractualImage.files.length > 0)

        var count = contractualImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', contractualImage.files[i]);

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

        contractualImage = document.getElementById('contractualImage');

        if (contractualImage != null && contractualImage.files.length > 0)

        var count = contractualImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', contractualImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("ContractualImage", function($resource) {

  return $resource( api + "contractual_images/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT'},

    save: {

      method: 'POST',
      
      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {

        // transform data

        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        contractualImage = document.getElementById('contractualImage');

        if (contractualImage != null && contractualImage.files.length > 0)

        var count = contractualImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', contractualImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("ContractualRemoveImage", function($resource) {

  return $resource( api + "contractuals/deleteImage/:id", { id: '@id' }, {

  });

});  
