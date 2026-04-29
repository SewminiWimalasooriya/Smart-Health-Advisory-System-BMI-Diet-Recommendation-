<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatty Acid</title>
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
                <h1>Fatty Acid</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Fatty Acids?</h2>
                    <p>Fatty acids are organic molecules composed of a hydrocarbon chain and a carboxyl group (–COOH). They are crucial components of lipids, such as triglycerides and phospholipids, and play essential roles in biological processes.</p>
                </section>
                <section>
                    <h2>Classification of Fatty Acids</h2>
                    <p>Fatty acids can be classified based on several factors:</p>
                    <ul>
                        <li><strong>Chain Length:</strong> Short-chain fatty acids (SCFAs), medium-chain fatty acids (MCFAs), long-chain fatty acids (LCFAs).</li>
                        <li><strong>Saturation:</strong> Saturated fatty acids (SFAs), monounsaturated fatty acids (MUFAs), polyunsaturated fatty acids (PUFAs).</li>
                        <li><strong>Omega Number:</strong> Omega-3 fatty acids, omega-6 fatty acids, omega-9 fatty acids.</li>
                    </ul>
                </section>
                <section>
                    <h2>Functions of Fatty Acids</h2>
                    <ul>
                        <li><strong>Energy Storage:</strong> Fatty acids are a concentrated source of energy stored in adipose tissue as triglycerides.</li>
                        <li><strong>Cell Membrane Structure:</strong> Phospholipids containing fatty acids form the lipid bilayer of cell membranes, providing structural integrity and fluidity.</li>
                        <li><strong>Hormone Regulation:</strong> Fatty acids are precursors for lipid-derived hormones (e.g., prostaglandins, leukotrienes) involved in inflammatory responses, blood clotting, and immune function.</li>
                        <li><strong>Transport:</strong> Fatty acids bind to carrier proteins (e.g., albumin) for transport in the bloodstream to tissues and organs.</li>
                        <li><strong>Nerve Function:</strong> Certain fatty acids are essential for the maintenance of nervous system function and signal transmission.</li>
                        <li><strong>Cell Signaling:</strong> Fatty acids and their derivatives participate in signaling pathways that regulate gene expression and cellular processes.</li>
                    </ul>
                </section>
                <section>
                    <h2>Sources of Fatty Acids</h2>
                    <p>Fatty acids are obtained through dietary sources:</p>
                    <ul>
                        <li><strong>Animal Sources:</strong> Meat, poultry, dairy products, and fatty fish (e.g., salmon, mackerel).</li>
                        <li><strong>Plant Sources:</strong> Nuts, seeds, avocados, and plant oils (e.g., olive oil, flaxseed oil).</li>
                        <li><strong>Supplements:</strong> Omega-3 fatty acid supplements (e.g., fish oil capsules) are commonly used to support cardiovascular health and other functions.</li>
                    </ul>
                </section>
           
            </div>
        </div>
    </div>
</body>
</html>
