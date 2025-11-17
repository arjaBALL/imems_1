function setupTable(
	tableId,
	searchInputId,
	perPageOptions = [5, 10, 25, 50],
	defaultRows = 5
) {
	const table = document.getElementById(tableId);
	if (!table) return console.error(`Table ${tableId} not found`);

	const tbody = table.querySelector("tbody");
	if (!tbody) return console.error("Table body not found");

	let rows = Array.from(tbody.querySelectorAll("tr"));
	let filteredRows = [...rows];
	let rowsPerPage = defaultRows;
	let currentPage = 1;

	// --- Wrapper ---
	let wrapper = document.querySelector(`#${tableId}-wrapper`);
	if (!wrapper) {
		wrapper = document.createElement("div");
		wrapper.id = `${tableId}-wrapper`;
		table.parentElement.insertBefore(wrapper, table);
		wrapper.appendChild(table);
	}

	// --- Top controls row ---
	let topControls = document.querySelector(`#${tableId}-top-controls`);
	if (!topControls) {
		topControls = document.createElement("div");
		topControls.id = `${tableId}-top-controls`;
		topControls.className =
			"d-flex justify-content-between align-items-center my-2";
		wrapper.parentElement.insertBefore(topControls, wrapper);
	}

	topControls.innerHTML = ""; // clear

	// Left: Rows per page selector
	const leftDiv = document.createElement("div");
	leftDiv.className = "d-flex align-items-center";

	const selectorLabel = document.createElement("label");
	selectorLabel.className = "me-2 mb-0";
	selectorLabel.textContent = "";

	const selector = document.createElement("select");
	selector.className = "form-select form-select-sm w-auto d-inline-block";
	perPageOptions.forEach((opt) => {
		const option = document.createElement("option");
		option.value = opt;
		option.textContent = opt;
		if (opt === defaultRows) option.selected = true;
		selector.appendChild(option);
	});
	selector.addEventListener("change", () => {
		rowsPerPage = parseInt(selector.value);
		renderPage(1);
	});

	leftDiv.appendChild(selectorLabel);
	leftDiv.appendChild(selector);
	topControls.appendChild(leftDiv);

	// Right: Search input
	const rightDiv = document.createElement("div");
	rightDiv.className = "d-flex align-items-center";

	const searchInput = document.getElementById(searchInputId);
	if (searchInput) {
		rightDiv.appendChild(searchInput); // move input into top controls
		searchInput.classList.add("form-control-sm");
		searchInput.style.width = "200px";
		searchInput.addEventListener("keyup", () => {
			const query = searchInput.value.toLowerCase();
			filteredRows = rows.filter((row) =>
				row.textContent.toLowerCase().includes(query)
			);
			renderPage(1);
		});
	}

	topControls.appendChild(rightDiv);

	// --- Pagination container ---
	let paginationContainer = document.querySelector(`#${tableId}-pagination`);
	if (!paginationContainer) {
		paginationContainer = document.createElement("div");
		paginationContainer.id = `${tableId}-pagination`;
		paginationContainer.className = "d-flex justify-content-end my-3";
		wrapper.parentElement.appendChild(paginationContainer);
	}

	// --- Render Pagination ---
	function renderPaginationButtons() {
		const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;
		paginationContainer.innerHTML = "";

		const ul = document.createElement("ul");
		ul.className = "pagination pagination-sm mb-0";

		// Prev
		const prevLi = document.createElement("li");
		prevLi.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
		prevLi.innerHTML = `<a class="page-link" href="#">&laquo;</a>`;
		prevLi.addEventListener("click", (e) => {
			e.preventDefault();
			if (currentPage > 1) renderPage(currentPage - 1);
		});
		ul.appendChild(prevLi);

		// Page numbers
		for (let i = 1; i <= totalPages; i++) {
			const li = document.createElement("li");
			li.className = `page-item ${i === currentPage ? "active" : ""}`;
			li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
			li.addEventListener("click", (e) => {
				e.preventDefault();
				renderPage(i);
			});
			ul.appendChild(li);
		}

		// Next
		const nextLi = document.createElement("li");
		nextLi.className = `page-item ${
			currentPage === totalPages ? "disabled" : ""
		}`;
		nextLi.innerHTML = `<a class="page-link" href="#">&raquo;</a>`;
		nextLi.addEventListener("click", (e) => {
			e.preventDefault();
			if (currentPage < totalPages) renderPage(currentPage + 1);
		});
		ul.appendChild(nextLi);

		paginationContainer.appendChild(ul);
	}

	// --- Render Page ---
	function renderPage(page) {
		currentPage = page;
		const start = (page - 1) * rowsPerPage;
		const end = start + rowsPerPage;

		rows.forEach((row) => (row.style.display = "none"));
		filteredRows.slice(start, end).forEach((row) => (row.style.display = ""));

		renderPaginationButtons();
	}

	// --- Observe table changes ---
	const observer = new MutationObserver(() => {
		rows = Array.from(tbody.querySelectorAll("tr"));
		filteredRows = [...rows];
		renderPage(1);
	});
	observer.observe(tbody, { childList: true });

	renderPage(currentPage);
}
