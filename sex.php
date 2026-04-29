<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sex Doctor</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #eee;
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
            gap: 50px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .card {
            width: 400px;
            height: 600px;
            background-color: #f0f0f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2);
            margin: 10px;
        }
        .card img {
            width: 400px;
            height: 250px;
        }
        .card-content {
            padding: 10px;
        }
        .card-content h3 {
            font-size: 25px;
            margin-bottom: 5px;
        }
        .card-content p {
            font-size: 15px;
            color: #666;
            line-height: 1.3;
            margin: ;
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
                    <img src="img/imagesh.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Sexual Health</h3>
                        <p>Sexual health is an integral part of overall health and well-being. It encompasses a positive and respectful approach to sexuality and sexual relationships, as well as the possibility of having pleasurable and safe sexual experiences, free of coercion, discrimination, and violence. Maintaining sexual health involves understanding the physical, emotional, mental, and social aspects of sexuality.</p>
                        <br>
                        <br>
                        <br>
                        <a href="sex_sh_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/xSTD_In_Men.png.pagespeed.ic.k3x_zuJIuV.jpg" alt="Bones and Joints">
                    <div class="card-content">
                        <h3>Venereal Disease</h3>
                        <p>Venereal diseases, or sexually transmitted infections (STIs), encompass a wide range of infections that are primarily spread through sexual contact. Here are detailed descriptions of some of the most common venereal diseases.</p>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <a href="sex_ven_inside.php"><button>Study more</button></a>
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
