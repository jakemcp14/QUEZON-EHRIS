app.controller("PurchaseOrdersController", function ($scope, PurchaseOrder) {
  $scope.today = Date.parse("today").toString("MM/dd/yyyy");

  $(".datepicker").datepicker({
    format: "mm/dd/yyyy",

    autoclose: true,

    todayHighlight: true,
  });

  $scope.pending = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["status"] = 0;

    PurchaseOrder.query(options, function (e) {
      if (e.ok) {
        $scope.datas = e.data;

        $scope.conditionsPrintPending = e.conditionsPrint;

        // paginator

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);
      }
    });
  };

  $scope.approved = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["status"] = 1;

    PurchaseOrder.query(options, function (e) {
      if (e.ok) {
        $scope.datasApproved = e.data;

        $scope.conditionsPrintApproved = e.conditionsPrint;

        // paginator

        $scope.paginatorApproved = e.paginator;

        $scope.pagesApproved = paginator($scope.paginatorApproved, 5);
      }
    });
  };

  $scope.confirmed = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["status"] = 4;

    PurchaseOrder.query(options, function (e) {
      if (e.ok) {
        $scope.datasConfirmed = e.data;

        $scope.conditionsPrintConfirmed = e.conditionsPrint;

        // paginator

        $scope.paginatorConfirmed = e.paginator;

        $scope.pagesConfirmed = paginator($scope.paginatorConfirmed, 5);
      }
    });
  };

  $scope.disapproved = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["status"] = 2;

    PurchaseOrder.query(options, function (e) {
      if (e.ok) {
        $scope.datasDisapproved = e.data;

        $scope.conditionsPrintDispproved = e.conditionsPrint;

        // paginator

        $scope.paginatorDisapproved = e.paginator;

        $scope.pagesDisapproved = paginator($scope.paginatorDisapproved, 5);
      }
    });
  };

  $scope.cancelled = function (options) {
    options = typeof options !== "undefined" ? options : {};

    options["status"] = 3;

    PurchaseOrder.query(options, function (e) {
      if (e.ok) {
        $scope.datasCancelled = e.data;

        $scope.conditionsPrintCancelled = e.conditionsPrint;

        // paginator

        $scope.paginatorCancelled = e.paginator;

        $scope.pagesCancelled = paginator($scope.paginatorCancelled, 5);
      }
    });
  };

  $scope.load = function (options) {
    $scope.pending(options);

    $scope.approved(options);

    $scope.confirmed(options);

    $scope.disapproved(options);

    $scope.cancelled(options);
  };

  $scope.load();

  $scope.reload = function (options) {
    $scope.search = {};

    $scope.advanceSearch = false;

    $scope.strSearch = "";

    $scope.load();
  };

  $scope.searching = function (search, type = null) {
    search = typeof search !== "undefined" ? search : "";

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

    $scope.load({
      date: $scope.dateToday,

      startDate: $scope.startDate,

      endDate: $scope.endDate,
    });

    $("#advance-search-modal").modal("hide");
  };

  // remove

  $scope.remove = function (data) {
    bootbox.confirm(
      "Are you sure you want to delete " + data.control_no + "?",
      function (b) {
        if (b) {
          PurchaseOrder.remove({ id: data.id }, function (e) {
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
            }
          });
        }
      }
    );
  };

  $scope.print = function () {
    if ($scope.conditionsPrintPending !== "") {
      printTable(
        base + "print/purchase_order?print=1" + $scope.conditionsPrintPending
      );
    } else {
      printTable(base + "print/purchase_order?print=1");
    }
  };

  $scope.printApproved = function () {
    if ($scope.conditionsPrintApproved !== "") {
      printTable(
        base + "print/purchase_order?print=1" + $scope.conditionsPrintApproved
      );
    } else {
      printTable(base + "print/purchase_order?print=1");
    }
  };

  $scope.printConfirmed = function () {
    if ($scope.conditionsPrintApproved !== "") {
      printTable(
        base + "print/purchase_order?print=1" + $scope.conditionsPrintConfirmed
      );
    } else {
      printTable(base + "print/purchase_order?print=1");
    }
  };

  $scope.printDisapproved = function () {
    if ($scope.conditionsPrintDispproved !== "") {
      printTable(
        base + "print/purchase_order?print=1" + $scope.conditionsPrintDispproved
      );
    } else {
      printTable(base + "print/purchase_order?print=1");
    }
  };

  $scope.printCancelled = function () {
    if ($scope.conditionsPrintCancelled !== "") {
      printTable(
        base + "print/purchase_order?print=1" + $scope.conditionsPrintCancelled
      );
    } else {
      printTable(base + "print/purchase_order?print=1");
    }
  };
});

