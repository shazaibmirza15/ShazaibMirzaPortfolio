const form = document.querySelector(".blog-form");
const title = document.querySelector("#title");
const content = document.querySelector("#content");
const clearButton = document.querySelector("#clearButton");
const formMessage = document.querySelector("#formMessage");

form.addEventListener("submit", function(event) {
    title.classList.remove("error");
    content.classList.remove("error");
    formMessage.textContent = "";

    if (title.value.trim() === "" || content.value.trim() === "") {
        event.preventDefault();
        formMessage.textContent = "Cannot submit empty blog";

        if (title.value.trim() === "") {
            title.classList.add("error");
        }

        if (content.value.trim() === "") {
            content.classList.add("error");
        }
    }
});

clearButton.addEventListener("click", function() {
    title.value = "";
    content.value = "";

    title.classList.remove("error");
    content.classList.remove("error");
    formMessage.textContent = "";
});