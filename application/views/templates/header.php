<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title><?= $title ?> - Perfect Management</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- jQuery CDN -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <!-- Cache busting script -->
  <script>
    // Force cache refresh
    if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
      window.location.reload();
    }
  </script>
  
  <style>
    .sidebar {
      transition: all 0.3s ease;
      width: 16rem; /* 64 */
    }
    .sidebar.collapsed {
      width: 4rem; /* 16 */
    }
    .sidebar.collapsed .ml-3 {
      display: none;
    }
    .sidebar.collapsed .space-y-2 {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .sidebar.collapsed .space-y-2 a {
      margin: 20px 0px;
      font-size: 20px;
    }
    .sidebar.collapsed .submenu {
      display: none !important;
    }
    .sidebar.collapsed .submenu-toggle {
      display: none !important;
    }
    
    /* Show tooltips for submenu items when sidebar is collapsed */
    .sidebar.collapsed .customer-menu {
      position: relative;
    }
    
    .sidebar.collapsed .customer-menu:hover .submenu,
    .sidebar.collapsed .customer-menu.show-submenu .submenu {
      display: block !important;
      position: absolute;
      left: 100%;
      top: 0;
      background: #1e40af;
      border-radius: 6px;
      padding: 8px 0;
      min-width: 200px;
      box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
      z-index: 1000;
      margin-left: 10px;
    }
    
    .sidebar.collapsed .customer-menu:hover .submenu ul,
    .sidebar.collapsed .customer-menu.show-submenu .submenu ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }
    
    .sidebar.collapsed .customer-menu:hover .submenu .submenu-item a,
    .sidebar.collapsed .customer-menu.show-submenu .submenu .submenu-item a {
      display: block;
      padding: 8px 16px;
      color: white;
      text-decoration: none;
      font-size: 14px;
      transition: background-color 0.2s;
      white-space: nowrap;
    }
    
    .sidebar.collapsed .customer-menu:hover .submenu .submenu-item a:hover,
    .sidebar.collapsed .customer-menu.show-submenu .submenu .submenu-item a:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }
    
    /* Ensure submenu stays visible when hovering over it */
    .sidebar.collapsed .customer-menu:hover .submenu:hover,
    .sidebar.collapsed .customer-menu.show-submenu .submenu:hover {
      display: block !important;
    }
    #main-content {
      transition: margin-left 0.3s ease;
      margin-left: 16rem; /* 64 */
    }
    #main-content.collapsed {
      margin-left: 4rem; /* 16 */
    }
    
    /* Header scroll behavior */
    .top-nav {
      transition: transform 0.3s ease, opacity 0.3s ease;
      transform: translateY(0);
      opacity: 1;
    }
    
    .top-nav.header-hidden {
      transform: translateY(-100%);
      opacity: 0;
    }
    
    /* Tooltip styles */
    .tooltip {
      position: relative;
    }
    
    .tooltip .tooltip-text {
      visibility: hidden;
      width: auto;
      background-color: #1e40af;
      color: white;
      text-align: center;
      border-radius: 6px;
      padding: 8px 12px;
      position: absolute;
      z-index: 1000;
      left: 100%;
      top: 50%;
      transform: translateY(-50%);
      margin-left: 10px;
      opacity: 0;
      transition: opacity 0.3s;
      white-space: nowrap;
      font-size: 14px;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    .tooltip .tooltip-text::after {
      content: "";
      position: absolute;
      top: 50%;
      right: 100%;
      margin-top: -5px;
      border-width: 5px;
      border-style: solid;
      border-color: transparent #1e40af transparent transparent;
    }
    
    .tooltip:hover .tooltip-text {
      visibility: visible;
      opacity: 1;
    }
    
    /* Only show tooltips when sidebar is collapsed */
    .sidebar:not(.collapsed) .tooltip .tooltip-text {
      display: none;
    }
    
    /* Submenu styles */
    .submenu {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.25s ease, background 0.25s ease;
      margin: 6px 10px 10px 10px;
      border-left: 2px solid rgba(255, 255, 255, 0.15);
      border-radius: 6px;
      background: transparent;
    }
    .submenu.open {
      max-height: 500px;
      background: rgba(255, 255, 255, 0.06);
      padding: 6px 0;
    }
    .submenu ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }
    .submenu .submenu-item a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      margin: 0 8px;
      border-radius: 6px;
      color: #e5e7eb;
      font-size: 0.9rem;
    }
    .submenu .submenu-item a:hover,
    .submenu .submenu-item a.active {
      background-color: rgba(59, 130, 246, 0.28);
    }
    .submenu .submenu-item i { width: 1rem; text-align: center; }
    
    .submenu-toggle {
      transition: transform 0.3s ease;
    }
    
    .submenu-toggle.rotated {
      transform: rotate(90deg);
    }
    
    /* Ensure header text doesn't get cut off */
    #main-content .px-4.py-3 h2 {
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    
    /* Add more space for header when sidebar is collapsed */
    #main-content.collapsed .px-4.py-3 h2 {
      max-width: calc(100vw - 8rem);
      min-width: 200px;
    }
    
    /* Better header spacing for collapsed sidebar */
    #main-content.collapsed nav .px-4.py-3 {
      padding-left: 2rem;
      padding-right: 2rem;
    }
    
    /* Ensure header container has proper width */
    #main-content.collapsed .flex.items-center.justify-between {
      width: 100%;
      gap: 2rem;
    }
    
    /* Ensure header text container has enough space */
    #main-content.collapsed .flex.items-center.min-w-0.flex-1 {
      min-width: 0;
      flex: 1;
      overflow: hidden;
    }
    
    /* Better text handling for collapsed state */
    #main-content.collapsed h2 {
      font-size: 1.25rem;
      line-height: 1.75rem;
      max-width: calc(100vw - 10rem);
      min-width: 250px;
    }
    
    /* Ensure proper spacing in header */
    nav .px-4.py-3 .flex.items-center.justify-between {
      gap: 1rem;
    }
    
    /* Additional header text protection */
    nav .px-4.py-3 h2 {
      min-width: 120px !important;
      max-width: none !important;
    }
    
    /* Ensure header text is never cut off */
    @media (min-width: 768px) {
      nav .px-4.py-3 h2 {
        max-width: calc(100vw - 12rem) !important;
      }
    }
    
    /* Better responsive header */
    @media (max-width: 1024px) {
      #main-content.collapsed h2 {
        max-width: calc(100vw - 8rem);
        font-size: 1.125rem;
        min-width: 200px;
      }
    }
    
    @media (max-width: 768px) {
             /* Mobile sidebar overlay */
       .sidebar {
         transform: translateX(-100%);
         width: 280px;
         z-index: 9999;
         position: fixed;
         top: 0;
         left: 0;
         height: 100vh;
         transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
         box-shadow: 4px 0 15px rgba(0, 0, 0, 0.3);
         pointer-events: auto; /* Ensure sidebar is clickable */
       }
      
      .sidebar.open {
        transform: translateX(0);
      }
      
                     
      
      /* On mobile, always show full sidebar with text when open */
      .sidebar.collapsed {
        width: 280px !important;
      }
      .sidebar.collapsed .ml-3 {
        display: block !important;
      }
      .sidebar.collapsed .space-y-2 {
        display: block !important;
      }
      .sidebar.collapsed .space-y-2 a {
        margin: 0 !important;
        font-size: inherit !important;
      }
      .sidebar.collapsed .submenu {
        display: block !important;
      }
      .sidebar.collapsed .submenu-toggle {
        display: block !important;
      }
      .sidebar.collapsed.open {
        transform: translateX(0);
      }
      
      /* Mobile submenu improvements */
      .submenu {
        background-color: rgba(59, 130, 246, 0.15) !important;
        margin: 0.25rem 1rem !important;
        border-radius: 0.5rem !important;
        border-left: 4px solid rgba(59, 130, 246, 0.4) !important;
      }
      
      .submenu.open {
        max-height: 300px !important;
        padding: 0.75rem 0 !important;
      }
      
      .submenu .tooltip {
        margin-bottom: 0.5rem !important;
      }
      
      .submenu .tooltip:last-child {
        margin-bottom: 0 !important;
      }
      
      .submenu .tooltip a {
        padding: 0.75rem 1rem !important;
        font-size: 0.9rem !important;
        border-radius: 0.375rem !important;
        margin: 0 0.75rem !important;
        font-weight: 500 !important;
      }
      
      .submenu .tooltip a:hover {
        background-color: rgba(59, 130, 246, 0.25) !important;
      }
      
      .submenu .tooltip a.bg-blue-700 {
        background-color: rgba(59, 130, 246, 0.3) !important;
        font-weight: 600 !important;
      }
      
      /* Better mobile sidebar styling */
      .sidebar .space-y-2 > div {
        margin-bottom: 0.5rem;
      }
      
      .sidebar .space-y-2 a {
        padding: 0.75rem 1rem;
        border-radius: 0.375rem;
        transition: all 0.2s;
        font-size: 0.95rem;
      }
      
      .sidebar .space-y-2 a:hover {
        background-color: rgba(59, 130, 246, 0.8);
      }
      
      .sidebar .space-y-2 a.bg-blue-700 {
        background-color: rgb(59, 130, 246);
      }
      
      /* Customer menu specific mobile styling */
      .customer-menu .customer-menu-toggle {
        font-weight: 600;
      }
      
      .customer-menu .submenu-toggle {
        font-size: 0.8rem;
      }
      
      #main-content,
      #main-content.collapsed {
        margin-left: 0 !important;
        padding-top: 80px !important;
      }
      
          /* Ensure mobile menu button is visible */
    #sidebar-toggle-btn {
      display: block !important;
      z-index: 10000;
    }
    
    /* Desktop menu button styling */
    #sidebar-toggle-btn-desktop {
      display: block !important;
      z-index: 10000;
    }
      
      /* Hide sidebar by default on mobile */
      .sidebar {
        transform: translateX(-100%);
      }
      
      /* Show sidebar when open class is added */
      .sidebar.open {
        transform: translateX(0);
      }
      
      /* Ensure tooltips don't show on mobile */
      .sidebar .tooltip .tooltip-text {
        display: none !important;
      }
      
      /* Mobile menu button animations */
      #sidebar-toggle-btn {
        transition: all 0.3s ease;
      }
      
      #sidebar-toggle-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
      }
      
      /* Mobile title overlay improvements */
      #mobile-title-overlay {
        transition: all 0.3s ease;
      }
      
      #mobile-title-overlay:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
      }
      
      
      
      /* Mobile menu button pulse animation */
      @keyframes pulse-glow {
        0%, 100% {
          box-shadow: 0 0 0 0 rgba(30, 64, 175, 0.7);
        }
        50% {
          box-shadow: 0 0 0 10px rgba(30, 64, 175, 0);
        }
      }
      
      #sidebar-toggle-btn:hover {
        animation: pulse-glow 2s infinite;
      }
      
      /* Mobile sidebar scroll improvements */
      .sidebar {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
      }
      
      .sidebar::-webkit-scrollbar {
        width: 6px;
      }
      
      .sidebar::-webkit-scrollbar-track {
        background: transparent;
      }
      
      .sidebar::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 3px;
      }
      
      .sidebar::-webkit-scrollbar-thumb:hover {
        background-color: rgba(255, 255, 255, 0.5);
      }
    }
    
         /* Tablet specific improvements */
     @media (min-width: 769px) and (max-width: 1024px) {
       .submenu {
         background-color: rgba(59, 130, 246, 0.12) !important;
         margin: 0.5rem 1rem !important;
         border-radius: 0.375rem !important;
         border-left: 3px solid rgba(59, 130, 246, 0.35) !important;
       }
       
       .submenu.open {
         max-height: 250px !important;
         padding: 0.5rem 0 !important;
       }
       
       .submenu .tooltip a {
         padding: 0.6rem 1rem !important;
         font-size: 0.875rem !important;
         margin: 0 0.5rem !important;
       }
       
       .submenu .tooltip a:hover {
         background-color: rgba(59, 130, 246, 0.2) !important;
       }
       
       /* Tablet menu button improvements */
       #sidebar-toggle-btn {
         background-color: #1e40af;
         border: 2px solid #1e3a8a;
         box-shadow: 0 2px 8px rgba(30, 64, 175, 0.3);
       }
       
       #sidebar-toggle-btn:hover {
         background-color: #1e3a8a;
         transform: scale(1.05);
         box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
       }
       
       
     }

    /* Sidebar default */
    .sidebar {
      width: 250px;
      background-color: #1e3a8a; /* Blue-800 */
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      overflow-y: auto;
      transition: transform 0.3s ease;
      z-index: 1000;
    }

    /* Main content default */
    .main-content {
        margin-left: 250px;
        transition: margin-left 0.3s ease;
    }

    /* Mobile & Tablet view */
    @media (max-width: 1024px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.active {
            transform: translateX(0);
        }
        .main-content {
            margin-left: 0;
        }
        .sidebar.active ~ .main-content {
            margin-left: 250px;
        }
    }

         /* Desktop view */
     @media (min-width: 1025px) {
         .sidebar {
             transform: translateX(0);
         }
         .main-content {
             margin-left: 250px;
         }
         
         /* Desktop menu button improvements */
         #sidebar-toggle-btn-desktop {
             background-color: #1e40af;
             border: 2px solid #1e3a8a;
             box-shadow: 0 2px 8px rgba(30, 64, 175, 0.3);
         }
         
         #sidebar-toggle-btn-desktop:hover {
             background-color: #1e3a8a;
             transform: scale(1.05);
             box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
         }
         
         
     }

    /* Center align "Perfect Management" */
    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 60px;
        color: white;
        font-size: 18px;
        font-weight: bold;
    }
  </style>