app.controller(
  "PurchaseOrdersAddController",
  function ($scope, PurchaseOrder, Canvass, Select) {
    $("#form").validationEngine("attach");

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      PurchaseOrder: {
        date: $scope.today,
      },

      PurchaseOrderSub: [],
    };

    Select.query({ code: "users-info" }, function (e) {
      $scope.data.PurchaseOrder.prepared_by = e.data.value;

      $scope.data.PurchaseOrder.prepared_by_id = e.data.id;
    });

    Select.query({ code: "po-code" }, function (e) {
      $scope.data.PurchaseOrder.po_no = e.data;
    });

    Select.query({ code: "canvass-data-po" }, function (e) {
      $scope.canvasses = e.data;
    });

    $scope.getCanvassData = function (id) {
      if (id !== undefined && id !== null) {
        $scope.data.PurchaseOrderSub = [];

        Canvass.get({ id: id }, function (e) {
          canvass = e.data.Canvass;

          supplier = e.data.Supplier;

          pr = e.data.PurchaseRequest;

          $scope.data.PurchaseOrder.canvass_no = canvass.canvass_no;

          $scope.data.PurchaseOrder.purpose = canvass.purpose;

          $scope.data.PurchaseOrder.supplier_name = canvass.supplier_name;

          $scope.data.PurchaseOrder.supplier_id = canvass.supplier_id;

          $scope.data.PurchaseOrder.address = supplier.address;

          $scope.data.PurchaseOrder.tin = supplier.tinNo;

          $scope.data.PurchaseOrder.pr_no = canvass.pr_no;

          $scope.data.PurchaseOrder.date_requested = pr.date;

          $scope.data.PurchaseOrder.purpose = pr.purpose;

          $scope.data.PurchaseOrder.total_price = canvass.sub_total_price;

          $scope.data.PurchaseOrder.division_name = pr.PlantillaDivision.name;

          $scope.data.PurchaseOrder.section_name = pr.PlantillaSection.name;

          console.log($scope.data.PurchaseOrder.total_price);

          if (e.data.CanvassSub.length > 0) {
            $.each(e.data.CanvassSub, function (key, value) {
              $scope.data.PurchaseOrderSub.push({
                item_id: value.item_id,

                item_no: value.item_no,

                item_name: value.item_name,

                description: value.description,

                um: value.um,

                qty: value.qty,

                item_price: value.item_price,

                total_price: value.total_price,
              });
            });
          }
        });
      }
    };

    $scope.cancel = function () {
      bootbox.confirm(
        "Are you sure you want to cancel this transaction ?",
        function (b) {
          if (b) {
            window.location = "#/purchase-order";
          }
        }
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        Select.query({ code: "po-code" }, function (e) {
          $scope.data.PurchaseOrder.po_no = e.data;

          $("#save").attr("disabled", true);

          PurchaseOrder.save($scope.data, function (e) {
            if (e.ok) {
              $.gritter.add({
                title: "Successful!",

                text: e.msg,
              });

              window.location = "#/purchase-order";
            } else {
              $.gritter.add({
                title: "Warning!",

                text: e.msg,
              });

              $("#save").attr("disabled", false);
            }
          });
        });
      }
    };
  }
);

app.controller(
  "PurchaseOrdersViewController",
  function (
    $scope,
    $routeParams,
    PurchaseOrder,
    Select,
    PurchaseOrderApprove,
    PurchaseOrderConfirm,
    PurchaseOrderDisapproved,
    PurchaseOrderCancel
  ) {
    $scope.id = $routeParams.id;

    $scope.load = function (options) {
      options = typeof options !== "undefined" ? options : {};

      PurchaseOrder.get(options, { id: $scope.id }, function (e) {
        $scope.data = e.data;
      });
    };

    $scope.load();

    $scope.approve = function (data) {
      bootbox.confirm(
        "Are you sure you want to approve application " + data.po_no + "?",
        function (e) {
          if (e) {
            PurchaseOrderApprove.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: "Purchase Order has been approved.",
                });
              }

              window.location = "#/purchase-order";
            });
          }
        }
      );
    };

    $scope.confirm = function (data) {
      bootbox.confirm(
        "Are you sure you want to confirm application " + data.po_no + "?",
        function (e) {
          if (e) {
            PurchaseOrderConfirm.get({ id: data.id }, function (e) {
              if (e.ok) {
                $scope.load();

                $.gritter.add({
                  title: "Successful!",

                  text: "Purchase Order has been confirmed.",
                });

                window.location = "#/purchase-order";
              }
            });
          }
        }
      );
    };

    $scope.cancel = function (data) {
      bootbox.confirm(
        "Are you sure you want to cancel application " + data.po_no + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                PurchaseOrderCancel.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Purchase Order has been cancelled.",
                      });

                      $scope.load();

                      window.location = "#/purchase-order";
                    }
                  }
                );
              }
            });
          }
        }
      );
    };

    $scope.disapprove = function (data) {
      bootbox.confirm(
        "Are you sure you want to disapprove application " + data.po_no + "?",
        function (b) {
          if (b) {
            bootbox.prompt("REASON ?", function (result) {
              if (result) {
                $scope.data = {
                  explanation: result,
                };

                PurchaseOrderDisapproved.update(
                  { id: data.id },
                  $scope.data,
                  function (e) {
                    if (e.ok) {
                      $.gritter.add({
                        title: "Successful!",

                        text: "Purchase Order has been disapproved.",
                      });

                      $scope.load();

                      window.location = "#/purchase-order";
                    }
                  }
                );
              }
            });
          }
        }
      );
    };

    $scope.print = function () {
      printTable(base + "print/purchase_order_view/" + $scope.id);
    };
  }
);

