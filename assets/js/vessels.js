$(document).ready(function () {
	let vesselsCache = [];
	loadVessels();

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
											vessel.id
										}" title="Edit">
                        <i class="fa-solid fa-pen" style="color: #ffffff;"></i>
                    </button>
                    <button class="btn btn-sm btn-danger deleteVessels" data-id="${
											vessel.id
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
		paginateTable("vessels", [10, 25, 50, 100], 10);
	}
});
