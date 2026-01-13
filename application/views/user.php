<main>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="dashboard"><i class="fa-solid fa-house"></i> Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Accounts</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-end my-3">
        <a class="btn btn-primary" data-bs-toggle="modal" href="#exampleModalToggle" role="button">New Operator</a>
    </div>
    <div class="row">
        <div class="mb-3 col-2">
            <label for="filterOfficeSelect" class="form-label mb-0">
                <small>Office:</small>
            </label>
            <select id="filterOfficeSelect" name="filterOfficeSelect" class="form-select form-select-sm" required>
                <option value="">Choose:</option>
                <?php foreach($offices as $office): ?>
                <option value="<?= $office['id'] ?>"><?= $office['office'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3 col-2">
            <label for="filterRoleSelect" class="form-label mb-0">
                <small>Role</small>
            </label>
            <select id="filterRoleSelect" name="filterRoleSelect" class="form-select form-select-sm" required>
                <option value="">Choose:</option>
                <?php foreach($roles as $role): ?>
                <option value="<?= $role['id'] ?>"><?= $role['role'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3 col-2">
            <label for="filterStatusSelect" class="form-label mb-0">
                <small>Status</small>
            </label>
            <select id="filterStatusSelect" name="filterStatusSelect" class="form-select form-select-sm" required>
                <option value="">Choose:</option>
                <?php foreach($statuses as $status): ?>
                <option value="<?= $status['id'] ?>"><?= $status['status'] ?></option>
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
    <table id="users" class="table table-hover table-bordered text-center">
        <div class="mb-3">
            <input type="text" id="searchUsers" class="form-control mb-3" placeholder="Search">
        </div>
        <thead>
            <tr>
                <th scope="col">Username</th>
                <th scope="col">Name</th>
                <th scope="col">Contact No.</th>
                <th scope="col">Office</th>
                <th scope="col">Role</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="userData">
        </tbody>
    </table>

    <!-- Modal -->
    <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <h5 class="modal-title">Add user</h5>
                    <button type="button" class=" p-0 border-0 bg-transparent" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="fa-solid fa-circle-xmark fa-lg" style="color: #ff0000;"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" id="userForm">
                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="lastName" class="form-control" required>
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="firstName" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" name="middleName" class="form-control" required>
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="userName" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Contact Number</label>
                            <div class="d-flex">
                                <select name="country_code" class="form-select w-25 me-2" required>
                                    <option value="+63">PH +63</option>
                                    <option value="+1">US +1</option>
                                    <option value="+81">JP +81</option>
                                </select>

                                <input type="text" name="contact_number" class="form-control"
                                    placeholder="Contact Number" pattern="[0-9]{10}" maxlength="10" required>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="form-group col-6">
                                <label class="form-label">Role</label>
                                <select name="role" id="roleSelect" class="form-control">
                                    <option selected disabled>Choose...</option>
                                    <?php foreach($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>"><?= $role['role'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-6">
                                <label class="form-label">Office</label>
                                <select name="office" id="officeSelect" class="form-select">
                                    <option selected disabled>Choose...</option>
                                    <?php foreach($offices as $office): ?>
                                    <option value="<?= $office['id'] ?>"><?= $office['office'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-6" hidden>
                                <label class="form-label">Status</label>
                                <select name="status" id="statusSelect" class="form-select">
                                    <option value="1" selected>Active</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col">
                            <label class="form-label">Password</label>
                            <input type="text" name="password" class="form-control" required>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="modal-title mb-0" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn border-0 bg-transparent p-0" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="fa-solid fa-circle-xmark fa-lg" style="color: #ff0000;"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" name="id" id="editUserId">

                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="lastName" id="editLastName" class="form-control" required>
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" name="firstName" id="editFirstName" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Middle Name</label>
                                <input type="text" name="middleName" id="editMiddleName" class="form-control">
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="userName" id="editUserName" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Contact Number</label>
                            <div class="d-flex">
                                <select name="country_code" id="editCountryCode" class="form-select w-25 me-2" required>
                                    <option value="+63">PH +63</option>
                                    <option value="+1">US +1</option>
                                    <option value="+81">JP +81</option>
                                </select>

                                <input type="text" name="contact_number" id="editContactNumber" class="form-control"
                                    placeholder="Contact Number" pattern="[0-9]{10}" maxlength="10" required>
                            </div>
                        </div>

                        <input type="hidden" name="status" value="1">
                        <input type="hidden" name="user_id" id="editUserId">


                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label class="form-label">Role</label>
                                <select name="role" id="editRoleSelect" class="form-select">
                                    <option selected disabled>Choose...</option>
                                    <?php foreach($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>"><?= $role['role'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group col-6">
                                <label class="form-label">Office</label>
                                <select name="office" id="editOfficeSelect" class="form-select">
                                    <option selected disabled>Choose...</option>
                                    <?php foreach($offices as $office): ?>
                                    <option value="<?= $office['id'] ?>"><?= $office['office'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col mb-2">
                            <label class="form-label">Status</label>
                            <select name="status" id="editStatusSelect" class="form-select">
                                <option value="">Choose:</option>
                                <?php foreach($statuses as $status): ?>
                                <option value="<?= $status['id'] ?>"><?= $status['status'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="editPassword" class="form-control"
                                placeholder="Leave blank to keep current password">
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