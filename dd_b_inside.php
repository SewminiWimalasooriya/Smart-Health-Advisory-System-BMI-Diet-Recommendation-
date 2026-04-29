<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B</title>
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
            border-bottom: 1px solid #c7d0d6;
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
                <h1>B</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                
                    <section>
                    <h2>Bisoprolol</h2>
                        <p><strong>Purpose:</strong> Beta-blocker used to treat high blood pressure (hypertension) and heart conditions like angina. It helps to lower blood pressure and reduce the workload on the heart.</p>
                    </section>
                    <section>
                    <h2>Bupropion</h2>
                        <p><strong>Purpose:</strong> Antidepressant medication also used for smoking cessation. It helps to improve mood and energy levels by affecting neurotransmitters in the brain.</p>
                    </section>
                    <section>
                    <h2>Benzonatate</h2>
                        <p><strong>Purpose:</strong> Non-narcotic cough suppressant used to relieve cough caused by minor throat and bronchial irritation.</p>
                    </section>
                    <section>
                    <h2>Baclofen</h2>
                        <p><strong>Purpose:</strong> Muscle relaxant used to treat muscle spasms and stiffness caused by conditions such as multiple sclerosis or spinal cord injuries.</p>
                    </section>

                    <section>
                    <h2>Biotin (Vitamin B7)</h2>
                        <p><strong>Purpose:</strong> B-complex vitamin essential for metabolism, energy production, and healthy hair, skin, and nails.</p>
                    </section>
                    <section>
                        <h2>Budesonide</h2>
                        <p><strong>Purpose:</strong> Corticosteroid used to reduce inflammation in conditions like asthma, Crohn's disease, and ulcerative colitis.</p>
                    </section>
                    <section>
                        <h2>Bisacodyl</h2>
                        <p><strong>Purpose:</strong> Stimulant laxative used for short-term relief of constipation and to prepare the bowel for medical procedures.</p>
                    </section>
                    <section>
                        <h2>Betamethasone</h2>
                        <p><strong>Purpose:</strong> Corticosteroid used to reduce inflammation and itching associated with skin conditions like eczema and psoriasis.</p>
                    </section>
                    <section>
                        <h2>Benzoyl Peroxide</h2>
                        <p><strong>Purpose:</strong> Topical medication used to treat acne by reducing acne-causing bacteria and promoting the turnover of skin cells.</p>
                    </section>
                    <section>
                        <h2>Bromocriptine</h2>
                        <p><strong>Purpose:</strong> Dopamine agonist used to treat conditions such as hyperprolactinemia, Parkinson's disease, and certain types of tumors.</p>
                    </section>

            </div>
        </div>
    </div>
</body>
</html>
