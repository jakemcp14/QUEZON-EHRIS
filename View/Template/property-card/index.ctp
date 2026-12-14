<?php if (hasAccess('property - property card/index', $currentUser)): ?>
<div class="panel panel-primary">
  <div class="panel-heading"><i class="fa fa-dot-circle-o"></i> PROPERTY CARD LIST</div>
  <div class="panel-body">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
          <!-- <li class="active"><a data-target="#office" role="tab" data-toggle="tab">OFFICE SUPPLIES</a></li>
          <li><a data-target="#equipment" role="tab" data-toggle="tab">OFFICE EQUIPMENTS</a></li> -->
          <li class="active"><a data-target="#fixture" role="tab" data-toggle="tab">FURNITURE AND FIXTURE</a></li>
          <li><a data-target="#marketing" role="tab" data-toggle="tab">MARKETING </a></li>
          <li><a data-target="#benefit" role="tab" data-toggle="tab">EMPLOYEE BENEFITS </a></li>
          <li><a data-target="#production" role="tab" data-toggle="tab"> PRODUCTION EQUIPMENTS </a></li>
        </ul>
        <div class="tab-content">
          <div class="tab-pane" id="office" >
            <div class="clearfix"></div><hr>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('property - property card/print', $currentUser)): ?>
                 <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search(1)"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="get_office_load()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxtOffice" ng-enter="search(searchTxtOffice)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class = "bg-info">
                    <th class="w30px text-center">#</th>
                    <th class="text-center">ITEM NO.</th> 
                    <th class="text-center">ITEM NAME</th> 
                    <th class="text-center">DESCRIPTION</th>  
                    <th class="text-center">UNIT</th>      
                    <th class="text-center">RECEIVED</th> 
                    <th class="text-center">ISSUED</th>   
                    <th class="text-center">BALANCE</th>   
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in office">
                    <td class="text-center">{{ (office_paginator.page - 1) * office_paginator.limit +  $index + 1 }}</td>
                    <th class="uppercase text-center">
                      <?php if (hasAccess('procurement - registry of goods and services/view', $currentUser)): ?>
                        <a href="#/property/property-card/view/{{data.id}}">{{ data.item_no }}</a>
                      <?php endif ?>
                    </th>
                    <td class="uppercase text-left">{{ data.item_name }}</td>
                    <td class="uppercase text-left">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.um }}</td>
                    <td class="uppercase text-center">{{ data.received }}</td>
                    <td class="uppercase text-center">{{ data.issued }}</td>
                    <td class="uppercase text-center">{{ data.balance }}</td>
                  </tr>
                </tbody>
                <tbody ng-if="office == ''">
                  <td colspan="8" class="text-center">No data available</td>
                </tbody>          
              </table>

              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_office({ page: 1, search: searchTxtOffice, tabType: 1 })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !office_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_office({ page: office_paginator.page - 1, search: searchTxtOffice, tabType: 1 })">&laquo;</a>
                </li>
                <li ng-repeat="page in office_pages" class="pagination-page {{ office_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="get_office({ page: page.number, search: searchTxtOffice, tabType: 1  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !office_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="get_office({ page: office_paginator.page + 1, search: searchTxtOffice, tabType: 1  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="get_office({ page: office_paginator.pageCount, search: searchTxtOffice, tabType: 1  })"><sub>&raquo;&raquo;</sub> </a>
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
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxtEquipment" ng-enter="search_equipment(searchTxtEquipment)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('procurement - registry of goods and services/print', $currentUser)): ?>
                 <a ng-click="print_equipment()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search(2)"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="get_equipment_load()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class = "bg-info">
                    <th class="w30px text-center">#</th>
                    <th class="text-center">ITEM NO.</th> 
                    <th class="text-center">ITEM NAME</th> 
                    <th class="text-center">DESCRIPTION</th>  
                    <th class="text-center">UNIT</th>      
                    <th class="text-center">RECEIVED</th> 
                    <th class="text-center">ISSUED</th>   
                    <th class="text-center">BALANCE</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in equipment">
                    <td class="text-center">{{ (equipment_paginator.page - 1) * equipment_paginator.limit +  $index + 1 }}</td>
                    <th class="uppercase text-center">
                      <?php if (hasAccess('procurement - registry of goods and services/view', $currentUser)): ?>
                        <a href="#/property/property-card/view/{{data.id}}">{{ data.item_no }}</a>
                      <?php endif ?>
                    </th>
                    <td class="uppercase text-left">{{ data.item_name }}</td>
                    <td class="uppercase text-left">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.um }}</td>
                    <td class="uppercase text-center">{{ data.received }}</td>
                    <td class="uppercase text-center">{{ data.issued }}</td>
                    <td class="uppercase text-center">{{ data.balance }}</td>
                  </tr>
                </tbody>
                <tbody ng-if="equipment == ''">
                  <td colspan="8" class="text-center">No data available</td>
                </tbody>          
              </table>

              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: 1, search: searchTxtEquipment, tabType: 2 })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !equipment_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: equipment_paginator.page - 1, search: searchTxtEquipment, tabType: 2 })">&laquo;</a>
                </li>
                <li ng-repeat="page in equipment_pages" class="pagination-page {{ equipment_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="paginationLoad({ page: page.number, search: searchTxtEquipment, tabType: 2  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !equipment_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: equipment_paginator.page + 1, search: searchTxtEquipment, tabType: 2  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: equipment_paginator.pageCount, search: searchTxtEquipment, tabType: 2  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
  
              <div class="clearfix"></div>
              
              <div class="pull-right" ng-show="equipment_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ equipment_paginator.pageCount > 0 ? equipment_paginator.page : 0 }} out of {{ equipment_paginator.pageCount }}</sup>
              </div>

            </div>
          </div>
          <div class="tab-pane active" id="fixture">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxtFixture" ng-enter="search_fixture(searchTxtFixture)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('procurement - registry of goods and services/print', $currentUser)): ?>
                 <a ng-click="print_fixture()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search(3)"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="get_fixture_load()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class = "bg-info">
                    <th class="w30px text-center">#</th>
                    <th class="text-center">ITEM NO.</th> 
                    <th class="text-center">ITEM NAME</th> 
                    <th class="text-center">DESCRIPTION</th>  
                    <th class="text-center">UNIT</th>      
                    <th class="text-center">RECEIVED</th> 
                    <th class="text-center">ISSUED</th>   
                    <th class="text-center">BALANCE</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in fixture">
                    <td class="text-center">{{ (fixture_paginator.page - 1) * fixture_paginator.limit +  $index + 1 }}</td>
                    <th class="uppercase text-center">
                      <?php if (hasAccess('procurement - registry of goods and services/view', $currentUser)): ?>
                        <a href="#/property/property-card/view/{{data.id}}">{{ data.item_no }}</a>
                      <?php endif ?>
                    </th>
                    <td class="uppercase text-left">{{ data.item_name }}</td>
                    <td class="uppercase text-left">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.um }}</td>
                    <td class="uppercase text-center">{{ data.received }}</td>
                    <td class="uppercase text-center">{{ data.issued }}</td>
                    <td class="uppercase text-center">{{ data.balance }}</td>
                  </tr>
                </tbody>
                <tbody ng-if="fixture == ''">
                  <td colspan="8" class="text-center">No data available</td>
                </tbody>          
              </table>

              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: 1, search: searchTxtFixture, tabType: 3 })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !fixture_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: fixture_paginator.page - 1, search: searchTxtFixture, tabType: 3 })">&laquo;</a>
                </li>
                <li ng-repeat="page in fixture_pages" class="pagination-page {{ fixture_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="paginationLoad({ page: page.number, search: searchTxtFixture, tabType: 3  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !fixture_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: fixture_paginator.page + 1, search: searchTxtFixture, tabType: 3  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: fixture_paginator.pageCount, search: searchTxtFixture, tabType: 3  })"><sub>&raquo;&raquo;</sub> </a>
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
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxtMarketing" ng-enter="search_repair(searchTxtMarketing)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('procurement - registry of goods and services/print', $currentUser)): ?>
                 <a ng-click="print_repair()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search(4)"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="get_repair_load()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class = "bg-info">
                    <th class="w30px text-center">#</th>
                    <th class="text-center">ITEM NO.</th> 
                    <th class="text-center">ITEM NAME</th> 
                    <th class="text-center">DESCRIPTION</th>  
                    <th class="text-center">UNIT</th>       
                    <th class="text-center">RECEIVED</th> 
                    <th class="text-center">ISSUED</th>   
                    <th class="text-center">BALANCE</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in repair">
                    <td class="text-center">{{ (repair_paginator.page - 1) * repair_paginator.limit +  $index + 1 }}</td>
                    <th class="uppercase text-center">
                      <?php if (hasAccess('procurement - registry of goods and services/view', $currentUser)): ?>
                        <a href="#/property/property-card/view/{{data.id}}">{{ data.item_no }}</a>
                      <?php endif ?>
                    </th>
                    <td class="uppercase text-left">{{ data.item_name }}</td>
                    <td class="uppercase text-left">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.um }}</td>
                    <td class="uppercase text-center">{{ data.received }}</td>
                    <td class="uppercase text-center">{{ data.issued }}</td>
                    <td class="uppercase text-center">{{ data.balance }}</td>
                  </tr>
                </tbody>
                <tbody ng-if="repair == ''">
                  <td colspan="8" class="text-center">No data available</td>
                </tbody>          
              </table>
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: 1, search: searchTxtMarketing, tabType: 4 })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !repair_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: repair_paginator.page - 1, search: searchTxtMarketing, tabType: 4 })">&laquo;</a>
                </li>
                <li ng-repeat="page in repair_pages" class="pagination-page {{ repair_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="paginationLoad({ page: page.number, search: searchTxtMarketing, tabType: 4  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !repair_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: repair_paginator.page + 1, search: searchTxtMarketing, tabType: 4  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: repair_paginator.pageCount, search: searchTxtMarketing, tabType: 4  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
  
              <div class="clearfix"></div>
                  
              <div class="pull-right" ng-show="repair_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ repair_paginator.pageCount > 0 ? repair_paginator.page : 0 }} out of {{ repair_paginator.pageCount }}</sup>
              </div>
            </div>
          </div>
          <div class="tab-pane" id="benefit">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxtBenefit" ng-enter="search_benefit(searchTxtBenefit)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('procurement - registry of goods and services/print', $currentUser)): ?>
                 <a ng-click="print_benefit()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search(6)"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="get_benefit_load()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class = "bg-info">
                    <th class="w30px text-center">#</th>
                    <th class="text-center">ITEM NO.</th> 
                    <th class="text-center">ITEM NAME</th> 
                    <th class="text-center">DESCRIPTION</th> 
                    <th class="text-center">UNIT</th>        
                    <th class="text-center">RECEIVED</th> 
                    <th class="text-center">ISSUED</th>   
                    <th class="text-center">BALANCE</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in benefit">
                    <td class="text-center">{{ (benefit_paginator.page - 1) * benefit_paginator.limit +  $index + 1 }}</td>
                    <th class="uppercase text-center">
                      <?php if (hasAccess('procurement - registry of goods and services/view', $currentUser)): ?>
                        <a href="#/property/property-card/view/{{data.id}}">{{ data.item_no }}</a>
                      <?php endif ?>
                    </th>
                    <td class="uppercase text-left">{{ data.item_name }}</td>
                    <td class="uppercase text-left">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.um }}</td>
                    <td class="uppercase text-center">{{ data.received }}</td>
                    <td class="uppercase text-center">{{ data.issued }}</td>
                    <td class="uppercase text-center">{{ data.balance }}</td>
                  </tr>
                </tbody>
                <tbody ng-if="benefit == ''">
                  <td colspan="8" class="text-center">No data available</td>
                </tbody>          
              </table>
        
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: 1, search: searchTxtBenefit, tabType: 6 })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !benefit_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: benefit_paginator.page - 1, search: searchTxtBenefit, tabType: 6 })">&laquo;</a>
                </li>
                <li ng-repeat="page in benefit_pages" class="pagination-page {{ benefit_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="paginationLoad({ page: page.number, search: searchTxtBenefit, tabType: 6  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !benefit_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: benefit_paginator.page + 1, search: searchTxtBenefit, tabType: 6  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: benefit_paginator.pageCount, search: searchTxtBenefit, tabType: 6  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
        
              <div class="clearfix"></div>
                  
              <div class="pull-right" ng-show="benefit_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ benefit_paginator.pageCount > 0 ? benefit_paginator.page : 0 }} out of {{ benefit_paginator.pageCount }}</sup>
              </div>

            </div>
          </div>
          
          <div class="tab-pane" id="production">
            <div class="clearfix"></div><hr>
            <div class="col-md-4 pull-right">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" placeholder="SEARCH HERE" ng-model="searchTxtProduction" ng-enter="search_production(searchTxtProduction)">
              </div>
              <sup>Please press Enter to search</sup>
            </div>

            <div class="col-md-8 btn-group">
              <?php if (hasAccess('procurement - registry of goods and services/print', $currentUser)): ?>
                 <a ng-click="print_production()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT</a>
              <?php endif ?>
              <button type="button" class="btn btn-success btn-sm btn-min" ng-click="advance_search(7)"><i class="fa fa-search"></i> ADVANCE SEARCH</button>
              <button type="button" class="btn btn-warning btn-sm btn-min" ng-click="get_production_load()"><i class="fa fa-refresh"></i> RELOAD</button>
            </div>  

            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class = "bg-info">
                    <th class="w30px text-center">#</th>
                    <th class="text-center">ITEM NO.</th> 
                    <th class="text-center">ITEM NAME</th> 
                    <th class="text-center">DESCRIPTION</th> 
                    <th class="text-center">UNIT</th>         
                    <th class="text-center">RECEIVED</th> 
                    <th class="text-center">ISSUED</th>   
                    <th class="text-center">BALANCE</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in production">
                    <td class="text-center">{{ (production_paginator.page - 1) * production_paginator.limit +  $index + 1 }}</td>
                    <th class="uppercase text-center">
                      <?php if (hasAccess('procurement - registry of goods and services/view', $currentUser)): ?>
                        <a href="#/property/property-card/view/{{data.id}}">{{ data.item_no }}</a>
                      <?php endif ?>
                    </th>
                    <td class="uppercase text-left">{{ data.item_name }}</td>
                    <td class="uppercase text-left">{{ data.description }}</td>
                    <td class="uppercase text-center">{{ data.um }}</td>
                    <td class="uppercase text-center">{{ data.received }}</td>
                    <td class="uppercase text-center">{{ data.issued }}</td>
                    <td class="uppercase text-center">{{ data.balance }}</td>
                  </tr>
                </tbody>
                <tbody ng-if="production == ''">
                  <td colspan="8" class="text-center">No data available</td>
                </tbody>          
              </table>
        
              <ul class="pagination pull-right">
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: 1, search: searchTxtProduction, tabType: 7 })"><sub>&laquo;&laquo;</sub></a>
                </li>
                <li class="prevPage {{ !production_paginator.prevPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: production_paginator.page - 1, search: searchTxtProduction, tabType: 7 })">&laquo;</a>
                </li>
                <li ng-repeat="page in production_pages" class="pagination-page {{ production_paginator.page == page.number ? 'active':''}}" >
                  <a href="javascript:void(0)" class="text-center" ng-click="paginationLoad({ page: page.number, search: searchTxtProduction, tabType: 7  })">{{ page.number }}</a>
                </li>
                <li class="nextPage {{ !production_paginator.nextPage? 'disabled':'' }}">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: production_paginator.page + 1, search: searchTxtProduction, tabType: 7  })">&raquo;</a>
                </li>
                <li class="pagination-page">
                  <a href="javascript:void(0)" ng-click="paginationLoad({ page: production_paginator.pageCount, search: searchTxtProduction, tabType: 7  })"><sub>&raquo;&raquo;</sub> </a>
                </li>
              </ul>
        
              <div class="clearfix"></div>
                  
              <div class="pull-right" ng-show="production_paginator.pageCount > 0">
                <sup class="text-primary">Page {{ production_paginator.pageCount > 0 ? production_paginator.page : 0 }} out of {{ production_paginator.pageCount }}</sup>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php endif ?> 

