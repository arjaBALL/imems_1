//style
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap";
import "../css/style.css";
import { showSuccess, showError } from "./sweetalert_custom";

//data fetching
import "./role";
import "./office";
import "./status";
import "./login";
import * as userModule from "./user";
import * as vesselsModule from "./vessels";
import * as dailyReportModule from "./daily_report";
import * as shiftsModule from "./shifts";

// Store module references for dynamic initialization
const modules = {
	user: userModule,
	vessels: vesselsModule,
	daily_report: dailyReportModule,
	shifts: shiftsModule,
};

// Sidebar + dropdown toggle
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
	});

	initAlertTable(); // run once on initial page load
	initSidebarLinks(); // handle dynamic view loading

	// Initialize the default loaded module (user)
	if (modules.user?.init) {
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
            <td><input type="text" name="alert_id[]" class="form-control" placeholder="Enter Alert ID"></td>
            <td><input type="text" name="description[]" class="form-control" placeholder="Enter Description"></td>
            <td>
                <select name="level[]" class="form-select level-select">
                    <option value="">Choose...</option>
                    ${levelOptions}
                </select>
            </td>
            <td>
                <select name="status[]" class="form-select status-select">
                    <option value="">Choose...</option>
                    ${statusOptions}
                </select>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger delete-row-btn" title="Delete Row">
                    <i class="bi bi-trash"></i> ×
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

function initSidebarLinks() {
	const sidebarLinks = document.querySelectorAll(
		"#sidebar a.nav-link, #sidebar .dropdown-item"
	);

	sidebarLinks.forEach((link) => {
		link.addEventListener("click", async function (e) {
			e.preventDefault();

			const url = this.getAttribute("href");
			const mainContent = document.getElementById("main-content");

			try {
				const res = await fetch(url);
				if (!res.ok) throw new Error(`Failed to load ${url}`);

				const html = await res.text();
				mainContent.innerHTML = html;

				// Re-initialize alert table after content is loaded
				initAlertTable();

				// Extract page name from URL
				const pageName = url.split("/").pop();
				console.log(`📄 Loaded view: ${pageName}`);

				// Initialize the corresponding module if it exists
				if (modules[pageName]?.init) {
					modules[pageName].init();
					console.log(`✅ Initialized module: ${pageName}.js`);
				} else {
					console.warn(`⚠️ No init function found for ${pageName}.js`);
				}
			} catch (err) {
				mainContent.innerHTML = `<h2 class="text-center text-danger">Page not found</h2>`;
				console.error("Fetch error:", err);
			}
		});
	});
}

// Export the init function so it can be called from other modules
export function init() {
	initAlertTable();
}
