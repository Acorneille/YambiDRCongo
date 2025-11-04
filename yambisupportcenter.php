<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="HandheldFriendly" content="true">
  <title>Yambi Support Admin Center</title>

  <!-- ✅ Styles and Scripts -->
  <link rel="stylesheet" href="assets/css/yambiadminstyle.css" />
  <script src="assets/js/yambi_admin.js" defer></script>
</head>
<body>

 <!-- 🧢 Header -->
 <header class="admin-header">
    <div class="header-content">
		<a href="#" class="logo">Yambi.com</a>
		<h1>Welcome, Support Admin</h1>
		<div class="profile-menu">
			<button class="profile-toggle" onclick="toggleProfileMenu()">Support Profile ▾</button>
			<div id="profile-dropdown" class="profile-dropdown">
			  <a href="#">My Account</a>			  
			  <a href="#">Settings</a>
			  <a href="logout.php">Log Out</a>
			</div>
		</div>
		<div class="status-menu">
			<button class="status-toggle" onclick="toggleStatusMenu()">Status ▾</button>
			<div id="status-dropdown" class="status-dropdown">			  
			  <a href="#">Available</a>
			  <a href="#">On Case</a>
			  <a href="#">Offline</a>
			  <a href="#">Refresh</a>
			</div>
		</div>
    </div>
 </header>
	
	<!-- 📦 Dashboard Layout -->
	<div class="dashboard-layout">
		<!-- 📋 Sidebar -->
		<aside class="sidebar-nav">
		<h3>Support Admin Center</h3>
			<ul>
				<li>
					<button data-submenu-toggle="tickets-submenu">All Tickets ▸</button>
					<div id="tickets-submenu" class="submenu">
						<button data-tab="vendor-tickets">Vendor Tickets</button>
						<button data-tab="customer-tickets">Customer Tickets</button>
					</div>
				</li>
				<li><button data-tab="manage-agents">Support Agents Status</button></li>
				<li><button data-tab="create-agent">Create Support Agent</button></li>
				<li><button data-submenu-toggle="support-submenu">Create Support Dashboards ▸</button></li>
				
			</ul>
		</aside>	

		<!-- 📄 Main Content -->
		<main class="main-content">
			<!-- Vendor Tickets -->
			<section id="vendor-tickets" class="admin-panel" style="max-height: 500px; overflow-y: auto; margin-top: 1rem;">
				<h2>Vendor Support Tickets</h2>
				<table class="ticket-table">
					<thead>
					  <tr>
						<th>Ticket ID</th>
						<th>Vendor</th>
						<th>Issue</th>
						<th>Status</th>
						<th>Assigned to</th>
					  </tr>
					</thead>
					<tbody id="vendor-ticket-body"></tbody>
				</table>
			</section>

			<!-- Customer Tickets -->
			<section id="customer-tickets" class="admin-panel" style="display:none;">
			  <h2>Customer Support Tickets</h2>
			  <table class="ticket-table">
				<thead>
				  <tr>
					<th>Ticket ID</th>
					<th>Customer</th>
					<th>Issue</th>
					<th>Status</th>
					<th>Assigned to</th>
				  </tr>
				</thead>
				<tbody id="customer-ticket-body"></tbody>
			  </table>
			</section>

			<!-- Manage Agents -->
			<section id="manage-agents" class="admin-panel" style="display:none;">
				<h2>Support Agents Status</h2>

				<!-- 🔍 Filter -->
				<label for="status-filter">Filter by Status:</label>
					<select id="status-filter" onchange="filterAgentsByStatus(this.value)">
						<option value="all">All</option>
						<option value="available">Available</option>
						<option value="on-case">On Case</option>
						<option value="offline">Offline</option>
					</select>

				<!-- 🧑‍💻 Agent List -->
				<div class="agent-status-list" style="max-height: 500px; overflow-y: auto; margin-top: 1rem;">
					<table class="agent-status-table">
					  <thead>
						<tr>
						  <th>Name</th>
						  <th>Email</th>
						  <th>Status</th>
						</tr>
					  </thead>
					  <tbody id="agent-status-body">
						<!-- JavaScript injects agent rows -->
					  </tbody>
					</table>
				</div>
			</section>


			<!-- Create Agent -->
			<section id="create-agent" class="admin-panel" style="display:none;">
				<h2>Create Support Agent</h2>
				<form action="backend/create_agent.php" method="POST">
					<label>Name</label>
						<input type="text" name="agent_name" required>
					<label>Email</label>
						<input type="email" name="agent_email" required>
					<label>Phone</label>
						<input type="text" name="agent_phone">
					<label>Temporary Password</label>
						<input type="text" name="agent_password" value="<?= bin2hex(random_bytes(4)); ?>" readonly>
						<small>Agent can change this password in their dashboard.</small>
					<label>Role</label>
					<select name="agent_scope" required>
						<option value="vendor">Vendor Only</option>
						<option value="customer">Customer Only</option>
						<option value="both">Both</option>
					</select>
					<button type="submit">Create Agent</button>
				</form>
			</section>

			<!-- Vendor Support Open -->
			<section id="vendor-support-open" class="admin-panel" style="display:none;">
			  <h2>Vendor Support – Open Tickets</h2>
			  <table class="support-table">
				<thead>
				  <tr>
					<th>Ticket ID</th>
					<th>Vendor</th>
					<th>Issue</th>
					<th>Submitted</th>
					<th>Status</th>
					<th>Assigned to</th>
				  </tr>
				</thead>
				<tbody id="vendor-support-open-body"></tbody>
			  </table>
			</section>
		  </main>
	</div>

  <!-- 🧠 Scripts -->
  <script>
    function showTab(tabId) {
      document.querySelectorAll('.admin-panel').forEach(panel => {
        panel.style.display = 'none';
      });
      const selected = document.getElementById(tabId);
      if (selected) selected.style.display = 'block';

      // Optional: Load content dynamically
      if (tabId === 'vendor-tickets') loadVendorTickets();
    }

    function toggleSubmenu(id) {
      const submenu = document.getElementById(id);
      submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
    }

    function toggleProfileMenu() {
      const menu = document.getElementById('profile-dropdown');
      menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }

    document.addEventListener('click', function (e) {
      const toggle = document.querySelector('.profile-toggle');
      const dropdown = document.getElementById('profile-dropdown');
      if (!toggle.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
      }
    });

    function loadVendorTickets() {
      const body = document.getElementById('vendor-ticket-body');
      body.innerHTML = '';
      for (let i = 1; i <= 50; i++) {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td>TCK-V${i}</td>
          <td>Vendor ${i}</td>
          <td>Issue description ${i}</td>
          <td>Open</td>
          <td>
            <select>
              <option value="">Assigned to...</option>
              <option value="agent1">Alice</option>
              <option value="agent2">Bob</option>
            </select>
          </td>
        `;
        body.appendChild(row);
      }
    }
	//support agent Status
	const agentStatusData = [];

		function generateSampleAgents() {
		  const statuses = ['available', 'on-case', 'offline'];
		  agentStatusData.length = 0;

		  for (let i = 1; i <= 50; i++) {
			const status = statuses[Math.floor(Math.random() * statuses.length)];
			agentStatusData.push({
			  name: `Agent ${i}`,
			  email: `agent${i}@yambi.com`,
			  status: status
			});
		  }

		  renderAgentStatusTable(agentStatusData);
		}

		function renderAgentStatusTable(data) {
		  const body = document.getElementById('agent-status-body');
		  body.innerHTML = '';

		  data.forEach(agent => {
			const row = document.createElement('tr');
			row.innerHTML = `
			  <td>${agent.name}</td>
			  <td>${agent.email}</td>
			  <td><span class="status-badge status-${agent.status}">${formatStatus(agent.status)}</span></td>
			`;
			body.appendChild(row);
		  });
		}

		function formatStatus(status) {
		  if (status === 'available') return 'Available';
		  if (status === 'on-case') return 'On Case';
		  if (status === 'offline') return 'Offline';
		  return status;
		}

		function filterAgentsByStatus(status) {
		  if (status === 'all') {
			renderAgentStatusTable(agentStatusData);
		  } else {
			const filtered = agentStatusData.filter(agent => agent.status === status);
			renderAgentStatusTable(filtered);
		  }
		}

  </script>

  <!-- 🧾 Footer -->
  <footer class="landing-footer">
    <p>&copy; 2025 YambiDRCongo | Powered by ABTC</p>
  </footer>

</body>
</html>