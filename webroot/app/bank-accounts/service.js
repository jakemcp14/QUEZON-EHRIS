app.factory("BankAccount", function($resource) {

  return $resource( api + "bank_accounts/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        bankImage = document.getElementById('bankImage');

        if (bankImage != null && bankImage.files.length > 0)

        var count = bankImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', bankImage.files[i]);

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

        bankImage = document.getElementById('bankImage');

        if (bankImage != null && bankImage.files.length > 0)

        var count = bankImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', bankImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("BankAccountImage", function($resource) {

  return $resource( api + "bank_account_images/:id", { id: '@id' }, {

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

        bankImage = document.getElementById('bankImage');

        if (bankImage != null && bankImage.files.length > 0)

        var count = bankImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', bankImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("RemoveImage", function($resource) {

  return $resource( api + "bank_accounts/deleteImage/:id", { id: '@id' }, {

  });

});