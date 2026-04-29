<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F</title>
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
                <h1>F</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                
            <section>
                        <h2>Furosemide</h2>
                        <p><strong>Purpose:</strong> Diuretic used to treat fluid retention (edema) and swelling caused by congestive heart failure, liver disease, kidney disease, or other medical conditions.</p>
                    </section>
                    <section>
                        <h2>Fluoxetine</h2>
                        <p><strong>Purpose:</strong> Antidepressant used to treat major depressive disorder, bulimia nervosa, obsessive-compulsive disorder (OCD), and panic disorder. It belongs to a class of drugs called selective serotonin reuptake inhibitors (SSRIs).</p>
                    </section>
                    <section>
                        <h2>Famotidine</h2>
                        <p><strong>Purpose:</strong> Histamine-2 blocker used to treat and prevent ulcers in the stomach and intestines. It also treats conditions that cause excessive stomach acid such as Zollinger-Ellison syndrome and gastroesophageal reflux disease (GERD).</p>
                    </section>
                    <section>
                        <h2>Fluticasone</h2>
                        <p><strong>Purpose:</strong> Corticosteroid used to relieve seasonal and year-round allergic and non-allergic nasal symptoms, such as stuffy/runny nose, itching, and sneezing.</p>
                    </section>
                    <section>
                        <h2>Fenofibrate</h2>
                        <p><strong>Purpose:</strong> Medication used to reduce cholesterol and triglycerides (fatty acids) in the blood. It is often used in combination with statins.</p>
                    </section>
                    <section>
                        <h2>Finasteride</h2>
                        <p><strong>Purpose:</strong> Medication used to treat benign prostatic hyperplasia (BPH) in men with an enlarged prostate. It is also used to treat male pattern baldness.</p>
                    </section>
                    <section>
                        <h2>Folic Acid</h2>
                        <p><strong>Purpose:</strong> Vitamin used to treat or prevent folate deficiency anemia. It is also important during pregnancy for the development of the fetus.</p>
                    </section>
                    <section>
                        <h2>Fluconazole</h2>
                        <p><strong>Purpose:</strong> Antifungal medication used to treat infections caused by fungi, which can invade any part of the body including the mouth, throat, esophagus, lungs, bladder, genital area, and the blood.</p>
                    </section>
                    <section>
                        <h2>Felodipine</h2>
                        <p><strong>Purpose:</strong> Calcium channel blocker used to treat high blood pressure (hypertension).</p>
                    </section>
                    <section>
                        <h2>Fluticasone/Salmeterol</h2>
                        <p><strong>Purpose:</strong> Combination medication used to prevent asthma attacks and flare-ups or worsening of chronic obstructive pulmonary disease (COPD).</p>
                    </section>
            </div>
        </div>
    </div>
</body>
</html>
