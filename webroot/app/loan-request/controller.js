app.controller("LoanRequestController", function ($scope, LoanRequest, Select) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  Select.get({ code: "loan-types" }, function (e) {
    $scope.loan_types = e.data;
  });





  // Select.get({ code: "loan-types" }, function (e) {
  //   $scope.loantypes = e.data;
  // });

  $scope.load = function (options) {
    options = typeof options !== "undefined" ? options : {};

    LoanRequest.query(options, function (e) {
      if (e.ok) {
        $scope.datas = e.data;


        $scope.printCondition = e.printCondition;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };





  $scope.filterTypeLoan = function (id) {
    options = typeof options !== "undefined" ? options : {};

    options['loan_type_id'] = id;

    $scope.load(options);


  }
  // $scope.loadHdmf = function (options) {
  //   options = typeof options !== "undefined" ? options : {};

  //   options["main"] = "hdmf";

  //   Loan.query(options, function (e) {
  //     if (e.ok) {
  //       $scope.hdmf_loan = e.data;

  //       $scope.hdmf_total = e.total;

  //       $scope.hdmf_printCondition = e.printCondition;

  //       // paginator

  //       $scope.hdmf_paginator = e.paginator;

  //       $scope.hdmf_pages = paginator($scope.hdmf_paginator, 5);
  //     }
  //   });
  // };

  // $scope.loadCoop = function (options) {
  //   options = typeof options !== "undefined" ? options : {};

  //   options["main"] = "coop";

  //   Loan.query(options, function (e) {
  //     if (e.ok) {
  //       $scope.coop_loan = e.data;

  //       $scope.coop_total = e.total;

  //       $scope.coop_printCondition = e.printCondition;

  //       // paginator

  //       $scope.coop_paginator = e.paginator;

  //       $scope.coop_pages = paginator($scope.coop_paginator, 5);
  //     }
  //   });
  // };

  // $scope.loadSss = function (options) {
  //   options = typeof options !== "undefined" ? options : {};

  //   options["main"] = "sss";

  //   Loan.query(options, function (e) {
  //     if (e.ok) {
  //       $scope.sss_loan = e.data;

  //       $scope.sss_total = e.total;

  //       $scope.sss_printCondition = e.printCondition;

  //       // paginator

  //       $scope.sss_paginator = e.paginator;

  //       $scope.sss_pages = paginator($scope.sss_paginator, 5);
  //     }
  //   });
  // };

  // $scope.load = function (options) {
  //   $scope.loadLoan(options);

  //   $scope.loadHdmf(options);

  //   $scope.loadCoop(options);

  //   $scope.loadSss(options);
  // };

  $scope.load();

  $scope.reload = function (options) {
    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.loan_type_id = null;

    $scope.searchTxt = "";

    $scope.load();
  };

  $scope.searchy = function (search) {
    search = typeof search !== "undefined" ? search : "";

    if (search.length > 0) {
      $scope.load({
        search: search,

        dateToday: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        loan_type_id: $scope.loan_type_id,
      });
    } else {
      $scope.load({
        dateToday: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        loan_type_id: $scope.loan_type_id,
      });
    }
  };

  // remove

  $scope.remove = function (data) {
    bootbox.confirm(
      "Are you sure you want to delete " + data.name + "?",
      function (b) {
        if (b) {
          LoanRequest.remove({ id: data.id }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Succesful!",

                text: e.msg,
              });

              $scope.load({ search: $scope.searchTxt });
            }
          });
        }
      }
    );
  };

  $scope.advanceSearch = false;

  $scope.advance_search = function () {
    $scope.search = {};

    $scope.advanceSearch = false;

    $(".monthpicker").datepicker({
      format: "MM",
      autoclose: true,
      minViewMode: "months",
      maxViewMode: "months",
    });

    $(".input-daterange").datepicker({
      format: "mm/dd/yyyy",
    });

    $("#advance-search-modal").modal("show");
  };

  $scope.searchFilter = function (search) {
    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = "";

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.loan_type_id = null;

    if (search.filterBy == "today") {
      $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");
    } else if (search.filterBy == "date") {
      $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");
    } else if (search.filterBy == "month") {
      date = $(".monthpicker").datepicker("getDate");

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = "0" + month;

      $scope.startDate = year + "-" + month + "-01";

      $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
    } else if (search.filterBy == "this-month") {
      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = "0" + month;

      $scope.startDate = year + "-" + month + "-01";

      $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
    } else if (search.filterBy == "custom-range") {
      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;
    }

    if (
      search.loan_type_id !== null &&
      search.loan_type_id !== "" &&
      search.loan_type_id !== undefined
    ) {
      $scope.loan_type_id = search.loan_type_id;
    }

    $scope.load({
      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,

      loan_type_id: $scope.loan_type_id,
    });

    $("#advance-search-modal").modal("hide");
  };

  $scope.print = function () {
    if (
      $scope.main_printCondition != null &&
      $scope.main_printCondition != "" &&
      $scope.main_printCondition != undefined
    ) {
      printTable(base + "print/loans?print=1" + $scope.main_printCondition);
    } else {
      printTable(base + "print/loans?print=1");
    }
  };

  $scope.printHdmf = function () {
    if (
      $scope.hdmf_printCondition != null &&
      $scope.hdmf_printCondition != "" &&
      $scope.hdmf_printCondition != undefined
    ) {
      printTable(base + "print/loans?print=1" + $scope.hdmf_printCondition);
    } else {
      printTable(base + "print/loans?print=1");
    }
  };

  $scope.printCoop = function () {
    if (
      $scope.coop_printCondition != null &&
      $scope.coop_printCondition != "" &&
      $scope.coop_printCondition != undefined
    ) {
      printTable(base + "print/loans?print=1" + $scope.coop_printCondition);
    } else {
      printTable(base + "print/loans?print=1");
    }
  };

  $scope.printSss = function () {
    if (
      $scope.sss_printCondition != null &&
      $scope.sss_printCondition != "" &&
      $scope.sss_printCondition != undefined
    ) {
      printTable(base + "print/loans?print=1" + $scope.sss_printCondition);
    } else {
      printTable(base + "print/loans?print=1");
    }
  };

  $scope.import = function (id) {
    printTable(base + "print/import_loans");
  };
});

