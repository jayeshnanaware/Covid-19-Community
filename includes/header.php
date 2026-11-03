<?php
/**
 * Shared Header Component
 * COVID-19 Information Portal
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

$currentUser = current_user();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="COVID-19 Information Portal - Verified healthcare guidelines, symptoms assessment, preventive protocols, citizen registration, and community experiences.">
  <meta name="author" content="COVID-19 Public Health Portal">
  <title><?php echo isset($pageTitle) ? e($pageTitle) . ' | ' . APP_NAME : APP_NAME; ?></title>
  
  <!-- Modern Inter Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Core & Responsive Stylesheets -->
  <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/css/responsive.css'); ?>">
  <?php if (isset($extraCss)): ?>
    <link rel="stylesheet" href="<?php echo base_url($extraCss); ?>">
  <?php endif; ?>
</head>
<body>

  <!-- Top Emergency Hotline Banner -->
  <aside style="background: #0f172a; color: #cbd5e1; font-size: 0.82rem; padding: 0.5rem 0; border-bottom: 1px solid #1e293b;" aria-label="Emergency Contact Bar">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
      <div>
        <span>🚨 <strong>National Emergency COVID Helpline:</strong> <a href="tel:1075" style="color: #38bdf8; text-decoration: underline;">1075</a> (Toll-Free) | <strong>MoHFW:</strong> +91-11-23978046</span>
      </div>
      <div>
        <span>24x7 Citizen Health Support &bull; <strong>Official Public Health Portal</strong></span>
      </div>
    </div>
  </aside>

  <!-- Main Navigation Bar -->
  <header class="navbar" role="banner" style="position: sticky; top: 0; z-index: 999; background: #ffffff; box-shadow: var(--shadow-sm); border-bottom: 1px solid var(--border-color);">
    <div class="container nav-container" style="display: flex; justify-content: space-between; align-items: center; padding: 0.85rem 1.5rem;">
      <a href="<?php echo base_url('index.php'); ?>" class="brand" aria-label="COVID-19 Information Portal Home" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: inherit;">
        <div class="brand-icon" style="background: linear-gradient(135deg, var(--primary), var(--teal)); color: white; width: 40px; height: 40px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">🛡️</div>
        <div>
          <span style="font-weight: 800; font-size: 1.15rem; color: #0f172a; display: block; line-height: 1.2;">COVID-19 Portal</span>
          <span class="brand-badge" style="font-size: 0.7rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 0.05em;">Public Health Portal</span>
        </div>
      </a>

      <!-- Mobile Hamburger Toggle -->
      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navMenu">
        &#9776;
      </button>

      <!-- Navigation Links -->
      <nav class="nav-menu" id="navMenu" role="navigation" style="display: flex; align-items: center; gap: 0.85rem;">
        <a href="<?php echo base_url('index.php'); ?>" class="nav-link <?php echo ($currentPage === 'index') ? 'active' : ''; ?>">Home</a>
        <a href="<?php echo base_url('information.php'); ?>" class="nav-link <?php echo ($currentPage === 'information') ? 'active' : ''; ?>">COVID-19 Info</a>
        <a href="<?php echo base_url('about.php'); ?>" class="nav-link <?php echo ($currentPage === 'about') ? 'active' : ''; ?>">About Us</a>
        <a href="<?php echo base_url('contact.php'); ?>" class="nav-link <?php echo ($currentPage === 'contact') ? 'active' : ''; ?>">Contact Us</a>
        <a href="<?php echo base_url('comments.php'); ?>" class="nav-link <?php echo ($currentPage === 'comments') ? 'active' : ''; ?>">Community</a>

        <?php if ($currentUser): ?>
          <a href="<?php echo base_url('dashboard.php'); ?>" class="nav-link <?php echo ($currentPage === 'dashboard') ? 'active' : ''; ?>">Dashboard</a>
          <div class="nav-user" style="display: flex; align-items: center; gap: 0.45rem; padding: 0.35rem 0.65rem; background: var(--primary-light); border-radius: var(--radius-full); font-size: 0.85rem; font-weight: 600; color: var(--primary-hover);">
            <span class="nav-user-avatar" style="width: 26px; height: 26px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">
              <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
            </span>
            <span><?php echo e(explode(' ', $currentUser['name'])[0]); ?></span>
          </div>
          <a href="<?php echo base_url('logout.php'); ?>" class="nav-btn nav-btn-outline" style="padding: 0.4rem 0.85rem; font-size: 0.85rem;">Logout</a>
        <?php else: ?>
          <a href="<?php echo base_url('login.php'); ?>" class="nav-btn nav-btn-outline" style="padding: 0.45rem 1rem;">Sign In</a>
          <a href="<?php echo base_url('register.php'); ?>" class="nav-btn nav-btn-primary" style="padding: 0.45rem 1.15rem;">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Global Flash Alert Notifications -->
  <div class="container alert-container">
    <?php echo render_flash(); ?>
  </div>

  <main role="main">
