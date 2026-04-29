<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bone</title>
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
                <h1>First Aid for Bone, Joint, and Muscle Injuries</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
            <h2>First Aid for Bone Injuries</h2>
                <h3>Fractures</h3>
                <p>Recognizing a Fracture:</p>
                <ul>
                    <li>Pain and swelling at the injury site.</li>
                    <li>Deformity or unnatural angle of the limb.</li>
                    <li>Difficulty moving the affected area.</li>
                </ul>
                <p>First Aid Steps:</p>
                <ol>
                    <li><strong>Immobilize the Area:</strong> Use a splint or padding to immobilize the injured limb. Avoid moving the person if a back or neck injury is suspected.</li>
                    <li><strong>Apply Cold Packs:</strong> Use ice packs to reduce swelling and pain. Wrap the ice in a cloth to avoid direct contact with the skin.</li>
                    <li><strong>Seek Medical Attention:</strong> Get professional medical help as soon as possible. Do not try to realign the bone yourself.</li>
                </ol>
        
                <h2>First Aid for Joint Injuries</h2>
                <h3>Dislocations</h3>
                <p>Recognizing a Dislocation:</p>
                <ul>
                    <li>Intense pain and inability to move the joint.</li>
                    <li>Visible deformity or displacement of the joint.</li>
                    <li>Swelling and bruising.</li>
                </ul>
                <p>First Aid Steps:</p>
                <ol>
                    <li><strong>Immobilize the Joint:</strong> Do not attempt to move or realign the joint. Use a splint or sling to keep it in place.</li>
                    <li><strong>Apply Ice:</strong> Use ice packs to reduce swelling and pain. Wrap the ice in a cloth to avoid direct contact with the skin.</li>
                    <li><strong>Seek Medical Attention:</strong> Get professional medical help immediately. Dislocations require prompt treatment to avoid complications.</li>
                </ol>
        
                <h3>Sprains</h3>
                <p>Recognizing a Sprain:</p>
                <ul>
                    <li>Pain, swelling, and bruising around the joint.</li>
                    <li>Difficulty moving the affected joint.</li>
                </ul>
                <p>First Aid Steps (RICE Method):</p>
                <ol>
                    <li><strong>Rest:</strong> Avoid using the injured joint.</li>
                    <li><strong>Ice:</strong> Apply ice packs for 20 minutes every hour to reduce swelling.</li>
                    <li><strong>Compression:</strong> Use an elastic bandage to wrap the injured area and reduce swelling.</li>
                    <li><strong>Elevation:</strong> Keep the injured area elevated above the level of the heart.</li>
                </ol>
        
                <h2>First Aid for Muscle Injuries</h2>
                <h3>Strains</h3>
                <p>Recognizing a Strain:</p>
                <ul>
                    <li>Pain, swelling, and muscle spasms.</li>
                    <li>Difficulty moving the affected muscle.</li>
                </ul>
                <p>First Aid Steps:</p>
                <ol>
                    <li><strong>Rest:</strong> Avoid using the injured muscle.</li>
                    <li><strong>Ice:</strong> Apply ice packs for 20 minutes every hour to reduce swelling.</li>
                    <li><strong>Compression:</strong> Use an elastic bandage to wrap the injured area.</li>
                    <li><strong>Elevation:</strong> Keep the injured area elevated.</li>
                    <li><strong>Pain Relief:</strong> Use over-the-counter pain relievers if necessary.</li>
                </ol>
           
            </div>
        </div>
    </div>
</body>
</html>
