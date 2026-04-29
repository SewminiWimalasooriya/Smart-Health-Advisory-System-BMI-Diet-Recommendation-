<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enzyme</title>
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
                <h1>Enzymes</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Enzymes?</h2>
                    <p>Enzymes are biological molecules, typically proteins, that act as catalysts to accelerate chemical reactions in living organisms. They are essential for various physiological processes, such as digestion, metabolism, and DNA replication.</p>
                </section>
                <section>
                    <h2>Characteristics of Enzymes</h2>
                    <ul>
                        <li><strong>Specificity</strong>: Each enzyme is specific to a particular substrate (the molecule it acts on) and catalyzes a specific reaction.</li>
                        <li><strong>Active Site</strong>: Enzymes have an active site, a region where the substrate binds and the reaction occurs.</li>
                        <li><strong>Reusability</strong>: Enzymes are not consumed in the reactions they catalyze, meaning they can be used repeatedly.</li>
                        <li><strong>Sensitivity</strong>: Enzyme activity can be affected by factors like temperature, pH, and the presence of inhibitors or activators.</li>
                    </ul>
                </section>
                <section>
                    <h2>Types of Enzymes</h2>
                    <ul>
                        <li><strong>Hydrolases</strong>: Catalyze the hydrolysis of various bonds (e.g., proteases, lipases).</li>
                        <li><strong>Oxidoreductases</strong>: Catalyze oxidation-reduction reactions (e.g., dehydrogenases, oxidases).</li>
                        <li><strong>Transferases</strong>: Transfer functional groups from one molecule to another (e.g., kinases, transaminases).</li>
                        <li><strong>Lyases</strong>: Catalyze the breaking of various chemical bonds by means other than hydrolysis and oxidation (e.g., decarboxylases, aldolases).</li>
                        <li><strong>Isomerases</strong>: Catalyze the rearrangement of atoms within a molecule (e.g., isomerases, epimerases).</li>
                        <li><strong>Ligases</strong>: Catalyze the joining of two molecules with the formation of a new bond (e.g., DNA ligase).</li>
                    </ul>
                </section>
                <section>
                    <h2>Roles of Enzymes</h2>
                    <ul>
                        <li><strong>Digestion</strong>: Enzymes like amylase, protease, and lipase break down carbohydrates, proteins, and fats, respectively, into smaller molecules that can be absorbed by the body.</li>
                        <li><strong>Metabolism</strong>: Enzymes regulate metabolic pathways by controlling the rate of biochemical reactions, ensuring that they occur efficiently and at the right time.</li>
                        <li><strong>DNA Replication and Repair</strong>: Enzymes like DNA polymerase and ligase play crucial roles in replicating and repairing DNA.</li>
                        <li><strong>Biotechnological Applications</strong>: Enzymes are used in various industries, including pharmaceuticals, food production, and biofuels.</li>
                    </ul>
                </section>
                <section>
                    <h2>Factors Affecting Enzyme Activity</h2>
                    <ul>
                        <li><strong>Temperature</strong>: Enzymes have an optimal temperature range within which they function most efficiently. Too high or too low temperatures can denature the enzyme, reducing its activity.</li>
                        <li><strong>pH</strong>: Each enzyme has an optimal pH range. Deviation from this range can alter the enzyme's shape and function.</li>
                        <li><strong>Substrate Concentration</strong>: An increase in substrate concentration can increase enzyme activity up to a certain point, after which the enzyme becomes saturated and the reaction rate plateaus.</li>
                        <li><strong>Inhibitors and Activators</strong>: Inhibitors are molecules that decrease enzyme activity, while activators increase it.</li>
                    </ul>
                </section>
           
            </div>
        </div>
    </div>
</body>
</html>