app.controller(
  "PurchaseOrdersEditController",
  function ($scope, $routeParams, PurchaseOrder, Canvass, Select) {
    $("#form").validationEngine("attach");

    $scope.id = $routeParams.id;

    $scope.today = Date.parse("today").toString("MM/dd/yyyy");

    $(".datepicker").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $(".datepickerdelivery").datepicker({
      format: "mm/dd/yyyy",

      autoclose: true,

      todayHighlight: true,
    });

    $scope.data = {
      PurchaseOrder: {},

      PurchaseOrderSub: [],
    };

    Select.query({ code: "po-code" }, function (e) {
      $scope.data.PurchaseOrder.po_no = e.data;
    });

    Select.query({ code: "canvass-data-po" }, function (e) {
      $scope.canvasses = e.data;
    });

    $scope.load = function (options) {
      options = typeof options !== "undefined" ? options : {};

      PurchaseOrder.get(options, { id: $scope.id }, function (e) {
        $scope.data = e.data;

        Select.query({ code: "canvass-data-po", id: $scope.id }, function (e) {
          $scope.canvasses = e.data;
        });
      });
    };

    $scope.load();

    $scope.getCanvassData = function (id) {
      if (id !== undefined && id !== null) {
        $scope.data.PurchaseOrderSub = [];

        Canvass.get({ id: id }, function (e) {
          canvass = e.data.Canvass;

          supplier = e.data.Supplier;

          pr = e.data.PurchaseRequest;

          $scope.data.PurchaseOrder.canvass_no = canvass.canvass_no;

          $scope.data.PurchaseOrder.purpose = canvass.purpose;

          $scope.data.PurchaseOrder.supplier_name = canvass.supplier_name;

          $scope.data.PurchaseOrder.supplier_id = canvass.supplier_id;

          $scope.data.PurchaseOrder.address = supplier.address;

          $scope.data.PurchaseOrder.tin = supplier.tinNo;

          $scope.data.PurchaseOrder.pr_no = canvass.pr_no;

          $scope.data.PurchaseOrder.date = pr.date;

          $scope.data.PurchaseOrder.purpose = pr.purpose;

          $scope.data.PurchaseOrder.total_price = canvass.sub_total_price;

          $scope.data.PurchaseOrder.division_name = pr.PlantillaDivision.name;

          $scope.data.PurchaseOrder.section_name = pr.PlantillaSection.name;

          if (e.data.CanvassSub.length > 0) {
            $.each(e.data.CanvassSub, function (key, value) {
              $scope.data.PurchaseOrderSub.push({
                item_id: value.item_id,

                item_no: value.item_no,

                item_name: value.item_name,

                description: value.description,

                um: value.um,

                qty: value.qty,

                item_price: value.item_price,

                total_price: value.total_price,
              });
            });
          }
        });
      }
    };

    $scope.cancel = function () {
      bootbox.confirm(
        "Are you sure you want to cancel this transaction ?",
        function (b) {
          if (b) {
            window.location = "#/purchase-order";
          }
        }
      );
    };

    $scope.save = function () {
      valid = $("#form").validationEngine("validate");

      if (valid) {
        $("#save").attr("disabled", true);

        PurchaseOrder.update({ id: $scope.id }, $scope.data, function (e) {
          if (e.ok) {
            $.gritter.add({
              title: "Successful!",

              text: e.msg,
            });

            window.location = "#/purchase-order";
          } else {
            $.gritter.add({
              title: "Warning!",

              text: e.msg,
            });

            $("#save").attr("disabled", false);
          }
        });
      }
    };
  }
);
