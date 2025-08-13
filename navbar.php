
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Horizontal Top Navigation Styles */
        .nav-icon {
            position: fixed;
            top: 8px;
            left: 20px;
            z-index: 1000;
            cursor: pointer;
            font-size: 24px;
            background: #2c3e50;
            color: white;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .nav-overlay {
            position: fixed;
            top: -15%;
            left: 0;
            width: 100%;
            height: 11%;
            background: #34495e;
            z-index: 999;
            transition: top 0.3s ease;
            overflow-x: auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .nav-overlay.active {
            top: 0;
        }
        
        .nav-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: row;
            height: 100%;
            align-items: center;
        }
        
        .nav-links li {
            margin: 0 15px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            display: block;
            padding: 10px 20px;
            border-radius: 4px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        
        .nav-links a:hover {
            background: #3d566e;
        }
        
        .content-wrapper {
            transition: margin-top 0.3s ease;
            margin-top: 0;
        }
        
        .content-wrapper.shifted {
            margin-top: 15%;
        }
        
        @media (max-width: 992px) {
            .nav-overlay {
                height: 20%;
                top: -20%;
            }
            
            .content-wrapper.shifted {
                margin-top: 20%;
            }
        }
        
        @media (max-width: 768px) {
            .nav-overlay {
                height: 25%;
                top: -25%;
            }
            
            .content-wrapper.shifted {
                margin-top: 25%;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                padding: 10px 0;
            }
            
            .nav-links li {
                margin: 5px 10px;
            }
            
            .nav-links a {
                padding: 8px 15px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 576px) {
            .nav-overlay {
                height: 30%;
                top: -30%;
            }
            
            .content-wrapper.shifted {
                margin-top: 30%;
            }
            
            .nav-links a {
                padding: 6px 12px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="nav-icon">☰</div>
    
    <div class="nav-overlay">
        <ul class="nav-links">
            <li><a href="plans-.php">Training Plans</a></li>
            
             <li><a href="fixed_plans.php">fixed Plans</a></li>

            <li><a href="gym-.php">Create Plan</a></li>
            <li><a href="user_progress.php">Clients Plans</a></li>
                 <li><a href="savedplans.php">Saved Plans</a></li>

            <li><a href="chat.php">Live Chat</a></li>
                        <li><a href="sysclients.php">Clients</a></li>
                        <li><a href="admin_requests.php">Admin_Requests</a></li>



             <li><a href="logout.php">Logout</a></li>

        </ul>
    </div>

    <div class="content-wrapper">
        <!-- Your page content will go here -->
    </div>

    <script>
        const navIcon = document.querySelector('.nav-icon');
        const navOverlay = document.querySelector('.nav-overlay');
        const contentWrapper = document.querySelector('.content-wrapper');
        
        navIcon.addEventListener('click', () => {
            navOverlay.classList.toggle('active');
            contentWrapper.classList.toggle('shifted');
            navIcon.textContent = navOverlay.classList.contains('active') ? '✕' : '☰';
        });
        
        // Close nav when clicking outside
        document.addEventListener('click', (e) => {
            if (!navOverlay.contains(e.target) && e.target !== navIcon) {
                navOverlay.classList.remove('active');
                contentWrapper.classList.remove('shifted');
                navIcon.textContent = '☰';
            }
        });
    </script>
</body>
</html>