document.addEventListener("DOMContentLoaded", function () {

    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");

    if (!id) {
        alert("Invalid lawyer ID");
        return;
    }

    fetch(`../php/get_single_lawyer.php?id=${id}`)
        .then(res => res.json())
        .then(data => {

            if (!data) {
                alert("Lawyer not found");
                return;
            }

            document.getElementById("lawyer_id").value = data.lawyer_id || "";
            document.getElementById("full_name").value = data.full_name || "";
            document.getElementById("phone_no").value = data.phone_no || "";
            document.getElementById("qualification").value = data.qualification || "";
            document.getElementById("experience_years").value = data.experience_years || "";
            document.getElementById("consultation_fee").value = data.consultation_fee || "";

            if (document.getElementById("status")) {
                document.getElementById("status").value = data.status || "Pending";
            }

        })
        .catch(err => {
            console.error("Load error:", err);
        });

});