</head>
<body class="bg-gray-100">
<?php 
$logged_in = $this->session->userdata('user_id');
if ($logged_in): 
  $active_page = isset($active_page) ? $active_page : '';
?>


  <!-- Sidebar -->
  <div id="sidebar" class="sidebar fixed top-0 left-0 h-full w-64 bg-blue-800 text-white z-50">
    <div class="p-4">
      <!-- Mobile close button -->
      <button id="mobile-close-btn" class="md:hidden absolute top-4 right-4 text-white hover:text-gray-300 z-10 bg-red-600 hover:bg-red-700 p-2 rounded-lg transition-colors duration-200" onclick="closeMobileSidebar()">
        <i class="fas fa-times text-xl"></i>
      </button>
      
      <nav class="space-y-2" style="margin-top: 55px;">
        <!-- Mobile header for sidebar -->
        <div class="md:hidden mb-6 pb-4 border-b border-blue-700">
          <h1 class="text-xl font-bold text-white">
            <i class="fas fa-car me-2"></i>
            Perfect Auto
          </h1>
        </div>
        
        <!-- Dashboard -->
        <div class="tooltip">
          <a href="<?= base_url('dashboard') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'dashboard' ? 'bg-blue-700' : '' ?>">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span class="ml-3">Dashboard</span>
          </a>
          <span class="tooltip-text">Dashboard</span>
        </div>
        
        <!-- Vehicles -->
        <div class="tooltip">
          <a href="<?= base_url('vehicles') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'vehicles' ? 'bg-blue-700' : '' ?>">
            <i class="fas fa-car w-5"></i>
            <span class="ml-3">Vehicles</span>
          </a>
          <span class="tooltip-text">Vehicles</span>
        </div>
        
        <!-- Reports -->
        <div class="tooltip">
          <a href="<?= base_url('reports') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'reports' ? 'bg-blue-700' : '' ?>">
            <i class="fas fa-chart-bar w-5"></i>
            <span class="ml-3">Reports</span>
          </a>
          <span class="tooltip-text">Reports</span>
        </div>
        
        <!-- Profile -->
        <div class="tooltip">
          <a href="<?= base_url('profile') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'profile' ? 'bg-blue-700' : '' ?>">
            <i class="fas fa-user-cog w-5"></i>
            <span class="ml-3">Profile</span>
          </a>
          <span class="tooltip-text">Profile</span>
        </div>
        
        <!-- Customers with Submenu -->
        <div class="customer-menu">
          <!-- Main Customers Dropdown Toggle -->
          <div class="tooltip">
            <a href="javascript:void(0)" class="customer-menu-toggle flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'customers' ? 'bg-blue-700' : '' ?>">
              <i class="fas fa-users w-5"></i>
              <span class="ml-3">Customers</span>
              <i class="fas fa-chevron-down ml-auto submenu-toggle <?= $active_page == 'customers' ? 'rotated' : '' ?>"></i>
            </a>
            <span class="tooltip-text">Customers</span>
          </div>
          
          <!-- Customer Submenu -->
          <div class="submenu <?= $active_page == 'customers' ? 'open' : '' ?>">
            <ul class="py-1">
              <li class="submenu-item">
                <a href="<?= base_url('customers') ?>" class="<?= $active_page == 'customers' && (!isset($active_submenu) || $active_submenu != 'transactions') ? 'active' : '' ?>">
                  <i class="fas fa-list"></i>
                  <span>Customer List</span>
                </a>
              </li>
              <li class="submenu-item">
                <a href="<?= base_url('customers/transaction_history') ?>" class="<?= $active_page == 'customers' && isset($active_submenu) && $active_submenu == 'transactions' ? 'active' : '' ?>">
                  <i class="fas fa-history"></i>
                  <span>Transaction History</span>  
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </div>
    
    <div class="absolute bottom-4 left-4 right-4">
      <div class="border-t border-blue-700 pt-4">
        <div class="tooltip">
          <div class="flex items-center mb-2">
            <i class="fas fa-user-circle text-2xl"></i>
            <div class="ml-3">
              <div class="font-medium"><?= (isset($user->username) ? $user->username : $this->session->userdata('user_name')) ?: 'User' ?></div>
              <div class="text-sm text-blue-200"><?= $this->session->userdata('user_name') ?: 'User' ?></div>
            </div>
          </div>
          <span class="tooltip-text"><?= (isset($user->username) ? $user->username : $this->session->userdata('user_name')) ?: 'User' ?></span>
        </div>   
        <div class="tooltip">
          <button onclick="showLogoutConfirm()" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors text-red-300 w-full text-left">
            <i class="fas fa-sign-out-alt w-5"></i>
            <span class="ml-3">Logout</span>
          </button>
          <span class="tooltip-text">Logout</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Desktop menu button -->
  <div id="desktop-menu-container" class="fixed top-4 left-4 z-50 hidden md:block">
    <button id="sidebar-toggle-btn-desktop" class="bg-blue-800 hover:bg-blue-700 text-white p-3 rounded-lg shadow-lg border-2 border-blue-600 transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
      <i class="fas fa-bars text-lg"></i>
    </button>
  </div>

  <!-- Mobile menu button -->
  <div id="mobile-menu-container" class="fixed top-4 left-4 z-50 md:hidden">
    <button id="sidebar-toggle-btn" class="bg-blue-800 hover:bg-blue-700 text-white p-3 rounded-lg shadow-lg border-2 border-blue-600 transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
      <i class="fas fa-bars text-lg"></i>
    </button>
  </div>

  <!-- Mobile title overlay -->
  <div id="mobile-title-overlay" class="fixed top-4 left-16 right-4 z-40 md:hidden">
    <div class="bg-blue-800 bg-opacity-95 backdrop-blur-sm text-white px-4 py-2 rounded-lg shadow-lg border border-blue-600">
      <h1 class="text-lg font-bold truncate">
        <i class="fas fa-car me-2"></i>
        Perfect Management
      </h1>
    </div>
  </div>

  <div id="main-content" class="min-h-screen">
    <!-- Top navigation -->
    <nav class="top-nav bg-white shadow-sm border-b">
      <div class="px-4 py-3">
        <div class="flex items-center justify-between">
          <div class="flex items-center min-w-0 flex-1">
            <h2 class="text-xl font-semibold text-gray-800 overflow-hidden text-ellipsis whitespace-nowrap" style="min-width: 120px;"><?= $title ?></h2>
          </div>
          <div class="flex items-center space-x-4">
            <div class="text-sm text-gray-600">
              <i class="fas fa-clock me-1"></i>
              <span id="current-time"></span>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Flash messages -->
    <?php if ($this->session->flashdata('success')): ?>
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative m-4" role="alert">
        <span class="block sm:inline"><?= $this->session->flashdata('success') ?></span>
        <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
          <i class="fas fa-times"></i>
        </button>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative m-4" role="alert">
        <span class="block sm:inline"><?= $this->session->flashdata('error') ?></span>
        <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
          <i class="fas fa-times"></i>
        </button>
      </div>
    <?php endif; ?>

    <!-- Page content -->
    <div class="p-4 pt-16">
