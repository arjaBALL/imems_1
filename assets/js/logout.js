$(document).on("click", ".logoutBtn", function (e) {
	e.preventDefault(); // Prevent immediate navigation

	Swal.fire({
		title: "Are you sure?",
		text: "You will be logged out of your account.",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#d33",
		cancelButtonColor: "#3085d6",
		confirmButtonText: "Yes, logout",
		cancelButtonText: "Cancel",
	}).then((result) => {
		if (result.isConfirmed) {
			Swal.fire({
				title: "Logging out...",
				text: "Please wait.",
				allowOutsideClick: false,
				didOpen: () => {
					Swal.showLoading();
				},
			});

			// Perform logout after short delay
			setTimeout(() => {
				window.location.href = "<?= site_url('Auth/logout') ?>";
			}, 1000);
		}
	});
});
