<main>
  <div class="d-flex justify-content-end my-3">
    <a class="btn btn-primary" data-bs-toggle="modal" href="#exampleModalToggle" role="button">New Report</a>
  </div>

  <table id="vessels" class="table table-hover table-bordered text-center table-responsive">
    <thead>
      <tr>
        <th scope="col"></th>
        <th scope="col">Vessel Name</th>
        <th scope="col">MMSI No.</th>
        <th scope="col">Vessels Owner Name</th>
        <th scope="col">Owner Address</th>
        <th scope="col">Callsign</th>
        <th scope="col">Registration Number</th>
        <th scope="col">Vessel Status</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody id="vesselData">
      
    </tbody>
  </table>

  <!-- Modal -->
  <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalToggleLabel">Add New Vessels</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <!-- Vessel Info Row -->
           <div class="col mb-2">
              <div class="form-group">
                    <label class="form-label">Vessel Name</label>
                    <input type="text" name="vesselname" class="form-control" required>
              </div>
            </div>
            <div class="col mb-2">
              <div class="form-group">
                <label class="form-label">MMSI No. </label>
                <input type="text" name="mmsi" class="form-control" required>
              </div>
            </div>
            <div class="col mb-2">
              <div class="form-group">
                <label class="form-label">Vessel Owner Name</label>
                <input type="text" name="vesselowner" class="form-control" required>
              </div>
            </div>

            <div class="col mb-2">
                <div class="form-group">
                    <label class="form-label">Owner Address</label>
                    <input type="text" name="address" class="form-control" required>
                </div>
            </div>
            <div class="col mb-2">
                <div class="form-group">
                    <label class="form-label">Owner Cellphone Number</label>
                    <input type="text" name="cellphone" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <div class="form-group">
                        <label class="form-label">Callsign</label>
                        <input type="text" name="callsign" class="form-control" required>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label class="form-label">Registration Number</label>
                        <input type="text" name="regnumber" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </div>
    </div>
  </div>
</main>
        