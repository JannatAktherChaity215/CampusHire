console.log("CampusHire JS Loaded");

// =======================
// Day 4 - Search System
// =======================

const searchBtn = document.querySelector("#searchBtn");

if (searchBtn) {

    searchBtn.addEventListener("click", function (e) {

        e.preventDefault();

        alert("Search Clicked");

        const title = document.querySelector("#searchTitle").value.toLowerCase();
        const location = document.querySelector("#searchLocation").value.toLowerCase();

        const cards = document.querySelectorAll(".card[data-title]");

        cards.forEach(function (card) {

            const jobTitle = card.getAttribute("data-title").toLowerCase();
            const jobLocation = card.getAttribute("data-location").toLowerCase();

            if (
                jobTitle.includes(title) &&
                jobLocation.includes(location)
            ) {
                card.parentElement.style.display = "block";
            } else {
                card.parentElement.style.display = "none";
            }

        });

    });

}

// =======================
// Register Validation
// =======================

const registerForm = document.querySelector("#registerForm");

if (registerForm) {

    registerForm.addEventListener("submit", function (e) {

        const name = document.querySelector("#registerName").value.trim();
        const email = document.querySelector("#registerEmail").value.trim();
        const password = document.querySelector("#registerPassword").value.trim();
        const confirmPassword = document.querySelector("#confirmPassword").value.trim();

        if (
            name === "" ||
            email === "" ||
            password === "" ||
            confirmPassword === ""
        ) {
            e.preventDefault();
            alert("All fields are required!");
            return;
        }

        if (password !== confirmPassword) {
            e.preventDefault();
            alert("Passwords do not match!");
            return;
        }

    });

}