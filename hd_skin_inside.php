<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skin Health</title>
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
                <h1>Skin Health</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            <img class="photo" src="img/skin+health.jpg">
            <div class="blog-content">
                <h2>Maintaining and Understanding the Largest Organ of the Body</h2>
                <p>Skin health is a critical aspect of overall well-being, as the skin is the body’s largest organ, serving as a barrier against environmental hazards, regulating temperature, and providing sensory information. Maintaining healthy skin involves a combination of proper skincare routines, healthy lifestyle choices, and awareness of common skin conditions....</p>

                <h2>Daily Skincare Routine</h2>
                <p>A consistent daily skincare routine is fundamental for maintaining healthy skin. This routine should include cleansing, moisturizing, and protecting the skin. Cleansing removes dirt, oil, and impurities, preventing clogged pores and acne. It is essential to use a gentle cleanser suitable for one's skin type to avoid irritation. Moisturizing helps to maintain the skin's hydration levels, preventing dryness and promoting a healthy skin barrier. Choosing a moisturizer that suits the skin type—whether oily, dry, or combination—is crucial. Additionally, applying sunscreen daily protects the skin from harmful UV rays, preventing premature aging, sunburn, and reducing the risk of skin cancer. Sunscreens with a broad-spectrum SPF of 30 or higher are recommended for effective protection.</p>

                <h2>Hydration and Nutrition</h2>
                <p>Hydration and nutrition play vital roles in skin health. Drinking adequate amounts of water helps maintain skin hydration, keeping it plump and supple. A balanced diet rich in vitamins, minerals, and antioxidants supports skin health from within. Vitamins such as A, C, and E are particularly beneficial for the skin. Vitamin A helps with cell production and repair, Vitamin C is essential for collagen production and has antioxidant properties, and Vitamin E protects against UV damage. Foods rich in omega-3 fatty acids, such as fish, flaxseeds, and walnuts, help maintain the skin’s lipid barrier, keeping it moisturized and reducing inflammation. Consuming a diet rich in fruits, vegetables, lean proteins, and healthy fats promotes overall skin health.</p>
                    
                <h2>Common Skin Conditions</h2>
                <p>Understanding common skin conditions is essential for maintaining skin health and seeking appropriate treatment. Acne is one of the most prevalent skin conditions, characterized by pimples, blackheads, and cysts. It occurs due to clogged hair follicles and can be influenced by hormones, diet, and stress. Eczema, or atopic dermatitis, is another common condition, causing red, itchy, and inflamed skin. It can be triggered by allergens, irritants, and stress. Psoriasis is a chronic autoimmune condition resulting in thick, scaly patches of skin due to rapid skin cell production. Rosacea is characterized by facial redness, visible blood vessels, and sometimes acne-like bumps. Recognizing these conditions and consulting a dermatologist for proper diagnosis and treatment is crucial for effective management and maintaining skin health....</p>

                <h2>Lifestyle Factors</h2>
                <p>Several lifestyle factors impact skin health, including stress, sleep, and environmental exposures. Chronic stress can trigger or exacerbate skin conditions like acne, eczema, and psoriasis. Stress management techniques, such as exercise, meditation, and adequate sleep, are essential for maintaining healthy skin. Quality sleep is crucial for skin repair and regeneration. During deep sleep, the body increases blood flow to the skin and produces collagen, which helps repair damage and maintain skin elasticity. Limiting exposure to environmental pollutants and avoiding smoking also play significant roles in skin health. Pollutants and tobacco smoke contain harmful chemicals that can accelerate skin aging and increase the risk of skin conditions and cancers.</p>

                <h2>Professional Skin Care</h2>
                <p>Regular visits to a dermatologist are important for maintaining skin health and addressing any concerns. Dermatologists can provide personalized skincare advice, identify early signs of skin conditions, and offer treatments such as prescription medications, therapies, and cosmetic procedures. Routine skin examinations help detect skin cancer early, increasing the chances of successful treatment. Professional treatments like chemical peels, microdermabrasion, and laser therapy can improve skin texture, tone, and overall appearance.</p>

                <h2>Conclusion</h2>
                <p>Maintaining skin health involves a combination of daily skincare routines, proper hydration and nutrition, awareness of common skin conditions, and healthy lifestyle choices. Recognizing the importance of these factors and seeking professional care when needed can help ensure that the skin remains healthy, vibrant, and resilient. By taking a proactive approach to skincare and overall health, individuals can enhance their skin’s appearance and function, contributing to their overall well-being and quality of life....</p>
            
            </div>
        </div>
    </div>
</body>
</html>
