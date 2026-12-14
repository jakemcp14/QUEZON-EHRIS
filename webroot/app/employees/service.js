app.factory("Employee", function($resource) {

  return $resource( api + "employees/:id", { id: '@id' }, {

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

        employeefileAppointment = document.getElementById('employeefileAppointment');

        if (employeefileAppointment != null && employeefileAppointment.files.length > 0)

        var count = employeefileAppointment.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('appointment[]', employeefileAppointment.files[i]);

        } 

        employeefileAssumption = document.getElementById('employeefileAssumption');

        if (employeefileAssumption != null && employeefileAssumption.files.length > 0)

        var count = employeefileAssumption.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('assumption[]', employeefileAssumption.files[i]);

        } 

        employeefileEligibility = document.getElementById('employeefileEligibility');

        if (employeefileEligibility != null && employeefileEligibility.files.length > 0)

        var count = employeefileEligibility.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('eligibility[]', employeefileEligibility.files[i]);

        } 

        employeefileDiploma = document.getElementById('employeefileDiploma');

        if (employeefileDiploma != null && employeefileDiploma.files.length > 0)

        var count = employeefileDiploma.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('diploma[]', employeefileDiploma.files[i]);

        } 

        employeefileDisciplinary = document.getElementById('employeefileDisciplinary');

        if (employeefileDisciplinary != null && employeefileDisciplinary.files.length > 0)

        var count = employeefileDisciplinary.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('disciplinary[]', employeefileDisciplinary.files[i]);

        } 

        employeefileMarriage = document.getElementById('employeefileMarriage');

        if (employeefileMarriage != null && employeefileMarriage.files.length > 0)

        var count = employeefileMarriage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('marriage[]', employeefileMarriage.files[i]);

        } 

        employeefileDesignation = document.getElementById('employeefileDesignation');

        if (employeefileDesignation != null && employeefileDesignation.files.length > 0)

        var count = employeefileDesignation.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('designation[]', employeefileDesignation.files[i]);

        } 

        employeefileMedical = document.getElementById('employeefileMedical');

        if (employeefileMedical != null && employeefileMedical.files.length > 0)

        var count = employeefileMedical.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('medical[]', employeefileMedical.files[i]);

        } 

        employeefileNbi = document.getElementById('employeefileNbi');

        if (employeefileNbi != null && employeefileNbi.files.length > 0)

        var count = employeefileNbi.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('nbi[]', employeefileNbi.files[i]);

        } 
        employeefileService = document.getElementById('employeefileService');

        if (employeefileService != null && employeefileService.files.length > 0)

        var count = employeefileService.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('service[]', employeefileService.files[i]);

        } 

        employeefileAdjustment = document.getElementById('employeefileAdjustment');

        if (employeefileAdjustment != null && employeefileAdjustment.files.length > 0)

        var count = employeefileAdjustment.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('adjustment[]', employeefileAdjustment.files[i]);

        } 

        employeefileIncrement = document.getElementById('employeefileIncrement');

        if (employeefileIncrement != null && employeefileIncrement.files.length > 0)

        var count = employeefileIncrement.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('increment[]', employeefileIncrement.files[i]);

        } 

        employeefileOaths = document.getElementById('employeefileOaths');

        if (employeefileOaths != null && employeefileOaths.files.length > 0)

        var count = employeefileOaths.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('oaths[]', employeefileOaths.files[i]);

        } 

        employeefileDescription = document.getElementById('employeefileDescription');

        if (employeefileDescription != null && employeefileDescription.files.length > 0)

        var count = employeefileDescription.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('description[]', employeefileDescription.files[i]);

        } 

        employeefileOthers = document.getElementById('employeefileOthers');

        if (employeefileOthers != null && employeefileOthers.files.length > 0)

        var count = employeefileOthers.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('others[]', employeefileOthers.files[i]);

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

        //201 file manager

        employeefileAppointment = document.getElementById('employeefileAppointment');

        if (employeefileAppointment != null && employeefileAppointment.files.length > 0)

        var count = employeefileAppointment.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('appointment[]', employeefileAppointment.files[i]);

        } 

        employeefileAssumption = document.getElementById('employeefileAssumption');

        if (employeefileAssumption != null && employeefileAssumption.files.length > 0)

        var count = employeefileAssumption.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('assumption[]', employeefileAssumption.files[i]);

        } 

        employeefileEligibility = document.getElementById('employeefileEligibility');

        if (employeefileEligibility != null && employeefileEligibility.files.length > 0)

        var count = employeefileEligibility.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('eligibility[]', employeefileEligibility.files[i]);

        } 

        employeefileDiploma = document.getElementById('employeefileDiploma');

        if (employeefileDiploma != null && employeefileDiploma.files.length > 0)

        var count = employeefileDiploma.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('diploma[]', employeefileDiploma.files[i]);

        } 

        employeefileDisciplinary = document.getElementById('employeefileDisciplinary');

        if (employeefileDisciplinary != null && employeefileDisciplinary.files.length > 0)

        var count = employeefileDisciplinary.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('disciplinary[]', employeefileDisciplinary.files[i]);

        } 

        employeefileMarriage = document.getElementById('employeefileMarriage');

        if (employeefileMarriage != null && employeefileMarriage.files.length > 0)

        var count = employeefileMarriage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('marriage[]', employeefileMarriage.files[i]);

        } 

        employeefileDesignation = document.getElementById('employeefileDesignation');

        if (employeefileDesignation != null && employeefileDesignation.files.length > 0)

        var count = employeefileDesignation.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('designation[]', employeefileDesignation.files[i]);

        } 

        employeefileMedical = document.getElementById('employeefileMedical');

        if (employeefileMedical != null && employeefileMedical.files.length > 0)

        var count = employeefileMedical.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('medical[]', employeefileMedical.files[i]);

        } 

        employeefileNbi = document.getElementById('employeefileNbi');

        if (employeefileNbi != null && employeefileNbi.files.length > 0)

        var count = employeefileNbi.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('nbi[]', employeefileNbi.files[i]);

        } 

        employeefileAdjustment = document.getElementById('employeefileAdjustment');

        if (employeefileAdjustment != null && employeefileAdjustment.files.length > 0)

        var count = employeefileAdjustment.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('adjustment[]', employeefileAdjustment.files[i]);

        } 

        employeefileIncrement = document.getElementById('employeefileIncrement');

        if (employeefileIncrement != null && employeefileIncrement.files.length > 0)

        var count = employeefileIncrement.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('increment[]', employeefileIncrement.files[i]);

        } 

        employeefileOaths = document.getElementById('employeefileOaths');

        if (employeefileOaths != null && employeefileOaths.files.length > 0)

        var count = employeefileOaths.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('oaths[]', employeefileOaths.files[i]);

        } 

        employeefileDescription = document.getElementById('employeefileDescription');

        if (employeefileDescription != null && employeefileDescription.files.length > 0)

        var count = employeefileDescription.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('description[]', employeefileDescription.files[i]);

        } 

        employeefileOthers = document.getElementById('employeefileOthers');

        if (employeefileOthers != null && employeefileOthers.files.length > 0)

        var count = employeefileOthers.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('others[]', employeefileOthers.files[i]);

        }       
        
        return formData;

      }

    }

  });

}); 

