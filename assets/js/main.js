/*
  Owner:   Ziad El-Habashy
  Purpose: Shared JavaScript: login and form checks, assessment scoring, filters, booking, messages and other page behavior. Each member adds the functions for their own pages.
  Covers:  FR-02, FR-03, FR-14, FR-15, FR-20, FR-21, FR-24, FR-26, FR-35, FR-41
*/

/* ==========================================================
   NextStep – Phase 1 front end (Team 40)
   Plain HTML, CSS and JavaScript: no server, no database.
   The data is written into the pages, and every action updates
   the page on screen so the whole flow can be demonstrated.
   ========================================================== */

document.addEventListener("DOMContentLoaded", () => {
  initDates();
  initUserName();
  initFlash();
  initNav();
  initTabs();
  initForms();
  initAssessment();
  initResults();
  initCounselorFilters();
  initSlots();
  initDemoForms();
  initRowActions();
  initSlotForm();
  initChat();
  initResourceFilter();
  initQuestions();
});

/* ---------- Helpers ---------- */
function toast(message) {
  let el = document.querySelector(".toast");
  if (!el) {
    el = document.createElement("div");
    el.className = "toast";
    el.setAttribute("role", "status");
    document.body.appendChild(el);
  }
  el.textContent = message;
  el.classList.add("show");
  clearTimeout(el._t);
  el._t = setTimeout(() => el.classList.remove("show"), 2800);
}

function setError(field, message) {
  const wrap = field.closest(".field");
  if (!wrap) return;
  wrap.classList.toggle("has-error", Boolean(message));
  const err = wrap.querySelector(".field-error");
  if (err) err.textContent = message || "";
}

function topThree(scores) {
  return Object.keys(scores).sort((a, b) => scores[b] - scores[a]).slice(0, 3);
}

function savedScores() {
  try { return JSON.parse(session.get("nextstep_scores")); } catch (e) { return null; }
}

/* ---------- Demo accounts and the "logged in" state (kept in this browser tab) ---------- */
const DEMO_PASSWORD = "password123";
const DEMO_USERS = {
  "admin@nextstep.test":  { name: "Platform Admin",  role: "admin",     home: "admin-dashboard.html" },
  "nour@nextstep.test":   { name: "Dr. Nour Hassan", role: "counselor", home: "counselor-dashboard.html" },
  "yassin@nextstep.test": { name: "Yassin Elnaggar", role: "student",   home: "student-dashboard.html" }
};

const session = {
  get(key) { try { return sessionStorage.getItem(key); } catch (e) { return null; } },
  set(key, value) { try { sessionStorage.setItem(key, value); } catch (e) { /* storage blocked: the demo still works */ } },
  remove(key) { try { sessionStorage.removeItem(key); } catch (e) { /* ignore */ } }
};

/* Show the name of whoever logged in (falls back to the sample name written in the page) */
function initUserName() {
  const name = session.get("nextstep_name"), role = session.get("nextstep_role");
  document.querySelectorAll("[data-user-name]").forEach(el => {
    if (name && role === el.dataset.role) el.textContent = name;
  });
}

/* Dates are relative to today, so the demo never looks out of date */
function initDates() {
  const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
  const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  const label = offset => {
    const d = new Date();
    d.setDate(d.getDate() + offset);
    return `${days[d.getDay()]} ${d.getDate()} ${months[d.getMonth()]}`;
  };
  document.querySelectorAll("[data-day-offset]").forEach(el => {
    const text = label(Number(el.dataset.dayOffset));
    if (el.classList.contains("slot")) el.dataset.day = text; else el.textContent = text;
  });
  const t = new Date();
  const today = `${t.getFullYear()}-${String(t.getMonth() + 1).padStart(2, "0")}-${String(t.getDate()).padStart(2, "0")}`;
  document.querySelectorAll("input[data-min-today]").forEach(input => { input.min = today; });
}

/* One-time message after registering */
function initFlash() {
  const message = session.get("nextstep_flash");
  if (!message) return;
  session.remove("nextstep_flash");
  const box = document.createElement("div");
  box.className = "wrap";
  box.style.paddingTop = "20px";
  const alert = document.createElement("div");
  alert.className = "alert alert-success";
  alert.setAttribute("role", "status");
  alert.textContent = message;
  box.appendChild(alert);
  document.querySelector(".site-header").after(box);
}

