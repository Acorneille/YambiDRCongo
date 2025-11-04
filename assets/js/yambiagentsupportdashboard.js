// Toggle visibility of dropdown or submenu
function toggleMenu(id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.style.display = el.style.display === 'block' ? 'none' : 'block';
}

// Set agent initial (should be called once on page load)
function setAgentInitial(name) {
  const initial = name?.charAt(0).toUpperCase() || '?';
  const el = document.getElementById("agent-initial");
  if (el) el.textContent = initial;
}

// Show a specific panel and hide others
function showPanel(id) {
  document.querySelectorAll('.panel').forEach(panel => {
    panel.style.display = 'none';
  });
  const target = document.getElementById(id);
  if (target) target.style.display = 'block';
}

// Open chat dashboard with ticket details
function openChat(ticketId, customerName, issueTitle) {
  showPanel('chat-dashboard');
  document.getElementById('chat-ticket-id').textContent = ticketId;
  document.getElementById('chat-customer-name').textContent = customerName;
  document.getElementById('chat-issue-title').textContent = issueTitle;
  document.getElementById('chat-window').innerHTML = '';
}

// Send a message in the chat
function sendMessage() {
  const input = document.getElementById('chat-input');
  const message = input?.value.trim();
  if (message) {
    const chatWindow = document.getElementById('chat-window');
    const msg = document.createElement('div');
    msg.textContent = `Agent: ${message}`;
    chatWindow.appendChild(msg);
    input.value = '';
    chatWindow.scrollTop = chatWindow.scrollHeight;
  }
}

// Close ticket and redirect to closed tickets panel
function closeTicket() {
  alert('Ticket closed and moved to My Closed Tickets.');
  showPanel('my-closed-tickets');
}

// Sample open tickets
const openTickets = [
  { id: "TCK-101", customer: "John Doe", issue: "Login failure" },
  { id: "TCK-102", customer: "Jane Smith", issue: "Billing discrepancy" },
  { id: "TCK-103", customer: "Ali Khan", issue: "Account locked" }
];

// Load open tickets into list
function loadOpenTickets() {
  const list = document.getElementById("open-ticket-list");
  if (!list) return;
  list.innerHTML = "";

  openTickets.forEach(ticket => {
    const item = document.createElement("li");
    item.textContent = `${ticket.id} - ${ticket.customer} (${ticket.issue})`;
    item.style.cursor = "pointer";
    item.onclick = () => openChat(ticket.id, ticket.customer, ticket.issue);
    list.appendChild(item);
  });
}

// Initialize dashboard on load
document.addEventListener("DOMContentLoaded", () => {
  setAgentInitial("Alex"); // Replace with dynamic name if needed
  loadOpenTickets();
});
