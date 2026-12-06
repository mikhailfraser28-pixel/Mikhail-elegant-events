// Mobile navigation menu
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function () {
        navLinks.classList.toggle("active");
    });
}


// Contact message character counter
const messageBox = document.getElementById("message");

if (messageBox) {

    const counter = document.createElement("p");

    counter.id = "messageCounter";
    counter.textContent = "0 / 1000 characters";

    messageBox.parentNode.appendChild(counter);

    messageBox.addEventListener("input", function () {

        counter.textContent =
            messageBox.value.length + " / 1000 characters";

    });
}