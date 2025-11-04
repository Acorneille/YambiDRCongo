document.addEventListener('DOMContentLoaded', () => {
  // 🔄 Panel Switching (for dashboard-panel sections)
  function switchDashboardPanel(panelKey) {
    document.querySelectorAll('.dashboard-panel').forEach(panel => {
      panel.style.display = 'none';
    });

    const panel = document.getElementById(`panel-${panelKey}`);
    const title = document.getElementById('panel-title');

    if (panel && title) {
      panel.style.display = 'block';
      title.textContent = `Managing: ${panelKey.replace('-', ' ').toUpperCase()}`;
    }
  }
   // 👤 Profile Dropdown Toggle
  
  function toggleProfileDropdown() {
  const dropdown = document.getElementById('profile-dropdown');
  dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex';
	}
	
  // ❌ Close dropdown when clicking outside
  document.addEventListener('click', event => {
    const trigger = document.getElementById('profile-trigger');
    const dropdown = document.getElementById('profile-dropdown');
    if (!trigger.contains(event.target) && !dropdown.contains(event.target)) {
      dropdown.classList.remove('active');
    }
  });

  // 📂 Sidebar Submenu Toggle
  function toggleSubmenu(id) {
    const submenu = document.getElementById(id);
    submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
  }

  // 🧱 Inject HTML into dashboard content
  function renderContent(html) {
    const content = document.querySelector('.dashboard-content');
    content.innerHTML = html;
  }

  // 👤 My Account & Settings Panels
  function showPanel(panelId) {
    if (panelId === 'myaccount') {
      renderContent(`
        <div class="panel">
          <img src="user-profile.jpg" alt="User Picture" class="profile-pic">
          <h2>Corneille</h2>
          <p><strong>Contact:</strong> corneille@example.com | +971-XXX-XXXX</p>
          <p><strong>Business Name:</strong> Yambi Global Services</p>
          <p><strong>Location:</strong> Abu Dhabi, UAE</p>
          <p><strong>Role:</strong> Software Engineer & Support Lead</p>
          <label class="clickable-label" onclick="downloadVCard()">Download Contact Card</label>
        </div>
      `);
    }

    if (panelId === 'setting') {
      renderContent(`
        <div class="panel">
          <h2>Change Password</h2>
          <form onsubmit="updatePassword(event)">
            <label>Temporary Password:</label>
            <input type="password" id="temp-password" required>
            <label>New Password:</label>
            <input type="password" id="new-password" required>
            <button type="submit">Update Password</button>
          </form>
          <p>Password must be at least 8 characters, include a number and a symbol.</p>
        </div>
      `);
    }
  }

  // 📋 Booking Tabs
  function showTab(tabId) {
    const status = tabId.replace('bookings-', '');
    const bookings = getBookingsByStatus(status);

    const listItems = bookings.map(b => `
      <li onclick="showBookingDetails('${b.reference}')">
        <strong>${b.name}</strong> - ${b.service}<br>
        Passport: ${b.passport}
      </li>
    `).join('');

    renderContent(`
      <div class="panel">
        <h2>${status.charAt(0).toUpperCase() + status.slice(1)} Bookings</h2>
        <input type="text" id="booking-search" placeholder="Search bookings..." oninput="filterBookings()">
        <ul id="booking-list">${listItems}</ul>
      </div>
    `);
  }

  // 📄 Booking Details Viewer
  function showBookingDetails(ref) {
    const booking = getBookingByRef(ref);
    renderContent(`
      <div class="panel">
        <h3>Booking Reference: ${booking.reference}</h3>
        <p><strong>Name:</strong> ${booking.name}</p>
        <p><strong>Service:</strong> ${booking.service}</p>
        <p><strong>Check-in:</strong> ${booking.checkin}</p>
        <p><strong>Check-out:</strong> ${booking.checkout}</p>
        <p><strong>Preferences:</strong> ${booking.preferences.join(', ')}</p>
      </div>
    `);
  }

  // 🔍 Booking Search Filter
  function filterBookings() {
    const query = document.getElementById('booking-search').value.toLowerCase();
    document.querySelectorAll('#booking-list li').forEach(item => {
      item.style.display = item.textContent.toLowerCase().includes(query) ? 'block' : 'none';
    });
  }

  // 🔐 Password Update Handler
  function updatePassword(event) {
    event.preventDefault();
    const temp = document.getElementById('temp-password').value;
    const newPass = document.getElementById('new-password').value;
    alert(`Password updated from "${temp}" to "${newPass}"`);
  }

  // 🧪 Booking Data Generator
  function getBookingsByStatus(status) {
    const services = ['Hotel', 'Flight', 'Train', 'Tour'];
    const prefixMap = { Hotel: 'H', Flight: 'F', Train: 'T', Tour: 'S' };
    const count = status === 'pending' ? 50 : status === 'canceled' ? 20 : 50;

    return Array.from({ length: count }, (_, i) => {
      const service = services[i % services.length];
      return {
        reference: `${prefixMap[service]}${10000 + i}`,
        name: `Customer ${i + 1}`,
        passport: `P${9000 + i}`,
        service,
        checkin: '2025-11-01',
        checkout: '2025-11-05',
        preferences: ['Late check-in', 'Vegan meals']
      };
    });
  }

  function getBookingByRef(ref) {
    const all = [
      ...getBookingsByStatus('pending'),
      ...getBookingsByStatus('success'),
      ...getBookingsByStatus('canceled')
    ];
    return all.find(b => b.reference === ref);
  }

  // 📝 Submit New Activity
  function submitNewActivity(event) {
    event.preventDefault();
    const type = document.getElementById('activity-type')?.value;
    const description = document.getElementById('activity-description')?.value;
    if (type) alert(`Activity request for "${type}" submitted.`);
  }

  // 🎟️ Support Ticket & Chatbot Logic
  const openBtn = document.getElementById('open-ticket-btn');
  const badge = document.getElementById('notification-badge');
  const supportForm = document.getElementById('ticket-form-panel');
  const closeForm = document.getElementById('close-ticket-panel');
  const chatbot = document.getElementById('chatbot-panel');
  const closeChatbot = document.getElementById('close-chatbot');

  let unreadCount = 3;

  if (badge && unreadCount > 0) {
    badge.textContent = unreadCount;
    badge.style.display = 'inline-block';
  }

  if (badge && chatbot) {
    badge.addEventListener('click', e => {
      e.stopPropagation();
      chatbot.classList.add('open');
      badge.style.display = 'none';
      unreadCount = 0;
    });
  }

  if (openBtn && supportForm) {
    openBtn.addEventListener('click', e => {
      if (e.target === badge) return;
      supportForm.classList.add('open');
      document.body.classList.add('ticket-overlay');
    });
  }

  if (closeForm && supportForm) {
    closeForm.addEventListener('click', () => {
      supportForm.classList.remove('open');
      document.body.classList.remove('ticket-overlay');
    });
  }

  if (closeChatbot && chatbot) {
    closeChatbot.addEventListener('click', () => {
      chatbot.classList.remove('open');
    });
  }

  // 🌍 Expose functions globally
  window.showPanel = showPanel;
  window.showTab = showTab;
  window.toggleSubmenu = toggleSubmenu;
  window.submitNewActivity = submitNewActivity;
  window.toggleProfileDropdown = toggleProfileDropdown;
  window.switchDashboardPanel = switchDashboardPanel;
  window.showBookingDetails = showBookingDetails;
});

