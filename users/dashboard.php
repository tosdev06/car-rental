<?php
session_start();
if (!isset($_SESSION['id'])) {
   header("Location: login.php");
    exit();
}
include '../conn/db.php';
$id = $_SESSION['id'];
$pending = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE user_id = '$id' AND status = 'pending'")->fetch_assoc()['total'];
$location = $conn->query("SELECT COUNT(*) AS total FROM location")->fetch_assoc()['total'];
$booking = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE user_id = '$id'")->fetch_assoc()['total'];

// Get recent bookings
$recentBookings = $conn->query("SELECT * FROM bookings WHERE user_id = '$id' ORDER BY created_at LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Car Rental</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6600;
            --secondary-color: #01301a;
            --light-color: #f3f5f7;
            --dark-color: #333;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .dashboard-container {
            width: 95%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        
        .header h2 {
            color: var(--dark-color);
            font-size: 1.8rem;
        }
        
        .welcome-message {
            font-size: 1.2rem;
            color: var(--primary-color);
        }
        
        .welcome-message span {
            font-weight: 600;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--primary-color);
        }
        
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        .card p {
            font-size: 2rem;
            font-weight: bold;
            color: var(--secondary-color);
        }
        
        .recent-bookings {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--dark-color);
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-pending {
            background-color: var(--warning-color);
            color: #000;
        }
        
        .status-confirmed {
            background-color: var(--success-color);
            color: white;
        }
        
        .status-cancelled {
            background-color: var(--danger-color);
            color: white;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .action-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            background: var(--primary-color);
            color: white;
        }
        
        .action-card:hover .action-icon,
        .action-card:hover h3 {
            color: white;
        }
        
        .action-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .action-card h3 {
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            th, td {
                padding: 8px 10px;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'nav.php'; ?>
        
        <div class="header">
            <h2>User Dashboard</h2>
            <div class="welcome-message">Welcome, <span><?php echo htmlspecialchars($_SESSION['name']); echo $id; ?></span></div>
        </div>
        
        <div class="summary-cards">
            <div class="card fade-in">
                <div class="card-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Available Locations</h3>
                <p><?php echo $location; ?></p>
            </div>
            
            <div class="card fade-in delay-1">
                <div class="card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>My Bookings</h3>
                <p><?php echo $booking; ?></p>
            </div>
            
            <div class="card fade-in delay-2">
                <div class="card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Pending Bookings</h3>
                <p><?php echo $pending; ?></p>
            </div>
        </div>
        
        <div class="quick-actions">
            <a href="book.php" class="action-card fade-in">
                <div class="action-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3>Book a Car</h3>
            </a>
            
            <a href="booked.php" class="action-card fade-in delay-1">
                <div class="action-icon">
                    <i class="fas fa-list"></i>
                </div>
                <h3>View My Bookings</h3>
            </a>
            
            <a href="profile.php" class="action-card fade-in delay-2">
                <div class="action-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h3>My Profile</h3>
            </a>
        </div>
        
        <div class="recent-bookings fade-in delay-3">
            <h3 class="section-title"><i class="fas fa-history"></i> Recent Bookings</h3>
            
            <?php if($recentBookings->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Car</th>
                            <th>Pickup Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($booking = $recentBookings->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['driver']);?></td>
                                <td><?php echo htmlspecialchars($booking['pickup']);?></td>
                                <<td><?php echo htmlspecialchars($booking['return']);?></td>
                                <td>
                                    <span class="status status-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo $booking['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="booking-details.php?id=<?php echo $booking['id']; ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No recent bookings found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Simple animation on load
        document.addEventListener('DOMContentLoaded', function() {
            // Add active class to nav item
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
            
            // Notification system
            if (window.location.search.includes('booking_success')) {
                showNotification('Booking successful!', 'success');
            }
        });
        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                ${message}
                <span class="close-btn">&times;</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            // Close notification
            notification.querySelector('.close-btn').addEventListener('click', () => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            });
            
            // Auto-close after 5 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 5000);
        }
        
        // Add this to your styles if you want to use the notification system
        const notificationStyles = document.createElement('style');
        notificationStyles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 5px;
                color: white;
                display: flex;
                align-items: center;
                gap: 10px;
                transform: translateX(150%);
                transition: transform 0.3s ease;
                z-index: 1000;
            }
            
            .notification.show {
                transform: translateX(0);
            }
            
            .notification-success {
                background-color: var(--success-color);
            }
            
            .notification-error {
                background-color: var(--danger-color);
            }
            
            .close-btn {
                margin-left: 15px;
                cursor: pointer;
                font-size: 1.2rem;
            }
        `;
        document.head.appendChild(notificationStyles);
    </script>
</body>
</html>