<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency</title>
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
                <h1>First Aid in Emergency Response</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
            <p>First aid in emergency response involves the initial assistance given to someone who is injured or suddenly taken ill before professional medical help is available. The aim is to stabilize the person's condition, prevent the situation from worsening, and promote recovery. Effective first aid can save lives, reduce the severity of injuries, and improve outcomes in emergencies.</p>
                
                <h2>Key Principles of Emergency Response First Aid</h2>
                <ol>
                    <li><strong>Assess the Situation:</strong> Ensure the safety of the scene for yourself and the injured person. Identify potential hazards, such as fire, electrical wires, or traffic.</li>
                    <li><strong>Call for Help:</strong> Contact emergency services immediately (dial the appropriate emergency number for your location). Provide clear and concise information about the location and nature of the emergency.</li>
                    <li><strong>Provide Immediate Care:</strong> Follow the basic steps of first aid: Check for responsiveness, open the airway, check for breathing, and provide CPR if necessary. Control severe bleeding using direct pressure and bandages. Treat for shock by keeping the person warm, comfortable, and lying down.</li>
                    <li><strong>Prevent Further Harm:</strong> Avoid moving the injured person unless absolutely necessary to avoid further injury. Keep the injured person calm and reassured.</li>
                </ol>
        
                <h2>Common First Aid Procedures in Emergency Response</h2>
                <ul>
                    <li><strong>CPR (Cardiopulmonary Resuscitation):</strong> Used when a person is unresponsive and not breathing. Consists of chest compressions and rescue breaths to maintain circulation and oxygenation.</li>
                    <li><strong>Heimlich Maneuver:</strong> Used to clear an obstructed airway in a choking person. Involves abdominal thrusts to expel the object causing the obstruction.</li>
                    <li><strong>Controlling Bleeding:</strong> Apply direct pressure to the wound with a clean cloth or bandage. Elevate the injured area above the heart if possible. Use a tourniquet only as a last resort for severe bleeding.</li>
                    <li><strong>Treating Shock:</strong> Lay the person down with their legs elevated. Keep them warm and comfortable. Monitor their condition until help arrives.</li>
                    <li><strong>Treating Burns:</strong> Cool the burn with running water for at least 10 minutes. Cover the burn with a sterile, non-adhesive dressing. Do not apply creams or ointments.</li>
                    <li><strong>Handling Fractures:</strong> Immobilize the injured limb with a splint or sling. Avoid moving the person unless necessary. Apply ice packs to reduce swelling.</li>
                </ul>
           
            </div>
        </div>
    </div>
</body>
</html>
