const menuButton = document.querySelector(".menu-toggle");
const navigation = document.querySelector(".site-nav");
const navigationLinks = [...document.querySelectorAll(".site-nav a")];
const applicationForm = document.querySelector("[data-application-form]");
const formStatus = applicationForm?.querySelector(".form-status");

function setMenu(open) {
  if (!menuButton || !navigation) return;
  menuButton.setAttribute("aria-expanded", String(open));
  menuButton.querySelector(".sr-only").textContent = open ? "Cerrar navegación" : "Abrir navegación";
  navigation.classList.toggle("is-open", open);
}

menuButton?.addEventListener("click", () => setMenu(menuButton.getAttribute("aria-expanded") !== "true"));
navigationLinks.forEach((link) => link.addEventListener("click", () => setMenu(false)));
document.addEventListener("keydown", (event) => { if (event.key === "Escape") setMenu(false); });

const formResult = new URLSearchParams(window.location.search).get("form");
const formMessages = {
  sent: "Solicitud de prueba enviada. Comprueba el buzón info@… y el reenvío a Yahoo.",
  rate_limited: "Espera un minuto antes de enviar otra solicitud de prueba.",
  error: "No hemos podido enviar la solicitud. Revisa los campos e inténtalo de nuevo.",
};

if (formStatus && formResult && formMessages[formResult]) {
  formStatus.textContent = formMessages[formResult];
}
