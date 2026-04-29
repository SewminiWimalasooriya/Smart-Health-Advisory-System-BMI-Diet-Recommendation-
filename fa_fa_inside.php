<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bleeding</title>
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
                <h1>First Aid for Bleeding, Shock, and Soft-Tissue Injuries</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
            <h2>First Aid for Bleeding</h2>
        <h3>External Bleeding</h3>
        <p>Steps to Control External Bleeding:</p>
        <ol>
            <li><strong>Apply Direct Pressure:</strong> Use a clean cloth or bandage to press firmly on the wound.</li>
            <li><strong>Elevate the Injured Area:</strong> Raise the injured part above the heart level if possible.</li>
            <li><strong>Apply a Pressure Bandage:</strong> Wrap a bandage around the wound to maintain pressure.</li>
            <li><strong>Seek Medical Help:</strong> If the bleeding is severe or does not stop, seek immediate medical attention.</li>
        </ol>
        <p>Special Considerations:</p>
        <ul>
            <li><strong>Nosebleeds:</strong> Sit upright and lean forward, pinch the nostrils, and breathe through the mouth.</li>
            <li><strong>Embedded Objects:</strong> Do not remove the object. Apply pressure around it and seek medical help.</li>
        </ul>

        <h3>Internal Bleeding</h3>
        <p>Signs of Internal Bleeding:</p>
        <ul>
            <li>Bruising, swelling, or pain in the affected area.</li>
            <li>Symptoms of shock (pale skin, rapid pulse, fainting).</li>
        </ul>
        <p>Steps to Take:</p>
        <ul>
            <li>Keep the person lying down and still.</li>
            <li>Call emergency services immediately.</li>
            <li>Monitor their breathing and pulse.</li>
        </ul>

        <h2>First Aid for Shock</h2>
        <p>Shock is a life-threatening condition that occurs when the body is not getting enough blood flow. First aid aims to maintain blood flow and oxygen to vital organs.</p>
        <h3>Recognizing Shock:</h3>
        <ul>
            <li>Pale, cold, clammy skin.</li>
            <li>Rapid, weak pulse.</li>
            <li>Rapid breathing.</li>
            <li>Nausea or vomiting.</li>
            <li>Enlarged pupils.</li>
            <li>Weakness or fatigue.</li>
            <li>Confusion or loss of consciousness.</li>
        </ul>
        <h3>Treating Shock:</h3>
        <ol>
            <li><strong>Lay the Person Down:</strong> Keep them flat on their back and elevate their legs if there are no spinal injuries.</li>
            <li><strong>Keep Them Warm:</strong> Use blankets or clothing to maintain body temperature.</li>
            <li><strong>Monitor Vital Signs:</strong> Keep an eye on their breathing and pulse until help arrives.</li>
            <li><strong>Avoid Giving Food or Drink:</strong> Do not give anything to eat or drink.</li>
        </ol>

        <h2>First Aid for Soft-Tissue Injuries</h2>
        <h3>Treating Bruises:</h3>
        <ol>
            <li><strong>Rest:</strong> Avoid using the injured area.</li>
            <li><strong>Ice:</strong> Apply an ice pack wrapped in a cloth for 20 minutes every hour.</li>
            <li><strong>Compression:</strong> Use an elastic bandage to reduce swelling.</li>
            <li><strong>Elevation:</strong> Raise the injured area above heart level to decrease swelling.</li>
        </ol>

        <h3>Treating Sprains and Strains:</h3>
        <ol>
            <li><strong>Rest:</strong> Stop using the injured limb.</li>
            <li><strong>Ice:</strong> Apply an ice pack for 20 minutes every hour for the first 48 hours.</li>
            <li><strong>Compression:</strong> Wrap the area with an elastic bandage.</li>
            <li><strong>Elevation:</strong> Keep the injured part elevated to reduce swelling.</li>
            <li><strong>Pain Relief:</strong> Use over-the-counter pain relievers if necessary.</li>
        </ol>
           
            </div>
        </div>
    </div>
</body>
</html>
