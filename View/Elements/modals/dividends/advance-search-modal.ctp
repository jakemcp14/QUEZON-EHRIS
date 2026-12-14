<div class="modal fade" id="advance-search-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title"><i class="fa fa-search"></i> SEARCH MEMBER</h4>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-12">
                  <input type="text" class="form-control" ng-model="asearch" ng-enter="search_member(asearch,code)">
                  <sup style="font-color:gray">Search by Member ID or Name</sup>
               </div>  
              </div> 
            </div>
        
            <div class="modal-footer">
              <div class="btn-group btn-group-sm pull-right btn-min">
                <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"> CANCEL</button>
                <button type="button" ng-disabled="asearch == ''" class="btn btn-primary btn-sm btn-min" ng-click="search_member(asearch)"> SEARCH</button>
              </div> 
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->