<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psychological Health</title>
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
            padding-left: 250px;
            padding-top: 25px;
            width: 600px;
            height: 400px;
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
                <h1>Psychological Health</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <h2>Understanding and Maintaining Mental Well-Being</h2>
                <p>Psychological health is a crucial component of overall well-being, encompassing emotional, psychological, and social aspects. It affects how individuals think, feel, and behave, influencing their ability to handle stress, relate to others, and make choices. Maintaining good psychological health involves understanding common mental health issues, practicing self-care, and seeking professional help when necessary......</p>
            
            <h2>Common Psychological Health Issues</h2>
                <p>Mental health issues can affect anyone, regardless of age, gender, or background. Common psychological health issues include anxiety disorders, depression, bipolar disorder, and schizophrenia. Anxiety disorders involve excessive worry, fear, and tension, often accompanied by physical symptoms like a racing heart and sweating. Depression is characterized by persistent sadness, loss of interest in activities, and changes in sleep and appetite. Bipolar disorder involves mood swings between manic episodes (elevated mood and energy) and depressive episodes. Schizophrenia is a severe mental disorder characterized by hallucinations, delusions, and impaired cognitive function. Recognizing these issues and seeking early intervention can significantly improve outcomes.......</p>

            <img src="img/HealthPsychology-1280x720.jpg" class="photo">

            <h2>Self-Care PracticesSelf-Care Practices</h2>
                <p>Self-care practices are essential for maintaining psychological health. These practices include regular physical activity, healthy eating, sufficient sleep, and stress management techniques. Exercise has been shown to reduce symptoms of depression and anxiety, while a balanced diet supports brain health. Adequate sleep is crucial for cognitive function and emotional regulation. Stress management techniques such as mindfulness, meditation, and deep breathing exercises can help individuals cope with daily stressors. Engaging in hobbies, spending time with loved ones, and setting realistic goals also contribute to positive mental health.</p>

            <h2>Seeking Professional Help</h2>
                <p>While self-care is important, professional help is often necessary for managing mental health issues. Mental health professionals, such as psychologists, psychiatrists, and counselors, can provide diagnosis, therapy, and medication management. Psychotherapy, or talk therapy, involves discussing thoughts and feelings with a trained therapist to address emotional difficulties and develop coping strategies. Cognitive-behavioral therapy (CBT) is particularly effective for treating anxiety and depression by changing negative thought patterns. Medication, such as antidepressants and antipsychotics, can be prescribed to manage symptoms of mental health disorders. Seeking professional help can lead to significant improvements in psychological health and quality of life........</p>

            <h2>Reducing Stigma</h2>
                <p>Reducing the stigma associated with mental health is crucial for encouraging individuals to seek help. Stigma can prevent people from acknowledging their mental health issues and accessing necessary care. Promoting awareness and understanding of mental health through education and open conversations can help reduce stigma. Encouraging a supportive environment where individuals feel comfortable discussing their mental health can lead to earlier intervention and better outcomes. Communities, workplaces, and schools play a significant role in creating an environment that prioritizes psychological health and supports those in need.</p>
            
            <h2>Conclusion</h2>
                <p>Psychological health is a fundamental aspect of overall well-being, influencing every part of life. Understanding common mental health issues, practicing self-care, and seeking professional help are essential steps in maintaining good psychological health. By recognizing the importance of mental well-being and reducing the stigma associated with mental health issues, individuals and communities can support each other in leading healthier, more fulfilling lives. Taking proactive measures to address and manage psychological health can lead to improved emotional resilience, better relationships, and enhanced quality of life........</p>

            </div>
        </div>
    </div>
</body>
</html>
