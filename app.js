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
  rate_limited: "Has enviado varias solicitudes. Espera 15 minutos antes de intentarlo de nuevo.",
  expired: "La sesión del formulario ha caducado. Vuelve a completar la solicitud y envíala de nuevo.",
  error: "No hemos podido enviar la solicitud. Revisa los campos e inténtalo de nuevo.",
};

if (formStatus && formResult && formMessages[formResult]) {
  formStatus.textContent = formMessages[formResult];
}

// Obtain a short-lived token from the same server before permitting submission.
if (applicationForm) {
  let tokenReady = false;
  let tokenRequest;
  const prepareForm = () => {
    if (tokenRequest) return tokenRequest;
    tokenRequest = fetch("contacto.php?action=token", { credentials: "same-origin", cache: "no-store" })
      .then((response) => {
        if (!response.ok) throw new Error("token");
        return response.json();
      })
      .then(async (data) => {
        if (!/^[a-f0-9]{64}$/.test(data.token)) throw new Error("token");
        applicationForm.elements.form_token.value = data.token;
        await new Promise((resolve) => setTimeout(resolve, 3100));
        tokenReady = true;
      })
      .catch(() => {
        formStatus.textContent = "No se ha podido preparar el formulario. Pulsa enviar para reintentarlo o escribe a info@menopausiaevolutiva360.com.";
      })
      .finally(() => { tokenRequest = null; });
    return tokenRequest;
  };
  prepareForm();
  applicationForm.addEventListener("submit", async (event) => {
    if (tokenReady) return;
    event.preventDefault();
    formStatus.textContent = "Preparando el envío…";
    await prepareForm();
    if (tokenReady) applicationForm.requestSubmit();
  });
}
