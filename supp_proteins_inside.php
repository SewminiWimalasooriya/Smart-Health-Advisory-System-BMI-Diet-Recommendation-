<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proteins</title>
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
                <h1>Proteins</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Proteins?</h2>
                    <p>Proteins are large, complex molecules that are essential for the structure and function of cells, tissues, and organs in the body. They are made up of amino acids and play critical roles in various biological processes.</p>
                </section>
                <section>
                    <h2>Structure of Proteins</h2>
                    <p>Proteins have a hierarchical structure:</p>
                    <ul>
                        <li><strong>Primary Structure</strong>: The sequence of amino acids joined together by peptide bonds.</li>
                        <li><strong>Secondary Structure</strong>: Folding of the polypeptide chain into alpha helices or beta sheets stabilized by hydrogen bonds.</li>
                        <li><strong>Tertiary Structure</strong>: Overall 3D structure formed by further folding and interactions (e.g., disulfide bonds, hydrophobic interactions).</li>
                        <li><strong>Quaternary Structure</strong>: Arrangement of multiple polypeptide chains (subunits) into a functional protein complex.</li>
                    </ul>
                </section>
                <section>
                    <h2>Functions of Proteins</h2>
                    <ul>
                        <li><strong>Enzymatic Activity</strong>: Proteins act as enzymes that catalyze biochemical reactions (e.g., digestion, metabolism).</li>
                        <li><strong>Structural Support</strong>: Proteins provide structural support to cells, tissues, and organs (e.g., collagen in connective tissues, keratin in hair and nails).</li>
                        <li><strong>Transportation</strong>: Proteins transport molecules such as oxygen (hemoglobin), lipids (lipoproteins), and ions across cell membranes.</li>
                        <li><strong>Immune Response</strong>: Antibodies are specialized proteins that recognize and neutralize foreign substances (antigens) in the body.</li>
                        <li><strong>Hormonal Regulation</strong>: Peptide hormones regulate various physiological processes (e.g., insulin in glucose metabolism).</li>
                        <li><strong>Muscle Contraction</strong>: Proteins like actin and myosin are involved in muscle contraction and movement.</li>
                        <li><strong>Regulation of Gene Expression</strong>: Transcription factors are proteins that control the expression of genes by binding to DNA.</li>
                    </ul>
                </section>
                <section>
                    <h2>Sources of Proteins</h2>
                    <p>Protein is obtained from various dietary sources:</p>
                    <ul>
                        <li><strong>Animal Sources</strong>: Meat, poultry, fish, eggs, and dairy products are rich sources of complete proteins containing all essential amino acids.</li>
                        <li><strong>Plant Sources</strong>: Legumes (beans, lentils), nuts, seeds, tofu, and whole grains provide protein but may lack certain essential amino acids, which can be complemented by combining different plant protein sources.</li>
                        <li><strong>Supplements</strong>: Protein powders and shakes are used as dietary supplements for athletes and individuals with specific protein needs.</li>
                    </ul>
                </section>
            </div>
        
        
    </section>
           
            </div>
        </div>
    </div>
</body>
</html>
