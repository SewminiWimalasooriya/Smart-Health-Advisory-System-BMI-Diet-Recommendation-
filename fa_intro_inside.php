<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduction</title>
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
                <h1>Introduction to First Aid</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
                <p>First aid is the immediate care given to an injured or ill person before professional medical treatment can be provided. It involves simple medical techniques and procedures that can be performed with minimal equipment. The purpose of first aid is to:</p>
                <ul>
                    <li><strong>Preserve Life:</strong> Take immediate action to prevent the person's condition from worsening.</li>
                    <li><strong>Prevent Further Injury:</strong> Protect the casualty from further harm.</li>
                    <li><strong>Promote Recovery:</strong> Provide the necessary care to aid in the person's recovery.</li>
                </ul>
                <h2>Basic Principles of First Aid</h2>
                <ol>
                    <li><strong>Assess the Situation:</strong> Ensure the environment is safe for both the responder and the injured person. Look for any potential hazards that could cause further injury.</li>
                    <li><strong>Call for Help:</strong> Contact emergency services immediately if the injury or illness is severe.</li>
                    <li><strong>Provide Care:</strong> Offer appropriate first aid care based on the situation. This may include controlling bleeding, performing CPR, or providing comfort and reassurance.</li>
                </ol>
                <h2>Common First Aid Techniques</h2>
                <ul>
                    <li><strong>CPR (Cardiopulmonary Resuscitation):</strong> A life-saving technique used when someone is not breathing or their heart has stopped beating. It involves chest compressions and rescue breaths.</li>
                    <li><strong>Heimlich Maneuver:</strong> A procedure used to help someone who is choking by applying pressure to their abdomen.</li>
                    <li><strong>Bandaging:</strong> Applying a bandage to a wound to control bleeding and protect it from infection.</li>
                    <li><strong>Splinting:</strong> Immobilizing a broken or sprained limb to prevent further injury.</li>
                </ul>
                <h2>First Aid Kit Essentials</h2>
                <p>A well-stocked first aid kit is essential for handling emergencies. Basic items include:</p>
                <ul>
                    <li>Adhesive bandages of various sizes</li>
                    <li>Sterile gauze pads</li>
                    <li>Adhesive tape</li>
                    <li>Scissors and tweezers</li>
                    <li>Antiseptic wipes and ointment</li>
                    <li>Instant cold packs</li>
                    <li>Gloves (non-latex)</li>
                    <li>CPR face shield</li>
                    <li>Pain relievers (e.g., aspirin)</li>
                    <li>Emergency contact numbers</li>
                </ul>
           
            </div>
        </div>
    </div>
</body>
</html>
