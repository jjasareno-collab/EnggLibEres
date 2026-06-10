document.addEventListener("DOMContentLoaded", () => {

const faqData = {

  erd_about:
    `<b>What is eResources Day?</b><br><br>
     eResources Day is an annual library event that provides a platform for the College to evaluate and make informed decisions regarding electronic resources and subscriptions for the upcoming academic year.<br><br>
     This year's event features a Mini-Conference on the evolving role of artificial intelligence and open access in higher education, followed by a cocktail-style Fellowship Hour over tea, wine, and cheese. The event will conclude with the Library Faculty Committee's annual planning session and workshop, focusing on strategic priorities and key initiatives for the year ahead.<br><br>
     Click here to <a href="http://localhost/Engglib/aboutus.php">learn more</a>!`,

  erd_dates:
    `<b>When is eResources Day?</b><br><br>
     eResources Day 2026 will be held from <b>June 30 to July 2, 2026</b>.<br><br>
     📅 <b>June 30 (Day 1):</b> Mini-Conference themed <em>"The AI and Open Access Paradox: Navigating Complexity in Teaching and Learning"</em>, followed by a Fellowship Hour for networking and engagement with library partners.<br><br>
     📅 <b>July 1 (Day 2):</b> Presentation of electronic resources and services by participating partners for the Library Faculty Committee's consideration.<br><br>
     📅 <b>July 2 (Day 3):</b> Library Faculty Committee (LFC) Planning Workshop.`,

  erd_venue:
    `<b>Where will eResources Day be held?</b><br><br>
     The event will take place at the <b>Learning Commons</b>, located behind the UP Alumni Engineers Centennial Hall, University of the Philippines Diliman, Quezon City, Metro Manila.<br><br>
     Please refer to the <a href="http://localhost/Engglib/venue.php">map</a> for directions.`,

  erd_who:
    `<b>Who can attend eResources Day?</b><br><br>
     The event is open to:<br>
     • Invited Library Partners<br>
     • COE Faculty Members<br>
     • COE Officials<br>
     • Members of the COE Library Faculty Committee<br>
     • Other designated University stakeholders`,

  erd_registration:
    `<b>How do I register for eResources Day?</b><br><br>
     To register, please complete the online registration form:<br>
     🔗 <a href="https://docs.google.com/forms/d/e/1FAIpQLScG-sqN4jN-iMXMQX1dkmriaO21JHlTK5vRZS4vtfh6ZZD0BA/viewform" target="_blank">Registration Form</a><br><br>
     After submitting, wait for the email confirmation.`,

  erd_fee:
    `<b>Is there a registration fee?</b><br><br>
     No. Participation in eResources Day is <b>free of charge</b>. However, pre-registration is required to confirm eligibility to participate.`,

  erd_hybrid:
    `<b>Is the event hybrid or face-to-face only?</b><br><br>
     Only the <b>Mini-Conference on June 30</b> will be conducted in a <b>hybrid setup</b>. The rest of the eResources Day activities will be held <b>onsite</b> at the Learning Commons.`,

  erd_days:
    `<b>Can I join only specific days?</b><br><br>
     Yes. Participants may attend selected days depending on their role or invitation, especially for partner presentations or the LFC workshop.`,

  erd_cancel:
    `<b>What if I cannot attend after registering?</b><br><br>
     If you are unable to attend, please inform the organizers as soon as possible through the contact email so your slot may be properly managed.<br><br>
     📧 engglib.upd@up.edu.ph`,

  erd_dresscode:
    `<b>What is the prescribed dress code?</b><br><br>
     The prescribed dress code is <b>smart casual attire</b>. This may include:<br>
     ✅ Collared shirts or blouses<br>
     ✅ Polo shirts<br>
     ✅ Dress pants, slacks, chinos, skirts, or dresses of appropriate length<br>
     ✅ Closed or neat footwear<br><br>
     ❌ Please avoid slippers, shorts, sleeveless shirts (sando), or other informal clothing.`,

  erd_parking:
    `<b>Is parking available?</b><br><br>
     Yes, parking spaces are available in front of the venue. Please refer to the <a href="http://localhost/Engglib/venue.php">map</a> for designated parking areas.`,

  erd_meals:
    `<b>Will meals or refreshments be provided?</b><br><br>
     Yes. Confirmed participants will be provided with:<br>
     🍽️ Snacks<br>
     ☕ Light refreshments<br>
     🥗 Lunch for the duration of the event.`,

  erd_wifi:
    `<b>Will there be Wi-Fi access during the event?</b><br><br>
     Yes. Institutional Wi-Fi will be available at the venue, and login details will be provided onsite.`,

  erd_contact:
    `<b>Who should be contacted for immediate concerns?</b><br><br>
     For immediate concerns:<br>
     📧 Email: <b>engglib.upd@up.edu.ph</b><br>
     📞 Phone: (+63 2) 8981 8500 local 3251–3252`,
};


const intents = [
  { keys: ["what is eresources day", "about the event", "about eresources", "purpose", "what is this", "who organized", "organizer", "engglib", "what is erd"], answer: faqData.erd_about },
  { keys: ["date", "when", "kailan", "june", "july", "how long", "days event", "schedule", "program", "agenda"], answer: faqData.erd_dates },
  { keys: ["venue", "learning commons", "where is the event", "location", "where is it held", "saan", "where will"], answer: faqData.erd_venue },
  { keys: ["who can attend", "who can join", "who is invited", "eligible", "open to", "attendees"], answer: faqData.erd_who },
  { keys: ["register", "registration", "sign up", "signup", "how to join", "how to attend", "enroll", "reference number"], answer: faqData.erd_registration },
  { keys: ["fee", "free", "cost", "paid", "charge"], answer: faqData.erd_fee },
  { keys: ["hybrid", "online", "virtual", "face-to-face", "onsite", "on-site", "setup"], answer: faqData.erd_hybrid },
  { keys: ["specific day", "selected day", "only one day", "can i join only", "partial"], answer: faqData.erd_days },
  { keys: ["cancel", "cannot attend", "can't attend", "unable to attend", "withdraw"], answer: faqData.erd_cancel },
  { keys: ["dress", "attire", "wear", "clothing", "outfit", "smart casual", "dresscode"], answer: faqData.erd_dresscode },
  { keys: ["parking", "park", "car", "vehicle", "transport", "directions", "how to get", "commute", "jeep", "mrt", "grab"], answer: faqData.erd_parking },
  { keys: ["meal", "food", "lunch", "snack", "refreshment", "eat", "catering"], answer: faqData.erd_meals },
  { keys: ["wifi", "wi-fi", "internet", "connection", "network"], answer: faqData.erd_wifi },
  { keys: ["contact", "email", "phone", "reach", "get in touch", "inquir", "concern"], answer: faqData.erd_contact },
];

function getResponse(input) {
  const text = input.toLowerCase();
  for (let intent of intents) {
    if (intent.keys.some(k => text.includes(k))) return intent.answer;
  }
  return `🤔 I'm not sure about that one!<br><br>
    Try one of the quick reply buttons below, or ask me about:<br>
    • <b>What is eResources Day</b><br>
    • <b>Dates &amp; schedule</b><br>
    • <b>Venue &amp; directions</b><br>
    • <b>Who can attend</b><br>
    • <b>Registration</b><br>
    • <b>Dress code</b><br>
    • <b>Meals &amp; Wi-Fi</b><br>
    • <b>Parking</b><br>
    • <b>Contact</b><br><br>
    📧 You can also email us at <b>engglib.upd@up.edu.ph</b>`;
}


const chatHeader = document.getElementById("chat-header");
if (chatHeader) {
  chatHeader.innerHTML = `
    <div class="chat-header-avatar">
      <img src="img/engilib.png" alt="EngiLib" />
    </div>
    <div class="chat-header-info">
      <div class="chat-header-name">EnggLib — eResources Day</div>
      <div class="chat-header-sub">UP Diliman College of Engineering Library</div>
    </div>
    <div class="chat-status-dot" title="Online"></div>
    <button id="chat-close-btn" aria-label="Close chat">✕</button>
  `;
}

const chatToggle   = document.getElementById("chat-toggle");
const chatbox      = document.getElementById("chatbox");
const chatContent  = document.getElementById("chat-content");
const quickReplies = document.getElementById("quick-replies");

let inactivityTimer;

const quickQuestions = [
  "What is eResources Day?",
  "When is eResources Day?",
  "Where will eResources Day be held?",
  "Who can attend eResources Day?",
  "How do I register for eResources Day?",
  "Is there a registration fee?",
  "Is the event hybrid or face-to-face only?",
  "Can I join only specific days of the event?",
  "What happens if I cannot attend after registering?",
  "What is the prescribed dress code for the event?",
  "Is parking available?",
  "Will meals or refreshments be provided?",
  "Will there be Wi-Fi access during the event?",
  "Who should be contacted for immediate concerns?",
];

function renderQuickReplies() {
  quickReplies.innerHTML = "";
  quickQuestions.forEach(q => {
    const btn = document.createElement("button");
    btn.className = "quick-btn";
    btn.textContent = q;
    btn.onclick = () => sendMessage(q);
    quickReplies.appendChild(btn);
  });
}

chatToggle.addEventListener("click", () => {
  chatbox.classList.toggle("open");
  if (chatbox.classList.contains("open")) {
    resetInactivityTimer();
  }
});

document.addEventListener("click", e => {
  if (e.target && e.target.id === "chat-close-btn") {
    chatbox.classList.remove("open");
    clearTimeout(inactivityTimer);
  }
});

function appendMessage(sender, text) {
  const msg = document.createElement("div");
  msg.classList.add("msg");
  msg.innerHTML = `<div class="${sender === "you" ? "you" : "engglib"}">${text}</div>`;
  chatContent.appendChild(msg);
  chatContent.scrollTop = chatContent.scrollHeight;
}

function sendMessage(forcedText) {
  const text = forcedText;
  if (!text) return;
  appendMessage("you", text);
  resetInactivityTimer();
  appendMessage("engglib", getResponse(text));
}

function resetInactivityTimer() {
  clearTimeout(inactivityTimer);
  inactivityTimer = setTimeout(() => chatbox.classList.remove("open"), 60000);
}

renderQuickReplies();
appendMessage("engglib",
  `Hi there! 
   Have questions or concerns about eResources Day?
  These FAQs might help.`
);

});
