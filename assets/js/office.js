$(document).ready(function () {
	console.log("Office.js loaded ✅");
	console.log("Base URL:", BASE_URL); // Check in console to confirm

	$.ajax({
		url: BASE_URL + "index.php/Api/get_office", // ✅ no PHP here, uses global variable
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#officeSelect,#editOfficeSelect,#filterOfficeSelect");
			select.empty();
			select.append("<option selected disabled>Choose...</option>");
			$.each(data, function (index, item) {
				select.append(`<option value="${item.id}">${item.office}</option>`);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});
});
