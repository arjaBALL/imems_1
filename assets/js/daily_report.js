$(document).ready(function () {
	$("#dailyReportData").html(
		'<tr><td colspan="10" class="text-center">No data available (Please click this button <i class="fa-solid fa-expand"></i> in the date)</td></tr>'
	);
	$(document).on("change", "#vesselsSelect", function () {
		const mmsi = $(this).find(":selected").data("mmsi"); // get data-mmsi from selected option
		$("#inputmmsi").val(mmsi || "");
	});

	// Cache for users data
	let reportCache = [];
	loadReport();
	loadTodayReports();
	loadReportDate();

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
					loadReport();
					loadTodayReports();
					loadReportDate();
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
				// renderReportDailyTable(reportCache);
			},
			error: function (xhr, status, error) {
				console.error("Fetch Error:", xhr.responseText);
				$("#dailyReportData").html(
					'<tr><td colspan="7" class="text-center text-danger">Error fetching data</td></tr>'
				);
			},
		});
	}

	function loadTodayReports() {
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_daily_report_today",
			method: "GET",
			dataType: "json",
			success: function (response) {
				reportCache = response || [];
				renderTodayReportTable(reportCache);
			},
			error: function () {
				$("#todayReportData").html(
					'<tr><td colspan="10" class="text-center">Failed to load data</td></tr>'
				);
			},
		});
	}

	$(document).on("click", ".dailyReportBtn", function () {
		const selectedDate = $(this).data("date");

		// Fetch reports again (or reuse if you already have them)
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_submitted_daily_report",
			method: "GET",
			data: { date: selectedDate }, // send selected date to API
			dataType: "json",
			success: function (reports) {
				renderReportDailyTable(reports);
			},
			error: function () {
				$("#dailyReportData").html(
					'<tr><td colspan="10" class="text-center">Failed to load data</td></tr>'
				);
			},
		});
	});

	$(document).on("click", "#printDailyReport", function () {
		let selectedDates = [];

		$(".checkRowToday:checked").each(function () {
			selectedDates.push($(this).val());
		});

		if (selectedDates.length === 0) {
			Swal.fire({
				icon: "warning",
				title: "No report selected",
				text: "Please select at least one report to print.",
			});
			return;
		}

		const dateParams = selectedDates.join(",");

		if (selectedDates.length === 1) {
			// Only one date selected → use Daily_report controller
			window.open(
				BASE_URL + "index.php/daily_report/generate/?dates=" + dateParams,
				"_blank"
			);
		} else {
			// More than one date selected → use All_daily_report controller
			window.open(
				BASE_URL + "index.php/all_daily_report/generate/?dates=" + dateParams,
				"_blank"
			);
		}
	});

	function loadReportDate() {
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_daily_report_date",
			method: "GET",
			dataType: "json",
			success: function (reports) {
				let html = "";
				if (reports.length > 0) {
					reports.forEach((report, i) => {
						html += `<tr>
                      <td><input type="checkbox" class="form-check-input checkRowToday" value="${
												report.date
											}"></td>
						<td>${report.date || ""}</td>
						<td>
						<button class="btn btn-sm btn-info dailyReportBtn" 
								data-date="${report.date}" 
								title="Daily Report">
							<i class="fa-solid fa-expand"></i>
						</button>
						</td>
                    </tr>`;
					});
				} else {
					html =
						'<tr><td colspan="8" class="text-center">No data available</td></tr>';
				}
				$("#dailyReportDate").html(html);
				// setupTable("dailyReportDate", "searchDailyDate", [10, 25, 50, 100], 10);
			},
			error: function () {
				$("#dailyReportDate").html(
					'<tr><td colspan="8" class="text-center">Failed to load data</td></tr>'
				);
			},
		});
	}

	function renderReportTable(reports) {
		const filterActivity = $("#filterActivitySelect").val();
		const filterPort = $("#filterPortSelect").val();

		let html = "";

		const filteredReports = reports.filter((report) => {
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
				let actionButtons = "";
				let rowClass = "";

				// ✅ Move logic INSIDE the loop
				if (
					report.status === null ||
					report.status === "" ||
					report.status.toLowerCase() === "draft"
				) {
					actionButtons = `
                    <button class="btn btn-sm btn-success submitReportBtn"
                        data-id="${report.id}" title="Submit Report">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                    <button class="btn btn-sm btn-primary editReportBtn"
                        data-id="${report.id}"
                        data-bs-toggle="modal"
                        data-bs-target="#editReportModal"
                        title="Edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger deleteReportBtn"
                        data-id="${report.id}" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                `;
				} else if (
					report.status &&
					report.status.toLowerCase() === "submitted"
				) {
					rowClass = "table-success";
					// 	actionButtons = `
					//     <button class="btn btn-sm btn-warning printReportBtn"
					//         data-id="${report.id}" title="Print PDF">
					//         <i class="fa-solid fa-print"></i>
					//     </button>
					// `;
				}

				html += `
                <tr class="${rowClass}">
                    <td>${i + 1}</td>
                    <td>${report.vesselName || ""}</td>
                    <td>${report.mmsi || ""}</td>
                    <td>${report.latFormatted || ""}</td>
                    <td>${report.longFormatted || ""}</td>
                    <td>${report.port_of_registration || ""}</td>
                    <td>${report.activity || ""}</td>
                    <td>${report.remarks || ""}</td>
                    <td>${report.date || ""}</td>
                    <td>${actionButtons}</td>
                </tr>
            `;
			});
		} else {
			html =
				'<tr><td colspan="10" class="text-center">No data available</td></tr>';
		}

		$("#ReportData").html(html);
		setupTable("ReportTable", "searchReport", [10, 25, 50, 100], 10);
	}

	function renderReportDailyTable(reports) {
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
            </tr>
            `;
			});
		} else {
			html =
				'<tr><td colspan="10" class="text-center">No data available</td></tr>';
		}

		$("#dailyReportData").html(html);
		setupTable("dailyReportTable", [10, 25, 50, 100], 10);
	}

	function renderTodayReportTable(reports) {
		let html = "";

		if (reports.length > 0) {
			$.each(reports, function (i, report) {
				let rowClass = "";
				let actionButtons = "";
				let checkbox = `<input type="checkbox" class="form-check-input checkRowToday" value="${report.id}">`;

				if (
					report.status === null ||
					report.status === "" ||
					report.status.toLowerCase() === "draft"
				) {
					actionButtons = `<button class="btn btn-sm btn-success submitReportBtn"
                        data-id="${report.id}" title="Submit Report">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                    <button class="btn btn-sm btn-primary editReportBtn"
                        data-id="${report.id}"
                        data-bs-toggle="modal"
                        data-bs-target="#editReportModal"
                        title="Edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger deleteReportBtn"
                        data-id="${report.id}" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>`;
				} else if (
					report.status &&
					report.status.toLowerCase() === "submitted"
				) {
					rowClass = "table-success";
					actionButtons = `
					    <button class="btn btn-sm btn-warning mapLocationBtn" title="Print PDF">
					        <i class="fa-solid fa-map-location-dot"></i>
					    </button>
					`;
					checkbox = "";
				}

				html += `
            <tr class="${rowClass}">
                <td>${checkbox}</td>
                <td>${report.vesselName || ""}</td>
                <td>${report.mmsi || ""}</td>
                <td>${report.latFormatted || ""}</td>
                <td>${report.longFormatted || ""}</td>
                <td>${report.port_of_registration || ""}</td>
                <td>${report.activity || ""}</td>
                <td>${report.remarks || ""}</td>
                <td>${actionButtons}</td>
            </tr>
            `;
			});
		} else {
			html =
				'<tr><td colspan="10" class="text-center">No data available</td></tr>';
		}

		$("#todayReportData").html(html);
		setupTable("dailyReportTable", "searchDaily", [10, 25, 50, 100], 10);
	}

	// **FIX: Add event listeners for filter dropdowns**
	$("#filterActivitySelect, #filterPortSelect").on("change", function () {
		renderReportTable(reportCache);
	});

	// **FIX: Add event listener for reset filters button**
	$("#resetFiltersBtn").on("click", function () {
		$("#filterActivitySelect").val("");
		$("#filterPortSelect").val("");
		$("#startDate").val("");
		$("#endDate").val("");
		renderReportTable(reportCache);
	});

	$("#resetDateFiltersBtn").on("click", function () {
		$("#startDate").val("");
		$("#endDate").val("");
		$("#selectAllToday").prop("checked", false);
		loadReportDate(reportCache);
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

	$(document).on("click", ".submitReportBtn", function () {
		const reportId = $(this).data("id");

		Swal.fire({
			title: "Submit this report?",
			text: "Are you sure you want to mark this report as submitted?",
			icon: "question",
			showCancelButton: true,
			confirmButtonText: "Yes, submit it!",
			cancelButtonText: "Cancel",
			confirmButtonColor: "#198754", // Bootstrap success green
			cancelButtonColor: "#6c757d", // Bootstrap gray
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: BASE_URL + "index.php/Api/update_daily_status",
					type: "POST",
					data: { id: reportId, status: "submitted" },
					dataType: "json",
					success: function (response) {
						if (response.status === "success") {
							Swal.fire({
								icon: "success",
								title: "Submitted!",
								text: "Daily report has been successfully submitted.",
								timer: 2000,
								showConfirmButton: false,
							});
							loadReport(); // ✅ auto refresh the table
						} else {
							Swal.fire({
								icon: "error",
								title: "Error!",
								text: response.message || "Something went wrong.",
							});
						}
					},
					error: function (xhr) {
						console.error(xhr.responseText);
						Swal.fire("Error!", "Failed to connect to the server.", "error");
					},
				});
			}
		});
	});

	$(document).on("change", "#selectAllToday", function () {
		const isChecked = $(this).is(":checked");

		// If there's a date value, reset dates
		if ($("#startDate").val() || $("#endDate").val()) {
			$("#startDate, #endDate").val(""); // clear dates
		}

		// Toggle checkboxes
		$(".checkRowToday").not(":disabled").prop("checked", isChecked);
	});

	// Update Select All checkbox based on individual row selections
	$(document).on("change", ".checkRowToday", function () {
		const allSelectable = $(".checkRowToday").not(":disabled").length;
		const checkedSelectable = $(".checkRowToday:checked").not(
			":disabled"
		).length;

		$("#selectAllToday").prop("checked", checkedSelectable === allSelectable);
	});

	$(document).on("click", "#submitAllTodayBtn", function () {
		const selectedIds = $(".checkRowToday:checked")
			.map(function () {
				return $(this).val();
			})
			.get();

		if (selectedIds.length === 0) {
			Swal.fire({
				icon: "warning",
				title: "No Reports Selected",
				text: "Please select at least one report to submit.",
			});
			return;
		}

		Swal.fire({
			title: "Submit Selected Reports?",
			text: "This will mark all selected reports as submitted.",
			icon: "question",
			showCancelButton: true,
			confirmButtonColor: "#28a745",
			cancelButtonColor: "#6c757d",
			confirmButtonText: "Yes, submit them!",
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: BASE_URL + "index.php/Api/submit_all_reports",
					method: "POST",
					data: { ids: selectedIds },
					success: function (response) {
						Swal.fire({
							icon: "success",
							title: "Submitted!",
							text: "Selected reports have been successfully submitted.",
							timer: 1500,
							showConfirmButton: false,
						});

						// Optional: refresh your table
						loadTodayReports();
					},
					error: function (xhr, status, error) {
						Swal.fire({
							icon: "error",
							title: "Error",
							text: "Something went wrong while updating the reports.",
						});
						console.error("Error updating reports:", error);
					},
				});
			}
		});
	});

	$("#startDate, #endDate").on("change", function () {
		const startDate = new Date($("#startDate").val());
		const endDate = new Date($("#endDate").val());

		// Only proceed if both dates are selected
		if (!startDate || !endDate) return;

		// Loop through each checkbox row
		$(".checkRowToday").each(function () {
			const rowDate = new Date(
				$(this).closest("tr").find("td:nth-child(2)").text()
			);
			if (rowDate >= startDate && rowDate <= endDate) {
				$(this).prop("checked", true);
			} else {
				$(this).prop("checked", false);
			}
		});
	});

	$(document).on("click", ".mapLocationBtn", function () {
		Swal.fire({
			icon: "info",
			title: "Not Available",
			text: "This feature is not available now.",
			confirmButtonColor: "#3085d6",
		});
	});
});
