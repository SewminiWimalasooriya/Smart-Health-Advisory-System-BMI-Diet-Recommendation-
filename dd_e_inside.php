<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E</title>
    <link rel="stylesheet" href="styles.Dss">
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
                <h1>E</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                
            <section>
                        <h2>Erythromycin</h2>
                        <p><strong>Purpose:</strong> Antibiotic used to treat a wide variety of bacterial infections, including respiratory tract infections, skin infections, and sexually transmitted diseases.</p>
                    </section>
                    <section>
                        <h2>Escitalopram</h2>
                        <p><strong>Purpose:</strong> Antidepressant used to treat major depressive disorder and generalized anxiety disorder. It belongs to a class of drugs called selective serotonin reuptake inhibitors (SSRIs).</p>
                    </section>
                    <section>
                        <h2>Esomeprazole</h2>
                        <p><strong>Purpose:</strong> Proton pump inhibitor used to treat gastroesophageal reflux disease (GERD) and other conditions involving excessive stomach acid, such as Zollinger-Ellison syndrome.</p>
                    </section>
                    <section>
                        <h2>Etodolac</h2>
                        <p><strong>Purpose:</strong> Nonsteroidal anti-inflammatory drug (NSAID) used to treat pain and inflammation associated with conditions such as arthritis.</p>
                    </section>
                    <section>
                        <h2>Enalapril</h2>
                        <p><strong>Purpose:</strong> Angiotensin-converting enzyme (ACE) inhibitor used to treat high blood pressure (hypertension) and congestive heart failure.</p>
                    </section>
                    <section>
                        <h2>Ezetimibe</h2>
                        <p><strong>Purpose:</strong> Cholesterol absorption inhibitor used to lower cholesterol levels in the blood. It is often used in combination with statins.</p>
                    </section>
                    <section>
                        <h2>Eplerenone</h2>
                        <p><strong>Purpose:</strong> Aldosterone receptor antagonist used to treat high blood pressure and heart failure.</p>
                    </section>
                    <section>
                        <h2>Efavirenz</h2>
                        <p><strong>Purpose:</strong> Antiretroviral medication used to treat HIV infection by inhibiting the reverse transcriptase enzyme.</p>
                    </section>
                    <section>
                        <h2>Ethinyl Estradiol</h2>
                        <p><strong>Purpose:</strong> Synthetic estrogen used in combination with other hormones in various forms of hormonal contraceptives.</p>
                    </section>
                    <section>
                        <h2>Ergocalciferol (Vitamin D2)</h2>
                        <p><strong>Purpose:</strong> Form of vitamin D used to treat or prevent vitamin D deficiency, rickets, and osteomalacia.</p>
                    </section>
            </div>
        </div>
    </div>
</body>
</html>