/* ---------- Mobile nav ---------- */
function initNav() {
  const btn = document.querySelector(".nav-toggle");
  const nav = document.querySelector(".nav");
  if (!btn || !nav) return;
  btn.addEventListener("click", () => btn.setAttribute("aria-expanded", nav.classList.toggle("open")));
}

/* ---------- Tabs ---------- */
function initTabs() {
  document.querySelectorAll("[data-tabs]").forEach(group => {
    const buttons = group.querySelectorAll(".tabs button");
    const show = id => {
      buttons.forEach(b => { const on = b.dataset.tab === id; b.classList.toggle("active", on); b.setAttribute("aria-selected", on); });
      group.querySelectorAll(".tab-panel").forEach(p => { p.hidden = p.id !== id; });
    };
    buttons.forEach(b => b.addEventListener("click", () => show(b.dataset.tab)));
  });
}

/* ---------- Forms: log in, register, reset password ---------- */
function initForms() {
  const form = document.querySelector("form[data-validate]");
  if (!form) return;
  const kind = form.dataset.validate;
  const params = new URLSearchParams(location.search);
  const val = name => (form.querySelector(`[name=${name}]`) || {}).value || "";

  if (kind === "login" && params.get("pending")) document.querySelector("#pending-note").hidden = false;
  if (kind === "register" && params.get("role") === "counselor") form.querySelector("input[value=counselor]").checked = true;

  form.addEventListener("submit", e => {
    e.preventDefault();
    const formError = document.querySelector("#form-error");
    if (formError) formError.hidden = true;

    let ok = true;
    const check = (name, test, message) => {
      const field = form.querySelector(`[name=${name}]`);
      if (!field) return;
      const bad = !test(field.value);
      setError(field, bad ? message : "");
      ok = ok && !bad;
    };
    check("full_name", v => v.trim().length >= 3, "Enter your full name.");
    check("email", v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()), "Enter a valid email address, like name@example.com.");
    if (kind === "register") {
      check("password", v => v.length >= 8, "Password must be at least 8 characters.");
      check("confirm_password", v => v === val("password"), "Passwords don't match.");
      if (ok && DEMO_USERS[val("email").trim().toLowerCase()]) {
        setError(form.querySelector("[name=email]"), "An account with this email already exists. Log in instead.");
        ok = false;
      }
    } else if (kind === "login") {
      check("password", v => v.length > 0, "Enter your password.");
    }
    if (!ok) return;

    const email = val("email").trim().toLowerCase();
    if (kind === "login") {
      const user = DEMO_USERS[email];
      if (!user || val("password") !== DEMO_PASSWORD) {
        formError.textContent = "That email and password don't match an account.";
        formError.hidden = false;
        return;
      }
      session.set("nextstep_name", user.name);
      session.set("nextstep_role", user.role);
      window.location.href = user.home;
    } else if (kind === "register") {
      const role = (form.querySelector("[name=role]:checked") || {}).value;
      if (role === "counselor") { window.location.href = "login.html?pending=1"; return; }
      session.set("nextstep_name", val("full_name").trim());
      session.set("nextstep_role", "student");
      session.set("nextstep_flash", "Welcome to NextStep. Start with the career assessment to see which fields fit you.");
      window.location.href = "student-dashboard.html";
    } else if (kind === "reset") {
      const box = document.querySelector("#reset-sent");
      box.textContent = `If an account exists for ${email}, a reset link is on its way. Check your inbox and spam folder.`;
      box.hidden = false;
    }
  });
}

/* ---------- Assessment: progress, required answers, scoring ---------- */
function initAssessment() {
  const form = document.querySelector("#assessment-form");
  if (!form) return;
  const questions = form.querySelectorAll(".question");
  const bar = form.querySelector(".progress div");
  const counter = form.querySelector("#answered-count");
  const update = () => {
    const n = form.querySelectorAll(".question input:checked").length;
    bar.style.width = `${(n / questions.length) * 100}%`;
    counter.textContent = `${n} of ${questions.length} answered`;
  };
  form.addEventListener("change", e => { e.target.closest(".question")?.classList.remove("missing"); update(); });
  update();

  form.addEventListener("submit", e => {
    e.preventDefault();
    const scores = { R: 0, I: 0, A: 0, S: 0, E: 0, C: 0 };
    let firstMissing = null;
    questions.forEach(q => {
      const picked = q.querySelector("input:checked");
      if (!picked) { q.classList.add("missing"); firstMissing = firstMissing || q; }
      else scores[q.dataset.cat] += Number(picked.value);
    });
    if (firstMissing) {
      firstMissing.scrollIntoView({ behavior: "smooth", block: "center" });
      toast("Answer the highlighted questions to see your results.");
      return;
    }
    session.set("nextstep_scores", JSON.stringify(scores));
    window.location.href = form.action;
  });
}

