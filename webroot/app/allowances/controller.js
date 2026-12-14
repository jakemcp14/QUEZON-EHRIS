app.controller("AllowanceNewController", function ($scope, Allowance, Select) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  // load data

  Select.get({ code: "allowances" }, function (e) {
    $scope.allowances = e.data;
  });

  $scope.filterData = {}; // dedicated model

  $scope.filterType = function (type_id) {
    $scope.load({
      type_id: type_id,
    });
  };

  $scope.load = function (options) {
    options = typeof options !== "undefined" ? options : {};

    Allowance.query(options, function (e) {
      if (e.ok) {
        $scope.allowance = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        //pagination

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };

  $scope.orderNum = "employeeNumberDesc";

  $scope.orderPaginator = $scope.orderNum;

  $scope.employeeNumber = function () {
    $scope.orderPaginator = $scope.orderNum;

    if ($scope.orderNum == "employeeNumberAsc") {
      $scope.load({
        order: $scope.orderNum,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderNum = "employeeNumberDesc";
    } else {
      $scope.load({
        order: $scope.orderNum,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderNum = "employeeNumberAsc";
    }
  };

  $scope.orderName = "employeeNameDesc";

  $scope.employeeName = function () {
    $scope.orderPaginator = $scope.orderName;

    if ($scope.orderName == "employeeNameAsc") {
      $scope.load({
        order: $scope.orderName,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderName = "employeeNameDesc";
    } else {
      $scope.load({
        order: $scope.orderName,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderName = "employeeNameAsc";
    }
  };

  $scope.orderCode = "codeAsc";

  $scope.code = function () {
    $scope.orderPaginator = $scope.orderCode;

    if ($scope.orderCode == "codeAsc") {
      $scope.load({
        order: $scope.orderCode,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderCode = "codeDesc";
    } else {
      $scope.load({
        order: $scope.orderCode,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderCode = "codeAsc";
    }
  };

  $scope.orderDate = "dateAsc";

  $scope.dateAdded = function () {
    $scope.orderPaginator = $scope.orderDate;

    if ($scope.orderDate == "dateAsc") {
      $scope.load({
        order: $scope.orderDate,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderDate = "dateDesc";
    } else {
      $scope.load({
        order: $scope.orderDate,

        search: $scope.searchTxt,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,

        position_id: $scope.position_id,

        office_id: $scope.office_id,

        employmentStatusId: $scope.employmentStatusId,
      });

      $scope.orderDate = "dateAsc";
    }
  };

  $scope.reload = function (options) {
    $scope.search = {};

    $scope.searchTxt = "";

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.load();
  };

  $scope.load();

  $scope.searchy = function (search) {
    search = typeof search !== "undefined" ? search : "";

    $scope.searchTxts = search;

    if (search.length > 0) {
      $scope.load({
        search: search,

        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,
      });
    } else {
      $scope.load({
        date: $scope.dateToday,

        startDate: $scope.startDate,

        endDate: $scope.endDate,
      });
    }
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

    $(".input-daterange").datepicker({ format: "mm/dd/yyyy" });

    $("#advance-search-modal").modal("show");
  };

  $scope.searchFilter = function (search) {
    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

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
      $scope.startDate = Date.parse(search.startDate).toString("yyyy-MM-dd");

      $scope.endDate = Date.parse(search.endDate).toString("yyyy-MM-dd");
    }

    $scope.load({
      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,
    });

    $("#advance-search-modal").modal("hide");
  };

  $scope.print = function () {
    date = "";

    if ($scope.conditionsPrint !== "") {
      printTable(base + "print/allowances?print=1" + $scope.conditionsPrint);
    } else {
      printTable(base + "print/allowances?print=1");
    }
  };

  // remove

  $scope.remove = function (data) {
    bootbox.confirm(
      "Are you sure you want to remove " + data.code + " ?",
      function (c) {
        if (c) {
          Allowance.remove({ id: data.id }, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              $scope.load();
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });

              $scope.load();
            }
          });
        }
      }
    );
  };
});

app.controller(
  "AllowanceNewAddController",
  function ($scope, Allowance, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      Allowance: {
        date: $scope.today,
      },

      AllowanceSub: [],
    };

    Select.get({ code: "allowance-code" }, function (e) {
      $scope.data.Allowance.code = e.data;
    });

    Select.get({ code: "allowances" }, function (e) {
      $scope.allowances = e.data;
    });

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["code"] = "search-employees";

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
      $scope.data.Allowance.employee_id = $scope.employee.id;

      $scope.data.Allowance.employeeNumber = $scope.employee.code;

      $scope.data.Allowance.employee_name = $scope.employee.name;
    };

    $scope.getType = function (id) {
      if ($scope.allowances.length > 0) {
        $.each($scope.allowances, function (i, val) {
          if (id == val.id) {
            $scope.allowance.type = val.value;
          }
        });
      }
    };

    // add allowance

    $scope.addAllowance = function () {
      $("#allowance_form").validationEngine("attach");

      $scope.allowance = {};

      $("#add-allowance-modal").modal("show");
    };

    $scope.saveAllowance = function (data) {
      valid = $("#allowance_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.AllowanceSub.push(data);

        $("#add-allowance-modal").modal("hide");
      }
    };

    $scope.editAllowance = function (index, data) {
      $("#edit_allowance_form").validationEngine("attach");

      data.index = index;

      $scope.allowance = data;

      $("#edit-allowance-modal").modal("show");
    };

    $scope.updateAllowance = function (data) {
      valid = $("#edit_allowance_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.AllowanceSub[data.index] = data;

        $("#edit-allowance-modal").modal("hide");
      }
    };

    $scope.removeAllowance = function (index) {
      $scope.data.AllowanceSub.splice(index, 1);
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.get({ code: "allowance-code" }, function (e) {
          $scope.data.Allowance.code = e.data;

          $("#save").attr("disabled", true);

          Allowance.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/allowances";
            } else {
              $("#save").attr("disabled", false);

              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          });
        });
      }
    };
  }
);

app.controller(
  "AllowanceNewViewController",
  function ($scope, Allowance, $routeParams) {
    $scope.data = {};

    $scope.id = $routeParams.id;

    // load

    $scope.load = function () {
      Allowance.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    // remove
    $scope.remove = function (data) {
      bootbox.confirm(
        "Are you sure you want to remove " + data.code + " ?",
        function (c) {
          if (c) {
            Allowance.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/allowances";
              }
            });
          }
        }
      );
    };
  }
);

app.controller(
  "AllowanceNewEditController",
  function ($scope, Allowance, $routeParams, Select) {
    $("#form").validationEngine("attach");

    $scope.id = $routeParams.id;

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      Allowance: {
        date: $scope.today,
      },

      AllowanceSub: [],
    };

    Select.get({ code: "allowances" }, function (e) {
      $scope.allowances = e.data;
    });

    // load

    $scope.load = function () {
      Allowance.get({ id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.searchEmployee = function (options) {
      options = typeof options !== "undefined" ? options : {};

      options["code"] = "search-employees";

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
      $scope.data.Allowance.employee_id = $scope.employee.id;

      $scope.data.Allowance.employeeNumber = $scope.employee.code;

      $scope.data.Allowance.employee_name = $scope.employee.name;
    };

    $scope.getType = function (id) {
      if ($scope.allowances.length > 0) {
        $.each($scope.allowances, function (i, val) {
          if (id == val.id) {
            $scope.allowance.type = val.value;
          }
        });
      }
    };

    // add allowance

    $scope.addAllowance = function () {
      $("#allowance_form").validationEngine("attach");

      $scope.allowance = {};

      $("#add-allowance-modal").modal("show");
    };

    $scope.saveAllowance = function (data) {
      valid = $("#allowance_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.AllowanceSub.push(data);

        $("#add-allowance-modal").modal("hide");
      }
    };

    $scope.editAllowance = function (index, data) {
      $("#edit_allowance_form").validationEngine("attach");

      data.index = index;

      $scope.allowance = data;

      $("#edit-allowance-modal").modal("show");
    };

    $scope.updateAllowance = function (data) {
      valid = $("#edit_allowance_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.AllowanceSub[data.index] = data;

        $("#edit-allowance-modal").modal("hide");
      }
    };

    $scope.removeAllowance = function (index) {
      $scope.data.AllowanceSub.splice(index, 1);
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $("#save").attr("disabled", true);

        Allowance.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/allowances";
          } else {
            $("#save").attr("disabled", false);

            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });
          }
        });
      }
    };
  }
);

