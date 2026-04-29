<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergy Symptoms</title>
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
        body{
            background-color: #f0f0f0;
            padding: auto;
        }
        h1{
            
            font-size: 50px;
        }
        .text{
            padding-left: 20px;
            padding-top: 25px;
        }
        .photo{
            padding-left: 100px;
            padding-top: 25px;
            width: 500px;
            height: 300px;
        }

        .main-content{
            position: relative;
            background-color: #eee;
            min-height: 110vh;
            top: 0;
            left: 80px;
            transition: all 0.5s ease;
            width: calc(100%-80px);
            padding: 1rem;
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
                <h1>Allergy Symptoms</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
            <h2>Understanding and Recognizing the Signs</h2> 
                <p>Allergies occur when the immune system reacts to substances (allergens) that are typically harmless to most people. These reactions can vary in severity, ranging from mild discomfort to severe, life-threatening conditions. Recognizing the symptoms of allergies is crucial for timely management and treatment.</p>
            
            <h2>Respiratory Symptoms</h2>
                <p>Respiratory symptoms are among the most common indicators of allergies. These symptoms often resemble those of a cold but are triggered by exposure to allergens like pollen, dust mites, pet dander, or mold. Individuals may experience sneezing, runny or stuffy nose, itchy or watery eyes, and postnasal drip. Allergic rhinitis, commonly known as hay fever, is characterized by these symptoms and is often seasonal, peaking during spring and fall when pollen levels are high. Additionally, some people may develop a persistent cough or experience wheezing and shortness of breath, particularly if they have allergic asthma, a condition where the airways become inflamed and constricted due to allergens.

            <h2>Skin Reactions</h2>
                <p>Allergic skin reactions manifest in various forms, each indicating a different type of allergy. Hives (urticaria) are raised, itchy welts that appear on the skin, often triggered by food allergies, insect stings, or medications. These welts can vary in size and may appear suddenly. Eczema (atopic dermatitis) is another common allergic skin condition, characterized by dry, red, and itchy patches of skin. Contact dermatitis occurs when the skin comes into direct contact with an allergen, such as certain plants (like poison ivy), soaps, or cosmetics, leading to redness, itching, and blistering. Recognizing these skin reactions is essential for identifying the allergens responsible and avoiding further exposure.</p>
    
            <h2>Gastrointestinal Symptoms</h2>
                <p>Gastrointestinal symptoms often indicate food allergies and can significantly impact an individuals quality of life. These symptoms include nausea, vomiting, diarrhea, and abdominal pain, typically occurring shortly after consuming the allergenic food. In some cases, individuals may also experience itching or swelling of the lips, tongue, or throat, which can interfere with eating and swallowing. Identifying the specific food triggers through allergy testing and maintaining a strict avoidance diet is crucial for managing these symptoms and preventing severe allergic reactions</p>
            
            <h2>Anaphylaxis</h2>
                <p>Anaphylaxis is a severe, potentially life-threatening allergic reaction that requires immediate medical attention. Symptoms of anaphylaxis can appear rapidly and include difficulty breathing, swelling of the throat and tongue, a sudden drop in blood pressure, rapid or weak pulse, dizziness, or loss of consciousness. Common triggers include certain foods (such as peanuts, shellfish, and tree nuts), insect stings, medications, and latex. Recognizing the early signs of anaphylaxis, such as a feeling of impending doom, hives, or swelling, and promptly administering an epinephrine injection (if available) can be life-saving. Emergency medical care should be sought immediately to stabilize the individual and prevent further complications.</p>
            <h2>Conclusion</h2>
                <p>Allergy symptoms can manifest in various ways, affecting the respiratory system, skin, gastrointestinal tract, and in severe cases, the entire body. Understanding and recognizing these symptoms are crucial for effective management and treatment. Individuals with known allergies should work closely with healthcare providers to identify triggers, develop appropriate management plans, and be prepared for emergency situations like anaphylaxis. Maintaining awareness of the symptoms and seeking timely medical advice can significantly improve the quality of life for those living with allergies.</p>

            </div>
        </div>
    </div>
</body>
</html>
