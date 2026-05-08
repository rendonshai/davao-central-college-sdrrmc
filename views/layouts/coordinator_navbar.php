<?php
// Determine the current action for active nav highlighting
$currentAction = $_GET['action'] ?? 'home';
?>
<!-- Top Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color: #1fa76f; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php?action=home">
      <i class="fas fa-shield-alt text-light me-2"></i>
      <span style="font-size: 1.5rem; letter-spacing: 1px;">EduResQ</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#coordinatorNavbar" aria-controls="coordinatorNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="coordinatorNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link fw-semibold <?php echo ($currentAction === 'home') ? 'active' : ''; ?>" href="index.php?action=home">
                <i class="fas fa-home me-1"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link fw-semibold <?php echo ($currentAction === 'coordinator_committees') ? 'active' : ''; ?>" href="index.php?action=coordinator_committees">
                <i class="fas fa-users me-1"></i> Committees
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold <?php echo ($currentAction === 'coordinator_drills') ? 'active' : ''; ?>" href="index.php?action=coordinator_drills">
                <i class="fas fa-tasks me-1"></i> Drill Management
            </a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        <div class="notification-bell me-4 text-white" style="position:relative; cursor:pointer; font-size:1.2rem;">
            <i class="fas fa-bell"></i>
            <span style="position:absolute; top:-5px; right:-5px; background:#dc3545; color:white; border-radius:50%; padding:2px 5px; font-size:0.7rem; font-weight:bold;">3</span>
        </div>
        <div class="text-white me-3 d-flex flex-column text-end" style="line-height: 1.2;">
            <span class="fw-bold"><?php echo htmlspecialchars($_SESSION['user']['firstname'] . ' ' . ($_SESSION['user']['lastname'] ?? '')); ?></span>
            <small style="opacity: 0.8; font-size: 0.8rem;">Coordinator</small>
        </div>
        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user']['firstname']); ?>&background=ffffff&color=1fa76f" class="rounded-circle" width="40" height="40" alt="Profile">
        <a href="index.php?action=logout" class="btn btn-light btn-sm fw-bold ms-3" style="color: #1fa76f; border-radius: 8px;">Logout</a>
      </div>
    </div>
  </div>
</nav>
