<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bacteria</title>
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
                <h1>Bacteria</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Bacteria?</h2>
                    <p>Bacteria are single-celled microorganisms that belong to the domain Bacteria. They are among the earliest forms of life on Earth and are found virtually everywhere, from the depths of the oceans to the human gut.</p>
                </section>
                <section>
                    <h2>Characteristics of Bacteria</h2>
                    <ul>
                        <li><strong>Cell Structure</strong>
                            <ul>
                                <li><strong>Prokaryotic</strong>: Bacteria are prokaryotes, meaning they do not have a true nucleus or other membrane-bound organelles.</li>
                                <li><strong>Cell Wall</strong>: Most bacteria have a rigid cell wall made of peptidoglycan, which provides structural support and shape.</li>
                            </ul>
                        </li>
                        <li><strong>Shapes</strong>: Bacteria come in various shapes, including:
                            <ul>
                                <li><strong>Cocci</strong>: Spherical</li>
                                <li><strong>Bacilli</strong>: Rod-shaped</li>
                                <li><strong>Spirilla</strong>: Spiral-shaped</li>
                            </ul>
                        </li>
                        <li><strong>Reproduction</strong>: Bacteria primarily reproduce through binary fission, a process where a single cell divides into two identical daughter cells.</li>
                        <li><strong>Metabolism</strong>: Bacteria can have diverse metabolic pathways:
                            <ul>
                                <li><strong>Aerobic</strong>: Require oxygen.</li>
                                <li><strong>Anaerobic</strong>: Do not require oxygen and may even die in its presence.</li>
                                <li><strong>Autotrophic</strong>: Can produce their own food through photosynthesis or chemosynthesis.</li>
                                <li><strong>Heterotrophic</strong>: Obtain food by consuming organic material.</li>
                            </ul>
                        </li>
                    </ul>
                </section>
                <section>
                    <h2>Roles of Bacteria</h2>
                    <ul>
                        <li><strong>Beneficial Roles</strong>:
                            <ul>
                                <li><strong>Decomposition</strong>: Bacteria help break down dead organic matter, recycling nutrients in ecosystems.</li>
                                <li><strong>Nitrogen Fixation</strong>: Certain bacteria convert atmospheric nitrogen into forms that plants can use.</li>
                                <li><strong>Digestion</strong>: Bacteria in the human gut aid in digestion and contribute to the synthesis of vitamins like Vitamin K and B12.</li>
                                <li><strong>Biotechnology</strong>: Used in the production of antibiotics, fermentation processes (e.g., yogurt, cheese), and bioremediation.</li>
                            </ul>
                        </li>
                        <li><strong>Pathogenic Bacteria</strong>:
                            <ul>
                                <li>Some bacteria can cause diseases in humans, animals, and plants. Examples include <em>Escherichia coli</em> (food poisoning), <em>Streptococcus</em> (strep throat), and <em>Mycobacterium tuberculosis</em> (tuberculosis).</li>
                            </ul>
                        </li>
                    </ul>
                </section>
                <section>
                    <h2>Bacterial Growth and Control</h2>
                    <ul>
                        <li><strong>Growth Conditions</strong>: Bacterial growth is influenced by factors like temperature, pH, oxygen levels, and nutrient availability.</li>
                        <li><strong>Control Methods</strong>:
                            <ul>
                                <li><strong>Sterilization</strong>: Killing all bacteria through methods like autoclaving, UV radiation, or chemical disinfectants.</li>
                                <li><strong>Antibiotics</strong>: Medications that inhibit bacterial growth or kill bacteria. However, misuse of antibiotics can lead to antibiotic resistance.</li>
                            </ul>
                        </li>
                    </ul>
                </section>
                <section>
                    <h2>Importance in Research and Medicine</h2>
                    <p>Bacteria are extensively studied in microbiology and molecular biology. They serve as model organisms in genetic research and are used in the production of insulin, human growth hormone, and other medical products.</p>
                </section>
           
            </div>
        </div>
    </div>
</body>
</html>
