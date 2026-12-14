 app.factory("Incentive", function($resource) {

  return $resource( api + "incentives/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { 

      method: 'POST', 

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        incentivesImage = document.getElementById('incentivesImage');

        if (incentivesImage != null && incentivesImage.files.length > 0)

        var count = incentivesImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', incentivesImage.files[i]);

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

        incentivesImage = document.getElementById('incentivesImage');

        if (incentivesImage != null && incentivesImage.files.length > 0)

        var count = incentivesImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', incentivesImage.files[i]);

        }

        return formData;

      } 

    }

  });

});

app.factory("IncentiveImage", function($resource) {

  return $resource( api + "incentive_images/:id", { id: '@id' }, {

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

        incentivesImage = document.getElementById('incentivesImage');

        if (incentivesImage != null && incentivesImage.files.length > 0)

        var count = incentivesImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', incentivesImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("IncentiveRemoveImage", function($resource) {

  return $resource( api + "incentives/deleteImage/:id", { id: '@id' }, {

  });

});

app.factory("IncentiveApprove", function($resource) {

  return $resource( api + "incentives/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("IncentiveDisapprove", function($resource) {

  return $resource( api + "incentives/disapproved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