app.controller("LoanRequestAddController", function ($scope, LoanRequest, Select) {
  $("#form").validationEngine("attach");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,
  });

  $scope.data = {
    Loan: {},
  };

  Select.get({ code: "loan-types" }, function (e) {
    $scope.loan_types = e.data;
  });

  Select.get({ code: "loan-code" }, function (e) {
    $scope.data.Loan.code = e.data;
  });

  $scope.searchEmployee = function (options) {
    options = typeof options !== "undefined" ? options : {};

    console.log("DATA PASSED: ", options);

    options["code"] = "search-employees";

    // options["employmentStatusId"] = "16";

    Select.query(options, function (e) {
      $scope.employees = e.data.result;

      $scope.employee = {};

      // paginator

      $scope.paginator = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal("show");
    });
  };

  $scope.selected = function (employee) {
    $scope.employee = {
      id: employee.id,

      code: employee.code,

      name:
        employee.code + " - " + employee.name + " - (" + employee.type + ")",
    };
  };

  $scope.employeeData = function (id) {
    $scope.data.Loan.employee_id = $scope.employee.id;

    $scope.data.Loan.employee_name = $scope.employee.name;
  };

  // save

  $scope.save = function () {
    valid = $("#form").validationEngine("validate");

    if (valid) {

      // $("#save").attr("disabled", true);
      LoanRequest.save($scope.data, function (e) {
        if (e.ok) {
          $.gritter.add({
            title: "Successful!",

            text: e.msg,
          });

          window.location = "#/loan-request";
        } else {
          $.gritter.add({
            title: "Warning!",

            text: e.msg,
          });
        }
      });
    } else {
      $.gritter.add({
        title: "Warning!",

        text: ".",
      });
    }
  };
});

