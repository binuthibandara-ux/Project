function loadLawyers()
{
    let practiceArea =
        document.getElementById("practiceArea").value;


    
    if (practiceArea === "") {
        alert("Please select a practice area");
        return;
    }


    fetch("../php/lawyers.php?practice_area=" + practiceArea)

    .then(response => response.json())

    .then(data => {

        let container =
            document.getElementById("lawyerContainer");

        container.innerHTML = "";

        data.forEach(lawyer => {

            container.innerHTML += `

            <div class="lawyer-card">

                <img src="../uploads/default.png"
                class="profile">

                <h2>${lawyer.full_name}</h2>

                <p>
                    <b>Practice Area:</b>
                    ${lawyer.service_name}
                </p>

                <p>
                    <b>Qualification:</b>
                    ${lawyer.qualification}
                </p>

                <p>
                    <b>Experience:</b>
                    ${lawyer.experience_years} Years
                </p>

                <p>
                    <b>Consultation Fee:</b>
                    Rs. ${lawyer.consultation_fee}
                </p>

                <p>
                    <b>Address:</b>
                    ${lawyer.address}
                </p>

            </div>

            `;
        });

    });
}