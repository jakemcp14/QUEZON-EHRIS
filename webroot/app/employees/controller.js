app.controller('EmployeeController', function ($scope, Employee, Select) {

  $('.monthpicker').datepicker({ format: "yyyy-mm", autoclose: true, minViewMode: "months", pickTime: false });

  $('.yearpicker').datepicker({ format: "yyyy", autoclose: true, minViewMode: "years", pickTime: false });

  $('.input-daterange').each(function () { $(this).datepicker("clearDates", { format: 'yyyy-mm-dd', autoclose: true, todayHighlight: true }); });

  Select.get({ code: 'departments' }, function (e) {

    $scope.departments = e.data;

  });

  Select.get({ code: 'plantilla-positions' }, function (e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' }, function (e) {

    $scope.offices = e.data;

  });

  Select.get({ code: 'status' }, function (e) {

    $scope.statuses = e.data;

  });

  $scope.reload = function (options) {

    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.position_id = null;

    $scope.employmentStatusId = null;

    $scope.office_id = null;

    $scope.strSearch = '';

    $scope.load();

  }

  // load employees

  $scope.load = function (options) {

    options = typeof options !== 'undefined' ? options : {};

    Employee.query(options, function (e) {

      if (e.ok) {

        $scope.employees = e.data;

        $scope.conditionPrint = e.conditionPrint;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }

    });

  }

  $scope.orderNum = 'employeeNumberDesc';

  $scope.orderPaginator = $scope.orderNum;

  $scope.employeeNumber = function () {

    $scope.orderPaginator = $scope.orderNum;

    if ($scope.orderNum == 'employeeNumberAsc') {

      $scope.load({

        order: $scope.orderNum,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderNum = 'employeeNumberDesc';

    } else {

      $scope.load({

        order: $scope.orderNum,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderNum = 'employeeNumberAsc';

    }

  }

  $scope.orderName = 'employeeNameDesc'

  $scope.employeeName = function () {

    $scope.orderPaginator = $scope.orderName;

    if ($scope.orderName == 'employeeNameAsc') {

      $scope.load({

        order: $scope.orderName,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderName = 'employeeNameDesc';

    } else {

      $scope.load({

        order: $scope.orderName,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderName = 'employeeNameAsc';

    }

  }

  $scope.orderDate = 'dateDesc'

  $scope.dateHired = function () {

    $scope.orderPaginator = $scope.orderDate;

    if ($scope.orderDate == 'dateAsc') {

      $scope.load({

        order: $scope.orderDate,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderDate = 'dateDesc';

    } else {

      $scope.load({

        order: $scope.orderDate,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderDate = 'dateAsc';

    }

  }

  $scope.orderStatus = 'statusDesc'

  $scope.employeeStatus = function () {

    $scope.orderPaginator = $scope.orderStatus;

    if ($scope.orderStatus == 'statusAsc') {

      $scope.load({

        order: $scope.orderStatus,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderStatus = 'statusDesc';

    } else {

      $scope.load({

        order: $scope.orderStatus,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderStatus = 'statusAsc';

    }

  }

  $scope.orderOffice = 'officeDesc'

  $scope.employeeOffice = function () {

    $scope.orderPaginator = $scope.orderOffice;

    if ($scope.orderOffice == 'officeAsc') {

      $scope.load({

        order: $scope.orderOffice,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderOffice = 'officeDesc';

    } else {

      $scope.load({

        order: $scope.orderOffice,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderOffice = 'officeAsc';

    }

  }

  $scope.orderPosition = 'positionDesc'

  $scope.employeePosition = function () {

    $scope.orderPaginator = $scope.orderPosition;

    if ($scope.orderPosition == 'positionAsc') {

      $scope.load({

        order: $scope.orderPosition,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderPosition = 'positionDesc';

    } else {

      $scope.load({

        order: $scope.orderPosition,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

      $scope.orderPosition = 'positionAsc';

    }

  }

  $scope.load();

  $scope.searchy = function (search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0) {

      $scope.load({

        search: search,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

    } else {

      $scope.load({

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId

      });

    }

  }

  $scope.active_tab = function (statusId) {

    $scope.employmentStatusId = statusId || null;   // null = ALL (null params are left out of the URL, '' is not)

    $scope.load({

      page: 1,

      search: $scope.searchTxt,

      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,

      position_id: $scope.position_id,

      office_id: $scope.office_id,

      employmentStatusId: $scope.employmentStatusId,

      order: $scope.orderPaginator

    });

  }

  $scope.advance_search = function () {

    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.position_id = null;

    $scope.office_id = null;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'yyyy-mm-dd'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function (search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = Date.parse('today').toString('yyyy-MM-dd');

      $scope.today = Date.parse('today').toString('yyyy-MM-dd');


      $scope.dateToday = $scope.today;

      $scope.load({

        date: $scope.dateToday

      });

    } else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');

      $scope.load({

        date: $scope.dateToday

      });

    } else if (search.filterBy == 'month') {

      date = $('.monthpicker').datepicker('getDate');

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } else if (search.filterBy == 'this-month') {

      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;

      $scope.startDate = year + '-' + month + '-01';

      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();

      $scope.load({

        startDate: $scope.startDate,

        endDate: $scope.endDate

      });

    } else if (search.filterBy == 'custom') {

      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');


    }

    if (search.office_id !== null && search.office_id !== '' && search.office_id !== undefined) {

      $scope.office_id = search.office_id;

    }

    if (search.position_id !== null && search.position_id !== '' && search.position_id !== undefined) {

      $scope.position_id = search.position_id;

    }

    if (search.employmentStatusId !== null && search.employmentStatusId !== '' && search.employmentStatusId !== undefined) {

      $scope.employmentStatusId = search.employmentStatusId;

    }

    $scope.load({

      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,

      position_id: $scope.position_id,

      office_id: $scope.office_id,

      employmentStatusId: $scope.employmentStatusId

    });

    $('#advance-search-modal').modal('hide');

  }

  $scope.print = function () {

    if ($scope.conditionPrint !== '' && $scope.conditionPrint !== null) {

      printTable(base + 'print/employees?print=1' + $scope.conditionPrint);

    } else {

      printTable(base + 'print/employees?print=1');

    }

  }

  // remove employee

  $scope.remove = function (employee) {

    bootbox.confirm('Are you sure you want to delete ' + employee.name + '?', function (b) {

      if (b) {

        Employee.remove({ id: employee.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });
            $scope.load({

              page: $scope.paginator.page,

              search: $scope.searchTxt,

              employmentStatusId: $scope.employmentStatusId,

              position_id: $scope.position_id,

              office_id: $scope.office_id

            });

          }

        });

      }

    });

  }

});

app.controller('EmployeeAddController', function ($scope, Employee, Select) {

  $('#form').validationEngine('attach');

  $('#c1form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $('.yearpicker').datepicker({

    format: "yyyy",

    autoclose: true,

    minViewMode: "years",

    pickTime: false

  });

  $scope.data = {

    Employee: {

      image: null,

    },

    EmployeePreviousEmployer: [],

    EmployeeSalary: [],

    EmployeeChildren: [],

    EmployeeBonus: [],

    EmployeePds: {},

    EmployeeService: [],

    EmployeeVoluntary: [],

    EmployeeLearning: [],

    EmployeeOther: [],

    EmployeeReference: [],

    EmployeeFileImage: [],

    EmployeeFileAppointment: [],

    EmployeeFileAssumption: [],

    EmployeeFileEligibility: [],

    EmployeeFileDescription: [],

    EmployeeFileDiploma: [],

    EmployeeFileDisciplinary: [],

    EmployeeFileMarriage: [],

    EmployeeFileDesignation: [],

    EmployeeFileMedical: [],

    EmployeeFileNbi: [],


    EmployeeService: [],

    EmployeeFileAdjustment: [],

    EmployeeFileIncrement: [],

    EmployeeFileOath: [],

    EmployeeFileDesscription: [],

    EmployeeFileOther: [],

  };

  // departments selection

  Select.get({ code: 'countries' }, function (e) {

    $scope.countries = e.data;

  });

  // departments selection

  Select.get({ code: 'departments' }, function (e) {

    $scope.departments = e.data;

  });

  Select.get({ code: 'plantilla-positions' }, function (e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' }, function (e) {

    $scope.offices = e.data;

  });

  // positions selection

  $scope.getPosition = function (deptId) {

    Select.get({ code: 'positions', dept_id: deptId }, function (e) {

      $scope.positions = e.data;

    });

  }

  // status selection

  Select.get({ code: 'status' }, function (e) {

    $scope.status = e.data;

  });


  // cats selection

  Select.get({ code: 'categories' }, function (e) {

    $scope.cats = e.data;

  });

  Select.get({ code: 'emp-codes' }, function (e) {

    $scope.data.Employee.employeeNumber = e.data;

  });

  $scope.customSort = function (sub) {
    // Extract the year and month from the date_validity property
    var parts = sub.date_validity.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSortEmployer = function (sub) {
    // Extract the year and month from the end_date property
    var parts = sub.end_date.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSortVoluntary = function (sub) {
    // Extract the year and month from the end_date property
    var parts = sub.end_date.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSortLearning = function (sub) {
    // Extract the year and month from the end_date property
    var parts = sub.end_date.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSort = function (input) {

    return function (input) {

      // Assuming input is in the format 'YYYY-MM-DD'
      var dateParts = input.split('-');

      if (dateParts.length === 3) {

        return dateParts[0]; // Extract and return the year part

      }

      return input; // Return the original input if it's not in the expected format

    };

  }

  // $scope.saveImages = function (files) {

  //   if(files !== undefined){

  //     if(files.length > 0){

  //       $scope.data.EmployeeFileImage.push({

  //         images  : $scope.files,

  //       });  

  //     }

  //   }

  // }

  $scope.saveAppointmentImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileAppointment.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveAssumptionImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileAssumption.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveEligibilityImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileEligibility.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveDiplomaImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileDiploma.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveDisciplinaryImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileDisciplinary.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveMarriageImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileMarriage.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveDesignationImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileDesignation.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveMedicalImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileMedical.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveNbiImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileNbi.push({

          images: $scope.files,

        });

      }

    }

  }
  $scope.saveServiceImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeService.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveAdjustmentImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileAdjustment.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveIncrementImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileIncrement.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveOathsImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileOath.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveDescriptionImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileDescription.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.saveOthersImages = function (files) {

    if (files !== undefined) {

      if (files.length > 0) {

        $scope.data.EmployeeFileOther.push({

          images: $scope.files,

        });

      }

    }

  }

  $scope.openT1 = function () {

    $('a[data-target="#t1"]').tab('show');

  }

  $scope.openT2 = function () {

    $('a[data-target="#t2"]').tab('show');

  }

  $scope.nextC2 = function () {

    valid = $('#c1form').validationEngine('validate');

    if (valid) {

      $('a[data-target="#c2"]').tab('show');

    }

  }

  $scope.nextC3 = function () {

    $('a[data-target="#c3"]').tab('show');

  }

  $scope.nextC4 = function () {

    $('a[data-target="#c4"]').tab('show');

  }

  $scope.nextC5 = function () {

    $('a[data-target="#c5"]').tab('show');

  }

  $scope.nextEmployment = function () {

    $('a[data-target="#employment"]').tab('show');

  }

  $scope.backSheetC1 = function () {

    $('a[data-target="#c1"]').tab('show');

  }

  $scope.backSheetC2 = function () {

    $('a[data-target="#c2"]').tab('show');

  }

  $scope.backSheetC3 = function () {

    $('a[data-target="#c3"]').tab('show');

  }

  $scope.backSheetC4 = function () {

    $('a[data-target="#c4"]').tab('show');

  }

  $scope.backSheetC5 = function () {

    $('a[data-target="#c5"]').tab('show');

  }

  $scope.transfer = function () {

    $scope.data.Employee.permanent_house_no = $scope.data.Employee.residential_house_no;

    $scope.data.Employee.permanent_street = $scope.data.Employee.residential_street;

    $scope.data.Employee.permanent_subdivision = $scope.data.Employee.residential_subdivision;

    $scope.data.Employee.permanent_barangay = $scope.data.Employee.residential_barangay;

    $scope.data.Employee.permanent_city = $scope.data.Employee.residential_city;

    $scope.data.Employee.permanent_province = $scope.data.Employee.residential_province;

    $scope.data.Employee.permanent_zip = $scope.data.Employee.residential_zip;

  }

  $scope.bir_yes_change = function () {

    if ($scope.data.Employee.bir_yes == true) {

      $scope.data.Employee.bir_no = false;

    }

  }

  $scope.bir_no_change = function () {

    if ($scope.data.Employee.bir_no == true) {

      $scope.data.Employee.bir_yes = false;

    }

  }

  $scope.pagibig_yes_change = function () {

    if ($scope.data.Employee.pagibig_yes == true) {

      $scope.data.Employee.pagibig_no = false;

    }

  }

  $scope.pagibig_no_change = function () {

    if ($scope.data.Employee.pagibig_no == true) {

      $scope.data.Employee.pagibig_yes = false;

    }

  }

  $scope.philhealth_yes_change = function () {

    if ($scope.data.Employee.philhealth_yes == true) {

      $scope.data.Employee.philhealth_no = false;

    }

  }

  $scope.philhealth_no_change = function () {

    if ($scope.data.Employee.philhealth_no == true) {

      $scope.data.Employee.philhealth_yes = false;

    }

  }

  $scope.gsis_yes_change = function () {

    if ($scope.data.Employee.gsis_yes == true) {

      $scope.data.Employee.gsis_no = false;

    }

  }

  $scope.gsis_no_change = function () {

    if ($scope.data.Employee.gsis_no == true) {

      $scope.data.Employee.gsis_yes = false;

    }

  }


  // add voluntary work

  $scope.addVoluntary = function () {

    $('#voluntary_form').validationEngine('attach');

    $scope.voluntary = {};

    $('#add-voluntary-modal').modal('show');

  }

  $scope.saveVoluntary = function (data) {

    valid = $("#voluntary_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeVoluntary.push(data);

      $('#add-voluntary-modal').modal('hide');

    }

  }

  $scope.editVoluntary = function (index, data) {

    $('#edit_voluntary_form').validationEngine('attach');

    data.index = index;

    $scope.voluntary = data;

    $('#edit-voluntary-modal').modal('show');

  }

  $scope.updateVoluntary = function (data) {

    valid = $("#edit_voluntary_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeVoluntary[data.index] = data;

      $('#edit-voluntary-modal').modal('hide');

    }

  }

  $scope.removeVoluntary = function (index) {

    $scope.data.EmployeeVoluntary.splice(index, 1);

  }

  // add learning

  $scope.addLearning = function () {

    $('#learning_form').validationEngine('attach');

    $scope.learning = {};

    $('#add-learning-modal').modal('show');

  }

  $scope.saveLearning = function (data) {

    valid = $("#learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeLearning.push(data);

      $('#add-learning-modal').modal('hide');

    }

  }

  $scope.editLearning = function (index, data) {

    $('#edit_learning_form').validationEngine('attach');

    data.index = index;

    $scope.learning = data;

    $('#edit-learning-modal').modal('show');

  }

  $scope.updateLearning = function (data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeLearning[data.index] = data;

      $('#edit-learning-modal').modal('hide');

    }

  }

  $scope.removeLearning = function (index) {

    $scope.data.EmployeeLearning.splice(index, 1);

  }

  // add other

  $scope.addOther = function () {

    $('#other_form').validationEngine('attach');

    $scope.other = {};

    $('#add-other-modal').modal('show');

  }

  $scope.saveOther = function (data) {

    valid = $("#other_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeOther.push(data);

      $('#add-other-modal').modal('hide');

    }

  }

  $scope.editOther = function (index, data) {

    $('#edit_other_form').validationEngine('attach');

    data.index = index;

    $scope.other = data;

    $('#edit-other-modal').modal('show');

  }

  $scope.updateOther = function (data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeOther[data.index] = data;

      $('#edit-other-modal').modal('hide');

    }

  }

  $scope.removeOther = function (index) {

    $scope.data.EmployeeOther.splice(index, 1);

  }

  // add reference

  $scope.addReference = function () {

    $('#reference_form').validationEngine('attach');

    $scope.reference = {};

    $('#add-reference-modal').modal('show');

  }

  $scope.saveReference = function (data) {

    valid = $("#reference_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeReference.push(data);

      $('#add-reference-modal').modal('hide');

    }

  }

  $scope.editReference = function (index, data) {

    $('#edit_reference_form').validationEngine('attach');

    data.index = index;

    $scope.reference = data;

    $('#edit-reference-modal').modal('show');

  }

  $scope.updateReference = function (data) {

    valid = $("#edit_reference_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeReference[data.index] = data;

      $('#edit-reference-modal').modal('hide');

    }

  }

  $scope.removeReference = function (index) {

    $scope.data.EmployeeReference.splice(index, 1);

  }

  // add previous employer

  $scope.addWork = function () {

    $('#work_form').validationEngine('attach');

    $scope.work = {};

    $('#add-work-modal').modal('show');

  }

  $scope.saveWork = function (data) {

    valid = $("#work_form").validationEngine('validate');

    if (valid) {

      data.salary = number_format(data.salary, 2, '.', '');

      if (data.present_yes == true) {

        data.end_date = 'PRESENT';

      }

      $scope.data.EmployeePreviousEmployer.push(data);

      $('#add-work-modal').modal('hide');

    }

  }


  $scope.editWork = function (index, data) {

    $('#edit_work_form').validationEngine('attach');

    data.index = index;

    $scope.work = data;

    $('#edit-work-modal').modal('show');

  }

  $scope.updateWork = function (data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if (valid) {

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.EmployeePreviousEmployer[data.index] = data;

      $('#edit-work-modal').modal('hide');

    }

  }

  $scope.removeWork = function (index) {

    $scope.data.EmployeePreviousEmployer.splice(index, 1);

  }

  // add  service eligibility

  $scope.addService = function () {

    $('#service_form').validationEngine('attach');

    $scope.service = {};

    $('#add-service-modal').modal('show');

  }

  $scope.saveService = function (data) {

    valid = $("#service_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeService.push(data);

      $('#add-service-modal').modal('hide');

    }

  }

  $scope.editService = function (index, data) {

    $('#edit_work_form').validationEngine('attach');

    data.index = index;

    $scope.service = data;

    $('#edit-service-modal').modal('show');

  }

  $scope.updateService = function (data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeService[data.index] = data;

      $('#edit-service-modal').modal('hide');

    }

  }

  $scope.removeService = function (index) {

    $scope.data.EmployeeService.splice(index, 1);

  }


  // add salary

  $scope.addSalary = function () {

    $('#salary_form').validationEngine('attach');

    $scope.salary = {};

    $('#add-salary-modal').modal('show');

  }

  $scope.saveSalary = function (data) {

    valid = $("#salary_form").validationEngine('validate');

    if (valid) {

      data.daily_rate = number_format(data.daily_rate, 2, '.', '');

      data.annual_salary = number_format(data.annual_salary, 2, '.', '');

      $scope.data.EmployeeSalary.push(data);

      $('#add-salary-modal').modal('hide');

    }

  }

  $scope.editSalary = function (index, data) {

    $('#edit_salary_form').validationEngine('attach');

    data.index = index;

    $scope.work = data;

    $('#edit-salary-modal').modal('show');

  }

  $scope.updateSalary = function (data) {

    valid = $("#edit_salary_form").validationEngine('validate');

    if (valid) {

      data.daily_rate = number_format(data.daily_rate, 2, '.', '');

      data.annual_salary = number_format(data.annual_salary, 2, '.', '');

      $scope.data.EmployeeSalary[data.index] = data;

      $('#edit-salary-modal').modal('hide');

    }

  }

  $scope.removeSalary = function (index) {

    $scope.data.EmployeeSalary.splice(index, 1);

  }

  // add bonus

  $scope.addBonus = function () {

    $('#bonus_form').validationEngine('attach');

    $scope.bonus = {};

    $('#add-bonus-modal').modal('show');

  }

  $scope.saveBonus = function (data) {

    valid = $("#bonus_form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeBonus.push(data);

      $('#add-bonus-modal').modal('hide');

    }

  }

  $scope.editBonus = function (index, data) {

    $('#edit_bonus_form').validationEngine('attach');

    data.index = index;

    $scope.bonus = data;

    $('#edit-bonus-modal').modal('show');

  }

  $scope.updateBonus = function (data) {

    valid = $("#edit_bonus_form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeBonus[data.index] = data;

      $('#edit-bonus-modal').modal('hide');

    }

  }

  $scope.removeBonus = function (index) {

    $scope.data.EmployeeBonus.splice(index, 1);

  }


  $scope.addChild = function () {

    $('#child_form').validationEngine('attach');

    $scope.adata = {};

    $('#add-child-modal').modal('show');

  }

  $scope.saveChild = function (data) {

    valid = $("#child_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeChildren.push(data);

      $('#add-child-modal').modal('hide');

      $scope.countChildren();

    }

  }

  $scope.removeChild = function (index) {

    $scope.data.EmployeeChildren.splice(index, 1);

    $scope.countChildren();

  }

  $scope.countChildren = function () {

    if ($scope.data.EmployeeChildren.length != 0) {

      $scope.data.EmployeePds.numberOfChildren = $scope.data.EmployeeChildren.length;

    } else {

      $scope.data.EmployeePds.numberOfChildren = '';

    }

  }

  $scope.cancel = function () {

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function (b) {

      if (b) {

        window.location = '#/employees';

      }

    });

  }

  $scope.getEmployeeType = function (employmentStatusId) {

    if (employmentStatusId != 13) {

      data.Employee.date_resigned = null;

    }

  }

  //accepting string for date_issuance for place

  $scope.isPlace = false;

  // $scope.inputPlace = function() {
  //   if ($scope.isPlace) {
  //     const element = document.getElementById('date_issuance');
  //     element.classList.remove('datepicker');
  //   }else{
  //     const element = document.getElementById('date_issuance');
  //     element.classList.add('datepicker');
  //   }
  // };


  $scope.validate = function () {

    $scope.bool = true;

    $scope.msg = '';

    if ($scope.data.Employee.firstName == null || $scope.data.Employee.firstName == '' || $scope.data.Employee.firstName == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out First Name.';

    }

    if ($scope.data.Employee.lastName == null || $scope.data.Employee.lastName == '' || $scope.data.Employee.lastName == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out Last Name.';

    }

    if ($scope.data.Employee.date_of_birth == null || $scope.data.Employee.date_of_birth == '' || $scope.data.Employee.date_of_birth == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out date of birth.';

    }

    if ($scope.data.Employee.civilStatus == null || $scope.data.Employee.civilStatus == '' || $scope.data.Employee.civilStatus == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out civil status.';

    }

    if ($scope.data.Employee.employeeNumber == null || $scope.data.Employee.employeeNumber == '' || $scope.data.Employee.employeeNumber == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please fill out employee number.';

    }

    if ($scope.data.Employee.dateHired == null || $scope.data.Employee.dateHired == '' || $scope.data.Employee.dateHired == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please fill out date hired.';

    }

    if ($scope.data.Employee.dtr_inclusion == null || $scope.data.Employee.dtr_inclusion == '' || $scope.data.Employee.dtr_inclusion == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select dtr inclusion.';

    }

    if ($scope.data.Employee.employmentStatusId == null || $scope.data.Employee.employmentStatusId == '' || $scope.data.Employee.employmentStatusId == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select employee type.';

    }

    if ($scope.data.Employee.officeId == null || $scope.data.Employee.officeId == '' || $scope.data.Employee.officeId == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select office.';

    }

    if ($scope.data.Employee.PlantillaPositionId == null || $scope.data.Employee.PlantillaPositionId == '' || $scope.data.Employee.PlantillaPositionId == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select position.';

    }

    // if($scope.data.EmployeePds.government_issued == null || $scope.data.EmployeePds.government_issued == '' || $scope.data.EmployeePds.government_issued == undefined){

    //   $scope.bool = false;

    //   $scope.msg = '(C4) Please fill out Government Issued ID.';

    // }

    // if($scope.data.EmployeePds.license == null || $scope.data.EmployeePds.license == '' || $scope.data.EmployeePds.license == undefined){

    //   $scope.bool = false;

    //   $scope.msg = '(C4) ID/License/Passport No.';

    // }

    // if($scope.data.EmployeePds.date_of_issuance == null || $scope.data.EmployeePds.date_of_issuance == '' || $scope.data.EmployeePds.date_of_issuance == undefined){

    //   $scope.bool = false;

    //   $scope.msg = '(C4) Date/Place of Issuance.';

    // }

  }

  $scope.save = function (data) {

    valid = $("#form").validationEngine('validate');

    $scope.validate();

    if ($scope.bool) {

      if (valid) {

        $('#save').attr('disabled', true);

        $scope.data.Employee.bir_bracket = number_format($scope.data.Employee.bir_bracket, 2, '.', '');

        $scope.data.Employee.pagibig_bracket = number_format($scope.data.Employee.pagibig_bracket, 2, '.', '');

        $scope.data.Employee.philhealth_bracket = number_format($scope.data.Employee.philhealth_bracket, 2, '.', '');

        Employee.save($scope.data, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/employees';

          } else {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    } else {

      $.gritter.add({

        title: 'Warning!',

        text: $scope.msg

      });

    }

  }

});

app.controller('EmployeeViewController', function ($scope, $routeParams, Employee, Select, EmployeeFileRemoveImage) {

  $scope.employeeId = $routeParams.id;

  // load

  $scope.load = function () {

    Employee.get({ id: $scope.employeeId }, function (e) {

      $scope.data = e.data;

      $scope.appointment = e.appointment;

      $scope.imageSrc = e.data.Employee.imageSrc;

      $scope.fileImageAppointment = e.fileImageAppointment;

      $scope.fileImageAssumption = e.fileImageAssumption;

      $scope.fileImageEligibility = e.fileImageEligibility;

      $scope.fileImageDiploma = e.fileImageDiploma;

      $scope.fileImageDisciplinary = e.fileImageDisciplinary;

      $scope.fileImageMarriage = e.fileImageMarriage;

      $scope.fileImageDesignation = e.fileImageDesignation;

      $scope.fileImageMedical = e.fileImageMedical;

      $scope.fileImageNbi = e.fileImageNbi;

      $scope.fileImageService = e.fileImageService;

      $scope.fileImageAdjustment = e.fileImageAdjustment;

      $scope.fileImageIncrement = e.fileImageIncrement;

      $scope.fileImageOaths = e.fileImageOaths;

      $scope.fileImageDescription = e.fileImageDescription;

      $scope.fileImageOther = e.fileImageOther;

      $scope.applyFileViewerUrls($scope.fileImageAppointment);
      $scope.applyFileViewerUrls($scope.fileImageAssumption);
      $scope.applyFileViewerUrls($scope.fileImageEligibility);
      $scope.applyFileViewerUrls($scope.fileImageDiploma);
      $scope.applyFileViewerUrls($scope.fileImageDisciplinary);
      $scope.applyFileViewerUrls($scope.fileImageMarriage);
      $scope.applyFileViewerUrls($scope.fileImageDesignation);
      $scope.applyFileViewerUrls($scope.fileImageMedical);
      $scope.applyFileViewerUrls($scope.fileImageNbi);
      $scope.applyFileViewerUrls($scope.fileImageService);
      $scope.applyFileViewerUrls($scope.fileImageAdjustment);
      $scope.applyFileViewerUrls($scope.fileImageIncrement);
      $scope.applyFileViewerUrls($scope.fileImageOaths);
      $scope.applyFileViewerUrls($scope.fileImageDescription);
      $scope.applyFileViewerUrls($scope.fileImageOther);

    });

  }

  $scope.getFileViewerUrl = function (file) {
    if (!file || !file.name || !file.imageSrc) return file ? file.imageSrc : '';
    var src = file.imageSrc;
    if (src.indexOf('http://') !== 0 && src.indexOf('https://') !== 0) {
      if (src.indexOf('/') === 0) {
        src = window.location.protocol + '//' + window.location.host + src;
      } else {
        src = window.location.protocol + '//' + window.location.host + '/' + src;
      }
    }
    var ext = file.name.split('.').pop().toLowerCase();
    return src;
  };

  $scope.applyFileViewerUrls = function (files) {
    if (!files) return;
    angular.forEach(files, function (f) {
      if (f && f.name && f.imageSrc) {
        f.imageSrc = $scope.getFileViewerUrl(f);
      }
    });
  };

  $scope.removeImageService = function (index, image) {
    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {
      if (b) {
        EmployeeFileRemoveImage.delete({ id: image.id, file: 'service' }, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: 'Successful!',
              text: e.msg,
            });
            $scope.load();
          }
        });
      }
    });
  };

  $scope.load();

  // remove employee
  $scope.remove = function (data) {

    bootbox.confirm('Are you sure you want to delete ' + data.firstName + " " + data.lastName + '?', function (b) {

      if (b) {

        Employee.remove({ id: data.id }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            window.location = '#/employees';

          }

        });

      }

    });

  }

  $scope.printPds = function (id) {

    printTable(base + 'print/employeePds/' + $scope.employeeId);

  }

  $scope.printEmployment = function (id) {

    printTable(base + 'print/employee/' + $scope.employeeId);

  }

  $scope.printCoe = function (id) {

    printTable(base + 'print/employeeCoe/' + $scope.employeeId);

  }

  $scope.addMemo = function () {

    $('#form').validationEngine('attach');

    $('#add-memo-modal').modal('show');

  }

  $scope.viewSeminars = function () {

    EmployeeSeminar.get({ id: $scope.employeeId }, function (e) {

      if (e.ok) {

        $scope.emp_seminars = e.data;

      }

    });

    $('#view-seminars-modal').modal('show');

  }

  $scope.viewTrainings = function () {

    EmployeeTrainingView.get({ id: $scope.employeeId }, function (e) {

      if (e.ok) {

        $scope.emp_trainings = e.data;

      }

    });

    $('#view-trainings-modal').modal('show');

  }

  $scope.viewLeaves = function () {

    Select.get({ code: 'leaves', id: $scope.employeeId }, function (e) {

      $scope.emp_leaves = e.data;

    });

    $('#view-leaves-modal').modal('show');

  }

  $scope.viewProjects = function () {

    Select.get({ code: 'emp-projects', id: $scope.employeeId }, function (e) {

      $scope.emp_projects = e.data;

    });

    $('#view-projects-modal').modal('show');

  }

  $scope.viewPerformance = function () {

    Select.get({ code: 'emp-performance', id: $scope.employeeId }, function (e) {

      $scope.emp_performance = e.data;

    });

    $('#view-performance-modal').modal('show');

  }

});

app.controller('EmployeeEditController', function ($scope, $routeParams, Employee, Select, EmployeeFileImage, EmployeeFileRemoveImage) {

  $scope.employeeId = $routeParams.id;

  $('#form').validationEngine('attach');

  $('#c1form').validationEngine('attach');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Employee: {

      image: null,

    },

    EmployeePreviousEmployer: [],

    EmployeeSalary: [],

    EmployeeChildren: [],

    EmployeeBonus: [],

    EmployeePds: {},

    EmployeeService: [],

    EmployeeVoluntary: [],

    EmployeeLearning: [],

    EmployeeOther: [],

    EmployeeReference: [],

    EmployeeFileImage: [],

    EmployeeFileAppointment: [],

    EmployeeFileAssumption: [],

    EmployeeFileEligibility: [],

    EmployeeFileDescription: [],

    EmployeeFileDiploma: [],

    EmployeeFileDisciplinary: [],

    EmployeeFileMarriage: [],

    EmployeeFileDesignation: [],

    EmployeeFileMedical: [],

    EmployeeFileNbi: [],

    EmployeeFileService: [],

    EmployeeFileAdjustment: [],

    EmployeeFileIncrement: [],

    EmployeeFileOath: [],

    EmployeeFileDesscription: [],

    EmployeeFileOther: [],


  };

  // departments selection

  Select.get({ code: 'countries' }, function (e) {

    $scope.countries = e.data;

  });

  // departments selection

  Select.get({ code: 'departments' }, function (e) {

    $scope.departments = e.data;

  });

  Select.get({ code: 'plantilla-positions' }, function (e) {

    $scope.positions = e.data;

  });

  Select.get({ code: 'offices' }, function (e) {

    $scope.offices = e.data;

  });

  // positions selection

  $scope.getPosition = function (deptId) {

    Select.get({ code: 'positions', dept_id: deptId }, function (e) {

      $scope.positions = e.data;

    });

  }

  // status selection

  Select.get({ code: 'status' }, function (e) {

    $scope.status = e.data;

  });


  // cats selection

  Select.get({ code: 'categories' }, function (e) {

    $scope.cats = e.data;

  });

  $scope.customSort = function (sub) {
    // Extract the year and month from the date_validity property
    var parts = sub.date_validity.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSortEmployer = function (sub) {
    // Extract the year and month from the end_date property
    var parts = sub.end_date.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSortVoluntary = function (sub) {
    // Extract the year and month from the end_date property
    var parts = sub.end_date.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };

  $scope.customSortLearning = function (sub) {
    // Extract the year and month from the end_date property
    var parts = sub.end_date.split('-');
    var year = parseInt(parts[0]);
    var month = parseInt(parts[1]);

    // Combine year and month into a sortable value
    return year * 100 + month;
  };


  // load

  $scope.load = function () {

    Employee.get({ id: $scope.employeeId }, function (e) {

      $scope.data = e.data;

      item = $scope.data;

      // $scope.fileImage = e.fileImage;

      $scope.fileImageAppointment = e.fileImageAppointment;

      $scope.fileImageAssumption = e.fileImageAssumption;

      $scope.fileImageEligibility = e.fileImageEligibility;

      $scope.fileImageDiploma = e.fileImageDiploma;

      $scope.fileImageDisciplinary = e.fileImageDisciplinary;

      $scope.fileImageMarriage = e.fileImageMarriage;

      $scope.fileImageDesignation = e.fileImageDesignation;

      $scope.fileImageMedical = e.fileImageMedical;

      $scope.fileImageNbi = e.fileImageNbi;

      $scope.fileImageService = e.fileImageService;

      $scope.fileImageAdjustment = e.fileImageAdjustment;

      $scope.fileImageIncrement = e.fileImageIncrement;

      $scope.fileImageOaths = e.fileImageOaths;

      $scope.fileImageDescription = e.fileImageDescription;

      $scope.fileImageOther = e.fileImageOther;

      $scope.applyFileViewerUrls($scope.fileImageAppointment);
      $scope.applyFileViewerUrls($scope.fileImageAssumption);
      $scope.applyFileViewerUrls($scope.fileImageEligibility);
      $scope.applyFileViewerUrls($scope.fileImageDiploma);
      $scope.applyFileViewerUrls($scope.fileImageDisciplinary);
      $scope.applyFileViewerUrls($scope.fileImageMarriage);
      $scope.applyFileViewerUrls($scope.fileImageDesignation);
      $scope.applyFileViewerUrls($scope.fileImageMedical);
      $scope.applyFileViewerUrls($scope.fileImageNbi);
      $scope.applyFileViewerUrls($scope.fileImageService);
      $scope.applyFileViewerUrls($scope.fileImageAdjustment);
      $scope.applyFileViewerUrls($scope.fileImageIncrement);
      $scope.applyFileViewerUrls($scope.fileImageOaths);
      $scope.applyFileViewerUrls($scope.fileImageDescription);
      $scope.applyFileViewerUrls($scope.fileImageOther);

    });

  }

  $scope.getFileViewerUrl = function (file) {
    if (!file || !file.name || !file.imageSrc) return file ? file.imageSrc : '';
    var src = file.imageSrc;
    if (src.indexOf('http://') !== 0 && src.indexOf('https://') !== 0) {
      if (src.indexOf('/') === 0) {
        src = window.location.protocol + '//' + window.location.host + src;
      } else {
        src = window.location.protocol + '//' + window.location.host + '/' + src;
      }
    }
    var ext = file.name.split('.').pop().toLowerCase();
    return src;
  };

  $scope.applyFileViewerUrls = function (files) {
    if (!files) return;
    angular.forEach(files, function (f) {
      if (f && f.name && f.imageSrc) {
        f.imageSrc = $scope.getFileViewerUrl(f);
      }
    });
  };

  $scope.load();

  $scope.nextC2 = function () {

    valid = $('#c1form').validationEngine('validate');

    if (valid) {

      $('a[data-target="#c2"]').tab('show');

    }

  }

  $scope.nextC3 = function () {

    $('a[data-target="#c3"]').tab('show');

  }

  $scope.nextC4 = function () {

    $('a[data-target="#c4"]').tab('show');

  }

  $scope.nextC5 = function () {

    $('a[data-target="#c5"]').tab('show');

  }

  $scope.nextEmployment = function () {

    $('a[data-target="#employment"]').tab('show');

  }

  $scope.backSheetC1 = function () {

    $('a[data-target="#c1"]').tab('show');

  }

  $scope.backSheetC2 = function () {

    $('a[data-target="#c2"]').tab('show');

  }

  $scope.backSheetC3 = function () {

    $('a[data-target="#c3"]').tab('show');

  }

  $scope.backSheetC4 = function () {

    $('a[data-target="#c4"]').tab('show');

  }

  $scope.backSheetC5 = function () {

    $('a[data-target="#c5"]').tab('show');

  }


  $scope.transfer = function () {

    $scope.data.Employee.permanent_house_no = $scope.data.Employee.residential_house_no;

    $scope.data.Employee.permanent_street = $scope.data.Employee.residential_street;

    $scope.data.Employee.permanent_subdivision = $scope.data.Employee.residential_subdivision;

    $scope.data.Employee.permanent_barangay = $scope.data.Employee.residential_barangay;

    $scope.data.Employee.permanent_city = $scope.data.Employee.residential_city;

    $scope.data.Employee.permanent_province = $scope.data.Employee.residential_province;

    $scope.data.Employee.permanent_zip = $scope.data.Employee.residential_zip;

  }

  $scope.bir_yes_change = function () {

    if ($scope.data.Employee.bir_yes == true) {

      $scope.data.Employee.bir_no = false;

    }

  }

  $scope.bir_no_change = function () {

    if ($scope.data.Employee.bir_no == true) {

      $scope.data.Employee.bir_yes = false;

    }

  }

  $scope.pagibig_yes_change = function () {

    if ($scope.data.Employee.pagibig_yes == true) {

      $scope.data.Employee.pagibig_no = false;

    }

  }

  $scope.pagibig_no_change = function () {

    if ($scope.data.Employee.pagibig_no == true) {

      $scope.data.Employee.pagibig_yes = false;

    }

  }

  $scope.philhealth_yes_change = function () {

    if ($scope.data.Employee.philhealth_yes == true) {

      $scope.data.Employee.philhealth_no = false;

    }

  }

  $scope.philhealth_no_change = function () {

    if ($scope.data.Employee.philhealth_no == true) {

      $scope.data.Employee.philhealth_yes = false;

    }

  }

  $scope.gsis_yes_change = function () {

    if ($scope.data.Employee.gsis_yes == true) {

      $scope.data.Employee.gsis_no = false;

    }

  }

  $scope.gsis_no_change = function () {

    if ($scope.data.Employee.gsis_no == true) {

      $scope.data.Employee.gsis_yes = false;

    }

  }

  $scope.addImageAppointment = function () {

    var x = document.getElementById("upload_prevAppointment").innerHTML = " ";

    $('#edit-upload-imageAppointment').modal('show');

  };

  $scope.saveImagesAppointment = function (files) {

    $scope.EmployeeFileAppointment = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileAppointment.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'appointment'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileAppointment, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageAppointment').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageApppointment = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'appointment' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageAssumption = function () {

    var x = document.getElementById("upload_prevAssumption").innerHTML = " ";

    $('#edit-upload-imageAssumption').modal('show');

  };

  $scope.saveImagesAssumption = function (files) {

    $scope.EmployeeFileAssumption = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileAssumption.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'assumption'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileAssumption, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageAssumption').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageAssumption = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'assumption' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageEligibility = function () {

    var x = document.getElementById("upload_prevEligibility").innerHTML = " ";

    $('#edit-upload-imageEligibility').modal('show');

  };

  $scope.saveImagesEligibility = function (files) {

    $scope.EmployeeFileEligibility = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileEligibility.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'eligibility'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileEligibility, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageEligibility').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageEligibility = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'eligibility' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageDiploma = function () {

    var x = document.getElementById("upload_prevDiploma").innerHTML = " ";

    $('#edit-upload-imageDiploma').modal('show');

  };

  $scope.saveImagesDiploma = function (files) {

    $scope.EmployeeFileDiploma = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileDiploma.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'diploma'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileDiploma, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageDiploma').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageDiploma = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'diploma' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageDisciplinary = function () {

    var x = document.getElementById("upload_prevDisciplinary").innerHTML = " ";

    $('#edit-upload-imageDisciplinary').modal('show');

  };

  $scope.saveImagesDisciplinary = function (files) {

    $scope.EmployeeFileDisciplinary = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileDisciplinary.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'disciplinary'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileDisciplinary, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageDisciplinary').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageDisciplinary = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'disciplinary' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageMarriage = function () {

    var x = document.getElementById("upload_prevMarriage").innerHTML = " ";

    $('#edit-upload-imageMarriage').modal('show');

  };

  $scope.saveImagesMarriage = function (files) {

    $scope.EmployeeFileMarriage = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileMarriage.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'marriage'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileMarriage, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageMarriage').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageMarriage = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'marriage' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageDesignation = function () {

    var x = document.getElementById("upload_prevDesignation").innerHTML = " ";

    $('#edit-upload-imageDesignation').modal('show');

  };

  $scope.saveImagesDesignation = function (files) {

    $scope.EmployeeFileDesignation = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileDesignation.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'designation'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileDesignation, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageDesignation').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageDesignation = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'designation' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageMedical = function () {

    var x = document.getElementById("upload_prevMedical").innerHTML = " ";

    $('#edit-upload-imageMedical').modal('show');

  };

  $scope.saveImagesMedical = function (files) {

    $scope.EmployeeFileMedical = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileMedical.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'medical'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileMedical, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageMedical').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageMedical = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'medical' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageNbi = function () {

    var x = document.getElementById("upload_prevNbi").innerHTML = " ";

    $('#edit-upload-imageNbi').modal('show');

  };

  $scope.saveImagesNbi = function (files) {

    $scope.EmployeeFileNbi = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileNbi.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'nbi'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileNbi, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageNbi').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageNbi = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'nbi' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }
  $scope.addImageService = function () {

    var x = document.getElementById("upload_prevService").innerHTML = " ";

    $('#edit-upload-imageService').modal('show');

  };

  $scope.saveImagesService = function (files) {

    $scope.EmployeeFileService = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileService.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'service'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileService, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageService').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageService = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'service' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageAdjustment = function () {

    var x = document.getElementById("upload_prevAdjustment").innerHTML = " ";

    $('#edit-upload-imageAdjustment').modal('show');

  };

  $scope.saveImagesAdjustment = function (files) {

    $scope.EmployeeFileAdjustment = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileAdjustment.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'adjustment'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileAdjustment, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageAdjustment').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageAdjustment = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'adjustment' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageIncrement = function () {

    var x = document.getElementById("upload_prevIncrement").innerHTML = " ";

    $('#edit-upload-imageIncrement').modal('show');

  };

  $scope.saveImagesIncrement = function (files) {

    $scope.EmployeeFileIncrement = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileIncrement.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'increment'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileIncrement, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageIncrement').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageIncrement = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'increment' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageOath = function () {

    var x = document.getElementById("upload_prevOath").innerHTML = " ";

    $('#edit-upload-imageOath').modal('show');

  };

  $scope.saveImagesOath = function (files) {

    $scope.EmployeeFileOath = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileOath.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'oaths'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileOath, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageOath').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageOath = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'oaths' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageDescription = function () {

    var x = document.getElementById("upload_prevDescription").innerHTML = " ";

    $('#edit-upload-imageDescription').modal('show');

  };

  $scope.saveImagesDescription = function (files) {

    $scope.EmployeeFileDescription = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileDescription.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'description'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileDescription, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageDescription').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageDescription = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'description' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.addImageOther = function () {

    var x = document.getElementById("upload_prevOther").innerHTML = " ";

    $('#edit-upload-imageOther').modal('show');

  };

  $scope.saveImagesOther = function (files) {

    $scope.EmployeeFileOther = [];

    angular.forEach(files, function (file, e) {

      $scope.EmployeeFileOther.push({

        images: file.name,

        employee_file_id: $scope.employeeId,

        url: file.url,

        _file: file._file,

        $$hashKey: file.$$hashKey,

        file: 'others'

      });

    });

    EmployeeFileImage.save($scope.EmployeeFileOther, function (e) {

      if (e.ok) {

        $.gritter.add({

          title: 'Success!',

          text: e.msg,

        });

        $('#edit-upload-imageOther').modal('hide');

        $scope.load();

      } else {

        $.gritter.add({

          title: 'Warning!',

          text: e.msg,

        });

      }

    });

  }

  $scope.removeImageOther = function (index, image) {

    bootbox.confirm('Are you sure you want to delete ' + image.name + '?', function (b) {

      if (b) {

        EmployeeFileRemoveImage.delete({ id: image.id, file: 'others' }, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  // add voluntary work

  $scope.addVoluntary = function () {

    $('#voluntary_form').validationEngine('attach');

    $scope.voluntary = {};

    $('#add-voluntary-modal').modal('show');

  }

  $scope.saveVoluntary = function (data) {

    valid = $("#voluntary_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeVoluntary.push(data);

      $('#add-voluntary-modal').modal('hide');

    }

  }

  $scope.editVoluntary = function (index, data) {

    $('#edit_voluntary_form').validationEngine('attach');

    data.index = index;

    $scope.voluntary = data;

    $('#edit-voluntary-modal').modal('show');

  }

  $scope.updateVoluntary = function (data) {

    valid = $("#edit_voluntary_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeVoluntary[data.index] = data;

      $('#edit-voluntary-modal').modal('hide');

    }

  }

  $scope.removeVoluntary = function (index) {

    $scope.data.EmployeeVoluntary.splice(index, 1);

  }

  // add learning

  $scope.addLearning = function () {

    $('#learning_form').validationEngine('attach');

    $scope.learning = {};

    $('#add-learning-modal').modal('show');

  }

  $scope.saveLearning = function (data) {

    valid = $("#learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeLearning.push(data);

      $('#add-learning-modal').modal('hide');

    }

  }

  $scope.editLearning = function (index, data) {

    $('#edit_learning_form').validationEngine('attach');

    data.index = index;

    $scope.learning = data;

    $('#edit-learning-modal').modal('show');

  }

  $scope.updateLearning = function (data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeLearning[data.index] = data;

      $('#edit-learning-modal').modal('hide');

    }

  }

  $scope.removeLearning = function (index) {

    $scope.data.EmployeeLearning.splice(index, 1);

  }

  // add other

  $scope.addOther = function () {

    $('#other_form').validationEngine('attach');

    $scope.other = {};

    $('#add-other-modal').modal('show');

  }

  $scope.saveOther = function (data) {

    valid = $("#other_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeOther.push(data);

      $('#add-other-modal').modal('hide');

    }

  }

  $scope.editOther = function (index, data) {

    $('#edit_other_form').validationEngine('attach');

    data.index = index;

    $scope.other = data;

    $('#edit-other-modal').modal('show');

  }

  $scope.updateOther = function (data) {

    valid = $("#edit_learning_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeOther[data.index] = data;

      $('#edit-other-modal').modal('hide');

    }

  }

  $scope.removeOther = function (index) {

    $scope.data.EmployeeOther.splice(index, 1);

  }

  // add reference

  $scope.addReference = function () {

    $('#reference_form').validationEngine('attach');

    $scope.reference = {};

    $('#add-reference-modal').modal('show');

  }

  $scope.saveReference = function (data) {

    valid = $("#reference_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeReference.push(data);

      $('#add-reference-modal').modal('hide');

    }

  }

  $scope.editReference = function (index, data) {

    $('#edit_reference_form').validationEngine('attach');

    data.index = index;

    $scope.reference = data;

    $('#edit-reference-modal').modal('show');

  }

  $scope.updateReference = function (data) {

    valid = $("#edit_reference_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeReference[data.index] = data;

      $('#edit-reference-modal').modal('hide');

    }

  }

  $scope.removeReference = function (index) {

    $scope.data.EmployeeReference.splice(index, 1);

  }

  // add previous employer

  $scope.addWork = function () {

    $('#work_form').validationEngine('attach');

    $scope.work = {};

    $('#add-work-modal').modal('show');

  }

  $scope.saveWork = function (data) {

    valid = $("#work_form").validationEngine('validate');

    if (valid) {

      data.salary = number_format(data.salary, 2, '.', '');

      if (data.present_yes == true) {

        data.end_date = 'PRESENT';

      }

      $scope.data.EmployeePreviousEmployer.push(data);

      $('#add-work-modal').modal('hide');

    }

  }

  $scope.editWork = function (index, data) {

    $('#edit_work_form').validationEngine('attach');

    data.index = index;

    $scope.work = data;

    $('#edit-work-modal').modal('show');

  }

  $scope.updateWork = function (data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if (valid) {

      data.salary = number_format(data.salary, 2, '.', '');

      $scope.data.EmployeePreviousEmployer[data.index] = data;

      $('#edit-work-modal').modal('hide');

    }

  }

  $scope.removeWork = function (index) {

    $scope.data.EmployeePreviousEmployer.splice(index, 1);

  }

  // add  service eligibility

  $scope.addService = function () {

    $('#service_form').validationEngine('attach');

    $scope.service = {};

    $('#add-service-modal').modal('show');

  }

  $scope.saveService = function (data) {

    valid = $("#service_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeService.push(data);

      $('#add-service-modal').modal('hide');

    }

  }

  $scope.editService = function (index, data) {

    $('#edit_work_form').validationEngine('attach');

    data.index = index;

    $scope.service = data;

    $('#edit-service-modal').modal('show');

  }

  $scope.updateService = function (data) {

    valid = $("#edit_work_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeService[data.index] = data;

      $('#edit-service-modal').modal('hide');

    }

  }

  $scope.removeService = function (index) {

    $scope.data.EmployeeService.splice(index, 1);

  }


  // add salary

  $scope.addSalary = function () {

    $('#salary_form').validationEngine('attach');

    $scope.salary = {};

    $('#add-salary-modal').modal('show');

  }

  $scope.saveSalary = function (data) {

    valid = $("#salary_form").validationEngine('validate');

    if (valid) {

      data.daily_rate = number_format(data.daily_rate, 2, '.', '');

      data.annual_salary = number_format(data.annual_salary, 2, '.', '');

      $scope.data.EmployeeSalary.push(data);

      $('#add-salary-modal').modal('hide');

    }

  }

  $scope.editSalary = function (index, data) {

    $('#edit_salary_form').validationEngine('attach');

    data.index = index;

    $scope.salary = data;

    $('#edit-salary-modal').modal('show');

  }

  $scope.updateSalary = function (data) {

    valid = $("#edit_salary_form").validationEngine('validate');

    if (valid) {

      data.daily_rate = number_format(data.daily_rate, 2, '.', '');

      data.salary_bracket = number_format(data.salary_bracket, 2, '.', '');

      data.annual_salary = number_format(data.annual_salary, 2, '.', '');

      $scope.data.EmployeeSalary[data.index] = data;

      $('#edit-salary-modal').modal('hide');

    }

  }

  $scope.removeSalary = function (index) {

    $scope.data.EmployeeSalary.splice(index, 1);

  }

  // add bonus

  $scope.addBonus = function () {

    $('#bonus_form').validationEngine('attach');

    $scope.bonus = {};

    $('#add-bonus-modal').modal('show');

  }

  $scope.saveBonus = function (data) {

    valid = $("#bonus_form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeBonus.push(data);

      $('#add-bonus-modal').modal('hide');

    }

  }

  $scope.editBonus = function (index, data) {

    $('#edit_bonus_form').validationEngine('attach');

    data.index = index;

    $scope.bonus = data;

    $('#edit-bonus-modal').modal('show');

  }

  $scope.updateBonus = function (data) {

    valid = $("#edit_bonus_form").validationEngine('validate');

    if (valid) {

      data.amount = number_format(data.amount, 2, '.', '');

      $scope.data.EmployeeBonus[data.index] = data;

      $('#edit-bonus-modal').modal('hide');

    }

  }

  $scope.removeBonus = function (index) {

    $scope.data.EmployeeBonus.splice(index, 1);

  }


  $scope.addChild = function () {

    $('#child_form').validationEngine('attach');

    $scope.adata = {};

    $('#add-child-modal').modal('show');

  }

  $scope.saveChild = function (data) {

    valid = $("#child_form").validationEngine('validate');

    if (valid) {

      $scope.data.EmployeeChildren.push(data);

      $('#add-child-modal').modal('hide');

      $scope.countChildren();

    }

  }

  $scope.removeChild = function (index) {

    $scope.data.EmployeeChildren.splice(index, 1);

    $scope.countChildren();

  }

  $scope.countChildren = function () {

    if ($scope.data.EmployeeChildren.length != 0) {

      $scope.data.EmployeePds.numberOfChildren = $scope.data.EmployeeChildren.length;

    } else {

      $scope.data.EmployeePds.numberOfChildren = '';

    }

  }

  $scope.cancel = function () {

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function (b) {

      if (b) {

        window.location = '#/employees';

      }

    });

  }

  $scope.getEmployeeType = function (employmentStatusId) {

    if (employmentStatusId != 13) {

      data.Employee.date_resigned = null;

    }

  }

  $scope.isPlace = false;

  $scope.validate = function () {

    $scope.bool = true;

    $scope.msg = '';

    if ($scope.data.Employee.firstName == null || $scope.data.Employee.firstName == '' || $scope.data.Employee.firstName == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out First Name.';

    }

    if ($scope.data.Employee.lastName == null || $scope.data.Employee.lastName == '' || $scope.data.Employee.lastName == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out Last Name.';

    }

    if ($scope.data.Employee.date_of_birth == null || $scope.data.Employee.date_of_birth == '' || $scope.data.Employee.date_of_birth == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out date of birth.';

    }

    if ($scope.data.Employee.civilStatus == null || $scope.data.Employee.civilStatus == '' || $scope.data.Employee.civilStatus == undefined) {

      $scope.bool = false;

      $scope.msg = '(C1) Please fill out civil status.';

    }

    if ($scope.data.Employee.employeeNumber == null || $scope.data.Employee.employeeNumber == '' || $scope.data.Employee.employeeNumber == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please fill out employee number.';

    }

    if ($scope.data.Employee.dateHired == null || $scope.data.Employee.dateHired == '' || $scope.data.Employee.dateHired == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please fill out date hired.';

    }

    if ($scope.data.Employee.dtr_inclusion == null || $scope.data.Employee.dtr_inclusion == '' || $scope.data.Employee.dtr_inclusion == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select dtr inclusion.';

    }

    if ($scope.data.Employee.employmentStatusId == null || $scope.data.Employee.employmentStatusId == '' || $scope.data.Employee.employmentStatusId == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select employee type.';

    }

    if ($scope.data.Employee.officeId == null || $scope.data.Employee.officeId == '' || $scope.data.Employee.officeId == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select office.';

    }

    if ($scope.data.Employee.PlantillaPositionId == null || $scope.data.Employee.PlantillaPositionId == '' || $scope.data.Employee.PlantillaPositionId == undefined) {

      $scope.bool = false;

      $scope.msg = '(EMPLOYMENT) Please select position.';

    }

    // if($scope.data.EmployeePds.government_issued == null || $scope.data.EmployeePds.government_issued == '' || $scope.data.EmployeePds.government_issued == undefined){

    //   $scope.bool = false;

    //   $scope.msg = '(C4) Please fill out Government Issued ID.';

    // }

    // if($scope.data.EmployeePds.license == null || $scope.data.EmployeePds.license == '' || $scope.data.EmployeePds.license == undefined){

    //   $scope.bool = false;

    //   $scope.msg = '(C4) ID/License/Passport No.';

    // }

    // if($scope.data.EmployeePds.date_of_issuance == null || $scope.data.EmployeePds.date_of_issuance == '' || $scope.data.EmployeePds.date_of_issuance == undefined){

    //   $scope.bool = false;

    //   $scope.msg = '(C4) Date/Place of Issuance.';

    // }

  }

  // save employee

  $scope.save = function (data) {

    valid = $("#form").validationEngine('validate');

    $scope.validate();

    if ($scope.bool) {

      if (valid) {

        $('#save').attr('disabled', true);

        $scope.data.Employee.bir_bracket = number_format($scope.data.Employee.bir_bracket, 2, '.', '');

        $scope.data.Employee.pagibig_bracket = number_format($scope.data.Employee.pagibig_bracket, 2, '.', '');

        $scope.data.Employee.philhealth_bracket = number_format($scope.data.Employee.philhealth_bracket, 2, '.', '');

        Employee.update({ id: $scope.employeeId }, $scope.data, function (e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text: e.msg

            });

            window.location = '#/employees';

          } else {

            $('#save').attr('disabled', false);

            $.gritter.add({

              title: 'Warning!',

              text: e.msg

            });

          }

        });

      }

    } else {

      $.gritter.add({

        title: 'Warning!',

        text: $scope.msg

      });

    }

  }

});