<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Dictionary</title>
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
            gap: 40px;
            flex-wrap: wrap;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: calc(24% - 24px); /* Four cards per row with gap */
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
                        <a href="hd_blood_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/bond.png" alt="Bones and Joints">
                    <div class="card-content">
                        <h3>Bones and Joints</h3>
                        <p>Bones provide the structural framework for the body, protect internal organs, and store essential minerals like calcium.</p>
                        <a href="hd_bones_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/images.jpg" alt="Image 3">
                    <div class="card-content">
                        <h3>Allergy</h3>
                        <p>An allergy is an immune system reaction to a normally harmless substance, such as pollen, dust mites, or certain foods. Symptoms can range from mild, like sneezing and itching, to severe, such as anaphylaxis, which requires immediate medical attention.</p>
                        <a href="hd_allergy_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/download.jpg" alt="Image 4">
                    <div class="card-content">
                        <h3>Ear Health</h3>
                        <p>Protecting your ears from loud noises and keeping them clean prevents infections and hearing loss. Regular check-ups help detect and address any hearing issues early.</p>
                        <a href="hd_ear_inside.php"><button>Study more</button></a>
                    </div>
                </div>
            
    
                <div class="card">
                    <img src="img/download4.jpg" alt="Image 5">
                    <div class="card-content">
                        <h3>Eye Health</h3>
                        <p>Regular eye exams are essential for detecting vision problems and eye diseases early. Protecting your eyes from excessive screen time and UV exposure helps maintain good eye health.</p>
                        <a href="hd_eye_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/unnamed.jpg" alt="Image 6">
                    <div class="card-content">
                        <h3>Skin</h3>
                        <p>Keeping your skin clean and moisturized helps prevent dryness and infections. Protecting your skin from excessive sun exposure reduces the risk of skin cancer and premature aging.</p>
                        <a href="hd_skin_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/download5.jpg" alt="Image 7">
                    <div class="card-content">
                        <h3>Psychological</h3>
                        <p>Maintaining psychological health involves managing stress, practicing self-care, and seeking support when needed. Regular physical activity, a balanced diet, and sufficient sleep also contribute to mental well-being.</p>
                        <a href="hd_psyco_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                
                <div class="card">
                    <img src="img/tachycardia.jpeg" alt="Image 8">
                    <div class="card-content">
                        <h3>Heart</h3>
                        <p>Regular exercise and a healthy diet are crucial for maintaining heart health and preventing cardiovascular diseases. Avoiding smoking and managing stress levels also significantly contribute to a strong and healthy heart.</p>
                        <a href="hd_heart_inside.php"><button>Study more</button></a>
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