<div class="modal fade" id="advance-search-modal">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
              <h4 class="modal-title">ADVANCE SEARCH</h4>
          </div>
          <div class="modal-body">
            <div class="col-md-12">
              <div class="form-group">
                  <label>FILTER BY</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-list-ul"></i></span>
                    <select class="form-control input-sm" ng-model="search.filterBy">
                      <option value="date">DATE</option>
                      <option value="today">TODAY</option>
                      <option value="month">MONTH</option>
                      <option value="this-month">THIS MONTH</option>
                      <option value="custom-range">CUSTOM RANGE</option>
                    </select>
                  </div>
                </div>
            </div>

            <div ng-show="search.filterBy == 'custom-range'">
              <div class="col-md-12">
                <div class="input-group input-daterange">
                    <input type="text" class="form-control input-sm uppercase" ng-model="search.startDate">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    <input type="text" class="form-control input-sm uppercase" ng-model="search.endDate">
                </div>
              </div>  
            </div>  

            <div ng-show="search.filterBy == 'month'">
              <div class="col-md-12">
                <div class="form-group">
                  <label>MONTH</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      <input type="text" class="form-control monthpicker input-sm uppercase" ng-model="search.month">
                    </div>
                </div>
              </div>
            </div>
            
            <div ng-show="search.filterBy == 'date'">
              <div class="col-md-12">
                <div class="form-group">
                  <label>DATE</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      <input type="text" class="form-control datepicker input-sm uppercase" ng-model="search.date">
                    </div>
                </div>
              </div>
            </div>
            
            
          </div>
          <div class="modal-footer">
            <div class="btn-group btn-group-sm pull-right btn-min">
              <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
              <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="searchFilter(search)"> SEARCH</button>
            </div> 
          </div>
      </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div>