app.controller(
  "AllowanceNewAddMultipleController",
  function ($scope, AllowanceMultiple, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      Allowance: {
        date: $scope.today,
      },

      AllowanceSub: [],

      AllowanceEmployee: [],
    };

    Select.get({ code: "allowances" }, function (e) {
      $scope.allowances = e.data;
    });

    Select.get({ code: "employee-list-allowances" }, function (e) {
      $scope.data.AllowanceEmployee = e.data;
    });

    $scope.selectall = function () {
      if ($scope.selectAll) {
        bool = true;
      } else {
        bool = false;
      }

      for (i in $scope.data.AllowanceEmployee) {
        $scope.data.AllowanceEmployee[i].selected = bool;
      }
    };

    $scope.getType = function (id) {
      if ($scope.allowances.length > 0) {
        $.each($scope.allowances, function (i, val) {
          if (id == val.id) {
            $scope.allowance.type = val.value;
          }
        });
      }
    };

    // add allowance

    $scope.addAllowance = function () {
      $("#allowance_form").validationEngine("attach");

      $scope.allowance = {};

      $("#add-allowance-modal").modal("show");
    };

    $scope.saveAllowance = function (data) {
      valid = $("#allowance_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.AllowanceSub.push(data);

        $("#add-allowance-modal").modal("hide");
      }
    };

    $scope.editAllowance = function (index, data) {
      $("#edit_allowance_form").validationEngine("attach");

      data.index = index;

      $scope.allowance = data;

      $("#edit-allowance-modal").modal("show");
    };

    $scope.updateAllowance = function (data) {
      valid = $("#edit_allowance_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        $scope.data.AllowanceSub[data.index] = data;

        $("#edit-allowance-modal").modal("hide");
      }
    };

    $scope.removeAllowance = function (index) {
      $scope.data.AllowanceSub.splice(index, 1);
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        let text = "Are you sure you want save to this record ?";

        if (confirm(text) == true) {
          AllowanceMultiple.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/allowances";
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });
            }
          });
        }
      }
    };
  }
);
