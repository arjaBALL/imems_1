$(document).ready(function () {
	console.log("vessels.js loaded ✅");
	console.log("Base URL:", BASE_URL);

	$.ajax({
		url: BASE_URL + "index.php/Api/get_vessels",
		method: "GET",
		dataType: "json",
		success: function (data) {
			var select = $(
				"#vesselsSelect, #editVesselsSelect, #filterVesselsSelect"
			);
			select.empty().append("<option selected disabled>Choose...</option>");
			$.each(data, function (index, vessel) {
				select.append(
					`<option value="${vessel.vesselID}" data-mmsi="${vessel.mmsi_no}">
						${vessel.VesselName}
					</option>`
				);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching vessels:", error);
			console.log(xhr.responseText);
		},
	});

	function handleVesselChange(selectId, inputId) {
		$(selectId).on("change", function () {
			let mmsi = $(this).find(":selected").data("mmsi") || "";
			$(inputId).val(mmsi);
		});
	}

	// Apply to both selects
	handleVesselChange("#vesselsSelect", "#inputmmsi");
	handleVesselChange("#editVesselsSelect", "#editInputmmsi");
});
