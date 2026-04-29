<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I</title>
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
                <h1>I</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                
            <section>
                        <h2>Gabapentin</h2>
                        <p><strong>Purpose:</strong> Used to treat nerve pain caused by herpes virus or shingles (herpes zoster). It is also used to treat seizures in adults and children.</p>
                    </section>
                    <section>
                        <h2>Glyburide</h2>
                        <p><strong>Purpose:</strong> Oral diabetes medicine that helps control blood sugar levels. It is used to treat type 2 diabetes.</p>
                    </section>
                    <section>
                        <h2>Glipizide</h2>
                        <p><strong>Purpose:</strong> Used to control high blood sugar in people with type 2 diabetes. It is used along with a proper diet and exercise program.</p>
                    </section>
                    <section>
                        <h2>Guanfacine</h2>
                        <p><strong>Purpose:</strong> Used to treat attention deficit hyperactivity disorder (ADHD) and high blood pressure (hypertension).</p>
                    </section>
                    <section>
                        <h2>Gemfibrozil</h2>
                        <p><strong>Purpose:</strong> Used to reduce cholesterol and triglyceride levels in the blood.</p>
                    </section>
                    <section>
                        <h2>Ganciclovir</h2>
                        <p><strong>Purpose:</strong> Antiviral medication used to treat or prevent infections caused by cytomegalovirus.</p>
                    </section>
                    <section>
                        <h2>Goserelin</h2>
                        <p><strong>Purpose:</strong> Used to treat prostate cancer, breast cancer, and endometriosis.</p>
                    </section>
                    <section>
                        <h2>Griseofulvin</h2>
                        <p><strong>Purpose:</strong> Antifungal medication used to treat fungal infections of the skin, hair, and nails.</p>
                    </section>
                    <section>
                        <h2>Granisetron</h2>
                        <p><strong>Purpose:</strong> Used to prevent nausea and vomiting caused by cancer chemotherapy, radiation therapy, and surgery.</p>
                    </section>
                    <section>
                        <h2>Golimumab</h2>
                        <p><strong>Purpose:</strong> Used to treat rheumatoid arthritis, psoriatic arthritis, ankylosing spondylitis, and ulcerative colitis.</p>
                    </section>
            </div>
        </div>
    </div>
</body>
</html>
