<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Perfect Management</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        #main-content {
            transition: margin-left 0.3s ease;
            margin-left: 16rem; /* 64 */
        }
        #main-content.collapsed {
            margin-left: 4rem; /* 16 */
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
             .sidebar {
                 transform: translateX(-100%);
                 width: 16rem;
                 z-index: 9999;
                 position: fixed;
                 top: 0;
                 left: 0;
                 height: 100%;
                 transition: transform 0.3s ease;
             }
             .sidebar.open {
                 transform: translateX(0);
             }
             
             /* On mobile, always show full sidebar with text when open */
             .sidebar.collapsed {
                 width: 16rem !important;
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
             .sidebar.collapsed.open {
                 transform: translateX(0);
             }
             
             #main-content,
             #main-content.collapsed {
                 margin-left: 0 !important;
             }
             
             /* Ensure mobile menu button is visible */
             #sidebar-toggle-btn {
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
             
             /* Better mobile sidebar styling */
             .sidebar .space-y-2 > div {
                 margin-bottom: 0.5rem;
             }
             
             .sidebar .space-y-2 a {
                 padding: 0.75rem 1rem;
                 border-radius: 0.375rem;
                 transition: all 0.2s;
             }
             
             .sidebar .space-y-2 a:hover {
                 background-color: rgba(59, 130, 246, 0.8);
             }
             
             .sidebar .space-y-2 a.bg-blue-700 {
                 background-color: rgb(59, 130, 246);
             }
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
             <button id="mobile-close-btn" class="md:hidden absolute top-4 right-4 text-white hover:text-gray-300 z-10" onclick="$('#sidebar').removeClass('open')">
                 <i class="fas fa-times text-xl"></i>
             </button>
            <!-- <h1 class="text-xl font-bold mb-8">
                <i class="fas fa-car me-2"></i>
                Perfect Management
            </h1> -->
            
                         <nav class="space-y-2" style="margin-top: 55px;">
                 <!-- Mobile header for sidebar -->
                 <div class="md:hidden mb-6 pb-4 border-b border-blue-700">
                     <h1 class="text-xl font-bold text-white">
                         <i class="fas fa-car me-2"></i>
                         Perfect Auto
                     </h1>
                 </div>
                <div class="tooltip">
                    <a href="<?= base_url('dashboard') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'dashboard' ? 'bg-blue-700' : '' ?>">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                    <span class="tooltip-text">Dashboard</span>
                </div>
                
                <div class="tooltip">
                    <a href="<?= base_url('vehicles') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'vehicles' ? 'bg-blue-700' : '' ?>">
                        <i class="fas fa-car w-5"></i>
                        <span class="ml-3">Vehicles</span>
                    </a>
                    <span class="tooltip-text">Vehicles</span>
                </div>
                
                <div class="tooltip">
                    <a href="<?= base_url('reports') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'reports' ? 'bg-blue-700' : '' ?>">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span class="ml-3">Reports</span>
                    </a>
                    <span class="tooltip-text">Reports</span>
                </div>
                
                <div class="tooltip">
                    <a href="<?= base_url('customers') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'customers' ? 'bg-blue-700' : '' ?>">
                        <i class="fas fa-users w-5"></i>
                        <span class="ml-3">Customers</span>
                    </a>
                    <span class="tooltip-text">Customers</span>
                </div>
                
                <!-- <div class="tooltip">
                    <a href="<?= base_url('profile') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'profile' ? 'bg-blue-700' : '' ?>">
                        <i class="fas fa-user w-5"></i>
                        <span class="ml-3">Profile</span>
                    </a>
                    <span class="tooltip-text">Profile</span>
                </div> -->
            </nav>
        </div>
        
        <div class="absolute bottom-4 left-4 right-4">
            <div class="border-t border-blue-700 pt-4">
                <div class="tooltip">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-user-circle text-2xl"></i>
                        <div class="ml-3">
                            <div class="font-medium"><?= isset($user['username']) ? $user['username'] : '' ?></div>
                            <div class="text-sm text-blue-200"><?= $user['email'] ?></div>
                        </div>
                    </div>
                    <span class="tooltip-text"><?= isset($user['username']) ? $user['username'] : 'User' ?></span>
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

    <!-- Mobile menu button -->
   <div style="position:fixed; top:16px; left:16px; z-index:50; display:flex; align-items:center;">
    <button id="sidebar-toggle-btn" style="background-color:#1e40af; color:white; padding:8px; border-radius:6px; border:none; cursor:pointer;">
        <i class="fas fa-bars"></i>
    </button>
    <span class="perfect-title" style="margin-left:12px; color:white; font-weight:bold; font-size:1.125rem;">Perfect Management</span>
</div>

    <div id="main-content" class="min-h-screen">
        <!-- Top navigation -->
        <nav class="bg-white shadow-sm border-b">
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
        <div class="p-4">
<?php else: ?>
    <!-- Not logged in: just render page content -->
    <div class="min-h-screen">
        <div class="p-4">
<?php endif; ?> 

<script>
         $(document).ready(function() {
         // Track collapsed state for desktop - default to collapsed if no preference saved
         let collapsed = localStorage.getItem('sidebar-collapsed');
         if (collapsed === null) {
             // If no preference is saved, default to collapsed
             collapsed = true;
             localStorage.setItem('sidebar-collapsed', 'true');
         } else {
             collapsed = collapsed === 'true';
         }

         function applyDesktopState() {
             if ($(window).width() > 768) {
                 $('#sidebar').toggleClass('collapsed', collapsed);
                 $('#main-content').toggleClass('collapsed', collapsed);
                 // Remove open class on desktop
                 $('#sidebar').removeClass('open');
                 $('.perfect-title').toggle(!collapsed);

             }
         }

         // Initial state for desktop
         applyDesktopState();

        $('#sidebar-toggle-btn').click(function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    if ($(window).width() <= 768) {
        // Toggle sidebar visibility for mobile
        $('#sidebar').toggleClass('open');
    } else {
        // Toggle collapse for desktop
        collapsed = !collapsed;
        localStorage.setItem('sidebar-collapsed', collapsed);
        applyDesktopState();

        // ---- New line: toggle Perfect Management text ----
        if (collapsed) {
            $('.perfect-title').hide();
        } else {
            $('.perfect-title').show();
        }
    }
});

         // Reapply state on resize
         $(window).resize(function() {
             applyDesktopState();
         });
         
         // Close sidebar on mobile when clicking outside
         $(document).on('click', function(e) {
             if ($(window).width() <= 768) {
                 let $sidebar = $('#sidebar');
                 let $toggleBtn = $('#sidebar-toggle-btn');
                 
                 // Don't close if clicking on sidebar or toggle button
                 if (!$sidebar.is(e.target) && 
                     $sidebar.has(e.target).length === 0 && 
                     !$toggleBtn.is(e.target) && 
                     $toggleBtn.has(e.target).length === 0 && 
                     $sidebar.hasClass('open')) {
                     $sidebar.removeClass('open');
                 }
             }
         });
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


