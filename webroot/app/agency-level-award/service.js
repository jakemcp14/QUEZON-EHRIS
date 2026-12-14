app.factory("AgencyLevelAward", function($resource) {

  return $resource( api + "agency_level_awards/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { 

      method: 'POST', 

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        var formData = new FormData();

        attachment = [];

        formData.append('data', JSON.stringify(data));

        // attach file

        levelrewardsImage = document.getElementById('levelrewardsImage');

        if (levelrewardsImage != null && levelrewardsImage.files.length > 0)

        var count = levelrewardsImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', levelrewardsImage.files[i]);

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

        levelrewardsImage = document.getElementById('levelrewardsImage');

        if (levelrewardsImage != null && levelrewardsImage.files.length > 0)

        var count = levelrewardsImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', levelrewardsImage.files[i]);

        }

        return formData;

      } 

    }

  });

});

app.factory("AgencyLevelRewardImage", function($resource) {

  return $resource( api + "agency_level_reward_images/:id", { id: '@id' }, {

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

        levelrewardsImage = document.getElementById('levelrewardsImage');

        if (levelrewardsImage != null && levelrewardsImage.files.length > 0)

        var count = levelrewardsImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', levelrewardsImage.files[i]);

        }

        return formData;

      }

    }

  });

});

app.factory("AgencyLevelRewardRemoveImage", function($resource) {

  return $resource( api + "agency_level_awards/deleteImage/:id", { id: '@id' }, {

  });

});


app.factory("AgencyLevelAwardApprove", function($resource) {

  return $resource( api + "agency_level_awards/approved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});

app.factory("AgencyLevelAwardDisapprove", function($resource) {

  return $resource( api + "agency_level_awards/disapproved/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });
  
});
