<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
            height: 100vh;
            display: flex;
            overflow: hidden;
        }
        .container {
            display: flex;
            width: 100%;
            height: 100%;
        }
        .sidemenu {
            width: auto;
            background-color: #f4f4f4;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto;
        }
        .r-container {
            flex: 1;
            background-color: #fff;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make the r-container scrollable */
        }

        /* Card styles */
        .card-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: calc(20% - 20px); /* Five cards per row with gap */
            margin-bottom: 20px;
        }
        .card img {
            width: 100%;
            height: 250px;
        }
        .card-content {
            padding: 20px;
        }
        .card-content h3 {
            margin: 0;
            font-size: 1.2em;
            margin-bottom: 10px;
        }
        .card-content p {
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        .card-content button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }
        .card-content button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidemenu">
            <?php include('sidebar.php'); ?>
        </div>
        <div class="r-container">
            <div class="card-container">
                <div class="card">
                    <img src="img/blood.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Blood</h3>
                        <p>Blood is a vital fluid in the body that transports oxygen, nutrients, and waste products to and from cells, ensuring proper function and health.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/bond.png" alt="Bones and Joints">
                    <div class="card-content">
                        <h3>Bones and Joints</h3>
                        <p>Bones provide the structural framework for the body, protect internal organs, and store essential minerals like calcium.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/blood.jpg" alt="Image 3">
                    <div class="card-content">
                        <h3>Card Title 3</h3>
                        <p>Card content 3 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/bond.png" alt="Image 4">
                    <div class="card-content">
                        <h3>Card Title 4</h3>
                        <p>Card content 4 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/blood.jpg" alt="Image 5">
                    <div class="card-content">
                        <h3>Card Title 5</h3>
                        <p>Card content 5 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/bond.png" alt="Image 6">
                    <div class="card-content">
                        <h3>Card Title 6</h3>
                        <p>Card content 6 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/blood.jpg" alt="Image 7">
                    <div class="card-content">
                        <h3>Card Title 7</h3>
                        <p>Card content 7 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/bond.png" alt="Image 8">
                    <div class="card-content">
                        <h3>Card Title 8</h3>
                        <p>Card content 8 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/blood.jpg" alt="Image 9">
                    <div class="card-content">
                        <h3>Card Title 9</h3>
                        <p>Card content 9 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                <div class="card">
                    <img src="img/bond.png" alt="Image 10">
                    <div class="card-content">
                        <h3>Card Title 10</h3>
                        <p>Card content 10 goes here. This is a placeholder text for the card description.</p>
                        <a href="demo_inside.php"><button>Study more</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('.edit-profile-pic button')?.addEventListener('click', function() {
            document.querySelector('input[type="file"]').click();
        });
    </script>
</body>
</html>