app.controller(
  "LoanRequestEditController",
  function ($scope, $routeParams, LoanRequest, Select) {
    $("#form").validationEngine("attach");

    $scope.id = $routeParams.id;

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    $scope.data = {
      Loan: {},
    };

    Select.get({ code: "loan-types" }, function (e) {
      $scope.loan_types = e.data;
    });

    // get employees

    // load

    $scope.load = function () {
      LoanRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    // $scope.searchEmployee = function (options) {
    //   options = typeof options !== "undefined" ? options : {};

    //   options["code"] = "search-employees";

    //   options["employmentStatusId"] = "5";

    //   Select.query(options, function (e) {
    //     $scope.employees = e.data.result;

    //     $scope.employee = {};

    //     // paginator

    //     $scope.paginator = e.data.paginator;

    //     $scope.pages = paginator($scope.paginator, 10);

    //     $("#searched-employee-modal").modal("show");
    //   });
    // };

    // $scope.selected = function (employee) {
    //   $scope.employee = {
    //     id: employee.id,

    //     code: employee.code,

    //     name:
    //       employee.code + " - " + employee.name + " - (" + employee.type + ")",
    //   };
    // };

    // $scope.employeeData = function (id) {
    //   $scope.data.Loan.employee_id = $scope.employee.id;

    //   $scope.data.Loan.employee_name = $scope.employee.name;
    // };

    // update

    $scope.update = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
       
          $("#save").attr("disabled", true);
     

          LoanRequest.save({ id: $scope.id }, $scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/loan-request";
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          });
        } else {
          $.gritter.add({
            title: "Warning!",

            text: "Please select employee to proceed.",
          });
        }
    };
  }
);

