// Open or close the mobile navigation menu.
const menuButton = document.querySelector("#menuButton");
const mainMenu = document.querySelector("#mainMenu");

if (menuButton && mainMenu) {
    menuButton.addEventListener("click", function () {
        mainMenu.classList.toggle("show-menu");
    });
}
