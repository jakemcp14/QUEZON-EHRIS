app.factory("PersonalPdsIndex", function($resource) {

  return $resource( api + "personal_pds_indexes/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        $data = data;
        
        var formData = new FormData();
        
        formData.append('data', JSON.stringify($data));
  
        // attach file

        fileImage = document.getElementById('fileImage');

        if (fileImage != null && fileImage.files.length > 0){

          formData.append('file', fileImage.files[0]);

        }     
  
        // attach file

        fileSignature = document.getElementById('fileSignature');

        if (fileSignature != null && fileSignature.files.length > 0){

          formData.append('signature', fileSignature.files[0]);

        }  
  
        // attach file

        fileMark = document.getElementById('fileMark');

        if (fileMark != null && fileMark.files.length > 0){

          formData.append('mark', fileMark.files[0]);

        }   
        
        return formData;
      }

    },save: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
      
        $data = data;
      
        var formData = new FormData();

        formData.append('data', JSON.stringify($data));

        // attach file

        fileImage = document.getElementById('fileImage');

        if (fileImage != null && fileImage.files.length > 0){

          formData.append('file', fileImage.files[0]);

        }     
  
        // attach file

        fileSignature = document.getElementById('fileSignature');

        if (fileSignature != null && fileSignature.files.length > 0){

          formData.append('signature', fileSignature.files[0]);

        }  
  
        // attach file

        fileMark = document.getElementById('fileMark');

        if (fileMark != null && fileMark.files.length > 0){

          formData.append('mark', fileMark.files[0]);

        }        
        
        return formData;

      }

    }

  });

});

app.factory("PdsApprove", function($resource) {

  return $resource( api + "personal_pds_indexes/approve/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
app.factory("PersonalPdsIndexApprove", function($resource) {

  return $resource( api + "personal_pds_indexes/approve_new/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PdsConfirm", function($resource) {

  return $resource( api + "personal_pds_indexes/confirm/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PdsDisapproved", function($resource) {

  return $resource( api + "personal_pds_indexes/disapprove/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PdsCancel", function($resource) {

  return $resource( api + "personal_pds_indexes/cancel/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PersonalPdsIndexEdit", function($resource) {

  return $resource( api + "personal_pds_indexes/viewadmin/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("PersonalPdsIndexEditRequest", function($resource) {

  return $resource( api + "personal_pds_indexes/request_edit/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});