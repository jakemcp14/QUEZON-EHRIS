<?php if (hasAccess('l & d recommendations/assesstment', $currentUser)): ?>
    <div class="panel panel-primary">
        <div class="panel-heading uppercase">
            <i class="fa fa-cog"></i> QUESTION MANAGEMENT
            <div class="pull-right">
                <button type="button" class="btn btn-xs btn-success" ng-click="openQuestionModal()">
                    <i class="fa fa-plus"></i> Add Question
                </button>
            </div>
        </div>
        <div class="panel-body">
            <div class="row">

                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Module Question Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <strong>MDOULE:</strong> <span id="module-id">{{mainData.ModuleQuestion.module}}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>DATE:</strong> <span id="module-id">{{mainData.ModuleQuestion.date}}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>ADDED BY:</strong> <span id="module-id">{{mainData.ModuleQuestion.added_by}}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>TAG:</strong> <span id="module-id">{{mainData.ModuleQuestion.tag}}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>TIME LIMIT:</strong> <span id="module-id">{{mainData.ModuleQuestion.time}} minutes </span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="clearfix"></div>
                <hr>

                <div class="col-md-12">

                    <!-- Questions Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">Question</th>
                                    <th width="15%">Score</th>
                                    <th width="15%">Choices</th>
                                    <th width="15%">Created</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="question in questionsAssessment" ng-show="questionsAssessment.length > 0">
                                    <td>{{$index + 1}}</td>
                                    <td>
                                        <strong>{{question.question_text}}</strong>
                                        <br>
                                        <small class="text-muted" ng-show="question.description">
                                            {{question.description}}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="label label-success">{{question.score}} pts</span>
                                    </td>
                                    <td>
                                        <span class="badge">{{question.Choice ? question.Choice.length : 0}} choices</span>
                                        <br>
                                        <small class="text-success" ng-show="hasCorrectAnswer(question.Choice)">
                                            <i class="fa fa-check"></i> Has correct answer
                                        </small>
                                        <small class="text-danger" ng-show="!hasCorrectAnswer(question.Choice)">
                                            <i class="fa fa-times"></i> No correct answer
                                        </small>
                                    </td>
                                    <td>
                                        <small>{{question.Question.created | date:'MMM dd, yyyy'}}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group-vertical btn-group-xs">
                                            <button type="button" class="btn btn-primary" ng-click="editQuestion(question)">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-info" ng-click="manageChoices(question)">
                                                <i class="fa fa-list"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" ng-click="deleteQuestion(question.id)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- No questions message -->
                                <tr ng-show="questionsAssessment.length === 0 && !loading">
                                    <td colspan="6" class="text-center text-muted">
                                        <i class="fa fa-question-circle fa-2x"></i>
                                        <br><br>
                                        No questions found. Add your first question.
                                    </td>
                                </tr>
                                <!-- Loading message -->
                                <tr ng-show="loading">
                                    <td colspan="6" class="text-center">
                                        <i class="fa fa-spinner fa-spin"></i> Loading questions...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Question Modal -->
    <div class="modal fade" id="questionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        {{currentQuestion.id ? 'Edit Question' : 'Add New Question'}}
                    </h4>
                </div>
                <form ng-submit="saveQuestion()" name="questionForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Question Text <span class="text-danger">*</span></label>
                            <textarea class="form-control" ng-model="currentQuestion.question_text"
                                rows="3" required placeholder="Enter your question here..."></textarea>
                        </div>

                        <div class="form-group">
                            <label>Description (Optional)</label>
                            <textarea class="form-control" ng-model="currentQuestion.description"
                                rows="2" placeholder="Additional context or explanation..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Score/Points <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" ng-model="currentQuestion.score"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" ng-model="currentQuestion.is_active">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" ng-disabled="questionForm.$invalid || saving" ng-click="saveQuestion(currentQuestion)">
                            <i class="fa fa-spinner fa-spin" ng-show="saving"></i>
                            {{saving ? 'Saving...' : (currentQuestion.id ? 'Update Question' : 'Save Question')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Question edit -->
    <div class="modal fade" id="questionModalEdit" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">
                        {{currentQuestion.id ? 'Edit Question' : 'Add New Question'}}
                    </h4>
                </div>
                <form ng-submit="saveQuestion()" name="questionForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Question Text <span class="text-danger">*</span></label>
                            <textarea class="form-control" ng-model="currentQuestion.question_text"
                                rows="3" required placeholder="Enter your question here..."></textarea>
                        </div>

                        <div class="form-group">
                            <label>Description (Optional)</label>
                            <textarea class="form-control" ng-model="currentQuestion.description"
                                rows="2" placeholder="Additional context or explanation..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Score/Points <span class="text-danger">*</span></label>
                                    <input type="text" number class="form-control" ng-model="currentQuestion.score"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" ng-model="currentQuestion.is_active">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" ng-disabled="questionForm.$invalid || saving" ng-click="saveQuestion(currentQuestion)">
                            <i class="fa fa-spinner fa-spin" ng-show="saving"></i>
                            {{saving ? 'Saving...' : (currentQuestion.id ? 'Update Question' : 'Save Question')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Choice Management Modal -->
    <div class="modal fade" id="choiceModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Manage Choices</h4>
                    <p class="text-muted">{{selectedQuestion.Question.question_text}}</p>
                </div>
                <div class="modal-body">
                    <!-- Existing Choices -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h5>Current Choices</h5>
                        </div>
                        <div class="panel-body">
                            <div class="choice-item" ng-repeat="choice in selectedQuestion.Choice">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{getChoiceLetter($index)}}</span>
                                            <input type="text" class="form-control" ng-model="choice.choice_text">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" ng-model="choice.is_correct" ng-change="updateCorrectAnswer(choice)">
                                            Correct
                                        </label>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger btn-sm" ng-click="removeChoice($index)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- No choices message -->
                            <div ng-show="!selectedQuestion.Choice || selectedQuestion.Choice.length === 0" class="text-center text-muted">
                                <i class="fa fa-list fa-2x"></i>
                                <p>No choices added yet.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Add New Choice -->
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h5>Add New Choice</h5>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" ng-model="newChoice.choice_text"
                                        placeholder="Enter choice text...">
                                </div>
                                <div class="col-md-2">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" ng-model="newChoice.is_correct"> Correct
                                    </label>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success btn-sm" ng-click="addChoice()"
                                        ng-disabled="!newChoice.choice_text">
                                        <i class="fa fa-plus"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" ng-click="saveChoices()" ng-disabled="savingChoices" ng-click="saveChoices(newChoice)">
                        <i class="fa fa-spinner fa-spin" ng-show="savingChoices"></i>
                        {{savingChoices ? 'Saving...' : 'Save Choices'}}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .choice-item {
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
        }

        .choice-item:last-child {
            margin-bottom: 0;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-group-vertical .btn {
            margin-bottom: 2px;
        }
    </style>



<?php endif ?>