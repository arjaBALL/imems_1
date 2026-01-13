$(document).ready(function () {
	// Cache for users data
	let usersCache = [];
	loadUsers();

	// Form submission for adding new user
	$("#userForm").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: BASE_URL + "index.php/Api/save_user",
			type: "POST",
			data: $(this).serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "User added successfully!");
					$("#userForm")[0].reset();
					$("#exampleModalToggle").modal("hide");
					loadUsers(); // Reload table and cache
				} else {
					showError("Error!", response.message || "Something went wrong!");
				}
			},
			error: function (xhr, status, error) {
				console.error("AJAX Error:", xhr.responseText);
				showError("AJAX Error!", "An error occurred while saving the user.");
			},
		});
	});

	// Load users function - fetches once and caches
	function loadUsers() {
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_users",
			type: "GET",
			dataType: "json",
			success: function (response) {
				usersCache = response || [];
				renderUsersTable(usersCache);
			},
			error: function (xhr, status, error) {
				console.error("Fetch Error:", xhr.responseText);
				$("#userData").html(
					'<tr><td colspan="7" class="text-center text-danger">Error fetching data</td></tr>'
				);
			},
		});
	}

	// Render users table
	function renderUsersTable(users) {
		const filterOfficeSelect = $("#filterOfficeSelect").val();
		const filterStatusSelect = $("#filterStatusSelect").val();
		const filterRoleSelect = $("#filterRoleSelect").val();

		let html = "";

		const filteredUsers = users.filter((user) => {
			if (filterOfficeSelect && user.office_id !== filterOfficeSelect)
				return false;
			if (filterStatusSelect && user.status_id !== filterStatusSelect)
				return false;
			if (filterRoleSelect && user.role_id !== filterRoleSelect) return false;
			return true;
		});

		if (filteredUsers.length > 0) {
			$.each(filteredUsers, function (i, user) {
				const rowClass =
					user.status && user.status.trim().toLowerCase() === "active"
						? "highlight-row"
						: "";

				html += `
        	<tr class="${rowClass}">
            <td>${user.username || ""}</td>
            <td>${user.name || ""}</td>
            <td>${user.c_number || ""}</td>
            <td>${user.office || ""}</td>
            <td>${user.role || ""}</td>
            <td>
                <button class="btn btn-sm btn-primary editUser" data-id="${
									user.id
								}" title="Edit">
                    <i class="fa-solid fa-user-pen" style="color: #ffffff;"></i>
                </button>
                <button class="btn btn-sm btn-danger deleteUser" data-id="${
									user.id
								}" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        </tr>`;
			});
		} else {
			html = '<tr><td colspan="7" class="text-center">No users found</td></tr>';
		}

		$("#userData").html(html);
		setupTable("users", "searchUsers", [10, 25, 50, 100], 10);
	}

	$(document).on("click", ".editUser", function () {
		const id = $(this).data("id");

		const user = usersCache.find((u) => u.id == id);

		if (user) {
			// Populate edit form with cached data
			$("#editUserId").val(user.id);
			$("#editFirstName").val(user.f_name);
			$("#editLastName").val(user.l_name);
			$("#editMiddleName").val(user.m_initial);
			$("#editUserName").val(user.username);
			$("#editRoleSelect").val(user.role_id);
			$("#editOfficeSelect").val(user.office_id);
			$("#editStatusSelect").val(user.status_id);

			// Split contact number into country code + local number
			let fullNumber = user.c_number || "";
			let countryCode = "+63"; // default
			let localNumber = fullNumber;

			if (fullNumber.startsWith("+")) {
				const match = fullNumber.match(/^(\+\d{1,3})(\d+)/);
				if (match) {
					countryCode = match[1]; // +63, +1, etc.
					localNumber = match[2]; // rest of number
				}
			}

			$("#editCountryCode").val(countryCode);
			$("#editContactNumber").val(localNumber);

			// Show modal
			$("#editUserModal").modal("show");
		} else {
			showError("Error!", "User not found in cache. Refreshing...");
			loadUsers();
		}
	});

	// Edit form submission
	$("#editForm").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: BASE_URL + "index.php/Api/update_user",
			type: "POST",
			data: $(this).serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "User updated successfully!");
					$("#editUserModal").modal("hide");
					loadUsers();
				} else {
					showError("Error!", response.message || "Failed to update user!");
				}
			},
			error: function (xhr, status, error) {
				console.error("Update Error:", xhr.responseText);
				showError("Error!", "An error occurred while updating the user.");
			},
		});
	});

	// Delete user handler
	$(document).on("click", ".deleteUser", function () {
		const id = $(this).data("id");
		const user = usersCache.find((u) => u.id == id);
		const userName = user ? user.name : "this user";

		Swal.fire({
			title: "Are you sure?",
			text: `Do you want to delete ${userName}?`,
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Yes, delete it!",
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: BASE_URL + "index.php/Api/delete_user",
					type: "POST",
					data: { id: id },
					dataType: "json",
					success: function (response) {
						if (response.status === "success") {
							showSuccess("Deleted!", "User has been deleted.");
							loadUsers(); // Reload table and cache
						} else {
							showError("Error!", response.message || "Failed to delete user!");
						}
					},
					error: function (xhr, status, error) {
						console.error("Delete Error:", xhr.responseText);
						showError("Error!", "An error occurred while deleting the user.");
					},
				});
			}
		});
	});

	$("#filterOfficeSelect, #filterStatusSelect, #filterRoleSelect").on(
		"change",
		function () {
			renderUsersTable(usersCache);
		}
	);

	$("#resetFiltersBtn").on("click", function () {
		$("#filterOfficeSelect")[0].selectedIndex = 0;
		$("#filterStatusSelect")[0].selectedIndex = 0;
		$("#filterRoleSelect")[0].selectedIndex = 0;

		renderUsersTable(usersCache);
	});

	$.ajax({
		url: BASE_URL + "index.php/Api/fetch_users",
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#userSelect");
			select.empty();
			select.append("<option selected disabled>Choose...</option>");

			$.each(data, function (index, item) {
				select.append(`<option value="${item.id}">${item.name}</option>`);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});
});
