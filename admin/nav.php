<style>
    nav{
        padding-top: 0;
            display: flex;
            height:50px;
            background: #333;
            text-align:center;
            justify-content:space-between;
            border-radius: 5px;
            color:#fff;
    }
    .logo{
        padding:15px 10px;
        font-family:impact;
    }
    nav ul{
            list-style-type: none;
            display: flex;
            justify-content:space-between;
            border-radius: 5px;
        }
        nav ul li {
            padding: 10px 20px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
        }
</style>

<nav>
<div class="logo">CarBooking</div>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="costomer.php">Manage Users</a></li>
                <li><a href="addlocation.php">Add Location</a></li>
                <li><a href="bookings.php">Manage Bookings</a></li>
                <li><a href="payment.php">manage payment</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>