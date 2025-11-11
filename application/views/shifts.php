<main class="container-fluid py-3">
  <form name="shiftForm" id="shiftForm">
   <div class="card-body card-bg p-3 rounded">
                  <!-- Operators -->
              <div class="card border-0 shadow-sm rounded-3 mb-3">
                <div class="card-body">
                  <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-users me-2"></i>Operators</h6>
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">Operator 1</label>
                      <input type="text" class="form-control" readonly value="<?= htmlspecialchars($username) ?>">
                      <input type="hidden" name="operator1" value="<?= htmlspecialchars($user_id) ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">Operator 2</label>
                      <select name="operator2" id="userSelect" class="form-select" required>
                        <option value="">Choose...</option>
                        <?php foreach ($users as $user): ?>
                          <option value="<?= $user['id'] ?>"><?= $user['name'] ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">Date</label>
                      <input type="date" class="form-control" name="date" id="editInputdate" required>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Shift Duration -->
              <div class="card border-0 shadow-sm rounded-3 mb-3">
                <div class="card-body">
                  <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-clock me-2"></i>Duration of Shift</h6>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">Start Time</label>
                      <input type="time" name="start" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-semibold">End Time</label>
                      <input type="time" name="end" class="form-control" required>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Shift Period -->
              <div class="card border-0 shadow-sm rounded-3 mb-3">
                <div class="card-body">
                  <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-calendar-days me-2"></i>Shift Period</h6>
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">Shift Type</label>
                      <select name="shiftType" class="form-select" required>
                        <option selected>Choose...</option>
                        <option value="1">Day</option>
                        <option value="2">Night</option>
                      </select>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">Start Date</label>
                      <input type="date" name="startDate" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">End Date</label>
                      <input type="date" name="endDate" class="form-control" required>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Summary -->
              <div class="card border-0 shadow-sm rounded-3 mb-3">
                <div class="card-body">
                  <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-file-lines me-2"></i>Shift Summary</h6>
                  <textarea class="form-control" name="summary" rows="3" placeholder="Enter summary..." required></textarea>
                </div>
              </div>

              <!-- Alert Table -->
              <div class="card border-0 shadow-sm rounded-3 mb-3">
             <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
              <button type="button" class="btn btn-primary" id="addRowBtn">Add Row</button>
            </div>
            <table class="table table-hover table-bordered text-center" id="alertTable">
              <thead class="table-light border-bottom fw-semibold text-uppercase small">
                <tr>
                  <th style="width: 25%;">Alert ID</th>
                  <th style="width: 45%;">Description</th>
                  <th style="width: 15%;">Level</th>
                  <th style="width: 15%;">Status</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
            <div class="fw-bold border-bottom mb-2 text-primary">Total Alert Handovers</div>
            <div class="row">
              <div class="col-4 mb-3">
                <label class="form-label">Critical</label>
                <input type="text" name="critical" class="form-control" readonly>
              </div>
              <div class="col-4 mb-3">
                <label class="form-label">High</label>
                <input type="text" name="high" class="form-control" readonly>
              </div>
              <div class="col-4 mb-3">
                <label class="form-label">Standard</label>
                <input type="text" name="standard" class="form-control" readonly>
              </div>
            </div>
          </div>
        </div>
              
              <!-- ACTIONS -->
              <div class="text-end mt-4">
                <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                  <i class="fa-solid fa-xmark me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success px-4">
                  <i class="fa-solid fa-floppy-disk me-1"></i>Save Changes
                </button>
              </div>
   </div>
  </form>
</main>
