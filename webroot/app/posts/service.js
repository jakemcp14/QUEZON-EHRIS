app.factory("Post", function($resource) {

  return $resource( api + "posts/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: {

      method: 'POST',

      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },

      transformRequest: function(data) {
        
        $data = data;
        
        var formData = new FormData();
        
        formData.append('data', JSON.stringify($data));
  
        // attach file

        postImage = document.getElementById('postImage');

        if (postImage != null && postImage.files.length > 0){

          formData.append('file', postImage.files[0]);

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

        postImage = document.getElementById('postImage');

        if (postImage != null && postImage.files.length > 0){

          formData.append('file', postImage.files[0]);

        }     
        
        return formData;

      }

    }

  });

}); 