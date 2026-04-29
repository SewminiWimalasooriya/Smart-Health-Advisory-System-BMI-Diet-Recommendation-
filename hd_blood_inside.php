<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Page</title>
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
                <h1>BLOOD</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                <p>The accident victim has already lost a lot of blood. There was blood in the room and an odor that smelled like a body. This was a long haul and a great deal of blood, sweat and tears....</p>

                <h2>What is Blood?</h2>
                <p>Blood is a <strong> vital fluid in the human body</strong> that performs essential functions to sustain life. It circulates through the body's cardiovascular system, delivering oxygen and nutrients to tissues and organs, and removing waste products.</p>

                <h2>Functions of Blood</h2>
                <b>1. Transportation:</b>
                <ul class="text">
                    <li><b>Oxygen and Carbon Dioxide:</b> Red blood cells transport oxygen from the lungs to tissues and carry carbon dioxide back to the lungs for exhalation.</li>
                    <li><b>Nutrients and Waste:</b>Blood delivers nutrients from the digestive system to cells and carries metabolic waste products to the kidneys and liver for excretion.</li>
                    <li><b>Hormones:</b>Blood proteins help regulate the osmotic balance of body fluids, ensuring cells are neither dehydrated nor overly swollen.</li>
                </ul>

                <b>2. Regulation:</b>
                <ul class="text">
                    <li><b>Temperature:</b>Blood helps regulate body temperature by distributing heat throughout the body.</li>
                    <li><b>pH Balance: </b>Blood delivers nutrients from the digestive system to cells and carries metabolic waste products to the kidneys and liver for excretion.</li>
                    <li><b>Fluid Balance:</b>Blood transports hormones from endocrine glands to target organs.</l>
                </ul>

                <b>3. Protection:</b>
                <ul class="text">
                    <li><b>Immune Response: </b>Blood helps regulate body temperature by distributing heat throughout the body.</li>
                    <li><b>Clotting: </b>Blood delivers nutrients from the digestive system to cells and carries metabolic waste products to the kidneys and liver for excretion.</li>
                </ul>
            
                <h2>Components of Blood</h2>
                <b>1. Plasma:</b>
                <ul class="text">
                    <li><b>Description:</b>Plasma is the liquid component of blood, making up about 55% of its volume. It is primarily water (about 90%) and contains </li>
                    <li><b>Functions:</b>Plasma transports nutrients, hormones, and proteins throughout the body and helps maintain blood pressure and volume.</li>
                </ul>

                <img src="img/images2.jpg" class="photo"><br>

                <b>2. Red Blood Cells (Erythrocytes):</b> 
                <ul class="text">
                    <li><b>Description:</b>Red blood cells are biconcave, disc-shaped cells that contain hemoglobin, a protein that binds oxygen and carbon dioxide. </li>
                    <li><b>Functions:</b>They transport oxygen from the lungs to body tissues and return carbon dioxide from tissues to the lungs.</li>
                </ul>

                <b>3. White Blood Cells (Leukocytes):</b> 
                <ul class="text">
                    <li><b>Description:</b>White blood cells are part of the immune system and include several types, such as neutrophils, lymphocytes, monocytes, eosinophils, and basophils. </li>
                    <li><b>Functions:</b>They protect the body against infections, foreign substances, and abnormal cells.</li>
                </ul>

                <b>4. Platelets (Thrombocytes):</b> 
                <ul class="text">
                    <li><b>Description:</b>Platelets are small, cell fragment-like components that play a crucial role in blood clotting. </li>
                    <li><b>Functions:</b>They aggregate at injury sites to form clots and stop bleeding.</li>
                </ul>

                <h2>Blood Health and Disorders</h2>
                <b>1. Anemia:</b>
                <ul class="text">
                    <li><b>Description:</b>A condition characterized by a deficiency of red blood cells or hemoglobin, leading to reduced oxygen delivery to tissues.</li>
                    <li><b>Symptoms:</b>Fatigue, weakness, shortness of breath, and pale skin.</li>
                    <li><b>Causes:</b>Nutritional deficiencies (iron, vitamin B12, folate), chronic diseases, or genetic conditions.</li>        
                </ul>

                <img src="img/downloadk.jpg" class="photo"><br>

                <b>2. Leukemia:</b> 
                <ul class="text">
                    <li><b>Description:</b>A type of cancer that affects white blood cells, causing abnormal cell growth and function.</li>
                    <li><b>Symptoms:</b>Frequent infections, fatigue, fever, and bleeding.</li>
                    <li><b>Treatment:</b>Chemotherapy, radiation therapy, and bone marrow transplants.</li>
                </ul>

                <b>3. Hemophilia:</b> 
                <ul class="text">
                    <li><b>Description:</b>A genetic disorder where red blood cells become misshapen (sickle-shaped), causing blockages in blood flow and leading to pain and organ damage.</li>
                    <li><b>Symptoms:</b>  Excessive bleeding, easy bruising, and joint pain.</li>
                    <li><b>Management: </b>Regular replacement of the missing clotting factor, avoiding activities that can cause injury.</li>
                </ul>

                <b>4. Sickle Cell Disease:</b> 
                <ul class="text">
                    <li><b>Description:</b>A genetic disorder where red blood cells become misshapen (sickle-shaped), causing blockages in blood flow and leading to pain and organ damage.</li>
                    <li><b>Symptoms:</b>Pain crises, anemia, and increased risk of infections.
                    <li><b>Treatment: </b> Pain management, blood transfusions, and medications to reduce complications.</li>
                </ul>

                <h2>Maintaining Blood Health</h2>
                <b>1. Balanced Diet:</b>
                <ul class="text">
                    <li><b>Iron: </b>Essential for hemoglobin production; found in red meat, beans, and leafy green vegetables.</li>
                    <li><b>Vitamin B12 and Folate:</b>Important for red blood cell formation; found in meat, dairy products, and fortified cereals.</li>
                    <li><b>Hydration:</b> Adequate fluid intake is crucial for maintaining blood volume and circulation.</li>
                </ul>

                <b>2. Regular Exercise:</b>
                <ul class="text">
                    <li>Improves circulation, heart health, and helps maintain healthy blood pressure levels.</li>
                </ul>

                <b>3. Avoiding Smoking:</b>
                <ul class="text">
                    <li>Reduces the risk of cardiovascular diseases and improves overall blood health.</li>
                </ul>

                <b>4. Regular Check-ups:</b>
                <ul class="text">
                    <li>Monitoring blood pressure, cholesterol levels, and blood cell counts helps detect and manage potential issues early.</li>
                </ul>
           
            </div>
        </div>
    </div>
</body>
</html>
