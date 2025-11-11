$(document).ready(function () {
	// Cache for users data
	let reportCache = [];
	loadReport();

	// Form submission for adding new user
	$("#reportForm").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: BASE_URL + "index.php/Api/save_daily_report",
			type: "POST",
			data: $(this).serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "Report added successfully!");
					$("#reportForm")[0].reset();
					$("#exampleModalToggle").modal("hide");
					loadReport(); // Reload table and cache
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

	function loadReport() {
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_daily_report",
			type: "GET",
			dataType: "json",
			success: function (response) {
				reportCache = response || [];
				renderReportTable(reportCache);
			},
			error: function (xhr, status, error) {
				console.error("Fetch Error:", xhr.responseText);
				$("#dailyReportData").html(
					'<tr><td colspan="7" class="text-center text-danger">Error fetching data</td></tr>'
				);
			},
		});
	}

	function renderReportTable(reports) {
		const filterActivity = $("#filterActivitySelect").val();
		const filterPort = $("#filterPortSelect").val();

		let html = "";

		const filteredReports = reports.filter((report) => {
			// Convert both to strings for comparison
			if (
				filterActivity &&
				String(report.activity_id) !== String(filterActivity)
			)
				return false;
			if (filterPort && report.port_of_registration !== filterPort)
				return false;
			return true;
		});

		if (filteredReports.length > 0) {
			$.each(filteredReports, function (i, report) {
				html += `
            <tr>
                <td>${i + 1}</td>
                <td>${report.vesselName || ""}</td>
                <td>${report.mmsi || ""}</td>
                <td>${report.latFormatted || ""}</td>
                <td>${report.longFormatted || ""}</td>
                <td>${report.port_of_registration || ""}</td>
                <td>${report.activity || ""}</td>
                <td>${report.remarks || ""}</td>
                <td>${report.date || ""}</td>
                <td>
                    <button class="btn btn-sm btn-primary editReportBtn" data-id="${
											report.id
										}" title="Edit">
                        <i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i>
                    </button>
                    <button class="btn btn-sm btn-danger deleteReportBtn" data-id="${
											report.id
										}" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
            `;
			});
		} else {
			html =
				'<tr><td colspan="10" class="text-center">No data available</td></tr>';
		}

		$("#dailyReportData").html(html);
	}

	// **FIX: Add event listeners for filter dropdowns**
	$("#filterActivitySelect, #filterPortSelect").on("change", function () {
		renderReportTable(reportCache);
	});

	// **FIX: Add event listener for reset filters button**
	$("#resetFiltersBtn").on("click", function () {
		$("#filterActivitySelect").val("");
		$("#filterPortSelect").val("");
		renderReportTable(reportCache);
	});

	// Edit report
	$(document).on("click", ".editReportBtn", function () {
		const reportId = $(this).data("id");

		// Find the report object from the cache
		const report = reportCache.find((r) => r.id == reportId);

		if (!report) {
			showError("Error!", "Report data not found.");
			return;
		}

		// Populate modal fields
		$("#editReportId").val(report.id);
		$("#editVesselsSelect").val(report.vessel_id);
		$("#editInputmmsi").val(report.mmsi);
		$("#editInputdate").val(report.date);

		// Latitude
		$("#editLatDegrees").val(report.latDegrees || "");
		$("#editLatMinutes").val(report.latMinutes || "");
		$("#editLatSeconds").val(report.latSeconds || "");

		// Longitude
		$("#editLongDegrees").val(report.longDegrees || "");
		$("#editLongMinutes").val(report.longMinutes || "");
		$("#editLongSeconds").val(report.longSeconds || "");

		// Other fields
		$("#editPortRegistration").val(report.port_of_registration || "");
		$("#editActivitySelect").val(report.activity_id || "");
		$("#editRemarks").val(report.remarks || "");

		// Show the modal
		$("#editReportModal").modal("show");
	});

	$("#editReportForm").submit(function (e) {
		e.preventDefault();

		$.ajax({
			url: BASE_URL + "index.php/Api/update_report",
			type: "POST",
			data: $(this).serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "Report updated successfully!");
					$("#editReportModal").modal("hide");
					loadReport();
				} else {
					showError("Error!", response.message || "Failed to update report!");
				}
			},
			error: function (xhr, status, error) {
				console.error("Update Error:", xhr.responseText);
				showError("Error!", "An error occurred while updating the report.");
			},
		});
	});

	// Delete report
	$(document).on("click", ".deleteReportBtn", function () {
		const reportId = $(this).data("id");
		const report = reportCache.find((r) => r.id == reportId);
		const reportName = report ? report.vesselName : "this report";

		Swal.fire({
			title: "Are you sure?",
			text: `Do you want to delete ${reportName}?`,
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Yes, delete it!",
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: BASE_URL + "index.php/Api/delete_report",
					type: "POST",
					data: { id: reportId },
					dataType: "json",
					success: function (response) {
						if (response.status === "success") {
							showSuccess("Deleted!", "Report has been deleted.");
							loadReport(); // Reload table and cache
						} else {
							showError(
								"Error!",
								response.message || "Failed to delete report!"
							);
						}
					},
					error: function (xhr, status, error) {
						console.error("Delete Error:", xhr.responseText);
						showError("Error!", "An error occurred while deleting the report.");
					},
				});
			}
		});
	});
});
