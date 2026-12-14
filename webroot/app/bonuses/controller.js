app.controller("BonusesController", function ($scope, Bonuses, Select) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  Select.get({ code: "type-of-bonus" }, function (e) {
    $scope.types = e.data;
  });

  $scope.filterData = {}; // dedicated model

  $scope.filterType = function (type_id) {
    console.log(type_id);
    $scope.load({
      type_id: type_id,
    });
  };

  $scope.load = function (options) {
    options = typeof options !== "undefined" ? options : {};

    Bonuses.query(options, function (e) {
      if (e.ok) {
        $scope.bonuses = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };

  $scope.reload = function (options) {
    $scope.search = {};

    $scope.strSearch = "";

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    $scope.load();
  };

  $scope.load();

  $scope.searchy = function (search) {
    search = typeof search !== "undefined" ? search : "";

    $scope.strSearch = search;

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
      printTable(base + "print/bonuses?print=1" + $scope.conditionsPrint);
    } else {
      printTable(base + "print/bonuses?print=1");
    }
  };

  // remove

  $scope.remove = function (data) {
    bootbox.confirm(
      "Are you sure you want to remove " + data.code + " ?",
      function (c) {
        if (c) {
          Bonuses.remove({ id: data.id }, function (e) {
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

app.controller("BonusesAddController", function ($scope, Bonuses, Select) {
  $("#form").validationEngine("attach");

  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  $scope.data = {
    Bonus: {
      date: $scope.today,
    },

    BonusSub: [],
  };

  Select.get({ code: "bonus-code" }, function (e) {
    $scope.data.Bonus.code = e.data;
  });

  Select.get({ code: "type-of-bonus" }, function (e) {
    $scope.types = e.data;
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

      name: employee.name,
    };
  };

  $scope.employeeData = function (id) {
    $scope.data.Bonus.employee_id = $scope.employee.id;

    $scope.data.Bonus.employeeNumber = $scope.employee.code;

    $scope.data.Bonus.employee_name = $scope.employee.name;
  };

  $scope.getType = function (id) {
    if ($scope.types.length > 0) {
      $.each($scope.types, function (i, val) {
        if (id == val.id) {
          $scope.bonus.type = val.value;
        }
      });
    }
  };

  // add bonus

  $scope.addBonus = function () {
    $("#bonus_form").validationEngine("attach");

    $scope.bonus = {};

    $("#add-bonus-modal").modal("show");
  };

  $scope.saveBonus = function (data) {
    valid = $("#bonus_form").validationEngine("validate");

    if (valid) {
      data.amount = number_format(data.amount, 2, ".", "");

      data.card_provider = number_format(data.card_provider, 2, ".", "");

      $scope.data.BonusSub.push(data);

      $("#add-bonus-modal").modal("hide");
    }
  };

  $scope.editBonus = function (index, data) {
    $("#edit_bonus_form").validationEngine("attach");

    data.index = index;

    $scope.bonus = data;

    $("#edit-bonus-modal").modal("show");
  };

  $scope.updateBonus = function (data) {
    valid = $("#edit_bonus_form").validationEngine("validate");

    if (valid) {
      data.amount = number_format(data.amount, 2, ".", "");

      data.card_provider = number_format(data.card_provider, 2, ".", "");

      $scope.data.BonusSub[data.index] = data;

      $("#edit-bonus-modal").modal("hide");
    }
  };

  $scope.removeBonus = function (index) {
    let text = "Are you sure you want to this record ?";

    if (confirm(text) == true) {
      $scope.data.BonusSub.splice(index, 1);
    }
  };

  $scope.save = function () {
    valid = $("#form").validationEngine("validate");

    if (valid) {
      $("#save").attr("disabled", true);

      Bonuses.save($scope.data, function (e) {
        if (e.ok) {
          $.gritter.add({
            title: "Successful!",

            text: e.msg,
          });

          window.location = "#/bonuses";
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
});

app.controller(
  "BonusesViewController",
  function ($scope, Bonuses, $routeParams) {
    $scope.id = $routeParams.id;

    // load
    $scope.load = function () {
      Bonuses.get({ id: $scope.id }, function (e) {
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
            Bonuses.remove({ id: data.id }, function (e) {
              if (e.ok) {
                $.gritter.add({
                  title: "Successful!",

                  text: e.msg,
                });

                window.location = "#/bonuses";
              }
            });
          }
        }
      );
    };
  }
);

app.controller(
  "BonusesEditController",
  function ($scope, Bonuses, $routeParams, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $scope.id = $routeParams.id;

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      Bonus: {
        date: $scope.today,
      },
    };

    Select.get({ code: "type-of-bonus" }, function (e) {
      $scope.types = e.data;
    });

    // load
    $scope.load = function () {
      Bonuses.get({ id: $scope.id }, function (e) {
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

        name: employee.name,
      };
    };

    $scope.employeeData = function (id) {
      $scope.data.Bonus.employee_id = $scope.employee.id;

      $scope.data.Bonus.employeeNumber = $scope.employee.code;

      $scope.data.Bonus.employee_name = $scope.employee.name;
    };

    $scope.getType = function (id) {
      if ($scope.types.length > 0) {
        $.each($scope.types, function (i, val) {
          if (id == val.id) {
            $scope.bonus.type = val.value;
          }
        });
      }
    };

    // add bonus

    $scope.addBonus = function () {
      $("#bonus_form").validationEngine("attach");

      $scope.bonus = {};

      $("#add-bonus-modal").modal("show");
    };

    $scope.saveBonus = function (data) {
      valid = $("#bonus_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        data.card_provider = number_format(data.card_provider, 2, ".", "");

        $scope.data.BonusSub.push(data);

        $("#add-bonus-modal").modal("hide");
      }
    };

    $scope.editBonus = function (index, data) {
      $("#edit_bonus_form").validationEngine("attach");

      data.index = index;

      $scope.bonus = data;

      $("#edit-bonus-modal").modal("show");
    };

    $scope.updateBonus = function (data) {
      valid = $("#edit_bonus_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        data.card_provider = number_format(data.card_provider, 2, ".", "");

        $scope.data.BonusSub[data.index] = data;

        $("#edit-bonus-modal").modal("hide");
      }
    };

    $scope.removeBonus = function (index) {
      let text = "Are you sure you want to this record ?";

      if (confirm(text) == true) {
        $scope.data.BonusSub.splice(index, 1);
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $("#save").attr("disabled", true);

        Bonuses.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/bonuses";
          } else {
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
  "BonusesAddMultipleController",
  function ($scope, BonusMultiple, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      Bonus: {
        date: $scope.today,
      },

      BonusSub: [],

      BonusEmployee: [],
    };

    Select.get({ code: "type-of-bonus" }, function (e) {
      $scope.types = e.data;
    });

    Select.get({ code: "employee-list-allowances" }, function (e) {
      $scope.data.BonusEmployee = e.data;
    });

    $scope.selectall = function () {
      if ($scope.selectAll) {
        bool = true;
      } else {
        bool = false;
      }

      for (i in $scope.data.BonusEmployee) {
        $scope.data.BonusEmployee[i].selected = bool;
      }
    };

    $scope.getType = function (id) {
      if ($scope.types.length > 0) {
        $.each($scope.types, function (i, val) {
          if (id == val.id) {
            $scope.bonus.type = val.value;
          }
        });
      }
    };

    // add bonus

    $scope.addBonus = function () {
      $("#bonus_form").validationEngine("attach");

      $scope.bonus = {};

      $("#add-bonus-modal").modal("show");
    };

    $scope.saveBonus = function (data) {
      valid = $("#bonus_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        data.card_provider = number_format(data.card_provider, 2, ".", "");

        $scope.data.BonusSub.push(data);

        $("#add-bonus-modal").modal("hide");
      }
    };

    $scope.editBonus = function (index, data) {
      $("#edit_bonus_form").validationEngine("attach");

      data.index = index;

      $scope.bonus = data;

      $("#edit-bonus-modal").modal("show");
    };

    $scope.updateBonus = function (data) {
      valid = $("#edit_bonus_form").validationEngine("validate");

      if (valid) {
        data.amount = number_format(data.amount, 2, ".", "");

        data.card_provider = number_format(data.card_provider, 2, ".", "");

        $scope.data.BonusSub[data.index] = data;

        $("#edit-bonus-modal").modal("hide");
      }
    };

    $scope.removeBonus = function (index) {
      let text = "Are you sure you want to this record ?";

      if (confirm(text) == true) {
        $scope.data.BonusSub.splice(index, 1);
      }
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        let text = "Are you sure you want save to this record ?";

        if (confirm(text) == true) {
          BonusMultiple.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/bonuses";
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
