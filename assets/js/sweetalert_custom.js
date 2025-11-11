// ✅ assets/js/sweetalert_custom.js

window.alertMessages = {
	user: {
		add: {
			success: { title: "Success!", text: "User has been added successfully." },
			error: {
				title: "Oops...",
				text: "Failed to add user. Please try again.",
			},
		},
		edit: {
			success: {
				title: "Updated!",
				text: "User has been updated successfully.",
			},
			error: {
				title: "Update Failed",
				text: "Could not update user. Please try again.",
			},
		},
		delete: {
			success: {
				title: "Deleted!",
				text: "User has been deleted successfully.",
			},
			error: {
				title: "Delete Failed",
				text: "Could not delete user. Please try again.",
			},
		},
	},
	default: {
		success: { title: "Success!", text: "Operation completed successfully." },
		error: { title: "Error!", text: "Something went wrong. Please try again." },
	},
};

// ✅ Automatically handles alert messages via URL params
window.handleAlert = function (module = "user") {
	const urlParams = new URLSearchParams(window.location.search);
	const status = urlParams.get("status");
	const action = urlParams.get("action");
	if (!status || !action) return;

	const moduleMessages = alertMessages[module] || alertMessages.default;
	const actionMessages = moduleMessages[action];
	const message = actionMessages ? actionMessages[status] : null;
	if (!message) return;

	const iconMap = { success: "success", error: "error" };
	const colorMap = { success: "#007bff", error: "#dc3545" };

	Swal.fire({
		icon: iconMap[status] || "info",
		title: message.title,
		text: message.text,
		confirmButtonColor: colorMap[status] || "#007bff",
		timer: status === "success" ? 3000 : undefined,
		timerProgressBar: status === "success",
	}).then(() => {
		window.history.replaceState({}, document.title, window.location.pathname);
	});
};

// ✅ Success alert
window.showSuccess = function (title, text) {
	Swal.fire({
		icon: "success",
		title,
		text,
		confirmButtonColor: "#007bff",
		timer: 3000,
		timerProgressBar: true,
	});
};

// ✅ Error alert
window.showError = function (title, text) {
	Swal.fire({
		icon: "error",
		title,
		text,
		confirmButtonColor: "#dc3545",
	});
};

// ✅ Auto-handle alerts based on <body data-alert-module="">
document.addEventListener("DOMContentLoaded", () => {
	const module = document.body.getAttribute("data-alert-module") || "user";
	handleAlert(module);
});
