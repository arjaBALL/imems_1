$(document).ready(function () {
	console.log("Office.js loaded ✅");
	console.log("Base URL:", BASE_URL); // Check in console to confirm

	$.ajax({
		url: BASE_URL + "index.php/Api/get_status",
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#statusSelect, #editStatusSelect");
			select.empty();
			// Optional placeholder
			select.append("<option disabled>Choose...</option>");

			$.each(data, function (index, item) {
				var selected = item.id == 1 ? "selected" : "";
				select.append(
					`<option value="${item.id}" ${selected}>${item.status}</option>`
				);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});

	$.ajax({
		url: BASE_URL + "index.php/Api/get_status",
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#filterStatusSelect");
			select.empty();
			select.append("<option selected disabled>Choose...</option>");

			$.each(data, function (index, item) {
				select.append(`<option value="${item.id}">${item.status}</option>`);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});

	$.ajax({
		url: BASE_URL + "index.php/Api/get_activity",
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#activitySelect, #editActivitySelect");
			select.empty();
			select.append("<option selected disabled>Choose...</option>");

			$.each(data, function (index, item) {
				select.append(`<option value="${item.id}">${item.activity}</option>`);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});

	$.ajax({
		url: BASE_URL + "index.php/Api/get_level",
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#levelSelect");
			select.empty();
			select.append("<option selected disabled>Choose...</option>");

			$.each(data, function (index, item) {
				select.append(`<option value="${item.id}">${item.level}</option>`);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});

	$.ajax({
		url: BASE_URL + "index.php/Api/get_status",
		method: "GET",
		dataType: "json",
		success: function (data) {
			console.log("Fetched data:", data);
			var select = $("#statusSelect");
			select.empty();
			select.append("<option selected disabled>Choose...</option>");

			$.each(data, function (index, item) {
				select.append(`<option value="${item.id}">${item.status}</option>`);
			});
		},
		error: function (xhr, status, error) {
			console.error("Error fetching offices:", error);
			console.log(xhr.responseText);
		},
	});
});