<?php else: ?>
  <!-- Not logged in: just render page content -->
  <div class="min-h-screen">
    <div class="p-4">
<?php endif; ?>

<script>
  $(document).ready(function() {
    // Clear any cached JavaScript errors
    if (typeof window.sidebarToggleError !== 'undefined') {
      delete window.sidebarToggleError;
    }
    
    // Track collapsed state for desktop - default to collapsed if no preference saved
    let collapsed = localStorage.getItem('sidebar-collapsed');
    if (collapsed === null) {
      // If no preference is saved, default to collapsed
      collapsed = true;
      localStorage.setItem('sidebar-collapsed', 'true');
    } else {
      collapsed = collapsed === 'true';
    }

    // Header scroll variables
    let lastScrollTop = 0;
    let scrollThreshold = 100;
    let headerHidden = false;

    function applyDesktopState() {
      if ($(window).width() > 768) {
        $('#sidebar').toggleClass('collapsed', collapsed);
        $('#main-content').toggleClass('collapsed', collapsed);
        // Remove open class on desktop
        $('#sidebar').removeClass('open');
        $('.perfect-title').toggle(!collapsed);
        
        // Ensure desktop button is visible
        $('#desktop-menu-container').show();
        $('#mobile-menu-container').hide();
        

      } else {
        // On mobile, show mobile button and hide desktop button
        $('#desktop-menu-container').hide();
        $('#mobile-menu-container').show();
      }
    }

    // Header scroll behavior
    function handleHeaderScroll() {
      const scrollTop = $(window).scrollTop();
      const $header = $('.top-nav');
      
      // Only apply header scroll behavior on desktop
      if ($(window).width() > 768) {
        if (scrollTop > lastScrollTop && scrollTop > scrollThreshold && !headerHidden) {
          // Scrolling down - hide header
          $header.addClass('header-hidden');
          headerHidden = true;
        } else if (scrollTop < lastScrollTop && headerHidden) {
          // Scrolling up - show header
          $header.removeClass('header-hidden');
          headerHidden = false;
        }
      } else {
        // On mobile, always show header
        $header.removeClass('header-hidden');
        headerHidden = false;
      }
      
      lastScrollTop = scrollTop;
    }

    // Initial state for desktop
    applyDesktopState();

    // Desktop toggle behavior on sidebar toggle button
    $('#sidebar-toggle-btn-desktop').click(function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      // Desktop: toggle collapse
      collapsed = !collapsed;
      localStorage.setItem('sidebar-collapsed', collapsed);
      applyDesktopState();

      // Toggle title visibility
      $('.perfect-title').toggle(!collapsed);
    });

    // Mobile toggle behavior on sidebar toggle button
    $('#sidebar-toggle-btn').click(function(e) {
      e.preventDefault();
      e.stopPropagation();

      // Mobile: toggle visibility without backdrop
      const $sidebar = $('#sidebar');
      
      if ($sidebar.hasClass('open')) {
        $sidebar.removeClass('open');
      } else {
        $sidebar.addClass('open');
      }
    });



    // Customer menu toggle functionality
    $('.customer-menu-toggle').click(function(e) {
      e.preventDefault();
      e.stopPropagation();
      const $submenu = $(this).closest('.customer-menu').find('.submenu');
      const $toggle = $(this).find('.submenu-toggle');
      const $customerMenu = $(this).closest('.customer-menu');
      
      // Check if sidebar is collapsed
      if ($('#sidebar').hasClass('collapsed')) {
        // For collapsed sidebar, toggle submenu visibility
        $customerMenu.toggleClass('show-submenu');
        $toggle.toggleClass('rotated');
      } else {
        // For expanded sidebar, use normal toggle
        $submenu.toggleClass('open');
        $toggle.toggleClass('rotated');
      }
      
      // On mobile, ensure submenu is visible when opened
      if ($(window).width() <= 768) {
        if ($submenu.hasClass('open')) {
          // Scroll to submenu if needed
          const submenuTop = $submenu.offset().top;
          const sidebarHeight = $('#sidebar').height();
          const submenuHeight = $submenu.outerHeight();
          
          if (submenuTop + submenuHeight > sidebarHeight - 100) {
            $('#sidebar').animate({
              scrollTop: $('#sidebar').scrollTop() + (submenuTop + submenuHeight - sidebarHeight + 100)
            }, 300);
          }
        }
      }
    });

    // Close submenu when clicking outside on mobile and collapsed desktop
    $(document).on('click touchstart', function(e) {
      if ($(window).width() <= 768 || $('#sidebar').hasClass('collapsed')) {
        const $customerMenu = $('.customer-menu');
        const $submenu = $customerMenu.find('.submenu');
        const $toggle = $customerMenu.find('.submenu-toggle');
        
        if (
          ($submenu.hasClass('open') || $customerMenu.hasClass('show-submenu')) &&
          !$(e.target).closest($customerMenu).length
        ) {
          $submenu.removeClass('open');
          $customerMenu.removeClass('show-submenu');
          $toggle.removeClass('rotated');
        }
      }
    });

    // Handle submenu item clicks on mobile and collapsed desktop
    $('.submenu a').click(function() {
      if ($(window).width() <= 768 || $('#sidebar').hasClass('collapsed')) {
        // Close sidebar after clicking submenu item on mobile
        setTimeout(function() {
          $('#sidebar').removeClass('open');
          $('.customer-menu').removeClass('show-submenu');
        }, 300);
      }
    });

    // Re-apply state when window is resized
    $(window).resize(function() {
      applyDesktopState();
      // Reset header state on resize
      $('.top-nav').removeClass('header-hidden');
      headerHidden = false;
    });

    // Close sidebar on mobile when clicking outside
    $(document).on('click touchstart', function(e) {
      if ($(window).width() <= 768) {
        const $sidebar = $('#sidebar');
        const $toggleBtn = $('#sidebar-toggle-btn');

        // Close if clicking outside sidebar and toggle button
        if (
          $sidebar.hasClass('open') &&
          !$(e.target).closest($sidebar).length && 
          !$(e.target).closest($toggleBtn).length
        ) {
          $sidebar.removeClass('open');
        }
      }
    });

    // Handle scroll events for header
    $(window).scroll(handleHeaderScroll);

    // Update current time
    function updateTime() {
      const now = new Date();
      $('#current-time').text(now.toLocaleTimeString());
    }
    setInterval(updateTime, 1000);
    updateTime();
  });

  // Logout confirmation function
  function showLogoutConfirm() {
    $('#logout-modal').show();
  }

  // Close logout modal
  function closeLogoutModal() {
    $('#logout-modal').hide();
  }

  // Confirm logout
  function confirmLogout() {
    window.location.href = '<?= base_url('logout') ?>';
  }

  // Close modal when clicking outside
  $(document).on('click', function(e) {
    if ($(e.target).hasClass('modal-overlay')) {
      closeLogoutModal();
    }
  });

  // Close mobile sidebar function
  function closeMobileSidebar() {
    $('#sidebar').removeClass('open');
  }
</script>

<!-- Logout Confirmation Modal -->
<div id="logout-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 relative">
    <div class="p-6">
      <div class="flex items-center mb-4">
        <div class="flex-shrink-0">
          <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
            <i class="fas fa-sign-out-alt text-red-600 text-xl"></i>
          </div>
        </div>
        <div class="ml-4">
          <h3 class="text-lg font-semibold text-gray-900">Confirm Logout</h3>
          <p class="text-sm text-gray-500">Are you sure you want to logout?</p>
        </div>
      </div>
      
      <div class="mb-6">
        <p class="text-gray-700">
          You will be logged out of the system. Please save any unsaved work before proceeding.
        </p>
      </div>
      
      <div class="flex justify-end space-x-3">
        <button type="button" onclick="closeLogoutModal()" 
          class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
          Cancel
        </button>
        <button type="button" onclick="confirmLogout()"
          class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
          <i class="fas fa-sign-out-alt mr-1"></i> Logout
        </button>
      </div>
    </div>
  </div>
</div>