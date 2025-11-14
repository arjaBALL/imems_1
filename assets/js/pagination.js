/**
 * Universal Table Pagination with adjustable rows per page
 * Rows-per-page dropdown above table, pagination below right
 * @param {string} tableId - The ID of the table element
 * @param {number[]} perPageOptions - Array of page size options (e.g. [5, 10, 25])
 * @param {number} defaultRows - Default number of rows per page
 */
function paginateTable(
	tableId,
	perPageOptions = [5, 10, 25, 50],
	defaultRows = 5
) {
	const table = document.getElementById(tableId);
	if (!table) return console.error(`Table with ID '${tableId}' not found.`);

	const tbody = table.querySelector("tbody");
	if (!tbody) return console.error("Table body (tbody) not found.");

	let rows = Array.from(tbody.querySelectorAll("tr"));
	let totalRows = rows.length;
	let rowsPerPage = defaultRows;
	let totalPages = Math.ceil(totalRows / rowsPerPage);
	let currentPage = 1;

	// --- Create wrapper div for layout ---
	let wrapper = document.querySelector(`#${tableId}-wrapper`);
	if (!wrapper) {
		wrapper = document.createElement("div");
		wrapper.id = `${tableId}-wrapper`;
		table.parentElement.insertBefore(wrapper, table);
		wrapper.appendChild(table);
	}

	// --- Create top controls (rows per page selector) ---
	let topControls = document.querySelector(`#${tableId}-top-controls`);
	if (!topControls) {
		topControls = document.createElement("div");
		topControls.id = `${tableId}-top-controls`;
		topControls.className =
			"d-flex justify-content-start align-items-center my-2";
		wrapper.parentElement.insertBefore(topControls, wrapper);
	}

	const selectorLabel = document.createElement("label");
	selectorLabel.className = "me-2 mb-0";

	const selector = document.createElement("select");
	selector.className = "form-select form-select-sm w-auto d-inline-block";
	perPageOptions.forEach((opt) => {
		const option = document.createElement("option");
		option.value = opt;
		option.textContent = opt;
		if (opt === defaultRows) option.selected = true;
		selector.appendChild(option);
	});
	selector.addEventListener("change", function () {
		rowsPerPage = parseInt(this.value);
		totalPages = Math.ceil(totalRows / rowsPerPage);
		renderPage(1);
	});
	topControls.innerHTML = ""; // avoid duplicate UI
	topControls.appendChild(selectorLabel);
	topControls.appendChild(selector);

	// --- Create pagination container (bottom right) ---
	let paginationContainer = document.querySelector(`#${tableId}-pagination`);
	if (!paginationContainer) {
		paginationContainer = document.createElement("div");
		paginationContainer.id = `${tableId}-pagination`;
		paginationContainer.className = "d-flex justify-content-end my-3";
		wrapper.parentElement.appendChild(paginationContainer);
	}

	// --- Render pagination buttons ---
	function renderPaginationButtons() {
		paginationContainer.innerHTML = "";
		const pagination = document.createElement("ul");
		pagination.className = "pagination pagination-sm mb-0";

		// Prev button
		const prevLi = document.createElement("li");
		prevLi.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
		prevLi.innerHTML = `<a class="page-link" href="#">&laquo;</a>`;
		prevLi.addEventListener("click", (e) => {
			e.preventDefault();
			if (currentPage > 1) renderPage(currentPage - 1);
		});
		pagination.appendChild(prevLi);

		// Page numbers
		for (let i = 1; i <= totalPages; i++) {
			const li = document.createElement("li");
			li.className = `page-item ${i === currentPage ? "active" : ""}`;
			li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
			li.addEventListener("click", (e) => {
				e.preventDefault();
				renderPage(i);
			});
			pagination.appendChild(li);
		}

		// Next button
		const nextLi = document.createElement("li");
		nextLi.className = `page-item ${
			currentPage === totalPages ? "disabled" : ""
		}`;
		nextLi.innerHTML = `<a class="page-link" href="#">&raquo;</a>`;
		nextLi.addEventListener("click", (e) => {
			e.preventDefault();
			if (currentPage < totalPages) renderPage(currentPage + 1);
		});
		pagination.appendChild(nextLi);

		paginationContainer.appendChild(pagination);
	}

	// --- Render rows per page ---
	function renderPage(page) {
		currentPage = page;
		const start = (page - 1) * rowsPerPage;
		const end = start + rowsPerPage;

		rows.forEach((row, index) => {
			row.style.display = index >= start && index < end ? "" : "none";
		});

		renderPaginationButtons();
	}

	// --- Observe table body for dynamic changes ---
	const observer = new MutationObserver(() => {
		rows = Array.from(tbody.querySelectorAll("tr"));
		totalRows = rows.length;
		totalPages = Math.ceil(totalRows / rowsPerPage);
		renderPage(1);
	});
	observer.observe(tbody, { childList: true });

	renderPage(currentPage);
}
