<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Aid</title>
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
            width: 200px; /* Five cards per row with gap */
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
                    <img src="img/Introduction.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Introduction</h3>
                        <p>First aid is the immediate care given to someone who is injured or ill before professional medical help arrives. It involves basic techniques to preserve life, prevent the condition from worsening, and promote recovery. Key skills include CPR, wound care, and managing shock.</p>
                        <a href="fa_intro_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Emergency.jpg" alt="Bones and Joints">
                    <div class="card-content">
                        <h3>Emergency Response</h3>
                        <p>First aid emergency response involves quickly assessing the situation, ensuring safety, calling for help, and providing basic care like CPR, bleeding control, and treating shock. Acting swiftly and calmly can save lives and prevent further injury.</p>
                        <br><a href="fa_emerg_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Bleeding.jpg" alt="Image 3">
                    <div class="card-content">
                        <h3>Bleeding, Shock and Soft-Tissue Injuries</h3>
                        <p>First aid for bleeding involves applying pressure to wounds. For shock, keep the person warm and lying down. Treat soft-tissue injuries with rest, ice, compression, and elevation (RICE).
                        </p>
                        <br>
                        <br><a href="fa_fa_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Bone.jpg" alt="Image 4">
                    <div class="card-content">
                        <h3>Bone, Joint and Muscle Injuries</h3>
                        <p>First aid for bone, joint, and muscle injuries includes immobilizing the injured area, applying ice to reduce swelling, and elevating the injury if possible. Seek medical help immediately and avoid moving the injured person unnecessarily.
                        </p>
                        <br><a href="fa_bone_inside.php"><button>Study more</button></a>
                    </div>
                </div>
            
    
                <div class="card">
                    <img src="img/Medical.jpg" alt="Image 5">
                    <div class="card-content">
                        <h3>Medical Emergencies</h3>
                        <p>First aid for medical emergencies includes recognizing symptoms, such as chest pain, difficulty breathing, or severe allergic reactions. Call emergency services, provide CPR if needed, and use an automated external defibrillator (AED) if available. Stay calm and follow instructions.
                        </p>
                        <a href="fa_med_inside.php"><button>Study more</button></a>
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
