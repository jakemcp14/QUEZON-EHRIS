 app.factory("EmployeeMasterlist", function($resource) {

  return $resource( api + "reports/employee_masterlists/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("PersonnelList", function($resource) {

  return $resource( api + "reports/personnel_lists/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("RegularAppointment", function($resource) {

  return $resource( api + "reports/regular_appointments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("CasualAppointment", function($resource) {

  return $resource( api + "reports/casual_appointments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("JoAppointment", function($resource) {

  return $resource( api + "reports/jo_appointments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("CosAppointment", function($resource) {

  return $resource( api + "reports/cos_appointments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("AllAppointment", function($resource) {

  return $resource( api + "reports/all_appointments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("Nosa", function($resource) {

  return $resource( api + "reports/nosa/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("PlantillaTemplate", function($resource) {

  return $resource( api + "reports/plantilla_template/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("StepIncrementMonitoring", function($resource) {

  return $resource( api + "reports/step_increment_monitoring/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("StepIncrementMonitoringPer", function($resource) {

  return $resource( api + "reports/step_increment_monitoring_per/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("JobOrderMonitoring", function($resource) {

  return $resource( api + "reports/job_order_monitoring/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("PayRegister", function($resource) {

  return $resource( api + "reports/pay_register/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("AttendanceReport", function($resource) {

  return $resource( api + "reports/attendance_report/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("MonthlyAttendanceReport", function($resource) {

  return $resource( api + "reports/monthly_attendance_report/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("MonthlyLeaveCreditsAccrual", function($resource) {

  return $resource( api + "reports/monthly_leave_credits_accrual/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("SalariesTax", function($resource) {

  return $resource( api + "reports/salaries_tax/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },
    
  });

});

app.factory("SalariesTaxSave", function($resource) {

  return $resource( api + "reports/salaries_tax_save/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("EmployeeDemographics", function($resource) {

  return $resource(api + "reports/employee_demographics", {}, {

    query: { method: 'GET', isArray: false }

  });

});
