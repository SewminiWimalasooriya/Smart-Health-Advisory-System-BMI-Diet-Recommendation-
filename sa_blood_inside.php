<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Symptoms</title>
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
                <h1>Blood Symptoms</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            
            <h2>Identifying and Understanding Blood Disorders</h2> 
                <p>Blood disorders can manifest through various symptoms that indicate issues with the blood's ability to transport oxygen, fight infections, or clot properly. Recognizing these symptoms is essential for early diagnosis and treatment.</p>
            
            <h2>Anemia Symptoms</h2>
                <p>Anemia occurs when there is a deficiency in the number or quality of red blood cells, which are responsible for carrying oxygen throughout the body. The most common symptoms of anemia include persistent fatigue and weakness due to the reduced oxygen supply to the muscles and tissues. Individuals may also experience shortness of breath, particularly during physical exertion, as the body struggles to meet its oxygen demands. Other symptoms include pale or yellowish skin, which results from decreased red blood cell count or hemoglobin levels. Dizziness, headaches, and cold hands and feet are also frequent complaints, indicating the body’s struggle to circulate oxygen efficiently. Severe anemia can lead to chest pain, irregular heartbeats, or heart failure, highlighting the critical need for timely diagnosis and management.</p>

            <h2>Bleeding and Bruising Symptoms</h2>
                <p>Abnormal bleeding and bruising can signify disorders related to blood clotting, such as hemophilia or thrombocytopenia. Individuals with these conditions may notice that they bruise easily or develop large, unexplained bruises from minor injuries. Prolonged bleeding from cuts, frequent nosebleeds, and excessive bleeding during dental procedures or menstruation are also common signs. In severe cases, spontaneous bleeding into the joints, muscles, or other tissues can occur, leading to pain, swelling, and impaired function. Recognizing these symptoms is crucial, as they can indicate underlying issues with platelet function or blood clotting factors that require medical intervention.</p>
                    
            <h2>Infection and Immunity Symptoms</h2>
                <p>Symptoms related to the immune system and infection often point to disorders involving white blood cells, such as leukemia or neutropenia. Individuals with these conditions may experience frequent infections, including recurrent colds, sinus infections, or urinary tract infections. Fever, night sweats, and swollen lymph nodes are common symptoms, indicating the body's ongoing battle against infections. Additionally, individuals may notice unintentional weight loss and persistent fatigue, which result from the body's inability to effectively fight off pathogens. Prompt recognition and treatment of these symptoms are essential, as untreated blood disorders can lead to severe, life-threatening infections.</p>
            
            <h2>Blood Clot Symptoms</h2>
                <p>Blood clot disorders, such as deep vein thrombosis (DVT) or pulmonary embolism (PE), present with distinct symptoms that require immediate medical attention. DVT typically manifests as pain, swelling, and redness in the affected leg, often accompanied by warmth in the area. If a blood clot travels to the lungs, it can cause a PE, leading to sudden shortness of breath, chest pain that worsens with deep breathing, and a rapid heart rate. Recognizing these symptoms is crucial, as blood clots can obstruct blood flow, causing significant damage to organs and tissues. Early diagnosis and treatment are vital to prevent complications such as stroke, heart attack, or chronic venous insufficiency.</p>
                    
            <h2>Conclusion</h2>
                <p>Blood disorders can present with a range of symptoms that affect the body's ability to transport oxygen, fight infections, or clot properly. Recognizing these symptoms—such as fatigue, unusual bleeding or bruising, frequent infections, and signs of blood clots—is essential for early diagnosis and effective treatment. Individuals experiencing these symptoms should seek medical evaluation to determine the underlying cause and receive appropriate care. Early intervention can significantly improve outcomes and quality of life for those with blood disorders.</p>

            </div>
        </div>
    </div>
</body>
</html>