app.factory("EmployeeFileImage", function($resource) {

  return $resource( api + "employee_file_images/:id", { id: '@id' }, {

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

        employeefileImage = document.getElementById('employeefileImage');

        if (employeefileImage != null && employeefileImage.files.length > 0)

        var count = employeefileImage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('attachment[]', employeefileImage.files[i]);

        }

        employeefileAppointment = document.getElementById('employeefileAppointment');

        if (employeefileAppointment != null && employeefileAppointment.files.length > 0)

        var count = employeefileAppointment.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('appointment[]', employeefileAppointment.files[i]);

        } 

        employeefileAssumption = document.getElementById('employeefileAssumption');

        if (employeefileAssumption != null && employeefileAssumption.files.length > 0)

        var count = employeefileAssumption.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('assumption[]', employeefileAssumption.files[i]);

        } 

        employeefileEligibility = document.getElementById('employeefileEligibility');

        if (employeefileEligibility != null && employeefileEligibility.files.length > 0)

        var count = employeefileEligibility.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('eligibility[]', employeefileEligibility.files[i]);

        } 

        employeefileDiploma = document.getElementById('employeefileDiploma');

        if (employeefileDiploma != null && employeefileDiploma.files.length > 0)

        var count = employeefileDiploma.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('diploma[]', employeefileDiploma.files[i]);

        } 

        employeefileDisciplinary = document.getElementById('employeefileDisciplinary');

        if (employeefileDisciplinary != null && employeefileDisciplinary.files.length > 0)

        var count = employeefileDisciplinary.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('disciplinary[]', employeefileDisciplinary.files[i]);

        } 

        employeefileMarriage = document.getElementById('employeefileMarriage');

        if (employeefileMarriage != null && employeefileMarriage.files.length > 0)

        var count = employeefileMarriage.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('marriage[]', employeefileMarriage.files[i]);

        } 

        employeefileDesignation = document.getElementById('employeefileDesignation');

        if (employeefileDesignation != null && employeefileDesignation.files.length > 0)

        var count = employeefileDesignation.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('designation[]', employeefileDesignation.files[i]);

        } 

        employeefileMedical = document.getElementById('employeefileMedical');

        if (employeefileMedical != null && employeefileMedical.files.length > 0)

        var count = employeefileMedical.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('medical[]', employeefileMedical.files[i]);

        } 

        employeefileNbi = document.getElementById('employeefileNbi');

        if (employeefileNbi != null && employeefileNbi.files.length > 0)

        var count = employeefileNbi.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('nbi[]', employeefileNbi.files[i]);

        } 

        employeefileService = document.getElementById('employeefileService');

        if (employeefileService != null && employeefileService.files.length > 0)

        var count = employeefileService.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('service[]', employeefileService.files[i]);

        } 

        employeefileAdjustment = document.getElementById('employeefileAdjustment');

        if (employeefileAdjustment != null && employeefileAdjustment.files.length > 0)

        var count = employeefileAdjustment.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('adjustment[]', employeefileAdjustment.files[i]);

        } 

        employeefileIncrement = document.getElementById('employeefileIncrement');

        if (employeefileIncrement != null && employeefileIncrement.files.length > 0)

        var count = employeefileIncrement.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('increment[]', employeefileIncrement.files[i]);

        } 

        employeefileOaths = document.getElementById('employeefileOath');

        if (employeefileOaths != null && employeefileOaths.files.length > 0)

        var count = employeefileOaths.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('oaths[]', employeefileOaths.files[i]);

        } 

        employeefileDescription = document.getElementById('employeefileDescription');

        if (employeefileDescription != null && employeefileDescription.files.length > 0)

        var count = employeefileDescription.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('description[]', employeefileDescription.files[i]);

        } 

        employeefileOthers = document.getElementById('employeefileOther');

        if (employeefileOthers != null && employeefileOthers.files.length > 0)

        var count = employeefileOthers.files.length - 1;

        for(var i = 0; i <= count ; i++){

          formData.append('others[]', employeefileOthers.files[i]);

        }   

        return formData;

      }

    }

  });

});

app.factory("EmployeeFileRemoveImage", function($resource) {

      return $resource( api + "employees/deleteImage/:id", { id: '@id' }, {

    });

});

