<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chemicals</title>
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
                <h1>Chemicals</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Chemicals?</h2>
                    <p>Chemicals are substances with a distinct molecular composition that can undergo chemical reactions to form new substances. They are essential to life and used in various industries, ranging from pharmaceuticals and agriculture to manufacturing and household products.</p>
                </section>
                <section>
                    <h2>Types of Chemicals</h2>
                    <p>Chemicals can be categorized based on their composition and properties:</p>
                    <ul>
                        <li><strong>Organic Chemicals</strong>: Contain carbon and are often associated with living organisms (e.g., carbohydrates, lipids, proteins, and nucleic acids).</li>
                        <li><strong>Inorganic Chemicals</strong>: Do not contain carbon-hydrogen bonds and include minerals, metals, salts, and acids.</li>
                        <li><strong>Synthetic Chemicals</strong>: Manufactured through chemical reactions and processes for industrial or commercial purposes (e.g., plastics, pesticides, pharmaceuticals).</li>
                        <li><strong>Natural Chemicals</strong>: Found in nature and include minerals, gases, and substances produced by living organisms (e.g., water, oxygen, sugars).</li>
                        <li><strong>Hazardous Chemicals</strong>: Pose risks to human health or the environment due to toxicity, flammability, corrosiveness, or other properties (e.g., asbestos, mercury compounds, certain solvents).</li>
                    </ul>
                </section>
                <section>
                    <h2>Uses of Chemicals</h2>
                    <p>Chemicals have diverse applications:</p>
                    <ul>
                        <li><strong>Medicine and Healthcare</strong>: Pharmaceuticals, vaccines, medical devices, and diagnostic agents.</li>
                        <li><strong>Agriculture</strong>: Fertilizers, pesticides, herbicides, and plant growth regulators.</li>
                        <li><strong>Manufacturing and Industry</strong>: Chemicals serve as raw materials, solvents, catalysts, and additives in manufacturing processes (e.g., plastics, textiles, electronics).</li>
                        <li><strong>Household Products</strong>: Cleaning agents, detergents, personal care products, and cosmetics.</li>
                        <li><strong>Research and Development</strong>: Chemicals are crucial for scientific research, laboratory testing, and innovation in various fields.</li>
                        <li><strong>Environmental Applications</strong>: Chemicals play roles in pollution control, waste treatment, and environmental remediation.</li>
                    </ul>
                </section>
                <section>
                    <h2>Safety and Regulation</h2>
                    <p>Due to potential risks, chemicals are regulated to ensure safety:</p>
                    <ul>
                        <li><strong>Regulatory Agencies</strong>: Governments and international organizations set standards and regulations for the production, handling, transportation, and disposal of chemicals.</li>
                        <li><strong>Labeling and Safety Data Sheets (SDS)</strong>: Chemicals are labeled with hazard symbols and information to guide safe handling, storage, and emergency response.</li>
                        <li><strong>Toxicology and Risk Assessment</strong>: Scientists study the effects of chemicals on human health and the environment to assess risks and develop safety guidelines.</li>
                        <li><strong>Environmental Impact</strong>: Chemicals' environmental impact is evaluated to mitigate pollution and protect ecosystems.</li>
                    </ul>
                </section>
           
            </div>
        </div>
    </div>
</body>
</html>
