$(document).ready(function () {
	$("#dailyReportData").html(
		'<tr><td colspan="10" class="text-center">No data available (Please click this button <i class="fa-solid fa-expand"></i> in the date)</td></tr>'
	);
	let reportCache = [];
	loadReport();
	loadShifttDate();

	$("#shiftForm").submit(function (e) {
		e.preventDefault();

		// Collect alerts from the table
		const alerts = [];
		$("#alertTable tbody tr").each(function () {
			const alert_id =
				$(this).find("td:eq(0) input").val() || $(this).find("td:eq(0)").text();
			const description =
				$(this).find("td:eq(1) input").val() || $(this).find("td:eq(1)").text();
			const level =
				$(this).find("td:eq(2) select").val() ||
				$(this).find("td:eq(2)").text();
			const status =
				$(this).find("td:eq(3) select").val() ||
				$(this).find("td:eq(3)").text();

			if (alert_id && description && level && status) {
				alerts.push({
					alert_id: alert_id,
					description: description,
					level: level,
					status: status,
				});
			}
		});

		// Add hidden input with alerts JSON
		if ($('input[name="alerts"]').length === 0) {
			$("<input>")
				.attr({
					type: "hidden",
					name: "alerts",
					value: JSON.stringify(alerts),
				})
				.appendTo("#shiftForm");
		} else {
			$('input[name="alerts"]').val(JSON.stringify(alerts));
		}

		// Submit via AJAX
		$.ajax({
			url: BASE_URL + "index.php/Api/save_daily_shift",
			type: "POST",
			data: $("#shiftForm").serialize(),
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", "Shift report added successfully!");
					$("#shiftForm")[0].reset();
					$("#alertTable tbody").empty();
					initAlertTable();
					loadReport();
				} else {
					showError("Error!", response.message || "Something went wrong!");
				}
			},
			error: function (xhr, status, error) {
				console.error("AJAX Error:", xhr.responseText);
				showError("AJAX Error!", "An error occurred while saving the shift.");
			},
		});
	});

	function loadReport() {
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_shift_reports",
			type: "GET",
			dataType: "json",
			success: function (response) {
				reportCache = response || [];
				renderReportTable(reportCache);
			},
			error: function (xhr) {
				console.error("Fetch Error:", xhr.responseText);
				$("#shiftReportData").html(
					'<tr><td colspan="9" class="text-center text-danger">Error fetching data</td></tr>'
				);
			},
		});
	}

	function renderReportTable(reports) {
		const filterLevel = $("#filterLevelSelect").val();
		const filterStatus = $("#filterStatusSelect").val();

		let filteredReports = reports.filter((r) => {
			let pass = true;
			if (filterLevel && r.port_id != filterLevel) pass = false;
			if (filterStatus && r.status_id != filterStatus) pass = false;
			return pass;
		});

		let html = "";

		if (filteredReports.length > 0) {
			$.each(filteredReports, function (i, report) {
				let actionButtons = "";
				let rowClass = "";

				// ✅ If DRAFT — show Submit, Edit, Delete
				if (report.status && report.status.toLowerCase() === "draft") {
					actionButtons = `
					<button class="btn btn-sm btn-success submitShiftReportBtn"
						data-id="${report.id}" title="Submit Report">
						<i class="fa-solid fa-paper-plane"></i>
					</button>
					<button class="btn btn-sm btn-primary editShiftReportBtn"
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
				}
				// ✅ If SUBMITTED — show Print PDF button
				else if (report.status && report.status.toLowerCase() === "submitted") {
					rowClass = "table-success";
					actionButtons = `
					<button class="btn btn-sm btn-warning printReportBtn"
							data-id="${report.id}"
							title="Print PDF">
						<i class="fa-solid fa-print"></i>
					</button>
				`;
				}

				html += `
				<tr class="${rowClass}">
					<td>${i + 1}</td>
					<td>${report.operators || ""}</td>
					<td>${report.start_time || ""}</td>
					<td>${report.end_time || ""}</td>
					<td>${report.summary || ""}</td>
					<td>${actionButtons}</td>
				</tr>
			`;
			});
		} else {
			html =
				'<tr><td colspan="9" class="text-center">No data available</td></tr>';
		}

		$("#shiftReportData").html(html);
		setupTable("shiftTable", "searchShiftReport", [10, 25, 50, 100], 10);
	}

	$("#filterLevelSelect, #filterStatusSelect").on("change", function () {
		renderReportTable(reportCache);
	});

	$("#resetFiltersBtn").on("click", function () {
		$("#filterLevelSelect").val("");
		$("#filterStatusSelect").val("");
		renderReportTable(reportCache);
	});

	$(document).on("click", ".editShiftReportBtn", function () {
		const reportId = $(this).data("id");
		const report = reportCache.find((r) => r.id == reportId);
		if (!report) return showError("Error!", "Report not found.");

		// Fill form fields
		$("#editReportId").val(report.id);
		$("#editOperatorTwoId").val(report.operator_id_two);
		$("#editInputDate").val(report.date);
		$("#editStartTime").val(report.start_time);
		$("#editEndTime").val(report.end_time);
		$("#editShiftType").val(report.shift_period_id);
		$("#editStartDate").val(report.start_date);
		$("#editEndDate").val(report.end_date);
		$("#editSummary").val(report.summary);

		// Fill handovers
		const tbody = $("#editAlertTable tbody");
		tbody.empty();

		if (report.alerts && report.alerts.length) {
			report.alerts.forEach((alert) => {
				// Convert to string for consistent comparison
				const levelStr = String(alert.level);
				const statusStr = String(alert.status);

				tbody.append(`
        <tr>
          <td><input type="text" name="alert_id[]" value="${
						alert.alert_id || ""
					}" class="form-control"></td>
          <td><input type="text" name="description[]" value="${
						alert.description || ""
					}" class="form-control"></td>
          <td>
            <select name="level[]" class="form-select">
              <option value="1" ${
								levelStr === "Critical" ? "selected" : ""
							}>Critical</option>
              <option value="2" ${
								levelStr === "High" ? "selected" : ""
							}>High</option>
              <option value="3" ${
								levelStr === "Standard" ? "selected" : ""
							}>Standard</option>
            </select>
          </td>
          <td>
            <select name="status[]" class="form-select">
              <option value="1" ${
								statusStr === "Open" ? "selected" : ""
							}>Open</option>
              <option value="0" ${
								statusStr === "Close" ? "selected" : ""
							}>Closed</option>
            </select>
          </td>
          <td>
            <button type="button" class="btn btn-sm btn-danger removeRowBtn"><i class="fa-solid fa-trash"></i></button>
            <input type="hidden" name="handover_id[]" value="${alert.id || ""}">
          </td>
        </tr>
      `);
			});
		}

		// Update totals after loading alerts
		updateEditAlertTotals();

		$("#editReportModal").modal("show");
	});

	$(document).on("click", ".printReportBtn", function () {
		const reportId = $(this).data("id");
		window.open(BASE_URL + "index.php/report/generate/" + reportId, "_blank");
	});

	// Add row - SINGLE event handler
	$(document).on("click", "#editAddRowBtn", function () {
		$("#editAlertTable tbody").append(`
    <tr>
      <td><input type="text" name="alert_id[]" class="form-control"></td>
      <td><input type="text" name="description[]" class="form-control"></td>
      <td>
        <select name="level[]" class="form-select">
          <option value="1">Critical</option>
          <option value="2">High</option>
          <option value="3">Standard</option>
        </select>
      </td>
      <td>
        <select name="status[]" class="form-select">
          <option value="1">Open</option>
          <option value="0">Closed</option>
        </select>
      </td>
      <td>
        <button type="button" class="btn btn-sm btn-danger removeRowBtn"><i class="fa-solid fa-trash"></i></button>
        <input type="hidden" name="handover_id[]" value="">
      </td>
    </tr>
  `);
		updateEditAlertTotals();
	});

	// Remove row
	$(document).on("click", ".removeRowBtn", function () {
		$(this).closest("tr").remove();
		updateEditAlertTotals();
	});

	// Update totals function
	function updateEditAlertTotals() {
		let critical = 0,
			high = 0,
			standard = 0;

		$("#editAlertTable tbody tr").each(function () {
			const level = $(this).find('select[name="level[]"]').val();
			if (level === "1") critical++;
			else if (level === "2") high++;
			else if (level === "3") standard++;
		});

		$("#editCritical").val(critical);
		$("#editHigh").val(high);
		$("#editStandard").val(standard);
	}

	// Update totals when level changes
	$(document).on(
		"change",
		'#editAlertTable select[name="level[]"]',
		function () {
			updateEditAlertTotals();
		}
	);

	// Handle edit form submission
	$("#editShiftForm").submit(function (e) {
		e.preventDefault();

		// Update totals one final time before submission
		updateEditAlertTotals();

		// Collect alerts from edit table
		const alerts = [];
		$("#editAlertTable tbody tr").each(function () {
			const alert_id = $(this).find("td:eq(0) input").val();
			const description = $(this).find("td:eq(1) input").val();
			const level = $(this).find("td:eq(2) select").val();
			const status = $(this).find("td:eq(3) select").val();

			if (alert_id && description && level && status) {
				alerts.push({
					alert_id: alert_id,
					description: description,
					level: level,
					status: status,
				});
			}
		});

		// Get the calculated totals
		const critical = $("#editCritical").val() || 0;
		const high = $("#editHigh").val() || 0;
		const standard = $("#editStandard").val() || 0;

		// Add alerts and totals to form data
		const formData =
			$(this).serialize() +
			"&alerts=" +
			encodeURIComponent(JSON.stringify(alerts)) +
			"&critical=" +
			encodeURIComponent(critical) +
			"&high=" +
			encodeURIComponent(high) +
			"&standard=" +
			encodeURIComponent(standard);

		$.ajax({
			url: BASE_URL + "index.php/Api/update_shift_report",
			type: "POST",
			data: formData,
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					showSuccess("Success!", response.message);
					$("#editReportModal").modal("hide");
					loadReport();
				} else {
					showError("Error!", response.message || "Failed to update report!");
				}
			},
			error: function (xhr) {
				console.error("Update Error:", xhr.responseText);
				showError("Error!", "An error occurred while updating the shift.");
			},
		});
	});

	$(document).on("click", ".submitShiftReportBtn", function () {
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
					url: BASE_URL + "index.php/Api/update_shift_status",
					type: "POST",
					data: { id: reportId, status: "submitted" },
					dataType: "json",
					success: function (response) {
						if (response.status === "success") {
							Swal.fire({
								icon: "success",
								title: "Submitted!",
								text: "Report has been successfully submitted.",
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

	$(document).on("click", ".deleteReportBtn", function () {
		const id = $(this).data("id");

		Swal.fire({
			title: "Delete Report?",
			text: "This action cannot be undone.",
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#d33",
			cancelButtonColor: "#3085d6",
			confirmButtonText: "Yes, delete it!",
			cancelButtonText: "Cancel",
		}).then((result) => {
			if (result.isConfirmed) {
				Swal.fire({
					title: "Deleting...",
					text: "Please wait a moment.",
					allowOutsideClick: false,
					didOpen: () => {
						Swal.showLoading();
					},
				});

				$.ajax({
					url: BASE_URL + "index.php/Api/delete_shift_report/" + id,
					type: "POST",
					dataType: "json",
					success: function (response) {
						if (response.status === "success") {
							Swal.fire({
								icon: "success",
								title: "Deleted!",
								text: response.message,
								timer: 1500,
								showConfirmButton: false,
							});
							$(`button[data-id="${id}"]`)
								.closest("tr")
								.fadeOut(300, function () {
									$(this).remove();
								});
						} else {
							Swal.fire({
								icon: "error",
								title: "Error!",
								text: response.message,
							});
						}
					},
					error: function () {
						Swal.fire({
							icon: "error",
							title: "Server Error",
							text: "Something went wrong while deleting the report.",
						});
					},
				});
			}
		});
	});

	function loadShifttDate() {
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_shift_report_date",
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
						<button class="btn btn-sm btn-info shiftReportBtn" 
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
				$("#shiftReportDate").html(html);
				setupTable(
					"allDateShiftDateTable",
					"searchDate",
					[10, 25, 50, 100],
					10
				);
			},
			error: function () {
				$("#dailyShifttDate").html(
					'<tr><td colspan="8" class="text-center">Failed to load data</td></tr>'
				);
			},
		});
	}

	$(document).on("click", ".shiftReportBtn", function () {
		const selectedDate = $(this).data("date");

		// Fetch reports again (or reuse if you already have them)
		$.ajax({
			url: BASE_URL + "index.php/Api/fetch_submitted_shift_report",
			method: "GET",
			data: { date: selectedDate }, // send selected date to API
			dataType: "json",
			success: function (reports) {
				renderReportTable(reports);
			},
			error: function () {
				$("#shiftReportData").html(
					'<tr><td colspan="10" class="text-center">Failed to load data</td></tr>'
				);
			},
		});
	});
});
