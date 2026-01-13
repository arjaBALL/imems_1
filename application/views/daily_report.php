<main>
    <div class="d-flex justify-content-end my-3">
        <a class="btn btn-primary" data-bs-toggle="modal" href="#exampleModalToggle" role="button">New Report</a>
    </div>

    <ul class="nav nav-tabs" id="reportTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="today-tab" data-bs-toggle="tab" data-bs-target="#today" type="button"
                role="tab" aria-controls="today" aria-selected="true">
                Today
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab"
                aria-controls="all" aria-selected="false">
                All
            </button>
        </li>
    </ul>

    <div class="tab-content mt-3" id="reportTabsContent">
        <!-- Today Tab -->
        <div class="tab-pane fade show active" id="today" role="tabpanel" aria-labelledby="today-tab">
            <!-- <div class="mb-3">
                <input type="text" id="searchDaily" class="form-control" placeholder="Search vessels table...">
            </div> -->
            <table id="dailyReportTable" class="table table-hover table-bordered text-center">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="selectAllToday" class="form-check-input">
                        </th>
                        <th>Vessel Name</th>
                        <th>MMSI/ID</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Port</th>
                        <th>Activity</th>
                        <th>Remarks</th>
                        <th><button class="btn btn-sm btn-success submitReportBtn" id="submitAllTodayBtn"
                                title="Submit Report">
                                <i class="fa-solid fa-paper-plane"></i> Submit All
                            </button></th>
                    </tr>
                </thead>
                <tbody id="todayReportData">
                    <!-- JS will populate today's reports -->
                </tbody>
            </table>
        </div>

        <!-- All Tab -->
        <div class="tab-pane fade" id="all" role="tabpanel" aria-labelledby="all-tab">
            <div class="row">
                <!-- Filter controls -->
                <div class="mb-3 col-2">
                    <label for="filterActivitySelect" class="form-label mb-0">
                        <small>Activity</small>
                    </label>
                    <select id="filterActivitySelect" name="filterActivitySelect" class="form-select form-select-sm">
                        <option value="">Choose:</option>
                        <?php foreach($activities as $activity): ?>
                        <option value="<?= $activity['id'] ?>"><?= $activity['activity'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3 col-2">
                    <label for="filterPortSelect" class="form-label mb-0">
                        <small>Port of Registration</small>
                    </label>
                    <select id="filterPortSelect" name="filterPortSelect" class="form-select form-select-sm">
                        <option value="">Choose:</option>
                        <?php foreach($daily_reports as $report): ?>
                        <option value="<?= $report ?>"><?= $report ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col">
                    <div class="col-2">
                        <button id="resetFiltersBtn" class="btn border btn-sm mt-4"><small><i
                                    class="fa-solid fa-arrow-rotate-right"></i> Reset Filters</small></button>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <input type="text" id="searchReport" class="form-control" placeholder="Search">
            </div>
            <table id="ReportTable" class="table table-hover table-bordered text-center">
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
                        <th scope="col">Date</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody id="ReportData">
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel">Create Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Vessel Info Row -->
                    <form action="" id="reportForm">
                        <div class="row mb-3">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="form-label">Vessel Name</label>
                                    <select name="vessels" id="vesselsSelect" class="form-select">
                                        <option value="">Choose:</option>
                                        <?php foreach($vessels as $vessel): ?>
                                        <option value="<?= $vessel['vesselID'] ?>"
                                            data-mmsi="<?= $vessel['mmsi_no'] ?>">
                                            <?= $vessel['VesselName'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="inputmmsi">MMSI/ID</label>
                                    <input type="text" class="form-control" name="inputmmsi" id="inputmmsi"
                                        placeholder="MMSI" readonly>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="inputdate">Date</label>
                                    <input type="date" class="form-control" name="inputdate" id="inputdate">
                                </div>
                            </div>
                        </div>

                        <!-- Geographic Coordinates -->
                        <div class="fs-5 my-3">Geographic Coordinates</div>
                        <div class="row mb-3">
                            <div class="col-6">
                                Latitude
                                <div class="d-flex gap-3 border p-3 rounded">
                                    <div class="form-group">
                                        <label for="latDegrees">Degrees</label>
                                        <input type="text" class="form-control" name="latDegrees" id="latDegrees"
                                            placeholder="Degrees" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="latMinutes">Minutes</label>
                                        <input type="text" class="form-control" name="latMinutes" id="latMinutes"
                                            placeholder="Minutes" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="latSeconds">Seconds</label>
                                        <input type="text" class="form-control" name="latSeconds" id="latSeconds"
                                            placeholder="Seconds" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6">
                                Longitude
                                <div class="d-flex gap-3 border p-3 rounded">
                                    <div class="form-group">
                                        <label for="longDegrees">Degrees</label>
                                        <input type="text" class="form-control" name="longDegrees" id="longDegrees"
                                            placeholder="Degrees" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="longMinutes">Minutes</label>
                                        <input type="text" class="form-control" name="longMinutes" id="longMinutes"
                                            placeholder="Minutes" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="longSeconds">Seconds</label>
                                        <input type="text" class="form-control" name="longSeconds" id="longSeconds"
                                            placeholder="Seconds" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Other Info Row -->
                        <div class="row mb-3">
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="portRegistration">Port of Registration</label>
                                    <input type="text" class="form-control" name="portRegistration"
                                        id="portRegistration" placeholder="Port of Registration" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label for="activity">Status/Activity</label>
                                    <select name="activity" id="activitySelect" class="form-control">
                                        <option value="">Choose:</option>
                                        <?php foreach($activities as $activity): ?>
                                        <option value="<?= $activity['id'] ?>"><?= $activity['activity'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="remarks">Remarks</label>
                                    <textarea class="form-control" name="remarks" id="remarks"
                                        placeholder="Enter remarks" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!--Edit-->
    <div class="modal fade" id="editReportModal" tabindex="-1" aria-labelledby="editReportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0" id="editReportModalLabel">Edit Report</h5>
                    <button type="button" class="btn border-0 bg-transparent p-0" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="fa-solid fa-circle-xmark fa-lg" style="color: #ff0000;"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editReportForm">
                        <input type="hidden" name="id" id="editReportId">

                        <!-- Vessel Info Row -->
                        <div class="row mb-3">
                            <div class="col-4">
                                <div class="form-group">
                                    <label class="form-label">Vessel Name</label>
                                    <select name="vessels" id="editVesselsSelect" class="form-select" required>
                                        <option selected>Choose...</option>
                                        <?php foreach($vessels as $vessel): ?>
                                        <option value="<?= $vessel['vesselID'] ?>"
                                            data-mmsi="<?= $vessel['mmsi_no'] ?>">
                                            <?= $vessel['VesselName'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="editInputmmsi">MMSI/ID</label>
                                    <input type="text" class="form-control" name="inputmmsi" id="editInputmmsi"
                                        placeholder="MMSI" readonly>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="editInputdate">Date</label>
                                    <input type="date" class="form-control" name="inputdate" id="editInputdate"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Geographic Coordinates -->
                        <div class="fs-5 my-3">Geographic Coordinates</div>
                        <div class="row mb-3">
                            <div class="col-6">
                                Latitude
                                <div class="d-flex gap-3 border p-3 rounded">
                                    <div class="form-group">
                                        <label for="editLatDegrees">Degrees</label>
                                        <input type="text" class="form-control" name="latDegrees" id="editLatDegrees"
                                            placeholder="Degrees" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="editLatMinutes">Minutes</label>
                                        <input type="text" class="form-control" name="latMinutes" id="editLatMinutes"
                                            placeholder="Minutes" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="editLatSeconds">Seconds</label>
                                        <input type="text" class="form-control" name="latSeconds" id="editLatSeconds"
                                            placeholder="Seconds" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                Longitude
                                <div class="d-flex gap-3 border p-3 rounded">
                                    <div class="form-group">
                                        <label for="editLongDegrees">Degrees</label>
                                        <input type="text" class="form-control" name="longDegrees" id="editLongDegrees"
                                            placeholder="Degrees" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="editLongMinutes">Minutes</label>
                                        <input type="text" class="form-control" name="longMinutes" id="editLongMinutes"
                                            placeholder="Minutes" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="editLongSeconds">Seconds</label>
                                        <input type="text" class="form-control" name="longSeconds" id="editLongSeconds"
                                            placeholder="Seconds" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Other Info Row -->
                        <div class="row mb-3">
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="editPortRegistration">Port of Registration</label>
                                    <input type="text" class="form-control" name="portRegistration"
                                        id="editPortRegistration" placeholder="Port of Registration" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label for="editActivitySelect">Status/Activity</label>
                                    <select name="activity" id="editActivitySelect" class="form-control" required>
                                        <option selected>Choose...</option>
                                        <?php foreach($activities as $activity): ?>
                                        <option value="<?= $activity['id'] ?>"><?= $activity['activity'] ?></option>
                                        <?php endforeach; ?>
                                        <option>...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="editRemarks">Remarks</label>
                                    <textarea class="form-control" name="remarks" id="editRemarks"
                                        placeholder="Enter remarks" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>