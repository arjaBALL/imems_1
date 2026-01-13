$(document).ready(function () {
	const searchInput = document.getElementById("searchVessels");
	const tableBody = document.getElementById("vesselData");

	searchInput.addEventListener("keyup", function () {
		const filter = this.value.toLowerCase();
		const rows = tableBody.getElementsByTagName("tr");
		let visibleCount = 0;

		for (let i = 0; i < rows.length; i++) {
			const rowText = rows[i].textContent.toLowerCase();
			if (rowText.includes(filter)) {
				rows[i].style.display = "";
				visibleCount++;
			} else {
				rows[i].style.display = "none";
			}
		}

		// Remove existing "No vessels found" row
		const noDataRow = document.getElementById("noVesselRow");
		if (noDataRow) {
			noDataRow.remove();
		}

		// If no rows visible, show "No vessels found"
		if (visibleCount === 0) {
			const tr = document.createElement("tr");
			tr.id = "noVesselRow";
			tr.innerHTML = `<td colspan="9">No vessels found</td>`;
			tableBody.appendChild(tr);
		}
	});

	let vesselsCache = [];
	loadVessels();

	$("#vesselForm").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: BASE_URL + "index.php/Api/save_vessels",
			type: "POST",
			data: $(this).serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "Vessel added successfully!");
					$("#vesselForm")[0].reset();
					$("#exampleModalToggle").modal("hide");
					loadVessels(); // Reload table and cache
				} else {
					showError("Error!", response.message || "Something went wrong!");
				}
			},
			error: function (xhr, status, error) {
				console.error("AJAX Error:", xhr.responseText);
				showError("AJAX Error!", "An error occurred while saving the vessel.");
			},
		});
	});

	function loadVessels() {
		$.ajax({
			url: BASE_URL + "index.php/Api/get_vessels",
			type: "GET",
			dataType: "json",
			success: function (response) {
				vesselsCache = response || [];
				renderVesselsTable(vesselsCache);
			},
			error: function (xhr, status, error) {
				console.error("Fetch Error:", xhr.responseText);
				$("#vesselData").html(
					'<tr><td colspan="7" class="text-center text-danger">Error fetching data</td></tr>'
				);
			},
		});
	}

	function renderVesselsTable(vessels) {
		let html = "";

		if (vessels.length > 0) {
			$.each(vessels, function (i, vessel) {
				// Highlight active vessels (deleted_at is NULL)
				const rowClass = vessel.deleted_at === null ? "highlight-row" : "";

				html += `
            <tr class="${rowClass}">
                <td>${i + 1}</td>
                <td>${vessel.VesselName || ""}</td>
                <td>${vessel.mmsi_no || ""}</td>
                <td>${vessel.Owner || ""}</td>
                <td>${vessel.ownerAddress || ""}</td>
                <td>${vessel.radio_callsign || ""}</td>
                <td>${vessel.RegistryNo || ""}</td>
                <td>${vessel.vesselStatus || ""}</td>
                <td>
                    <button class="btn btn-sm btn-primary editVessels" data-id="${
											vessel.vesselID
										}" title="Edit">
                        <i class="fa-solid fa-pen" style="color: #ffffff;"></i>
                    </button>
                    <button class="btn btn-sm btn-danger deleteVessels" data-id="${
											vessel.vesselID
										}" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>`;
			});
		} else {
			html =
				'<tr><td colspan="9" class="text-center">No vessels found</td></tr>';
		}

		$("#vesselData").html(html);
		setupTable("vessels", "searchVessels", [10, 25, 50, 100], 10);
	}

	$(document).on("click", ".editVessels", function () {
		const id = $(this).data("id");

		const vessels = vesselsCache.find((u) => u.vesselID == id);

		if (vessels) {
			// Populate edit form with cached data
			$("#editvesselsId").val(vessels.vesselID);
			$("#editvesselname").val(vessels.VesselName);
			$("#editmmsi").val(vessels.mmsi_no);
			$("#editvesselowner").val(vessels.Owner);
			$("#editaddress").val(vessels.ownerAddress);
			$("#editcallsign").val(vessels.radio_callsign);
			$("#editregnumber").val(vessels.RegistryNo);
			$("#editStatus").val(vessels.vesselStatus);

			// Show modal
			$("#editVesselsModal").modal("show");
		} else {
			showError("Error!", "Vessel not found in cache. Refreshing...");
			loadVessels();
		}
	});

	$("#editForm").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: BASE_URL + "index.php/Api/update_vessels",
			type: "POST",
			data: $(this).serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "Vessels updated successfully!");
					$("#editVesselsModal").modal("hide");
					loadVessels();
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

	$(document).on("click", ".deleteVessels", function () {
		const id = $(this).data("id");
		const vessel = vesselsCache.find((v) => v.vesselID == id);
		const vesselName = vessel ? vessel.VesselName : "this vessel";

		Swal.fire({
			title: "Are you sure?",
			text: `Do you want to delete ${vesselName}?`,
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Yes, delete it!",
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: BASE_URL + "index.php/Api/delete_vessel",
					type: "POST",
					data: { vesselID: id },
					dataType: "json",
					success: function (response) {
						if (response.status === "success") {
							showSuccess("Deleted!", "Vessel has been deleted.");
							loadVessels(); // Reload table and cache
						} else {
							showError(
								"Error!",
								response.message || "Failed to delete vessel!"
							);
						}
					},
					error: function (xhr, status, error) {
						console.error("Delete Error:", xhr.responseText);
						showError("Error!", "An error occurred while deleting the vessel.");
					},
				});
			}
		});
	});
});