/* ---------- Results page + dashboard code ---------- */
const SAMPLE_SCORES = { R: 11, I: 23, A: 18, S: 14, E: 20, C: 9 };   // shown until the assessment has been taken

function initResults() {
  const scores = savedScores();
  document.querySelectorAll("[data-holland-code]").forEach(el => { if (scores) el.textContent = topThree(scores).join(""); });

  const list = document.querySelector("#top-categories");
  if (!list) return;
  const types = window.RESULT_TYPES || {};
  const s = scores || SAMPLE_SCORES;
  const top = topThree(s);
  document.querySelector("#holland-code").textContent = top.join("");
  list.innerHTML = top.map(k => `
    <li>
      <strong>${types[k].name}</strong> <span class="muted">${s[k]} / 25</span>
      <p class="muted small" style="margin:6px 0 0">Suggested fields: ${types[k].fields.join(", ")}</p>
    </li>`).join("");
}

/* ---------- Counselor search (live filter) ---------- */
function initCounselorFilters() {
  const list = document.querySelector("#counselor-list");
  if (!list) return;
  const search = document.querySelector("#search"), spec = document.querySelector("#specialty"), rating = document.querySelector("#rating");
  const apply = () => {
    const q = search.value.trim().toLowerCase();
    let shown = 0;
    list.querySelectorAll(".counselor").forEach(c => {
      const ok = c.textContent.toLowerCase().includes(q)
        && (!spec.value || c.dataset.specialty.split("|").includes(spec.value))
        && Number(c.dataset.rating) >= Number(rating.value || 0);
      c.hidden = !ok;
      if (ok) shown++;
    });
    document.querySelector("#no-results").hidden = shown > 0;
  };
  [search, spec, rating].forEach(el => el.addEventListener("input", apply));
}

/* ---------- Slot picking and booking ---------- */
function initSlots() {
  const wrap = document.querySelector("#slot-picker");
  if (!wrap) return;
  const btn = document.querySelector("#book-btn"), chosen = document.querySelector("#chosen-slot");
  wrap.addEventListener("click", e => {
    const slot = e.target.closest(".slot");
    if (!slot || slot.disabled) return;
    wrap.querySelectorAll(".slot").forEach(s => s.classList.remove("selected"));
    slot.classList.add("selected");
    chosen.textContent = `${slot.dataset.day}, ${slot.textContent}`;
    btn.disabled = false;
  });
  document.querySelector("#booking-form").addEventListener("submit", e => {
    e.preventDefault();
    const sel = wrap.querySelector(".slot.selected");
    if (!sel) return;
    sel.disabled = true; sel.classList.remove("selected");
    btn.disabled = true; chosen.textContent = "None";
    document.querySelector("#booking-success").hidden = false;
    toast("Booking requested. The counselor will confirm it.");
  });
}

/* ---------- Simple forms: show a message instead of saving ---------- */
function initDemoForms() {
  document.querySelectorAll("form[data-demo-message]").forEach(form => {
    form.addEventListener("submit", e => {
      e.preventDefault();
      toast(form.dataset.demoMessage);
      if (form.hasAttribute("data-demo-reset")) form.reset();
      if (form.dataset.demoReplace) form.outerHTML = `<p class="muted small" style="margin:8px 0 0">${form.dataset.demoReplace}</p>`;
    });
  });
}

