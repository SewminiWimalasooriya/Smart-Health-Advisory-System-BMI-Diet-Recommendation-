<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplement</title>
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
        h2 {
            border-bottom: 2px solid #002b4c;
            padding-bottom: 5px;
            margin-top: 30px;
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
                <h1>Supplement</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Supplements?</h2>
                    <p>Supplements are products taken orally that contain dietary ingredients intended to supplement the diet. They include vitamins, minerals, amino acids, herbs, enzymes, and other substances.</p>
                </section>
                <section>
                    <h2>Types of Supplements</h2>
                    <p>Supplements can be categorized based on their ingredients and intended purposes:</p>
                    <ul>
                        <li><strong>Vitamins and Minerals:</strong> Supplements that provide essential vitamins (e.g., Vitamin C, Vitamin D) and minerals (e.g., calcium, iron).</li>
                        <li><strong>Amino Acids:</strong> Supplements that contain individual amino acids or protein complexes (e.g., branched-chain amino acids).</li>
                        <li><strong>Herbal Supplements:</strong> Extracts or preparations derived from plants or botanicals (e.g., ginkgo biloba, echinacea).</li>
                        <li><strong>Enzymes:</strong> Supplements that contain enzymes to aid digestion or support metabolic processes.</li>
                        <li><strong>Fatty Acids:</strong> Supplements such as fish oil capsules that provide omega-3 fatty acids.</li>
                        <li><strong>Probiotics:</strong> Supplements containing beneficial bacteria or yeasts that support digestive health.</li>
                        <li><strong>Specialty Supplements:</strong> Products marketed for specific health conditions or purposes, such as joint health, weight management, or immune support.</li>
                    </ul>
                </section>
                <section>
                    <h2>Benefits of Supplements</h2>
                    <p>Supplements are used for various reasons:</p>
                    <ul>
                        <li><strong>Fill Nutritional Gaps:</strong> Supplements can provide nutrients that may be lacking in a person's diet due to dietary restrictions, health conditions, or lifestyle choices.</li>
                        <li><strong>Support Health and Wellness:</strong> Certain supplements are used to promote overall health, boost immunity, support bone health, or enhance cognitive function.</li>
                        <li><strong>Manage Specific Conditions:</strong> Some supplements are taken to manage specific health conditions, such as vitamin D for bone health or omega-3 fatty acids for heart health.</li>
                        <li><strong>Enhance Athletic Performance:</strong> Athletes may use supplements like protein powders or creatine to support muscle growth, recovery, and performance.</li>
                        <li><strong>Promote Digestive Health:</strong> Probiotics and digestive enzymes are used to support gut health and improve digestion.</li>
                        <li><strong>Alternative Medicine:</strong> Herbal supplements and traditional remedies are sometimes used as alternatives to conventional medicine for certain health concerns.</li>
                    </ul>
                </section>
                <section>
                    <h2>Safety Considerations</h2>
                    <p>While supplements can provide benefits, it's important to consider safety:</p>
                    <ul>
                        <li><strong>Quality and Regulation:</strong> Look for supplements from reputable manufacturers that adhere to quality standards (e.g., Good Manufacturing Practices).</li>
                        <li><strong>Consultation:</strong> Consult with healthcare professionals, such as doctors or registered dietitians, before starting any new supplement regimen, especially if you have underlying health conditions or take medications.</li>
                        <li><strong>Dosage and Interactions:</strong> Follow recommended dosage guidelines and be aware of potential interactions with medications or other supplements.</li>
                        <li><strong>Side Effects:</strong> Some supplements may cause side effects or allergic reactions in certain individuals.</li>
                        <li><strong>Long-Term Use:</strong> Consider the potential risks of long-term use of supplements and monitor their effects on your health.</li>
                    </ul>
                </section>
           
            </div>
        </div>
    </div>
</body>
</html>