app.controller(
  "LoanRequestViewController",
  function (
    $scope,
    $routeParams,
    LoanRequest,
    LoanPayment,
    LoanPaymentDelete,
    Closed,
    LoanHold
  ) {
    $scope.id = $routeParams.id;

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    // load

    $scope.load = function () {
      LoanRequest.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    // add record

    // $scope.addRecord = function () {
    //   $("#record_form").validationEngine("attach");

    //   $scope.record = {};

    //   $("#add-record-modal").modal("show");
    // };

    // $scope.saveRecord = function (data) {
    //   valid = $("#record_form").validationEngine("validate");

    //   if (valid) {
    //     data.payAmount = number_format(data.payAmount, 2, ".", "");

    //     data.loan_id = $scope.id;

    //     if (data.payAmount > 0) {
    //       LoanPayment.save({ LoanPayment: data }, function (e) {
    //         if (e.ok) {
    //           $.gritter.add({
    //             title: "Successful!",

    //             text: e.msg,
    //           });

    //           $("#add-record-modal").modal("hide");

    //           $scope.load();
    //         } else {
    //           $.gritter.add({
    //             title: "Warning!",

    //             text: e.msg,
    //           });
    //         }
    //       });
    //     } else {
    //       $.gritter.add({
    //         title: "Warning!",

    //         text: "Please input valid amount.",
    //       });
    //     }
    //   }
    // };

    // $scope.editRecord = function (index, data) {
    //   $("#edit_record_form").validationEngine("attach");

    //   data.index = index;

    //   $scope.record = data;

    //   $("#edit-record-modal").modal("show");
    // };

    // $scope.updateRecord = function (data) {
    //   valid = $("#edit_record_form").validationEngine("validate");

    //   if (valid) {
    //     // data.payAmount = number_format(data.payAmount, 2, ".", "");

    //     // data.loan_id = $scope.id;

    //     // data.edit = 1;

    //     if (data.payAmount > 0) {
    //       LoanPayment.save({ LoanPayment: data }, function (e) {
    //         if (e.ok) {
    //           $.gritter.add({
    //             title: "Successful!",

    //             text: e.msg,
    //           });

    //           $("#edit-record-modal").modal("hide");

    //           $scope.load();
    //         } else {
    //           $.gritter.add({
    //             title: "Warning!",

    //             text: e.msg,
    //           });
    //         }
    //       });
    //     } else {
    //       $.gritter.add({
    //         title: "Warning!",

    //         text: "Please input valid amount.",
    //       });
    //     }
    //   }
    // };

    // $scope.removeRecord = function (data) {
    //   bootbox.confirm(
    //     "Are you sure you want to delete this payment reference #" +
    //     data.reference +
    //     "?",
    //     function (b) {
    //       if (b) {
    //         LoanPaymentDelete.remove({ id: data.id }, function (e) {
    //           if (e.ok) {
    //             $.gritter.add({
    //               title: "Successful",

    //               text: e.msg,
    //             });

    //             $scope.load();
    //           }
    //         });
    //       }
    //     }
    //   );
    // };

    // // remove settings
    // $scope.remove = function (data) {
    //   bootbox.confirm(
    //     "Are you sure you want to delete " + data.Employee.full_name + "?",
    //     function (b) {
    //       if (b) {
    //         Loan.remove({ id: data.Loan.id }, function (e) {
    //           if (e.ok) {
    //             $.gritter.add({
    //               title: "Successful!",

    //               text: e.msg,
    //             });

    //             window.location = "#/loans";
    //           }
    //         });
    //       }
    //     }
    //   );
    // };

    // $scope.closed = function (data) {
    //   bootbox.confirm(
    //     "Are you sure you want to close this loan account from " +
    //     data.Employee.full_name +
    //     "?",
    //     function (b) {
    //       if (b) {
    //         Closed.save({ id: data.Loan.id }, function (e) {
    //           if (e.ok) {
    //             $scope.load();

    //             $.gritter.add({
    //               title: "Successful!",

    //               text: e.message,
    //             });
    //           }
    //         });
    //       }
    //     }
    //   );
    // };

    // $scope.hold = function (data) {
    //   bootbox.confirm(
    //     "Are you sure you want to hold this loan account from " +
    //     data.Employee.full_name +
    //     "?",
    //     function (b) {
    //       if (b) {
    //         LoanHold.save({ id: data.Loan.id }, function (e) {
    //           if (e.ok) {
    //             $scope.load();

    //             $.gritter.add({
    //               title: "Successful!",

    //               text: e.message,
    //             });
    //           }
    //         });
    //       }
    //     }
    //   );
    // };
  }
);

app.controller("AdminLoanRequestController", function ($scope, LoanRequest, Select) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  Select.get({ code: "plantilla-positions" }, function (e) {
    $scope.positions = e.data;
  });

  Select.get({ code: "offices" }, function (e) {
    $scope.offices = e.data;
  });

  // load

  $scope.load = function (options) {
    options = typeof options !== "undefined" ? options : {};


    LoanRequest.query(options, function (e) {
      if (e.ok) {

        $scope.datas = e.data;

        $scope.printCondition = e.printCondition;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };

  $scope.searchy = function (search) {
    search = typeof search !== "undefined" ? search : "";

    if (search.length > 0) {
      $scope.load({
        search: search,

        dateToday: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,
      });
    } else {
      $scope.load({
        dateToday: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,
      });
    }
  };

  $scope.reload = function (options) {
    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.position_id = null;

    $scope.office_id = null;

    $scope.strSearch = "";

    $scope.load();
  };

  $scope.load();

  // remove

  $scope.remove = function (data) {
    bootbox.confirm(
      "Are you sure you want to delete " + data.name + "?",
      function (b) {
        if (b) {
          Loan.remove({ id: data.id }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Succesful!",

                text: e.msg,
              });

              $scope.load({ search: $scope.searchTxt });
            }
          });
        }
      }
    );
  };

  $scope.advanceSearch = false;

  $scope.advance_search = function () {
    $scope.search = {};

    $scope.advanceSearch = false;

    $(".monthpicker").datepicker({
      format: "MM",
      autoclose: true,
      minViewMode: "months",
      maxViewMode: "months",
    });

    $(".input-daterange").datepicker({
      format: "mm/dd/yyyy",
    });

    $("#advance-search-modal").modal("show");
  };

  $scope.searchFilter = function (search) {
    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = "";

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.office_id = null;

    $scope.position_id = null;

    if (search.filterBy == "today") {
      $scope.dateToday = Date.parse($scope.today).toString("yyyy-MM-dd");
    } else if (search.filterBy == "date") {
      $scope.dateToday = Date.parse(search.date).toString("yyyy-MM-dd");
    } else if (search.filterBy == "month") {
      date = $(".monthpicker").datepicker("getDate");

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = "0" + month;

      $scope.startDate = year + "-" + month + "-01";

      $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
    } else if (search.filterBy == "this-month") {
      date = new Date();

      year = date.getFullYear();

      month = date.getMonth() + 1;

      lastDay = new Date(year, month, 0);

      if (month < 10) month = "0" + month;

      $scope.startDate = year + "-" + month + "-01";

      $scope.endDate = year + "-" + month + "-" + lastDay.getDate();
    } else if (search.filterBy == "custom-range") {
      $scope.startDate = search.startDate;

      $scope.endDate = search.endDate;
    }

    if (
      search.office_id !== null &&
      search.office_id !== "" &&
      search.office_id !== undefined
    ) {
      $scope.office_id = search.office_id;
    }

    if (
      search.position_id !== null &&
      search.position_id !== "" &&
      search.position_id !== undefined
    ) {
      $scope.position_id = search.position_id;
    }

    $scope.load({
      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,

      position_id: $scope.position_id,

      office_id: $scope.office_id,
    });

    $("#advance-search-modal").modal("hide");
  };

  $scope.print = function () {
    if (
      $scope.printCondition != null &&
      $scope.printCondition != "" &&
      $scope.printCondition != undefined
    ) {
      printTable(base + "print/loans?print=1" + $scope.printCondition);
    } else {
      printTable(base + "print/loans?print=1");
    }
  };
});

