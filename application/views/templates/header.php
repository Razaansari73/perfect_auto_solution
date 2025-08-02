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
    .sidebar.collapsed {
        /* Don't collapse sidebar on mobile (override) */
        width: 16rem;
    }
    .sidebar.collapsed.open {
        transform: translateX(0);
    }
    #main-content,
    #main-content.collapsed {
        margin-left: 0 !important;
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
            <!-- <h1 class="text-xl font-bold mb-8">
                <i class="fas fa-car me-2"></i>
                Perfect Management
            </h1> -->
            
            <nav class="space-y-2" style="margin-top: 55px;">
                <a href="<?= base_url('dashboard') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'dashboard' ? 'bg-blue-700' : '' ?>">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                
                <a href="<?= base_url('vehicles') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'vehicles' ? 'bg-blue-700' : '' ?>">
                    <i class="fas fa-car w-5"></i>
                    <span class="ml-3">Vehicles</span>
                </a>
                
                <a href="<?= base_url('reports') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'reports' ? 'bg-blue-700' : '' ?>">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span class="ml-3">Reports</span>
                </a>
                
                <a href="<?= base_url('customers') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'customers' ? 'bg-blue-700' : '' ?>">
                    <i class="fas fa-users w-5"></i>
                    <span class="ml-3">Customers</span>
                </a>
                
                <!-- <a href="<?= base_url('profile') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors <?= $active_page == 'profile' ? 'bg-blue-700' : '' ?>">
                    <i class="fas fa-user w-5"></i>
                    <span class="ml-3">Profile</span>
                </a> -->
            </nav>
        </div>
        
        <div class="absolute bottom-4 left-4 right-4">
            <div class="border-t border-blue-700 pt-4">
                <div class="flex items-center mb-2">
                    <i class="fas fa-user-circle text-2xl"></i>
                    <div class="ml-3">
                        <div class="font-medium"><?= isset($user['username']) ? $user['username'] : '' ?></div>
                        <div class="text-sm text-blue-200"><?= $user['email'] ?></div>
                    </div>
                </div>
                <a href="<?= base_url('logout') ?>" class="flex items-center px-4 py-2 rounded hover:bg-blue-700 transition-colors text-red-300">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3">Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile menu button -->
    <button id="sidebar-toggle-btn" class="fixed top-4 left-4 z-50 bg-blue-800 text-white p-2 rounded">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main content -->
    <div id="main-content" class="min-h-screen">
        <!-- Top navigation -->
        <nav class="bg-white shadow-sm border-b">
            <div class="px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <h2 class="text-xl font-semibold text-gray-800"><?= $title ?></h2>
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
    // Track collapsed state for desktop
    let collapsed = localStorage.getItem('sidebar-collapsed') === 'true';

    function applyDesktopState() {
        if ($(window).width() > 768) {
            $('#sidebar').toggleClass('collapsed', collapsed);
            $('#main-content').toggleClass('collapsed', collapsed);
        }
    }

    // Initial state for desktop
    applyDesktopState();

    // Sidebar toggle button
    $('#sidebar-toggle-btn').click(function() {
        if ($(window).width() <= 768) {
            // Toggle sidebar visibility for mobile
            $('#sidebar').toggleClass('open');
        } else {
            // Toggle collapse for desktop
            collapsed = !collapsed;
            localStorage.setItem('sidebar-collapsed', collapsed);
            applyDesktopState();
        }
    });

    // Reapply state on resize
    $(window).resize(function() {
        applyDesktopState();
    });
});
// Close sidebar on mobile when clicking outside
$(document).mouseup(function(e) {
    if ($(window).width() <= 768) {
        let $sidebar = $('#sidebar');
        if (!$sidebar.is(e.target) && $sidebar.has(e.target).length === 0 && $sidebar.hasClass('open')) {
            $sidebar.removeClass('open');
        }
    }
});

</script>