/* ---------- Accept / decline / cancel / approve / remove ---------- */
function initRowActions() {
  const map = {
    accept: ["confirmed", "Confirmed", "Booking confirmed. A meeting link was sent to the student."],
    decline: ["declined", "Declined", "Booking declined. The slot is free again."],
    cancel: ["cancelled", "Cancelled", "Booking cancelled."],
    approve: ["confirmed", "Approved", "Counselor approved. They can now log in."],
    reject: ["declined", "Rejected", "Application rejected."],
    deactivate: ["declined", "Inactive", "Account deactivated."],
    activate: ["confirmed", "Active", "Account reactivated."]
  };
  document.addEventListener("click", e => {
    const remove = e.target.closest("[data-remove]");
    if (remove) { remove.closest("li, tr").remove(); toast("Removed."); return; }

    const btn = e.target.closest("[data-action]");
    if (!btn || !map[btn.dataset.action]) return;
    const action = btn.dataset.action;
    if (action === "cancel" && !confirm("Cancel this booking?")) return;
    const row = btn.closest("li, tr");
    const status = row.querySelector(".status");
    const [cls, label, msg] = map[action];
    if (status) { status.className = `status status-${cls}`; status.textContent = label; }
    if (action === "deactivate" || action === "activate") {
      const off = action === "deactivate";
      btn.dataset.action = off ? "activate" : "deactivate";
      btn.textContent = off ? "Reactivate" : "Deactivate";
      btn.className = `btn ${off ? "btn-outline" : "btn-danger"} btn-sm`;
    } else {
      btn.closest(".row-actions").innerHTML = "";
    }
    toast(msg);
  });
}

/* ---------- Counselor: add availability slot ---------- */
function initSlotForm() {
  const form = document.querySelector("#slot-form");
  if (!form) return;
  form.addEventListener("submit", e => {
    e.preventDefault();
    const d = form.querySelector("#slot-date").value, t = form.querySelector("#slot-time").value;
    const when = new Date(`${d}T${t}`);
    if (when <= new Date()) { toast("Choose a date and time in the future."); return; }
    const li = document.createElement("li");
    li.innerHTML = `<span>${when.toLocaleString("en-GB", { weekday: "short", day: "numeric", month: "short", hour: "numeric", minute: "2-digit" })}</span><button class="btn btn-ghost btn-sm" data-remove>Remove</button>`;
    document.querySelector("#slot-list").appendChild(li);
    form.reset();
    toast("Slot added.");
  });
}

/* ---------- Messages: append a bubble ---------- */
function initChat() {
  const form = document.querySelector("#chat-form");
  if (!form) return;
  const box = document.querySelector("#bubbles");
  box.scrollTop = box.scrollHeight;
  form.addEventListener("submit", e => {
    e.preventDefault();
    const input = form.querySelector("textarea");
    const text = input.value.trim();
    if (!text) return;
    const div = document.createElement("div");
    div.className = "bubble mine";
    div.textContent = text;
    const time = document.createElement("span");
    time.className = "bubble-time";
    time.textContent = "Just now";
    div.appendChild(time);
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    input.value = "";
  });
}

/* ---------- Resources: search and category filter ---------- */
function initResourceFilter() {
  const search = document.querySelector("#resource-search");
  if (!search) return;
  const cat = document.querySelector("#resource-category");
  const apply = () => {
    const q = search.value.trim().toLowerCase();
    let any = false;
    document.querySelectorAll(".resource-group").forEach(g => {
      let shown = 0;
      g.querySelectorAll(".resource").forEach(r => {
        const ok = r.textContent.toLowerCase().includes(q);
        r.hidden = !ok;
        if (ok) shown++;
      });
      g.hidden = shown === 0 || (cat.value && g.dataset.category !== cat.value);
      if (!g.hidden) any = true;
    });
    document.querySelector("#no-resources").hidden = any;
  };
  [search, cat].forEach(el => el.addEventListener("input", apply));
}

/* ---------- Admin: add and hide questions ---------- */
function initQuestions() {
  const form = document.querySelector("#question-form");
  if (!form) return;
  form.addEventListener("submit", e => {
    e.preventDefault();
    const tr = document.createElement("tr");
    const text = document.createElement("td");
    text.textContent = form.querySelector("#qtext").value.trim();
    tr.appendChild(text);
    tr.insertAdjacentHTML("beforeend", `<td>${form.querySelector("#qcat").value}</td><td>Active</td><td><button class="btn btn-ghost btn-sm" data-toggle-question>Hide</button></td>`);
    document.querySelector("#question-rows").prepend(tr);
    form.reset();
    toast("Question added.");
  });
  document.addEventListener("click", e => {
    const b = e.target.closest("[data-toggle-question]");
    if (!b) return;
    const cell = b.closest("tr").children[2];
    const hide = b.textContent === "Hide";
    cell.textContent = hide ? "Hidden" : "Active";
    b.textContent = hide ? "Show" : "Hide";
  });
}
