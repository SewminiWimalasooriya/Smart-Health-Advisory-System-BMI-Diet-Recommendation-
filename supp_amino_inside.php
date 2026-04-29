<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amino Acid</title>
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
                <h1>Amino Acid</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                
                <section>
                    <h2>What are Amino Acids?</h2>
                    <p>Amino acids are organic compounds that serve as the building blocks of proteins. They are essential for various biological processes, including protein synthesis, enzyme production, and cellular function.</p>
                </section>
                <section>
                    <h2>Classification of Amino Acids</h2>
                    <p>Amino acids can be classified based on their chemical properties:</p>
                    <ul>
                        <li><strong>Essential Amino Acids:</strong> Amino acids that cannot be synthesized by the body and must be obtained through diet. There are nine essential amino acids.</li>
                        <li><strong>Non-essential Amino Acids:</strong> Amino acids that can be synthesized by the body from other molecules.</li>
                        <li><strong>Conditional Amino Acids:</strong> Amino acids that are usually non-essential but may become essential under certain conditions (e.g., illness, stress).</li>
                        <li><strong>Aromatic Amino Acids:</strong> Amino acids with an aromatic ring structure (e.g., phenylalanine, tyrosine, tryptophan).</li>
                        <li><strong>Branch-Chain Amino Acids (BCAAs):</strong> Amino acids with a branched side-chain structure (e.g., leucine, isoleucine, valine), important for muscle protein synthesis and energy production.</li>
                    </ul>
                </section>
                <section>
                    <h2>Functions of Amino Acids</h2>
                    <ul>
                        <li><strong>Protein Synthesis:</strong> Amino acids link together through peptide bonds to form proteins, which are essential for growth, repair, and maintenance of tissues.</li>
                        <li><strong>Enzyme Production:</strong> Amino acids are necessary for the production of enzymes that catalyze biochemical reactions in the body.</li>
                        <li><strong>Hormone Regulation:</strong> Certain amino acids are precursors for hormones and neurotransmitters that regulate physiological processes (e.g., serotonin, dopamine).</li>
                        <li><strong>Immune Function:</strong> Amino acids support immune system function and antibody production.</li>
                        <li><strong>Energy Production:</strong> Amino acids can be used as a source of energy when carbohydrates and fats are insufficient.</li>
                        <li><strong>Structural Support:</strong> Amino acids contribute to the structure of collagen, elastin, and other connective tissues.</li>
                        <li><strong>Neurotransmitter Synthesis:</strong> Amino acids such as glutamate and GABA act as neurotransmitters in the central nervous system.</li>
                    </ul>
                </section>
                <section>
                    <h2>Sources of Amino Acids</h2>
                    <p>Amino acids are obtained through dietary sources:</p>
                    <ul>
                        <li><strong>Animal Sources:</strong> Meat, poultry, fish, eggs, and dairy products are rich sources of complete proteins containing all essential amino acids.</li>
                        <li><strong>Plant Sources:</strong> Legumes (beans, lentils), nuts, seeds, tofu, and whole grains provide protein but may lack certain essential amino acids, which can be complemented by combining different plant protein sources.</li>
                        <li><strong>Supplements:</strong> Amino acid supplements are available to support athletic performance, muscle recovery, and specific health conditions.</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</body>
</html>
