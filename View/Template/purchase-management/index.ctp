<?php if (hasAccess('purchase management/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PURCHASE MANAGEMENT</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <li class="active"><a data-target="#office" role="tab" data-toggle="tab">OFFICE SUPPLIES</a></li>
          <li><a data-target="#equipment" role="tab" data-toggle="tab">OFFICE EQUIPMENTS</a></li>
          <li><a data-target="#fixture" role="tab" data-toggle="tab">FURNITURE AND FIXTURE</a></li>
          <li><a data-target="#marketing" role="tab" data-toggle="tab">MARKETING </a></li>
          <li><a data-target="#vehicle" role="tab" data-toggle="tab">VEHICLES</a></li>
          <li><a data-target="#benefit" role="tab" data-toggle="tab">EMPLOYEE BENEFITS</a></li>
          <li><a data-target="#irsupplies" role="tab" data-toggle="tab">I&R SUPPLIES</a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane active" id="office">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <th class="text-center"> ITEM ID </th>
                    <th class="text-center"> ITEM NAME </th> 
                    <th class="text-center"> DESCRIPTION </th>  
                    <th class="text-center"> DATE ADDED </th>              
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in office">
                    <td class="text-center">{{ (office_paginator.page - 1) * office_paginator.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.item_no }}</td>
                    <td class="text-left uppercase">{{ data.item_name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="office == ''">
                    <td colspan="6" class="text-center">No data available</td>
                  </tr> 
                </tbody>         
              </table>

              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_office({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !office_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_office({ page: office_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in office_pages" class="pagination-page {{ office_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_office({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !office_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_office({ page: office_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_office({ page: office_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="office_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ office_paginator.pageCount > 0 ? office_paginator.page : 0 }} out of {{ office_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="equipment">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/equipment-add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                 <a ng-click="print_equipment()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <th class="text-center"> ITEM ID </th>
                    <th class="text-center"> ITEM NAME </th> 
                    <th class="text-center"> DESCRIPTION </th>  
                    <th class="text-center"> DATE ADDED </th>              
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in equipment">
                    <td class="text-center">{{ (equipment_paginator.page - 1) * equipment_paginator.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.item_no }}</td>
                    <td class="text-left uppercase">{{ data.item_name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?> 
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="equipment == ''">
                    <td colspan="6" class="text-center">No data available</td>
                  </tr> 
                </tbody>         
              </table>

              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_equipment({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !equipment_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_equipment({ page: equipment_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in equipment_pages" class="pagination-page {{ equipment_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_equipment({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !equipment_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_equipment({ page: equipment_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_equipment({ page: equipment_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>              
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="equipment_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ equipment_paginator.pageCount > 0 ? equipment_paginator.page : 0 }} out of {{ equipment_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="fixture">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>
            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/fixture-add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                 <a ng-click="print_fixture()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>  
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <th class="text-center"> ITEM ID </th>
                    <th class="text-center"> ITEM NAME </th> 
                    <th class="text-center"> DESCRIPTION </th>  
                    <th class="text-center"> DATE ADDED </th>              
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in fixture">
                    <td class="text-center">{{ (fixture_paginator.page - 1) * fixture_paginator.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.item_no }}</td>
                    <td class="text-left uppercase">{{ data.item_name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="fixture == ''">
                    <td colspan="6" class="text-center">No data available</td>
                  </tr> 
                </tbody>         
              </table>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_fixture({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !fixture_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_fixture({ page: fixture_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in fixture_pages" class="pagination-page {{ fixture_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_fixture({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !fixture_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_fixture({ page: fixture_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_fixture({ page: fixture_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="fixture_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ fixture_paginator.pageCount > 0 ? fixture_paginator.page : 0 }} out of {{ fixture_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="marketing">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>
            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/marketing-add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
               <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                 <a ng-click="print_marketing()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>  
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <td class="text-center">{{ data.item_no }}</td>
                    <td class="text-left uppercase">{{ data.item_name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.created }}</td>            
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in marketing">
                    <td class="text-center">{{ (marketing_paginator.page - 1) * marketing_paginator.limit +  $index + 1 }}</td>
                    <td class="uppercase text-center">{{ data.item_no }}</td>
                    <td class="uppercase text-center">{{ data.item_name }}</td>
                    <td class="uppercase text-center">{{ data.description }}</td>
                  <td class="uppercase text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="marketing == ''">
                    <td colspan="6" class="text-center">No data available</td>
                  </tr> 
                </tbody>         
              </table>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_marketing({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !marketing_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_marketing({ page: marketing_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in marketing_pages" class="pagination-page {{ marketing_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_marketing({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !marketing_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_marketing({ page: marketing_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_marketing({ page: marketing_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="marketing_paginator.pageCount > 0">
              <sup class="text-primary">Page {{ marketing_paginator.pageCount > 0 ? marketing_paginator.page : 0 }} out of {{ marketing_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="vehicle">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/vehicle-add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                 <a ng-click="print_vehicle()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>  
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <th class="text-center"> UNIT ID </th>
                    <th class="text-center"> COMPANY/BUSINESS NAME </th> 
                    <th class="text-center"> CLIENT NAME </th>  
                    <th class="text-center"> CHASSIS # </th> 
                    <th class="text-center"> DATE & TIME </th>  
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in vehicle">
                    <td class="text-center">{{ (vehicle_paginator.page - 1) * vehicle_paginator.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.unit_id }}</td>
                    <td class="text-left uppercase">{{ data.company_business_name }}</td>
                    <td class="text-left">{{ data.client_name }}</td>
                    <td class="text-left">{{ data.chassis_no }}</td>
                    <td class="text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="vehicle == ''">
                    <td colspan="7" class="text-center">No data available</td>
                  </tr>    
                </tbody>      
              </table>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_vehicle({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !vehicle_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_vehicle({ page: vehicle_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in vehicle_pages" class="pagination-page {{ vehicle_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_vehicle({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !vehicle_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_vehicle({ page: vehicle_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_vehicle({ page: vehicle_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="vehicle_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ vehicle_paginator.pageCount > 0 ? vehicle_paginator.page : 0 }} out of {{ vehicle_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="benefit">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/benefit-add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                 <a ng-click="print_benefit()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>  
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <th class="text-center"> ITEM ID </th>
                    <th class="text-center"> ITEM NAME </th> 
                    <th class="text-center"> DESCRIPTION </th>  
                    <th class="text-center"> DATE ADDED </th>              
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in benefit">
                    <td class="text-center">{{ (benefit_paginator.page - 1) * benefit_paginator.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.item_no }}</td>
                    <td class="text-left uppercase">{{ data.item_name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="benefit == ''">
                    <td colspan="7" class="text-center">No data available</td>
                  </tr> 
                </tbody>         
              </table>
        
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_benefit({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !benefit_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_benefit({ page: benefit_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in benefit_pages" class="pagination-page {{ benefit_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_benefit({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !benefit_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_benefit({ page: benefit_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_benefit({ page: benefit_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="benefit_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ benefit_paginator.pageCount > 0 ? benefit_paginator.page : 0 }} out of {{ benefit_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="irsupplies">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxt" ng-enter="searching(searchTxt)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('purchase management/add', $currentUser)): ?>
                <a href="#/purchase-management/irsupplies-add" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD</a>
              <?php endif ?>
              <?php if (hasAccess('purchase management/print', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th class="w30px text-center"> # </th>
                    <th class="text-center"> ITEM ID </th>
                    <th class="text-center"> ITEM NAME </th> 
                    <th class="text-center"> DESCRIPTION </th>  
                    <th class="text-center"> DATE ADDED </th>              
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in irsupplies">
                    <td class="text-center">{{ (irsupplies_pages.page - 1) * irsupplies_pages.limit +  $index + 1 }}</td>
                    <td class="text-center">{{ data.item_no }}</td>
                    <td class="text-left uppercase">{{ data.item_name }}</td>
                    <td class="text-left uppercase">{{ data.description }}</td>
                    <td class="text-center">{{ data.created }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('purchase management/view', $currentUser)): ?>
                          <a href="#/purchase-management/view/{{data.id}}" class="btn btn-success"><i class="fa fa-eye"></i></a>
                        <?php endif ?>
                        <?php if (hasAccess('purchase management/edit', $currentUser)): ?>
                          <a href="#/purchase-management/edit/{{data.id}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                        <?php endif ?>

                        <?php if (hasAccess('purchase management/delete', $currentUser)): ?>
                          <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger no-border-radius" title="DELETE"><i class="fa fa-trash"></i></a>
                        <?php endif ?>
                      
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="irsupplies == ''">
                    <td colspan="6" class="text-center">No data available</td>
                  </tr> 
                </tbody>         
              </table>

              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_irsupplies({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !irsupplies_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_irsupplies({ page: irsupplies_paginator.page - 1, search: searchTxt })">&laquo;</a>
                </li>
                <li ng-repeat="page in irsupplies_pages" class="pagination-page {{ irsupplies_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_irsupplies({ page: page.number, search: searchTxt  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !irsupplies_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_irsupplies({ page: irsupplies_paginator.page + 1, search: searchTxt  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_irsupplies({ page: irsupplies_paginator.pageCount, search: searchTxt  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
              <div class="clearfix"></div>
              <div class="pull-right" ng-show="irsupplies_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ office_paginator.pageCount > 0 ? office_paginator.page : 0 }} out of {{ office_paginator.pageCount }}</sup>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>