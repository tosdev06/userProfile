<link rel="stylesheet" href="../asset/sidebar.css">
<div class="sidebar">
    <header> 
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <div>
                <span class="welcome">Welcome!</span>
                <span class="username"><?php echo $row['username']; ?></span>
            </div>
        </div>
    </header>
    <ul class="nav-links">
        <li>
            <a href="index.php">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="addjob.php">
                <i class="fas fa-plus-circle"></i>
                <span>Add job</span>
            </a>
        </li>
        <li>
            <a href="addcus.php">
                <i class="fas fa-user-plus"></i>
                <span>Add customer</span>
            </a>
        </li>
        <li>
            <a href="updatecus.php">
                <i class="fas fa-user-edit"></i>
                <span>Update customer</span>
            </a>
        </li>
        <li>
            <a href="updatejob.php">
                <i class="fas fa-edit"></i>
                <span>Update job</span>
            </a>
        </li>
        <li>
            <a href="updatecusjob.php">
                <i class="fas fa-tasks"></i>
                <span>Update customer job</span>
            </a>
        </li>
        <li class="logout-link">
            <a href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
    <footer>&copy; Tosdev <?php echo date("Y"); ?> Customer Profile</footer>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentPage = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.nav-links li a');
        
        links.forEach(link => {
            const linkPage = link.getAttribute('href').split('/').pop();
            if (currentPage === linkPage || 
                (currentPage === '' && linkPage === 'index.php')) {
                link.classList.add('active');
            }
        });
    });
</script>