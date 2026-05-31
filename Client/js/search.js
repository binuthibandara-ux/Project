

//mock data
const searchInput =
document.getElementById("lawyerSearch");

const suggestionsBox =
document.getElementById("searchSuggestions");

searchInput.addEventListener("input", () => {

    const value = searchInput.value.trim();

    if(value.length < 1)
    {
        suggestionsBox.innerHTML = "";
        suggestionsBox.style.display = "none";
        return;
    }

    fetch(
        `../php/search_lawyers.php?search=${encodeURIComponent(value)}`
    )

    .then(response => response.json())

    .then(data => {

        suggestionsBox.innerHTML = "";

        if(data.length === 0)
        {
            suggestionsBox.innerHTML =
            "<div class='suggestion-item'>No lawyers found</div>";

            suggestionsBox.style.display = "block";
            return;
        }

        data.forEach(lawyer => {

            const div =
            document.createElement("div");

            div.classList.add("suggestion-item");

            div.innerHTML = `
                <strong>${lawyer.full_name}</strong>
                <br>
                <small>${lawyer.service_name}</small>
            `;

            div.onclick = () => {

                window.location.href =
                `../html/lawyers.html?id=${lawyer.lawyer_id}`;
            };

            suggestionsBox.appendChild(div);
        });

        suggestionsBox.style.display = "block";
    });
});





//dropdown when user types
if (searchInput && suggestionsBox) {
searchInput.addEventListener('input', () => {
    const value = searchInput.value.toLowerCase();
    suggestionsBox.innerHTML = ''; //clear previous results
    currentFocus = -1;

    //split the name into words and filter out attorney
    if (value.length > 0) {
        const filtered = lawyers.filter(l => {
            const words = l.name.toLowerCase().split(' ');
            const nameOnly = words.filter(word => word !== "attorney");
            return nameOnly.some(word => word.startsWith(value)); 
        });
        
        if (filtered.length > 0) {
            suggestionsBox.style.display = 'block';
            filtered.forEach((lawyer , index) => {
                const div = document.createElement('div');
                div.classList.add('suggestion-item');
                div.setAttribute('data-index', index);
                div.innerHTML = `<strong>${lawyer.name}</strong> <small>(${lawyer.specialty})</small>`;
                
                //redirect when clicking a suggestion
                div.onclick = () => {window.location.href = lawyer.link;};

                suggestionsBox.appendChild(div);
            });
        } 
        
        else {
            //"no results" if nothing matches
            suggestionsBox.style.display = 'block';
            const noResult = document.createElement('div');
            noResult.classList.add('suggestion-item');
            noResult.style.cursor = 'default';
            noResult.innerText = "No lawyers found";
            suggestionsBox.appendChild(noResult);
        }
    } 

    else {
        suggestionsBox.style.display = 'none';
    }
});

// 2. The Keyboard Logic (Keydown Event)
    searchInput.addEventListener('keydown', (e) => {
        let items = suggestionsBox.getElementsByClassName('suggestion-item');
        
        if (e.key === "ArrowDown") {
            currentFocus++;
            addActive(items);
        } else if (e.key === "ArrowUp") {
            currentFocus--;
            addActive(items);
        } else if (e.key === "Enter") {
            if (currentFocus > -1 && items[currentFocus]) {
                e.preventDefault(); // Don't submit the form
                items[currentFocus].click(); //click the highlighted one
            }
        }
    });
}

//to manage css highlights
function addActive(items) {
    //if there's no items, just stop
    if (!items) return;
    
    //loop through every item and then turn off the highlight
    for (let i = 0; i < items.length; i++) {
        items[i].classList.remove("suggestion-active");
    }

    //if user presses down till the bottom, jump back to the top
    if (currentFocus >= items.length) {
        currentFocus = 0;
    }

    //if the user presses up till the top, jump back to bottom
    if (currentFocus < 0) {
        currentFocus = items.length - 1;
    }
    
    //turn on highlight for current item
    items[currentFocus].classList.add("suggestion-active");
}


//search button
if (searchButton) {
    searchButton.addEventListener('click', () => {
        const value = searchInput.value.toLowerCase();
        const match = lawyers.find(l => {
            const words = l.name.toLowerCase().split(' ');
            return words.some(word => word.startsWith(value));
        });

        if (match) {
            window.location.href = match.link;
        } 
        
        else if (value !== "") {
            alert("No lawyer found. Please try another name.");
        }
    });

}



//close dropdown if user clicks outside the search box
document.addEventListener('click', (e) => {
    if (searchInput && !searchInput.contains(e.target) && suggestionsBox && !suggestionsBox.contains(e.target)) {
        suggestionsBox.style.display = 'none';
    }
});