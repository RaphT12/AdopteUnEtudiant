let menuBouton = document.querySelector('#menu-bouton');
let menu = document.querySelector('#menu');

if (menuBouton && menu) {
  menuBouton.addEventListener('click', function () {
    menu.classList.toggle('show-menu');
    menuBouton.classList.toggle('close');
  });
}

const firstElement = document.getElementById("firstElement");

if (firstElement) {
  firstElement.addEventListener("mouseenter", () => {
    firstElement.classList.add("animcolo");
  });

  firstElement.addEventListener("mouseleave", () => {
    firstElement.classList.remove("animcolo");
  });
}

const secondElement = document.getElementById("secondElement");

if (secondElement) {
  secondElement.addEventListener("mouseenter", () => {
    secondElement.classList.add("animcolo");
  });

  secondElement.addEventListener("mouseleave", () => {
    secondElement.classList.remove("animcolo");
  });
}

function escapeHtml(value) {
  const chars = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
  return String(value ?? "").replace(/[&<>"']/g, (c) => chars[c]);
}

function renderPopupContributors(participants) {
  const overlay = document.getElementById("popup-overlay");
  if (!overlay) return;

  const container = overlay.querySelector(".popup-contributors");
  if (!container) return;

  container.innerHTML = "";

  if (!Array.isArray(participants) || participants.length === 0) {
    container.innerHTML = `<p class="member">Aucun participant renseigné.</p>`;
    return;
  }

  participants.forEach((raw) => {
    const person = Object.fromEntries(
      Object.entries(raw).map(([key, value]) => [key, escapeHtml(value)])
    );
    const initials = escapeHtml((raw.Firstname || "").charAt(0) + (raw.Lastname || "").charAt(0));
    const avatar = person.picture
      ? `<img src="assets/img/${encodeURIComponent(raw.picture)}" alt="${initials}" onerror="this.parentElement.textContent='${initials}'">`
      : initials;
    const text = person.Explanation
      ? `<p class="member-text">${person.Explanation}</p>`
      : "";

    container.insertAdjacentHTML("beforeend", `
      <div class="member">
        <div class="member-top">
          <div class="member-avatar">${avatar}</div>
          <div>
            <p class="member-name">${person.Firstname || ""} ${person.Lastname || ""}</p>
            <span class="member-role">${person.RoleName || ""}</span>
          </div>
        </div>
        ${text}
      </div>
    `);
  });
}

function openProjectPopup(element) {
  const overlay = document.getElementById("popup-overlay");
  if (!overlay || !element) return;

  const name = element.dataset.name || "Nom du projet.";
  const subject = element.dataset.subject || "brief";
  const picture = (element.dataset.picture || "").trim();

  let participants = [];
  if (element.dataset.participants) {
    try {
      participants = JSON.parse(element.dataset.participants);
    } catch (err) {
      participants = [];
    }
  }

  const titleEl = overlay.querySelector(".header-title");
  const briefEl = overlay.querySelector(".popup-brief-text");
  const previewImg = overlay.querySelector(".popup-img");
  const previewBox = previewImg ? previewImg.parentElement : null;

  if (titleEl) titleEl.textContent = name;
  if (briefEl) briefEl.textContent = subject;

  if (previewImg && previewBox) {
    if (picture) {
      previewImg.onerror = () => {
        previewImg.removeAttribute("src");
        previewImg.style.display = "none";
        previewBox.hidden = true;
      };
      previewImg.src = "assets/img/" + encodeURIComponent(picture);
      previewImg.alt = name;
      previewImg.style.display = "block";
      previewBox.hidden = false;
    } else {
      previewImg.removeAttribute("src");
      previewImg.alt = "";
      previewImg.style.display = "none";
      previewBox.hidden = true;
    }
  }

  renderPopupContributors(participants);
  overlay.classList.add("open");
}

function togglePopup(forceOpen = null) {
  const popup = document.querySelector("#popup-overlay");
  if (!popup) return;

  if (forceOpen === true) {
    popup.classList.add("open");
  } else if (forceOpen === false) {
    popup.classList.remove("open");
  } else {
    popup.classList.toggle("open");
  }
}

const popupOverlay = document.getElementById("popup-overlay");
if (popupOverlay) {
  popupOverlay.querySelector(".popup-close")?.addEventListener("click", () => togglePopup(false));
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") togglePopup(false);
  });
  popupOverlay.addEventListener("click", (e) => {
    if (e.target === popupOverlay) {
      popupOverlay.classList.remove("open");
    }
  });
}

// Ajout / suppression des participants sur la page projet
const addContributorBtn = document.getElementById("add-contributor-btn");
const contributorsContainer = document.getElementById("contributors-container");
const contributorTemplate = document.getElementById("contributor-template");

if (addContributorBtn && contributorsContainer && contributorTemplate) {
  let contributorIndex = contributorsContainer.children.length;

  addContributorBtn.addEventListener("click", () => {
    const html = contributorTemplate.innerHTML.replaceAll("__i__", contributorIndex++);
    contributorsContainer.insertAdjacentHTML("beforeend", html);
  });

  contributorsContainer.addEventListener("click", (e) => {
    const removeBtn = e.target.closest(".btn-remove-contributor");
    if (removeBtn) removeBtn.closest(".contributor-card").remove();
  });
}

// Système todo liste d'origine conservé
const task = document.getElementById("task");
const addTaskBtn = document.getElementById("add-task-btn");
const taskContainer = document.getElementById("tasks-container");

if (task && addTaskBtn && taskContainer) {
  addTaskBtn.addEventListener("click", () => {
    const todoWrapper = document.createElement("div");
    const deleteButton = document.createElement("button");
    const taskText = document.createElement("p");
    todoWrapper.classList.add("todo-container");
    deleteButton.classList.add("delete-button");
    deleteButton.textContent = "Supprimer";

    taskText.classList.add("task-text");
    taskText.textContent = task.value;
    todoWrapper.append(taskText);
    todoWrapper.append(deleteButton);
    taskContainer.append(todoWrapper);
    deleteButton.addEventListener("click", () => {
      todoWrapper.remove();
    });
    task.value = "";
  });
}
