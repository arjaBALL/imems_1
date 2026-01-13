<main>
    <div class="d-flex justify-content-end my-3">
        <a class="btn btn-primary" data-bs-toggle="modal" href="#exampleModalToggle" role="button">Add Vessel</a>
    </div>

    <div class="row mb-3 d-flex justify-content-end">
        <div class="col-2"><input type="text" id="searchVessels" class="form-control mb-3"
                placeholder="Search vessels table..."></div>
    </div>


    <table id="vessels" class="table table-hover table-bordered text-center table-responsive">
        <thead>
            <tr>
                <th style="width: 3%"></th> <!-- index or checkbox -->
                <th style="width: 10%">Vessel Name</th>
                <th style="width: 10%">MMSI No.</th>
                <th style="width: 15%">Vessels Owner Name</th>
                <th style="width: 20%">Owner Address</th>
                <th style="width: 10%">Callsign</th>
                <th style="width: 12%">Registration Number</th>
                <th style="width: 10%">Vessel Status</th>
                <th style="width: 5%"></th> <!-- actions like Edit/Delete -->
            </tr>
        </thead>
        <tbody id="vesselData">
            <!-- rows go here -->
        </tbody>
    </table>


    <!-- Modal -->
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel">Add New Vessels</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Vessel Info Row -->
                    <form id="vesselForm">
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
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editVesselsModal" tabindex="-1" aria-labelledby="editVesselModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0" id="editVesselModalLabel">Edit Vessel</h5>
                    <button type="button" class="btn border-0 bg-transparent p-0" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="fa-solid fa-circle-xmark fa-lg" style="color: #ff0000;"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editvesselsId" name="vesselID">
                        <div class="col mb-2">
                            <div class="form-group">
                                <label class="form-label">Vessel Name</label>
                                <input type="text" id="editvesselname" name="editvesselname" class="form-control"
                                    required>
                            </div>
                        </div>

                        <div class="col mb-2">
                            <div class="form-group">
                                <label class="form-label">MMSI No. </label>
                                <input type="text" id="editmmsi" name="editmmsi" class="form-control" required>
                            </div>
                        </div>

                        <div class="col mb-2">
                            <div class="form-group">
                                <label class="form-label">Vessel Owner Name</label>
                                <input type="text" id="editvesselowner" name="editvesselowner" class="form-control"
                                    required>
                            </div>
                        </div>

                        <div class="col mb-2">
                            <div class="form-group">
                                <label class="form-label">Owner Address</label>
                                <input type="text" id="editaddress" name="editaddress" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Callsign</label>
                                    <input type="text" id="editcallsign" name="editcallsign" class="form-control"
                                        required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="form-label">Registration Number</label>
                                    <input type="text" id="editregnumber" name="editregnumber" class="form-control"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col mb-2">
                            <div class="form-group">
                                <label class="form-label">Vessel Status</label>
                                <input type="text" id="editStatus" name="editStatus" class="form-control" required>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
                </form>
            </div>

        </div>
    </div>
    </div>
</main>