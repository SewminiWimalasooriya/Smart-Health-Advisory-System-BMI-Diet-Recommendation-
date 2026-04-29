<?php 
session_start(); 

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    header("location: login.php");
    exit();
}

// Connect to the database
$db = mysqli_connect('localhost', 'root', '', 'registration');

// Fetch user details
$username = $_SESSION['username'];
$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($db, $query);
$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="sidebar.css">
    <style>
        /* Include the same CSS from your friend's sidebar here */

        .user-info {
    padding: 1rem;
    border-top: 1px solid #ddd;
    background-color: #003d6a;
    border-radius: 8px;
}


.file-upload {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.edit-btn {
    display: flex;
    align-items: center;
    cursor: pointer;
    background-color: #004f8c;
    color: #fff;
    padding: 0.8rem 1.2rem;
    border-radius: 8px;
    transition: background-color 0.3s;
    font-size: 0.9rem;
}

.edit-btn input {
    display: none; /* Hide the default file input */
}

.edit-btn:hover {
    background-color: #003d6a;
}

.upload-btn {
    background-color: #f44336;
    color: #fff;
    padding: 0.8rem 1.2rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: background-color 0.3s;
}

.upload-btn:hover {
    background-color: #d32f2f;
}



        /* Additional CSS for profile picture and logout */
        .user_img {
            width: 50px;
            border-radius: 50%;
            border: 1px solid #eee;
        }
        .user {
            padding-top: 30px;            
            display: flex;
            align-items: center;
            margin: 1rem 0;
        }
        .user p {
            color: #fff;
            margin-left: 1rem;
        }
        .logout {
            margin-top: auto; /* Pushes logout button to the bottom */
            text-align: center;
        }
        .logout a {
            color: #fff;
            text-decoration: none;
            background-color: #f44336;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background-color 0.3s;
            display: block;
        }
        .logout a:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="top">
            <div class="logo">
                <img src="img/doc1.png" style="margin-top: 20px; width: 150px; height: 50px; margin-left: 1rem;" alt="">
            </div>
            <i class="bx bx-menu" id="btn"></i>
        </div>

        <div class="user">
            <?php if (!empty($user['profile_pic'])): ?>
                <img src="<?php echo $user['profile_pic']; ?>" alt="Profile Picture" class="user_img">
            <?php else: ?>
                <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
            <?php endif; ?>
            <div>
                <p>Hi <?php echo htmlspecialchars($user['username']); ?></p>
            </div>
        </div>

        <ul>
            <li>
                <a href="index.php">
                    <i class="bx bxs-grid-alt"></i>
                    <span class="nav-item">Home</span>
                </a>
                <span class="tooltip">Home</span>
            </li>

            <li>
                <a href="hd.php">
                    <i class='bx bxs-book'></i>
                    <span class="nav-item">Health Dictionary</span>
                </a>
                <span class="tooltip">Health Dictionary</span>
            </li>

            <li>
                <a href="sa.php">
                    <i class='bx bxs-analyse' ></i>
                    <span class="nav-item">Symptoms Anlysis</span>
                </a>
                <span class="tooltip">Symptoms Anlysis</span>
            </li>

            <li>
                <a href="dd.php">
                    <i class='bx bx-search-alt'></i>
                    <span class="nav-item">Drugs Dictionary</span>
                </a>
                <span class="tooltip">Drugs Dictionary</span>
            </li>

            <li>
                <a href="contact_doc.php">
                    <i class='bx bx-male-female' ></i>
                    <span class="nav-item">Meet Your Doctor</span>
                </a>
                <span class="tooltip">Meet Your Doctor</span>
            </li>

            <li>
                <a href="sex.php">
                    <i class="bx bxs-grid-alt"></i>
                    <span class="nav-item">Sex Doctor</span>
                </a>
                <span class="tooltip">Sex Doctor</span>
            </li>

            <li>
                <a href="supp.php">
                    <i class='bx bx-drink'></i>
                    <span class="nav-item">Supplements</span>
                </a>
                <span class="tooltip">Supplements</span>
            </li>

            <li>
                <a href="anatomy.php">
                    <i class='bx bxs-universal-access'></i>
                    <span class="nav-item">Human Anatomy</span>
                </a>
                <span class="tooltip">Human Anatomy</span>
            </li>

            <li>
                <a href="workouts.php">
                    <i class='bx bx-run'></i>
                    <span class="nav-item">Workouts</span>
                </a>
                <span class="tooltip">Workouts</span>
            </li>

            <li>
                <a href="bmi.php">
                    <i class='bx bx-grid'></i>
                    <span class="nav-item">Body Mass Index</span>
                </a>
                <span class="tooltip">Body Mass Index</span>
            </li>

            <li>
                <a href="firstaid.php">
                    <i class='bx bx-first-aid'></i>
                    <span class="nav-item">First Aid</span>
                </a>
                <span class="tooltip">First Aid</span>
            </li>

            <li>
                <a href="index.php?logout='1'">
                    <i class="bx bx-log-out"></i>
                    <span class="nav-item">Logout</span>
                </a>
                <span class="tooltip">Logout</span>
            </li>
        </ul>
    </div>

    <script>
        let btn = document.querySelector('#btn');
        let sidebar = document.querySelector('.sidebar');

        btn.onclick = function () {
            sidebar.classList.toggle('active');
        };
        document.querySelector('.edit-profile-pic hidden button').addEventListener('click', function() {
            document.querySelector('input[type="file"]').click();
        });
    </script>
</body>
</html>
