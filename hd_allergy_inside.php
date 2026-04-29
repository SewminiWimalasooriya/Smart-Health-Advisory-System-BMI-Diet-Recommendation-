<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Page</title>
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
        body{
            background-color: #f0f0f0;
            padding: auto;
        }
        h1{
            
            font-size: 50px;
        }
        .text{
            padding-left: 20px;
            padding-top: 25px;
        }
        .photo{
            padding-left: 100px;
            padding-top: 25px;
            width: 500px;
            height: 300px;
        }

        .main-content{
            position: relative;
            background-color: #eee;
            min-height: 110vh;
            top: 0;
            left: 80px;
            transition: all 0.5s ease;
            width: calc(100%-80px);
            padding: 1rem;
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
                <h1>Allergy</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <h3 class="text">What Are Allergies?</h3> 
  <p class="text">Allergies are immune system reactions to substances (allergens) that are generally harmless to most people. When a person with an allergy comes into contact with an allergen, their immune system overreacts, producing antibodies that trigger symptoms. Common allergens include pollen, dust mites, pet dander, certain foods, insect stings, and medications.</p>
  <h3 class="text">Common Symptoms</h3>
  <p class="text">Allergic reactions can vary from mild to severe. Common symptoms include:
<br>
    > Sneezing
    <br>
    > Itching
    <br>
    > Runny or blocked nose
    <br>
    > Red, watery eyes
    <br>
    > Rashes or hives
    <br>
    > Swelling, particularly of the lips, eyes, or face
    <br>
    > In severe cases, anaphylaxis, a life-threatening reaction that requires immediate medical attention.</p>
    <h3 class="text">Common Symptoms</h3>
    <p class="text">
        Diagnosis typically involves a combination of medical history, physical examination, and specific tests such as:
    </p>
    <p class="text">
        <b>Skin Prick Test:</b> Small amounts of potential allergens are pricked into the skin to observe reactions.
       <br>
        <b>Blood Test:</b>  Measures the level of specific antibodies (IgE) to particular allergens.
       <br>
        <b>Elimination Diet:</b>  Identifies food allergies by removing suspected allergens from the diet and gradually reintroducing them under medical supervision.
    </p>    
    <img src="img/download6.jpg" class="photo">
    <h3 class="text">Solutions and Management</h3>
    <p class="text">
        <b>1. Avoidance:</b> 
        <p class="text">Identify and avoid allergens. For example, stay indoors on high pollen days, use dust mite-proof bedding, and keep pets out of certain areas.
    </p>
    <p class="text">
    <b>2. Medications:</b> </p>
    <ul class="text">
        <p class="text">
            <li><b>Antihistamines:</b> Reduce symptoms like sneezing, itching, and runny nose.</li>
            
            <li><b>Decongestants:</b> Relieve nasal congestion.</li>
            
            <li><b>Corticosteroids:</b> Reduce inflammation and are available in forms such as nasal sprays, creams, or inhalers.</li>
            
            <li><b>Leukotriene Modifiers:</b> Block chemicals involved in the allergic reaction.</li>
            
            <li><b>Epinephrine (Adrenaline):</b> Used for severe allergic reactions (anaphylaxis) and requires immediate administration.</li>
    </ul>        
    </p>
    <p class="text">
        <b>3. Immunotherapy:</b> </p>
        <ul class="text">
            <p>
                <li> gradually increasing doses of the allergen, administered via injections (allergy shots) or sublingual tablets, to build tolerance.
                    
                </p>
                </ul>

<p class="text">
        <b>4. Lifestyle Changes:</b> </p>
        <ul class="text">
            <p>
                <li> Regular cleaning to reduce dust mites, mold, and pet dander.</li>

                <li>Using air purifiers and maintaining low humidity levels to minimize mold growth.</li> 

                <li> Adopting a hypoallergenic diet if food allergies are present.</li>
                    
                </p>
                </ul>
                <p class="text">
                    <b>5. Emergency Action Plan:</b> </p>
                    <ul class="text">
                    <p>
                        <li> For those at risk of severe reactions, having an emergency action plan, including the use of an epinephrine auto-injector, is crucial.</li>
                        </p>
                    </ul>
                   <h3 class="text">
                        <b>Prevention Tips</b> </h3> 
                        <ul class="text">
                           <p>
                                <li> Breastfeeding infants may reduce the risk of developing allergies.</li>
                
                                <li>Introducing allergenic foods early in a child's diet (under medical guidance) might help prevent food allergies.</li> 
                
                                <li>Regularly washing bedding, curtains, and stuffed toys in hot water to kill dust mites.</li>
                                 <li>Keeping windows closed during high pollen seasons and using air conditioning.</li>   
                            </p>
                        </ul>
           
            </div>
        </div>
    </div>
</body>
</html>