// 💬 Chat Message Stub
function sendChatMessage() {
  const input = document.getElementById('chat-input');
  const message = input.value.trim();
  if (message) {
    const chat = document.getElementById('chat-messages');
    const msg = document.createElement('div');
    msg.textContent = `You: ${message}`;
    chat.appendChild(msg);
    input.value = '';
    chat.scrollTop = chat.scrollHeight;
  }
}
document.addEventListener('DOMContentLoaded', () => {
  const vendorHeading = document.getElementById('vendor-name-heading');
  const subscriptionHeading = document.getElementById('subscription-heading');
  const accountActions = document.getElementById('account-actions');
  const subscriptionList = document.getElementById('subscription-list');

  // 🧑‍💼 Set Vendor Name
  vendorHeading.textContent = currentUser.name;

  // ⚙️ Inject Account Actions
  accountActions.innerHTML = `
    <li><label onclick="showPanel('myaccount')" class="clickable-label">My Account</label></li>
    <li><label onclick="showPanel('setting')" class="clickable-label">Setting</label></li>
    <li>
      <label onclick="toggleSubmenu('bookings-submenu')" class="clickable-label">All My Bookings ▸</label>
      <div id="bookings-submenu" class="submenu">
        <label onclick="showTab('bookings-pending')" class="clickable-label">Pending</label>
        <label onclick="showTab('bookings-success')" class="clickable-label">Successful</label>
        <label onclick="showTab('bookings-canceled')" class="clickable-label">Canceled</label>
      </div>
    </li>
  `;

  // 🧾 Set Subscription Heading
  subscriptionHeading.textContent = "My Subscription Package";

  // 🧭 Inject Subscription Services
  const serviceLabels = {
    hotel: "Hotels",
    flight: "Flights",
    train: "Trains",
    ride: "Ride (Bus/Taxi)",
    boat: "Boats",
    rent: "Houses & Appartements",
    restaurant: "Restaurants & Bars",
    tour: "Attractions & Tours"
  };

  subscriptionList.innerHTML = currentUser.allowedServices.map(service => `
    <li><label onclick="showPanel('${service}')" class="clickable-label">${serviceLabels[service]}</label></li>
  `).join('') + `
    <br/><li><label onclick="showPanel('request-activity')" class="clickable-label">Request New Activity</label></li>
  `;
});

