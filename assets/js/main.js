// $(document).ready(function () {
// 	// Attach search to vessels table
// 	setupTableSearch("#searchVessels", "#vessels");

// 	// Attach search to users table
// 	setupTableSearch("#searchUsers", "#users");
// });

// function setupTableSearch(searchInputSelector, tableSelector) {
// 	$(searchInputSelector).on("keyup", function () {
// 		const query = $(this).val().toLowerCase();

// 		$(`${tableSelector} tbody tr`).each(function () {
// 			const rowText = $(this).text().toLowerCase();
// 			$(this).toggle(rowText.indexOf(query) > -1);
// 		});
// 	});
// }

document.addEventListener("DOMContentLoaded", () => {
	const toggleBtn = document.getElementById("toggleSidebar");
	const sidebar = document.getElementById("sidebar");

	if (toggleBtn && sidebar) {
		toggleBtn.addEventListener("click", () => {
			sidebar.classList.toggle("minimized");
		});
	}

	// Dropdown positioning
	sidebar?.querySelectorAll(".dropdown").forEach((drop) => {
		const toggle = drop.querySelector(".dropdown-toggle");
		const menu = drop.querySelector(".dropdown-menu");

		if (toggle && menu) {
			toggle.addEventListener("mouseenter", () => {
				if (sidebar.classList.contains("minimized")) {
					const rect = toggle.getBoundingClientRect();
					menu.style.top = `${rect.top}px`;
					menu.style.left = `${rect.right}px`;
				} else {
					menu.style.top = "";
					menu.style.left = "";
				}
			});
		}
	});

	initAlertTable(); // run once on initial page load
	// initSidebarLinks(); // handle dynamic view loading

	// Initialize the default loaded module (user)
	if (typeof modules !== "undefined" && modules.user?.init) {
		modules.user.init();
	}
});

function initAlertTable() {
	const tableBody = document.querySelector("#alertTable tbody");
	const addRowBtn = document.getElementById("addRowBtn");

	if (!tableBody || !addRowBtn) return;

	const newAddRowBtn = addRowBtn.cloneNode(true);
	addRowBtn.parentNode.replaceChild(newAddRowBtn, addRowBtn);

	let levels = [];
	let statuses = [];

	// Fetch levels
	function fetchLevels() {
		return $.ajax({
			url: BASE_URL + "index.php/Api/get_level",
			method: "GET",
			dataType: "json",
			success: function (data) {
				levels = data; // store for later use
			},
			error: function (xhr, status, error) {
				console.error("Error fetching levels:", error);
				console.log(xhr.responseText);
			},
		});
	}

	// Fetch statuses
	function fetchStatuses() {
		return $.ajax({
			url: BASE_URL + "index.php/Api/get_sstatus",
			method: "GET",
			dataType: "json",
			success: function (data) {
				statuses = data; // store for later use
			},
			error: function (xhr, status, error) {
				console.error("Error fetching statuses:", error);
				console.log(xhr.responseText);
			},
		});
	}

	function createRow() {
		const newRow = document.createElement("tr");

		// Generate options dynamically
		const levelOptions = levels
			.map((lvl) => `<option value="${lvl.id}">${lvl.level}</option>`)
			.join("");
		const statusOptions = statuses
			.map((st) => `<option value="${st.id}">${st.status}</option>`)
			.join("");

		newRow.innerHTML = `
		<td><input type="text" name="alert_id[]" class="form-control" placeholder="Enter Alert ID" required></td>
		<td><input type="text" name="description[]" class="form-control" placeholder="Enter Description" required></td>
		<td>
			<select name="level[]" class="form-select level-select" required>
				<option value="">Choose...</option>
				${levelOptions}
			</select>
		</td>
		<td>
			<select name="status[]" class="form-select status-select" required>
				<option value="">Choose...</option>
				${statusOptions}
			</select>
		</td>
		<td class="text-center">
			<button type="button" class="btn btn-sm btn-danger delete-row-btn" title="Delete Row">
				<i class="fa-solid fa-circle-xmark"></i>
			</button>
		</td>
	`;

		// Attach events
		newRow
			.querySelector(".level-select")
			.addEventListener("change", updateAlertTotals);

		newRow.querySelector(".delete-row-btn").addEventListener("click", () => {
			newRow.remove();
			updateAlertTotals();
		});

		tableBody.appendChild(newRow);
	}

	function updateAlertTotals() {
		const levelSelects = document.querySelectorAll("#alertTable .level-select");
		const totals = {};
		levels.forEach((lvl) => (totals[lvl.level] = 0));

		levelSelects.forEach((select) => {
			const selected = levels.find((l) => l.id == select.value);
			if (selected) totals[selected.level]++;
		});

		levels.forEach((lvl) => {
			const input = document.querySelector(
				`input[name="${lvl.level.toLowerCase()}"]`
			);
			if (input) input.value = totals[lvl.level];
		});
	}

	// Fetch options first, then initialize table
	$.when(fetchLevels(), fetchStatuses()).done(function () {
		newAddRowBtn.addEventListener("click", createRow);

		// Initialize 5 rows if empty
		if (tableBody.children.length === 0) {
			for (let i = 0; i < 5; i++) createRow();
		} else {
			document
				.querySelectorAll("#alertTable .level-select")
				.forEach((select) => {
					select.addEventListener("change", updateAlertTotals);
				});
			document
				.querySelectorAll("#alertTable .delete-row-btn")
				.forEach((btn) => {
					btn.addEventListener("click", function () {
						btn.closest("tr").remove();
						updateAlertTotals();
					});
				});
		}

		updateAlertTotals();
	});
}
