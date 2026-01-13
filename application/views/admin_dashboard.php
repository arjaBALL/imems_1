<main class="container-fluid py-4">

    <!-- Dashboard Cards Section -->
    <div class="bg-style p-4 rounded-4 shadow-sm mb-3">
        <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="text-uppercase text-muted mb-1 small fw-semibold">Users</h6>
                                <h4 class="fw-bold mb-0 text-primary"><?= $total_users; ?></h4>
                            </div>
                            <a href="<?= site_url('user') ?>"
                                class="btn btn-primary rounded-circle d-flex justify-content-center align-items-center shadow-sm"
                                style="width:48px; height:48px;">
                                <i class="fa-solid fa-circle-arrow-up fa-rotate-by fa-xl text-white"
                                    style="--fa-rotate-angle:45deg;"></i>
                            </a>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex align-items-center text-secondary">
                            <i class="fa-solid fa-user me-2 text-primary"></i>
                            <span class="fw-semibold">Total Users</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shift Reports Card -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="text-uppercase text-muted mb-1 small fw-semibold">Shift Reports</h6>
                                <h4 class="fw-bold mb-0 text-success"><?= $total_shift_reports; ?></h4>
                            </div>

                            <!-- Link styled as button -->
                            <a href="<?= site_url('shifts') ?>"
                                class="btn btn-success rounded-circle d-flex justify-content-center align-items-center shadow-sm"
                                style="width:48px; height:48px;">
                                <i class="fa-solid fa-briefcase fa-lg text-white"></i>
                            </a>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex align-items-center text-secondary">
                            <i class="fa-solid fa-layer-group me-2 text-success"></i>
                            <span class="fw-semibold">Total Reports</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daily Report Card -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="text-uppercase text-muted mb-1 small fw-semibold">Daily Report</h6>
                                <h4 class="fw-bold mb-0 text-warning"><?= $total_daily_reports; ?></h4>
                            </div>

                            <!-- Link styled as button -->
                            <a href="<?= site_url('daily_report') ?>"
                                class="btn btn-warning rounded-circle d-flex justify-content-center align-items-center shadow-sm"
                                style="width:48px; height:48px;">
                                <i class="fa-solid fa-flag text-white"></i>
                            </a>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex align-items-center text-secondary">
                            <i class="fa-solid fa-chart-line me-2 text-warning"></i>
                            <span class="fw-semibold">Total Reports</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts Card -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="text-uppercase text-muted small fw-semibold">Alerts</h6>

                                <!-- Aligned badges with numbers -->
                                <div class="d-flex justify-content-start align-items-center text-center gap-3">
                                    <div>
                                        <span class="badge bg-secondary mb-1">Standard</span><br>
                                        <span
                                            class="fw-semibold fs-5 text-secondary"><?= $total_handovers['total_standard']; ?></span>
                                    </div>
                                    <div>
                                        <span class="badge bg-warning text-dark mb-1">High</span><br>
                                        <span
                                            class="fw-semibold fs-5 text-warning"><?= $total_handovers['total_high']; ?></span>
                                    </div>
                                    <div>
                                        <span class="badge bg-danger mb-1">Critical</span><br>
                                        <span
                                            class="fw-semibold fs-5 text-danger"><?= $total_handovers['total_critical']; ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action button -->
                            <a href=""
                                class="btn btn-danger rounded-circle d-flex justify-content-center align-items-center shadow-sm"
                                style="width:48px; height:48px;">
                                <i class="fa-solid fa-circle-exclamation text-white"></i>
                            </a>
                        </div>

                        <hr class="my-2">

                        <!-- <div class="d-flex align-items-center text-secondary">
              <i class="fa-solid fa-chart-line me-2 text-warning"></i>
              <span class="fw-semibold">Monthly Earnings</span>
            </div> -->
                    </div>
                </div>
            </div>
        </div> <!-- End row -->
    </div> <!-- End bg-style -->

    <ul class="nav nav-tabs" id="reportTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily" type="button"
                role="tab" aria-controls="daily" aria-selected="true">
                Shift Report
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="shift-tab" data-bs-toggle="tab" data-bs-target="#shift" type="button"
                role="tab" aria-controls="shift" aria-selected="false">
                Daily Report
            </button>
        </li>
    </ul>

    <div class="tab-content mt-3" id="reportTabsContent">
        <div class="tab-pane fade show active" id="daily" role="tabpanel" aria-labelledby="daily-tab">
            <div class="row">
                <div class="mb-3 col-2 " style="display: none;">
                    <label for="filterLevelSelect" class="form-label mb-0">
                        <small>Port of Registration</small>
                    </label>
                    <select id="filterLevelSelect" name="filterLevelSelect" class="form-select form-select-sm">
                        <option value="">Choose:</option>
                        <?php foreach($levels as $level): ?>
                        <option value="<?= $level['id'] ?>"><?= $level['level'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3 col-2" style="display: none;">
                    <label for="filterStatusSelect" class="form-label mb-0">
                        <small>Status</small>
                    </label>
                    <select id="filterStatusSelect" name="filterStatusSelect" class="form-select form-select-sm"
                        required>
                        <option value="">Choose:</option>
                        <?php foreach($hstatus as $status): ?>
                        <option value="<?= $status['id'] ?>"><?= $status['status'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col" style="display: none;">
                    <div class="col-2">
                        <button id="resetFiltersBtn" class="btn border btn-sm mt-4"><small><i
                                    class="fa-solid fa-arrow-rotate-right"></i> Reset Filters</small></button>
                    </div>
                </div>
                <div class="col-md-3">
                    <table id="allDateShiftDateTable" class="table table-hover table-bordered text-center">
                        <!-- <div class="mb-3">
              <input type="text" id="searchDateReport" class="form-control mb-3" placeholder="Search...">
            </div> -->
                        <thead>
                            <tr>
                                <th style="width: 10%;"> <input type="checkbox" id="selectAllToday"
                                        class="form-check-input" /></th>
                                <th style="width: ;">Date</th>
                                <th style="width: ;"></th>
                            </tr>
                        </thead>
                        <tbody id="shiftReportDate">
                        </tbody>
                    </table>
                </div>
                <div class="col-md-9">
                    <table id="shiftTable" class="table table-hover table-bordered text-center">
                        <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">Operators</th>
                                <th scope="col">Start Time</th>
                                <th scope="col">End Time</th>
                                <th scope="col">Summary</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody id="shiftReportData"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade border p-3" id="shift" role="tabpanel" aria-labelledby="shift-tab">
            <div class="row">
                <div class="col-3">
                    <div class="row g-2 mb-3">
                        <!-- Start Date -->
                        <div class="col-4">
                            <div class="form-group">
                                <label for="startDate"><small>Start Date</small></label>
                                <input type="date" class="form-control form-control-sm" name="startDate" id="startDate"
                                    required>
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-4">
                            <div class="form-group">
                                <label for="endDate"><small>End Date</small></label>
                                <input type="date" class="form-control form-control-sm" name="endDate" id="endDate"
                                    required>
                            </div>
                        </div>

                        <!-- First Button -->
                        <div class="col-2 d-flex align-items-end">
                            <button class="btn btn-sm btn-warning w-100" id="resetDateFiltersBtn" title="Reset Date">
                                <i class="fa-solid fa-rotate-right"></i>
                            </button>
                        </div>

                        <!-- Second Button -->
                        <div class="col-2 d-flex align-items-end">
                            <button class="btn btn-sm btn-success w-100" id="printDailyReport" title="Print Report">
                                <i class="fa-solid fa-print"></i>
                            </button>
                        </div>
                    </div>

                    <table id="dailyDateTable" class="table table-hover table-bordered text-center">
                        <thead>
                            <tr>
                                <th style="width: 10%;"> <input type="checkbox" id="selectAllToday"
                                        class="form-check-input" /></th>
                                <th style="width: ;">Date</th>
                                <th style="width: ;"></th>
                            </tr>
                        </thead>
                        <tbody id="dailyReportDate">
                        </tbody>
                    </table>
                </div>
                <div class="col-9">
                    <table id="dailyUserReportTable" class="table table-hover table-bordered text-center">

                        <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">OPERATORS</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody id="userData">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col">
                <table id="dailyReportTable" class="table table-hover table-bordered text-center">

                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">VESSEL NAME</th>
                            <th scope="col">MMSI/ID</th>
                            <th scope="col">Latitude</th>
                            <th scope="col">Longitude</th>
                            <th scope="col">Address/Port of Registration</th>
                            <th scope="col">Status/Activity</th>
                            <th scope="col">Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="dailyReportData">
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Edit Report Modal -->
        <div class="modal fade" id="editReportModal" tabindex="-1" aria-labelledby="editReportModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <!-- HEADER -->
                    <div class="modal-header bg-gradient bg-dark text-white py-3">
                        <h5 class="modal-title fw-semibold d-flex align-items-center gap-2 mb-0"
                            id="editReportModalLabel">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Shift Report
                        </h5>
                        <button type="button" class="btn border-0 bg-transparent p-0" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fa-solid fa-circle-xmark fa-lg text-danger"></i>
                        </button>
                    </div>

                    <!-- BODY -->
                    <div class="modal-body bg-light">
                        <form id="editShiftForm" class="p-2">
                            <input type="hidden" name="id" id="editReportId">

                            <!-- Operators -->
                            <div class="card border-0 shadow-sm rounded-3 mb-3">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3"><i
                                            class="fa-solid fa-users me-2"></i>Operators</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Operator 1</label>
                                            <input type="text" class="form-control" id="editOperatorOneName" readonly
                                                value="<?= htmlspecialchars($username) ?>">
                                            <input type="hidden" name="operator1" id="editOperatorOneId"
                                                value="<?= htmlspecialchars($user_id) ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Operator 2</label>
                                            <select name="operator2" id="editOperatorTwoId" class="form-select">
                                                <option value="">Choose...</option>
                                                <?php foreach ($users as $user): ?>
                                                <option value="<?= $user['id'] ?>"><?= $user['name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Date</label>
                                            <input type="date" class="form-control" name="inputdate" id="editInputDate"
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shift Duration -->
                            <div class="card border-0 shadow-sm rounded-3 mb-3">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-clock me-2"></i>Duration
                                        of Shift</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Start Time</label>
                                            <input type="time" name="start" id="editStartTime" class="form-control"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">End Time</label>
                                            <input type="time" name="end" id="editEndTime" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shift Period -->
                            <div class="card border-0 shadow-sm rounded-3 mb-3">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3"><i
                                            class="fa-solid fa-calendar-days me-2"></i>Shift Period</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Shift Type</label>
                                            <select name="shiftType" id="editShiftType" class="form-select">
                                                <option selected>Choose...</option>
                                                <option value="1">Day</option>
                                                <option value="2">Night</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Start Date</label>
                                            <input type="date" name="startDate" id="editStartDate" class="form-control"
                                                required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">End Date</label>
                                            <input type="date" name="endDate" id="editEndDate" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary -->
                            <div class="card border-0 shadow-sm rounded-3 mb-3">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3"><i
                                            class="fa-solid fa-file-lines me-2"></i>Shift Summary</h6>
                                    <textarea class="form-control" name="summary" id="editSummary" rows="3"
                                        placeholder="Enter summary..."></textarea>
                                </div>
                            </div>

                            <!-- Alert Table -->
                            <div class="card border-0 shadow-sm rounded-3 mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="fw-bold text-primary mb-0"><i
                                                class="fa-solid fa-triangle-exclamation me-2"></i>Alert Handovers</h6>
                                        <button type="button" class="btn btn-sm btn-primary" id="editAddRowBtn">
                                            <i class="fa-solid fa-plus me-1"></i>Add Row
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover align-middle text-center mb-0"
                                            id="editAlertTable">
                                            <thead class="table-light text-uppercase small fw-semibold">
                                                <tr>
                                                    <th style="width:25%;">Alert ID</th>
                                                    <th style="width:40%;">Description</th>
                                                    <th style="width:15%;">Level</th>
                                                    <th style="width:15%;">Status</th>
                                                    <th style="width:5%;">Action</th> <!-- Add this -->
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Totals -->
                            <div class="card border-0 shadow-sm rounded-3 mb-3">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-3"><i
                                            class="fa-solid fa-layer-group me-2"></i>Total Alert Handovers</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Critical</label>
                                            <input type="text" name="critical" id="editCritical"
                                                class="form-control text-danger fw-bold" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">High</label>
                                            <input type="text" name="high" id="editHigh"
                                                class="form-control text-warning fw-bold" readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Standard</label>
                                            <input type="text" name="standard" id="editStandard"
                                                class="form-control text-secondary fw-bold" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ACTIONS -->
                            <div class="text-end mt-4">
                                <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                                    <i class="fa-solid fa-xmark me-1"></i>Cancel
                                </button>
                                <button type="submit" class="btn btn-success px-4" id="editSaveChanges">
                                    <i class="fa-solid fa-floppy-disk me-1"></i>Save Changes
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

</main>