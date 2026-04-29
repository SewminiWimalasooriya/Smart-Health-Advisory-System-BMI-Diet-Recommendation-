<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D</title>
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
                <h1>D</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
                
            <section>
                        <h2>Doxycycline</h2>
                        <p><strong>Purpose:</strong> Antibiotic used to treat bacterial infections, including respiratory tract infections, skin infections, and sexually transmitted diseases.</p>
                    </section>
                    <section>
                        <h2>Diazepam</h2>
                        <p><strong>Purpose:</strong> Benzodiazepine used to treat anxiety disorders, alcohol withdrawal symptoms, and muscle spasms.</p>
                    </section>
                    <section>
                        <h2>Duloxetine</h2>
                        <p><strong>Purpose:</strong> Antidepressant used to treat major depressive disorder, generalized anxiety disorder, and neuropathic pain.</p>
                    </section>
                    <section>
                        <h2>Diclofenac</h2>
                        <p><strong>Purpose:</strong> Nonsteroidal anti-inflammatory drug (NSAID) used to treat pain and inflammation associated with conditions such as arthritis.</p>
                    </section>
                    <section>
                        <h2>Dexamethasone</h2>
                        <p><strong>Purpose:</strong> Corticosteroid used to reduce inflammation and suppress the immune system in conditions such as allergies, asthma, and autoimmune diseases.</p>
                    </section>
                    <section>
                        <h2>Dapagliflozin</h2>
                        <p><strong>Purpose:</strong> Medication used to improve blood sugar control in adults with type 2 diabetes. It also reduces the risk of heart failure.</p>
                    </section>
                    <section>
                        <h2>Domperidone</h2>
                        <p><strong>Purpose:</strong> Medication used to relieve nausea and vomiting, and to increase the movement of the stomach and intestines.</p>
                    </section>
                    <section>
                        <h2>Diltiazem</h2>
                        <p><strong>Purpose:</strong> Calcium channel blocker used to treat high blood pressure (hypertension) and angina (chest pain).</p>
                    </section>
                    <section>
                        <h2>Donepezil</h2>
                        <p><strong>Purpose:</strong> Medication used to treat mild to moderate dementia associated with Alzheimer's disease.</p>
                    </section>
                    <section>
                        <h2>Desloratadine</h2>
                        <p><strong>Purpose:</strong> Antihistamine used to relieve allergy symptoms such as runny nose, sneezing, and itchy/watery eyes.</p>
                    </section>
            </div>
        </div>
    </div>
</body>
</html>
