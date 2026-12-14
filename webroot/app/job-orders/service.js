app.factory("JobOrder", function($resource) {

  return $resource( api + "job_orders/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        jobOrderImage = document.getElementById('jobOrderImage');

        if (jobOrderImage != null && jobOrderImage.files.length > 0)

        var count = jobOrderImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', jobOrderImage.files[i]);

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

        jobOrderImage = document.getElementById('jobOrderImage');

        if (jobOrderImage != null && jobOrderImage.files.length > 0)

        var count = jobOrderImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', jobOrderImage.files[i]);

        }

        return formData;

      }

    },

    search: { method: 'GET' },

  });

});

app.factory("JobOrderImage", function($resource) {

  return $resource( api + "job_order_images/:id", { id: '@id' }, {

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

        jobOrderImage = document.getElementById('jobOrderImage');

        if (jobOrderImage != null && jobOrderImage.files.length > 0)

        var count = jobOrderImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', jobOrderImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("JobOrderRemoveImage", function($resource) {

  return $resource( api + "job_orders/deleteImage/:id", { id: '@id' }, {

  });

});  
