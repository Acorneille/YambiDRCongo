document.addEventListener('DOMContentLoaded', () => {
  // 🔁 Tab Switching
  const panels = document.querySelectorAll('.admin-panel');
  const tabButtons = document.querySelectorAll('[data-tab]');
  tabButtons.forEach(button => {
    button.addEventListener('click', () => showTab(button.getAttribute('data-tab')));
  });

  // 📂 Submenu Toggle
  document.querySelectorAll('[data-submenu-toggle]').forEach(button => {
    button.addEventListener('click', () => {
      const submenu = document.getElementById(button.getAttribute('data-submenu-toggle'));
      if (submenu) submenu.classList.toggle('active');
    });
  });

  // 👤 Profile & 📶 Status Dropdowns
  setupDropdown('.profile-toggle', '#profile-dropdown');
  setupDropdown('.status-toggle', '#status-dropdown');

  function setupDropdown(toggleSelector, dropdownSelector) {
    const toggle = document.querySelector(toggleSelector);
    const dropdown = document.querySelector(dropdownSelector);

    toggle?.addEventListener('click', () => {
      dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', (e) => {
      if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
      }
    });
  }

  // 🧑‍💻 Agent Status Logic
  const agentStatusData = [];
  generateSampleAgents();

  function generateSampleAgents() {
    const statuses = ['available', 'on-case', 'offline'];
    agentStatusData.length = 0;

    for (let i = 1; i <= 50; i++) {
      agentStatusData.push({
        name: `Agent ${i}`,
        email: `agent${i}@yambi.com`,
        status: statuses[Math.floor(Math.random() * statuses.length)]
      });
    }

    renderAgentStatusTable(agentStatusData);
  }

  function renderAgentStatusTable(data) {
    const body = document.getElementById('agent-status-body');
    body.innerHTML = data.map(agent => `
      <tr>
        <td>${agent.name}</td>
        <td>${agent.email}</td>
        <td><span class="status-badge status-${agent.status}">${formatStatus(agent.status)}</span></td>
      </tr>
    `).join('');
  }

  function formatStatus(status) {
    return {
      'available': 'Available',
      'on-case': 'On Case',
      'offline': 'Offline'
    }[status] || status;
  }

  document.getElementById('status-filter')?.addEventListener('change', (e) => {
    const status = e.target.value;
    const filtered = status === 'all' ? agentStatusData : agentStatusData.filter(agent => agent.status === status);
    renderAgentStatusTable(filtered);
  });

  // 🧾 Load Vendor Tickets
  function loadVendorTickets() {
    const body = document.getElementById('vendor-ticket-body');
    body.innerHTML = Array.from({ length: 50 }, (_, i) => `
      <tr>
        <td>TCK-V${i + 1}</td>
        <td>Vendor ${i + 1}</td>
        <td>Issue description ${i + 1}</td>
        <td>Open</td>
        <td>
          <select>
            <option value="">Assign to...</option>
            <option value="agent1">Alice</option>
            <option value="agent2">Bob</option>
          </select>
        </td>
      </tr>
    `).join('');
  }

  // 📦 Sample Data
  const vendorRequests = [...];
  const activityRequests = [...];
  const registeredVendors = [...];
  const bookings = {...};

  // 🧩 Inject Data
  function loadVendorRequests() {
    const tbody = document.getElementById('vendor-request-body');
    tbody.innerHTML = vendorRequests.map(v => `
      <tr>
        <td>${v.name}</td>
        <td>${v.city}</td>
        <td>${v.contact}</td>
        <td><a href="/certificates/${v.certificate}" target="_blank">View</a></td>
        <td>
          <button onclick="approveVendor('${v.name}')">Approve</button>
          <button onclick="rejectVendor('${v.name}')">Reject</button>
        </td>
      </tr>
    `).join('');
  }

  function loadActivityRequests() {
    const tbody = document.getElementById('activity-requests-body');
    tbody.innerHTML = activityRequests.map(a => `
      <tr>
        <td>${a.vendor}</td>
        <td>${a.activity}</td>
        <td>${a.status}</td>
        <td>
          <button onclick="approveActivity('${a.vendor}', '${a.activity}')">Approve</button>
          <button onclick="rejectActivity('${a.vendor}', '${a.activity}')">Reject</button>
        </td>
      </tr>
    `).join('');
  }

  function loadRegisteredVendors() {
    const tbody = document.getElementById('vendor-list-body');
    tbody.innerHTML = registeredVendors.map(v => `
      <tr>
        <td>${v.name}</td>
        <td>${v.email}</td>
        <td>${v.activities}</td>
        <td>${v.status}</td>
      </tr>
    `).join('');
  }

  function loadBookings(status) {
    const tbodyId = {
      pending: 'pending-bookings-body',
      success: 'successful-bookings-body',
      canceled: 'canceled-bookings-body'
    }[status];

    const tbody = document.getElementById(tbodyId);
    const data = bookings[status];

    tbody.innerHTML = data.map(b => {
      return status === 'pending'
        ? `<tr><td>${b.customer}</td><td>${b.time}</td><td>${b.status}</td></tr>`
        : `<tr><td>${b.customer}</td><td>${b.vendor}</td><td>${b.type}</td><td>${b.time}</td><td>${b.status}</td></tr>`;
    }).join('');
  }

  // 🛠️ Action Handlers
  window.approveVendor = name => alert(`Vendor "${name}" approved.`);
  window.rejectVendor = name => alert(`Vendor "${name}" rejected.`);
  window.approveActivity = (vendor, activity) => alert(`Activity "${activity}" for "${vendor}" approved.`);
  window.rejectActivity = (vendor, activity) => alert(`Activity "${activity}" for "${vendor}" rejected.`);

  // 🚀 Initial Load
  loadVendorRequests();
  loadActivityRequests();
  loadRegisteredVendors();
  loadBookings('pending');
  loadBookings('success');
  loadBookings('canceled');
  loadVendorTickets();

  // 🌍 Global Tab Display
  window.showTab = function(tabId) {
    panels.forEach(panel => panel.style.display = 'none');
    const target = document.getElementById(tabId);
    if (target) target.style.display = 'block';
  };
});