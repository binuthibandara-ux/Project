document.addEventListener("DOMContentLoaded", function () {

    const params = new URLSearchParams(window.location.search);
    const id = params.get("id");

    if (!id) {
        alert("Invalid user ID");
        return;
    }

    fetch(`../php/get_single_user.php?id=${id}`)
        .then(res => res.json())
        .then(data => {

            document.getElementById("user_id").value = data.user_id;
            document.getElementById("user_name").value = data.user_name;
            document.getElementById("email").value = data.email;
            document.getElementById("role").value = data.role;

        })
        .catch(err => console.error(err));

});