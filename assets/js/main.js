/**
 * Main Application Interactive Scripts
 * COVID-19 Information Portal
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Navigation Toggle
  const navToggle = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      navMenu.classList.toggle('open');
      const expanded = navMenu.classList.contains('open');
      navToggle.setAttribute('aria-expanded', expanded);
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
        navMenu.classList.remove('open');
      }
    });
  }

  // 2. Auto-dismiss Flash Alerts after 7 seconds
  const alertEl = document.getElementById('systemAlert');
  if (alertEl) {
    setTimeout(() => {
      alertEl.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      alertEl.style.opacity = '0';
      alertEl.style.transform = 'translateY(-10px)';
      setTimeout(() => alertEl.remove(), 500);
    }, 7000);
  }

  // 3. Show/Hide Password Toggle Buttons
  const toggleButtons = document.querySelectorAll('.toggle-password-btn');
  toggleButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-target');
      const input = document.getElementById(targetId);
      if (!input) return;

      if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈 Hide';
        btn.setAttribute('aria-label', 'Hide password');
      } else {
        input.type = 'password';
        btn.textContent = '👁 Show';
        btn.setAttribute('aria-label', 'Show password');
      }
    });
  });

  // 4. Interactive Symptom Checker Triage Tool
  const triageBtn = document.getElementById('calculateTriageBtn');
  if (triageBtn) {
    triageBtn.addEventListener('click', () => {
      const checkedSymptoms = document.querySelectorAll('.triage-checkbox:checked');
      const severeCheck = document.querySelector('.triage-severe:checked');
      const resultBox = document.getElementById('triageResult');

      if (!resultBox) return;

      const count = checkedSymptoms.length;

      let alertType = 'info';
      let title = 'Low Risk / Mild Symptoms';
      let advice = 'Continue monitoring your symptoms, stay hydrated, maintain good hygiene, and wear a mask when around others.';

      if (severeCheck) {
        alertType = 'danger';
        title = 'Urgent: Seek Immediate Emergency Medical Care';
        advice = 'You reported severe warning symptoms (difficulty breathing, chest pain, or confusion). Call emergency helpline 1075 or visit the nearest COVID designated hospital immediately.';
      } else if (count >= 3) {
        alertType = 'warning';
        title = 'Moderate Risk: Teleconsultation & RT-PCR Recommended';
        advice = 'You exhibit multiple typical COVID-19 symptoms. Self-isolate immediately, book an RT-PCR test, and consult a physician.';
      } else if (count === 0) {
        alertType = 'success';
        title = 'No Symptoms Reported';
        advice = 'Great! Continue practicing preventive hygiene: wear a mask in crowded areas, wash hands regularly, and stay up to date with your vaccinations.';
      }

      resultBox.innerHTML = `
        <div class="alert alert-${alertType}" style="margin-top: 1.5rem;">
          <div class="alert-content">
            <h4 style="margin-bottom: 0.35rem;">${title}</h4>
            <p style="margin-bottom: 0;">${advice}</p>
          </div>
        </div>
      `;
      resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  }
});
