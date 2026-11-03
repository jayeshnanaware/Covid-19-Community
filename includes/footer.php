  </main>

  <!-- Site Footer -->
  <footer class="site-footer" role="contentinfo" style="background: #0f172a; color: #94a3b8; padding: 3.5rem 0 1.5rem; border-top: 1px solid #1e293b; margin-top: 3rem;">
    <div class="container">
      <div class="footer-grid">
        
        <!-- Column 1: About Project -->
        <div>
          <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 1rem;">
            <div class="brand-icon" style="width: 36px; height: 36px; font-size: 1.15rem; background: linear-gradient(135deg, var(--primary), var(--teal)); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: white;">🛡️</div>
            <h3 style="color: #fff; font-size: 1.15rem; margin-bottom: 0;">COVID-19 Information Portal</h3>
          </div>
          <p style="font-size: 0.88rem; color: #94a3b8; line-height: 1.6; margin-bottom: 1.25rem;">
            An authoritative public health information platform delivering verified clinical guidelines, preventive protocols, and citizen health services in coordination with national health advisories.
          </p>
          <div class="footer-hotline" style="background: #1e293b; border-radius: var(--radius-md); padding: 0.85rem 1rem; border-left: 4px solid var(--primary);">
            <span style="display: block; font-size: 0.75rem; text-transform: uppercase; color: #38bdf8; font-weight: 700; margin-bottom: 0.25rem;">24x7 Emergency COVID Helpline</span>
            <strong style="color: #fff; font-size: 1.15rem;">📞 1075 (Toll-Free)</strong>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div>
          <h4 class="footer-title" style="color: #fff; font-size: 1rem; margin-bottom: 1rem;">Quick Links</h4>
          <ul class="footer-links" style="list-style: none; padding: 0; line-height: 2;">
            <li><a href="<?php echo base_url('index.php'); ?>" style="color: #94a3b8;">Home Overview</a></li>
            <li><a href="<?php echo base_url('information.php'); ?>" style="color: #94a3b8;">COVID-19 Health Guide</a></li>
            <li><a href="<?php echo base_url('about.php'); ?>" style="color: #94a3b8;">About Us</a></li>
            <li><a href="<?php echo base_url('contact.php'); ?>" style="color: #94a3b8;">Contact Support & Helplines</a></li>
            <li><a href="<?php echo base_url('comments.php'); ?>" style="color: #94a3b8;">Community Forum</a></li>
          </ul>
        </div>

        <!-- Column 3: Official Health Resources -->
        <div>
          <h4 class="footer-title" style="color: #fff; font-size: 1rem; margin-bottom: 1rem;">Official Resources</h4>
          <ul class="footer-links" style="list-style: none; padding: 0; line-height: 2;">
            <li><a href="https://www.mohfw.gov.in" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">MoHFW Government of India &nearr;</a></li>
            <li><a href="https://www.who.int/emergencies/diseases/novel-coronavirus-2019" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">WHO Global Coronavirus Portal &nearr;</a></li>
            <li><a href="https://www.icmr.gov.in" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">ICMR Testing Methodologies &nearr;</a></li>
            <li><a href="https://www.cowin.gov.in" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">Co-WIN Vaccine Portal &nearr;</a></li>
          </ul>
        </div>

        <!-- Column 4: Emergency Contacts & Helplines -->
        <div>
          <h4 class="footer-title" style="color: #fff; font-size: 1rem; margin-bottom: 1rem;">Emergency Contacts</h4>
          <ul class="footer-links" style="list-style: none; padding: 0; line-height: 2;">
            <li>📞 National COVID Line: <strong style="color: #38bdf8;">1075</strong></li>
            <li>📞 ICMR Support: <strong style="color: #cbd5e1;">+91-11-23978046</strong></li>
            <li>📞 Childline Helpline: <strong style="color: #cbd5e1;">1098</strong></li>
            <li>📞 Mental Health (KIRAN): <strong style="color: #cbd5e1;">1800-599-0019</strong></li>
            <li>🚑 Ambulance Emergency: <strong style="color: #38bdf8;">108 / 112</strong></li>
          </ul>
        </div>

      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom" style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid #1e293b; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; font-size: 0.82rem; color: #64748b;">
        <div>
          &copy; <?php echo date('Y'); ?> COVID-19 Information Portal. All rights reserved.
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
          <span>Official Public Health Information &bull; Ministry of Health & Family Welfare Guidelines</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- Core JavaScript -->
  <script src="<?php echo base_url('assets/js/main.js'); ?>"></script>
  <?php if (isset($includeValidationJs) && $includeValidationJs): ?>
    <script src="<?php echo base_url('assets/js/validation.js'); ?>"></script>
  <?php endif; ?>
</body>
</html>
