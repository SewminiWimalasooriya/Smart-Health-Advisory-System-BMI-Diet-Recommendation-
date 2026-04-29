<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heart Health</title>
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
        .blog-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            margin-bottom: 20px;
            border-radius: 5px;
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
        .highlight-box {
            background-color: #e6f7ff;
            padding: 20px;
            border-left: 5px solid #007bff;
            margin: 30px 0;
            border-radius: 5px;
        }
        .highlight-box button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .highlight-box button:hover {
            background-color: #0056b3;
        }
        .photo{
            padding-left: 300px;
            padding-top: 25px;
            width: 600px;
            height: 400px;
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
                <h1>Heart Health</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            <img class="photo" src="img/DALL·E-2023.png">
            <div class="blog-content">
                <h2>Understanding and Maintaining Cardiovascular Wellness</h2>
                <p>The heart is a vital organ that sustains life by ensuring that blood circulates efficiently throughout the body. A healthy heart maintains proper blood flow, which is essential for the functioning of organs and tissues. Good heart health reduces the risk of cardiovascular diseases, which are leading causes of morbidity and mortality worldwide. These diseases include coronary artery disease, heart failure, arrhythmias, and hypertension. Understanding the importance of heart health and taking proactive measures to protect it can significantly enhance longevity and quality of life.....</p>

                <h2>Common Heart Conditions</h2>
                <p>Several common heart conditions can affect cardiovascular health. Coronary artery disease (CAD) is the most prevalent, characterized by the narrowing of coronary arteries due to plaque buildup, which can lead to chest pain (angina) and heart attacks. Heart failure occurs when the heart is unable to pump blood effectively, resulting in symptoms such as shortness of breath, fatigue, and fluid retention. Arrhythmias are irregular heartbeats that can lead to palpitations, dizziness, and even sudden cardiac arrest. Hypertension (high blood pressure) is a major risk factor for heart disease and stroke, often called the "silent killer" because it usually has no symptoms until significant damage has occurred. Recognizing these conditions early and managing them with medical intervention and lifestyle changes is crucial for heart health.</p>

                <h2>Lifestyle Choices for a Healthy Heart</h2>
                <p>Maintaining heart health requires adopting a heart-healthy lifestyle. This includes a balanced diet, regular exercise, avoiding tobacco, and limiting alcohol consumption. A heart-healthy diet is rich in fruits, vegetables, whole grains, lean proteins, and healthy fats while being low in saturated fats, trans fats, sodium, and added sugars. Regular physical activity, such as aerobic exercises (walking, running, cycling) and strength training, helps improve cardiovascular fitness, control weight, and reduce stress. Avoiding tobacco and exposure to secondhand smoke significantly lowers the risk of heart disease. Moderating alcohol intake is also important, as excessive drinking can lead to high blood pressure and heart damage. Incorporating these habits into daily life can greatly reduce the risk of heart disease and promote overall cardiovascular health.</p>
                    
                <h2>Stress Management and Heart Health</h2>
                <p>Chronic stress can negatively impact heart health by contributing to high blood pressure, inflammation, and unhealthy coping mechanisms such as smoking and overeating. Effective stress management techniques, such as mindfulness, meditation, yoga, and deep breathing exercises, can help reduce stress levels and improve heart health. Engaging in activities that promote relaxation and emotional well-being, such as hobbies, socializing with friends and family, and getting adequate sleep, also plays a significant role in maintaining a healthy heart. Recognizing the connection between mental and physical health is essential for comprehensive heart care.....</p>

                <h2>Regular Medical Check-ups</h2>
                <p>Regular medical check-ups are vital for monitoring heart health and detecting potential problems early. Routine screenings, such as blood pressure measurements, cholesterol levels, and blood glucose tests, help identify risk factors for heart disease. Early detection of conditions like hypertension, high cholesterol, and diabetes allows for timely intervention and management. Consulting with healthcare providers about heart health, especially if there is a family history of heart disease, ensures personalized advice and appropriate preventive measures. Regular check-ups also provide an opportunity to discuss any concerns and receive guidance on maintaining a heart-healthy lifestyle.</p>

                <h2>Conclusion</h2>
                <p>Heart health is a fundamental aspect of overall well-being, requiring a combination of healthy lifestyle choices, awareness of common heart conditions, and regular medical care. By adopting a balanced diet, engaging in regular physical activity, managing stress, and avoiding harmful habits like smoking and excessive drinking, individuals can significantly reduce their risk of heart disease. Regular medical check-ups ensure early detection and management of cardiovascular conditions, promoting long-term heart health. Prioritizing heart health leads to a better quality of life, greater longevity, and the ability to enjoy life to its fullest.....</p>
            
            </div>
        </div>
    </div>
</body>
</html>
