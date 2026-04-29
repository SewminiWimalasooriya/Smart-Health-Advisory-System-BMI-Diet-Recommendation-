<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
            display: flex;
            height: 100vh;
            color: #333;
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
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make r-container scrollable */
        }
        .back-button {
            display: inline-block;
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-bottom: 20px;
            text-decoration: none;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
        .blog-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .blog-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #002b4c;
        }
        .blog-header .author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #777;
        }
        .blog-header .author img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        .blog-content {
            font-size: 1rem;
            line-height: 1.8;
            color: #555;
        }
        .blog-content h2 {
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.5rem;
            color: #002b4c;
        }
        .blog-content p {
            margin-bottom: 20px;
            text-align: justify;
        }
        .text{
            padding-left: 20px;
            padding-top: 25px;
            padding-bottom: 25px;
        }
        .photo{
            padding-left: 100px;
            padding-top: 25px;
            width: 500px;
            height: 300px;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <div class="sidemenu">
            <?php include('sidebar.php'); ?>
        </div>
        <div class="r-container">
            <a href="javascript:history.back()" class="back-button">Back</a>
            <div class="blog-header">
                <h1>First Aid for Medical Emergencies</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
            <h2>First Aid for Heart Attacks</h2>
                <h3>Recognizing a Heart Attack:</h3>
                <ul>
                    <li>Chest pain or discomfort.</li>
                    <li>Pain radiating to the arms, back, neck, or jaw.</li>
                    <li>Shortness of breath.</li>
                    <li>Nausea or vomiting.</li>
                    <li>Lightheadedness or fainting.</li>
                    <li>Cold sweat.</li>
                </ul>
                <br><h3>First Aid Steps:</h3>
                <ol>
                    <li><strong>Call Emergency Services:</strong> Immediately call emergency services (911 or your local emergency number).</li>
                    <li><strong>Keep the Person Calm:</strong> Have the person sit down and stay calm.</li>
                    <li><strong>Loosen Tight Clothing:</strong> Make sure the person is comfortable by loosening tight clothing.</li>
                    <li><strong>Administer Aspirin:</strong> If the person is not allergic and is conscious, give them an aspirin to chew (if advised by emergency services).</li>
                    <li><strong>Monitor the Person:</strong> Be prepared to perform CPR if the person loses consciousness and stops breathing.</li>
                </ol>
        
                <h2>First Aid for Strokes</h2>
                <h3>Recognizing a Stroke (FAST Method):</h3>
                <ul>
                    <li><strong>F</strong>ace Drooping: One side of the face droops or is numb.</li>
                    <li><strong>A</strong>rm Weakness: One arm is weak or numb.</li>
                    <li><strong>S</strong>peech Difficulty: Speech is slurred or hard to understand.</li>
                    <li><strong>T</strong>ime to Call Emergency Services: Call emergency services immediately if any of these signs are present.</li>
                </ul>
                <br><h3>First Aid Steps:</h3>
                <ol>
                    <li><strong>Call Emergency Services:</strong> Immediately call emergency services.</li>
                    <li><strong>Keep the Person Safe:</strong> Ensure the person is in a safe position, lying on their side if they are unconscious.</li>
                    <li><strong>Do Not Give Food or Drink:</strong> Avoid giving anything to eat or drink.</li>
                    <li><strong>Monitor Breathing:</strong> Keep an eye on their breathing and be prepared to perform CPR if necessary.</li>
                </ol>
        
                <h2>First Aid for Seizures</h2>
                <h3>Recognizing a Seizure:</h3>
                <ul>
                    <li>Sudden loss of consciousness.</li>
                    <li>Convulsions or jerking movements.</li>
                    <li>Staring spells.</li>
                    <li>Temporary confusion.</li>
                </ul>
                <br><h3>First Aid Steps:</h3>
                <ol>
                    <li><strong>Protect the Person:</strong> Move objects away to prevent injury. Do not restrain their movements.</li>
                    <li><strong>Time the Seizure:</strong> Note the duration of the seizure.</li>
                    <li><strong>Position Safely:</strong> Once the seizure stops, position the person on their side to keep their airway clear.</li>
                    <li><strong>Do Not Put Anything in Their Mouth:</strong> Avoid placing objects or your fingers in their mouth.</li>
                    <li><strong>Call Emergency Services:</strong> Seek medical help if the seizure lasts more than 5 minutes, repeats, or if the person is injured.</li>
                </ol>
        
                <h2>First Aid for Diabetic Emergencies</h2>
                <h3>Recognizing Hypoglycemia (Low Blood Sugar):</h3>
                <ul>
                    <li>Shakiness or trembling.</li>
                    <li>Sweating.</li>
                    <li>Confusion or irritability.</li>
                    <li>Rapid heartbeat.</li>
                    <li>Hunger.</li>
                </ul>
                <br><h3>First Aid Steps:</h3>
                <ol>
                    <li><strong>Provide Sugar:</strong> Give the person a sugary drink or snack (juice, candy, or glucose tablets).</li>
                    <li><strong>Monitor the Person:</strong> Stay with the person until they feel better.</li>
                    <li><strong>Call Emergency Services:</strong> If there is no improvement or the person becomes unconscious, call emergency services.</li>
                </ol>
        
                <h2>First Aid for Anaphylaxis (Severe Allergic Reaction)</h2>
                <h3>Recognizing Anaphylaxis:</h3>
                <ul>
                    <li>Difficulty breathing.</li>
                    <li>Swelling of the face, lips, or throat.</li>
                    <li>Hives or rash.</li>
                    <li>Nausea or vomiting.</li>
                    <li>Rapid or weak pulse.</li>
                </ul>
                <br><h3>First Aid Steps:</h3>
                <ol>
                    <li><strong>Call Emergency Services:</strong> Immediately call emergency services.</li>
                    <li><strong>Administer Epinephrine:</strong> Use an epinephrine auto-injector (EpiPen) if the person has one.</li>
                    <li><strong>Keep the Person Calm:</strong> Help them stay calm and comfortable.</li>
                    <li><strong>Monitor the Person:</strong> Be prepared to perform CPR if they lose consciousness and stop breathing.</li>
                </ol>
           
            </div>
        </div>
    </div>
</body>
</html>
