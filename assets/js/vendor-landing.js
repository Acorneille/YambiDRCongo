// Unified form toggle function

	function toggleForms(target) {
	  document.getElementById('signin-popup').style.display = 'none';
	  document.getElementById('signup-form-section').style.display = 'none';

	  if (target === 'signin') {
		document.getElementById('signin-popup').style.display = 'block';
		document.getElementById('signin-popup').scrollIntoView({ behavior: 'smooth' });
	  } else if (target === 'register') {
		document.getElementById('signup-form-section').style.display = 'block';
		document.getElementById('signup-form-section').scrollIntoView({ behavior: 'smooth' });
	  }
	}
// Track selected plan
	let selectedPlan = null;

// Hide all panels
  Object.values(panels).forEach(id => {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
  });

  // Show the requested panel
  const targetPanel = document.getElementById(panels[target]);
  if (targetPanel) {
    targetPanel.style.display = 'block';
    targetPanel.scrollIntoView({ behavior: 'smooth' });
  }
}

// Select a subscription plan
function selectPlan(plan) {
  selectedPlan = plan;
  document.getElementById('next-button').style.display = 'inline-block';
}

// Proceed to registration form with selected plan pre-filled
function showSignupForm() {
  if (!selectedPlan) {
    alert('Please select a subscription plan first.');
    return;
  }

  toggleForms('register');

  // Pre-fill the subscription dropdown
  const dropdown = document.getElementById('subscription_package');
  if (dropdown) dropdown.value = selectedPlan;

  generateDynamicFields(selectedPlan);
}

// Go back to subscription plans
function goBackToPlans() {
  toggleForms('signup');
}

// Handle Sign In
function handleSignIn(event) {
  event.preventDefault();
  alert('Signed in successfully!');
  // TODO: Add actual login logic or redirect
}

// Handle Final Signup
function handleFinalSignup(event) {
  event.preventDefault();
  alert(`Account created with ${selectedPlan} plan!`);
  // TODO: Save user data and redirect to vendor dashboard
}

// Generate dynamic fields based on selected plan
function generateDynamicFields(plan) {
  const container = document.getElementById('dynamic-fields');
  if (!container) return;

  const planLabels = {
    basic: 'Yambi Business Basic',
    premier: 'Yambi Premier Plan',
    enterprise: 'Yambi Enterprise',
    premium: 'Yambi Premium Gold',
    gold: 'Yambi Premium Gold'
  };

  const label = planLabels[plan] || 'Unknown Plan';
  container.innerHTML = `
    <div class="selected-plan-display">
      <p><strong>Selected Plan:</strong> ${label}</p>
    </div>
  `;
}

// Optional: Show subscription plans by default
document.addEventListener('DOMContentLoaded', () => {
  toggleForms('signup');

  const properties = [
    { type: "Hotels", count: 883692 },
    { type: "Apartments", count: 960716 },
    { type: "Homestays", count: 510123 },
    { type: "Villas", count: 185024 },
    { type: "Farm stays", count: 32574 },
    { type: "Unique stays", count: 17104 },
    { type: "Hostels", count: 30950 },
    { type: "Inns", count: 42298 },
    { type: "And more", count: "∞" }
  ];

  const grid = document.getElementById("propertyGrid");
  if (grid) {
    properties.forEach(property => {
      const card = document.createElement("div");
      card.className = "property-card";
      card.innerHTML = `
        <h3>${property.type}</h3>
        <p>${typeof property.count === "number" ? property.count.toLocaleString() : property.count} listings</p>
      `;
      grid.appendChild(card);
    });
  }