app.controller(
  "AdminViewLoanRequestController",
  function (
    $scope,
    $routeParams,
    Loan,
    LoanPayment,
    LoanPaymentDelete,
    Closed,
    LoanHold
  ) {
    $scope.id = $routeParams.id;

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,
    });

    // load

    $scope.load = function () {
      Loan.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    // add record

    $scope.addRecord = function () {
      $("#record_form").validationEngine("attach");

      $scope.record = {};

      $("#add-record-modal").modal("show");
    };

    $scope.saveRecord = function (data) {
      valid = $("#record_form").validationEngine("validate");

      if (valid) {
        data.payAmount = number_format(data.payAmount, 2, ".", "");

        data.loan_id = $scope.id;

        if (data.payAmount > 0) {
          LoanPayment.save({ LoanPayment: data }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              $("#add-record-modal").modal("hide");

              $scope.load();
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          });
        } else {
          $.gritter.add({
            title: "Warning!",

            text: "Please input valid amount.",
          });
        }
      }
    };

    $scope.editRecord = function (index, data) {
      $("#edit_record_form").validationEngine("attach");

      data.index = index;

      $scope.record = data;

      $("#edit-record-modal").modal("show");
    };

    $scope.updateRecord = function (data) {
      valid = $("#edit_record_form").validationEngine("validate");

      if (valid) {
        data.payAmount = number_format(data.payAmount, 2, ".", "");

        data.loan_id = $scope.id;

        data.edit = 1;

        if (data.payAmount > 0) {
          LoanPayment.save({ LoanPayment: data }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              $("#edit-record-modal").modal("hide");

              $scope.load();
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          });
        } else {
          $.gritter.add({
            title: "Warning!",

            text: "Please input valid amount.",
          });
        }
      }
    };

    $scope.removeRecord = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete this payment reference #" +
        data.reference +
        "?",
        function (b) {
          if (b) {
            LoanPaymentDelete.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful",

                  text: e.msg,
                });

                $scope.load();
              }
            });
          }
        }
      );
    };

    // remove settings
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to delete " + data.Employee.full_name + "?",
        function (b) {
          if (b) {
            Loan.remove({ id: data.Loan.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/loans";
              }
            });
          }
        }
      );
    };

    $scope.closed = function (data) {
      bootbox.confirm(
        "Are you sure you want to close this loan account from " +
        data.Employee.full_name +
        "?",
        function (b) {
          if (b) {
            Closed.save({ id: data.Loan.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: e.message,
                });
              }
            });
          }
        }
      );
    };

    $scope.hold = function (data) {
      bootbox.confirm(
        "Are you sure you want to close this loan account from " +
        data.Employee.full_name +
        "?",
        function (b) {
          if (b) {
            LoanHold.save({ id: data.Loan.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: e.message,
                });
              }
            });
          }
        }
      );
    };
  }
);
