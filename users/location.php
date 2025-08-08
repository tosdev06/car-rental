<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}               

include '../conn/db.php';

$sql = "SELECT * FROM location ORDER BY created_at DESC";
$result = $conn->query($sql);
$id_counter = 1;

// Search functionality
$search = '';
if(isset($_POST['search'])){
    $id_counter =1;
    $search= htmlspecialchars($_POST['sea']);
    $stmt=$conn->prepare("SELECT *FROM location WHERE `return` LIKE ? OR `car` LIKE ? " );
    if(!$stmt){
        die("failed".$conn->error);
    }
    $stmt->bind_param("ss", $search,$search);
    $stmt->execute();
    $result= $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Locations | Car Rental</title>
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
            --info-color: #070255;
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
        
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .header h2 {
            color: var(--dark-color);
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-form {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            width: 100%;
        }
        
        .search-input {
            width: 60%;
            padding: 12px 20px;
            border: 2px solid #ddd;
            border-radius: 30px 0 0 30px;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
        }
        
        .search-input:focus {
            border-color: var(--primary-color);
        }
        
        .search-button {
            padding: 12px 25px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0 30px 30px 0;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .search-button:hover {
            background: #e65c00;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: var(--info-color);
            color: white;
            font-weight: 600;
            text-align: center;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-book {
            background: var(--success-color);
            color: white;
            border: 1px solid var(--success-color);
        }
        
        .btn-book:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .btn-view {
            background: var(--primary-color);
            color: white;
            border: 1px solid var(--primary-color);
        }
        
        .btn-view:hover {
            background: #e65c00;
            transform: translateY(-2px);
        }
        
        .no-data {
            text-align: center;
            padding: 30px;
            color: #666;
            font-size: 1.1rem;
        }
        
        .price {
            font-weight: bold;
            color: var(--success-color);
        }
        
        .datetime-input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .search-input {
                width: 70%;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 6px 10px;
                font-size: 0.8rem;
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
    </style>
</head>
<body>
    <div class="container fade-in">
        <?php include 'nav.php'; ?>
        
        <div class="header">
            <h2><i class="fas fa-map-marker-alt"></i> Available Locations</h2>
        </div>
        
        <form class="search-form" action="" method="post">
            <input type="text" name="sea" class="search-input" placeholder="Search by driver, car or location..." value="<?php echo htmlspecialchars($search); ?>" required>
            <button type="submit" name="search" class="search-button">
                <i class="fas fa-search"></i> Search
            </button>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><i class="fas fa-user"></i> Driver</th>
                    <th><i class="fas fa-car"></i> Car</th>
                    <th><i class="fas fa-map-pin"></i> Pickup</th>
                    <th><i class="fas fa-flag-checkered"></i> Return</th>
                    <th><i class="fas fa-tag"></i> Price</th>
                    <th><i class="fas fa-clock"></i> Booking Time</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
               <?php if($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="text-align: center;"><?php echo $id_counter; ?></td>
                            <td><?php echo htmlspecialchars($row['driver']); ?></td>
                            <td><?php echo htmlspecialchars($row['car']); ?></td>
                            <td><?php echo htmlspecialchars($row['pickup']); ?></td>
                            <td><?php echo htmlspecialchars($row['return']); ?></td>
                            <td class="price">₦<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <form action="book.php" method="post" id="form-<?php echo $row['id']; ?>">
                                    <input type="datetime-local" name="time" class="datetime-input" required>
                                    <input type="hidden" name="location_id" value="<?php echo $row['id']; ?>">
                                </form>
                            </td>
                            <td class="action-buttons">
                                <button type="submit" form="form-<?php echo $row['id']; ?>" class="btn btn-book" onclick="return confirm('Confirm booking for <?php echo htmlspecialchars($row['driver']); ?>?')">
                                    <i class="fas fa-calendar-check"></i> Book
                                </button>
                                <a href="location-details.php?id=<?php echo $row['id']; ?>" class="btn btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php $id_counter++; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">
                            <i class="fas fa-info-circle" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                            No available locations found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        // Set minimum datetime for booking (current time)
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const timezoneOffset = now.getTimezoneOffset() * 60000;
            const localISOTime = (new Date(now - timezoneOffset)).toISOString().slice(0, 16);
            
            document.querySelectorAll('input[type="datetime-local"]').forEach(input => {
                input.min = localISOTime;
                input.value = localISOTime;
            });
            
            // Highlight current nav item
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });
        
        // Notification system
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
        
        // Check for success/error messages in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('booking_success')) {
            showNotification('Booking successful!', 'success');
        }
        if (urlParams.has('booking_error')) {
            showNotification('Booking failed. Please try again.', 'error');
        }
        
        // Add notification styles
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