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
                <h1>BONES & JOINTS</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <h2>Importance of Bones and Joints</h2>
                <p>Bones and joints are essential components of the musculoskeletal system, providing structure, support, and facilitating movement. Maintaining their health is crucial for overall physical function and quality of life.....</p>

                <h2 class="text">Functions of Bones and Joints</h2>
  <p class="text">
    <b>1. Bones:</b>
    <ul class="text">
        <li><b>Support:</b> Bones provide a structural framework for the body, supporting muscles and organs.</li>
        <li><b>Protection:</b>Bones protect vital organs, such as the skull protecting the brain and the rib cage protecting the heart and lungs.</li>
        <li><b>Movement:</b>Bones, in conjunction with muscles, enable body movement.</li>
        <li><b>Mineral Storage:</b>Bones store essential minerals like calcium and phosphorus, releasing them into the bloodstream as needed.</li>
        <li><b>Blood Cell Production:</b>Bone marrow produces red blood cells, white blood cells, and platelets</li>

    </ul>
    </p>

    <p class="text">
        <b>2. Joints:</b>
        <ul class="text">
            <li><b>Mobility: </b>Joints are where two or more bones meet, allowing for movement and flexibility.</li>
            <li><b>Support:</b>Joints support the weight of the body and aid in maintaining balance.</li>
        
        </ul>
        </p>
        
    <h2 class="text">Maintaining Bone and Joint Health</h2>

    <img src="img/bons.jpg" class="photo">

    <p class="text">
        <b>1. Nutrition:</b>
        <ul class="text">
            <li><b>Calcium:</b> Essential for bone strength and density. Found in dairy products, leafy green vegetables, and fortified foods.</li>
            <li><b>Vitamin D:</b>Enhances calcium absorption. Obtained from sunlight, fatty fish, and fortified foods.</li>
            <li><b>Protein: </b>Supports bone structure and muscle mass. Found in meat, dairy, beans, and nuts. </li>
            <li><b>Other Nutrients:</b>Magnesium, phosphorus, and vitamin K are also important for bone health. </li>
            
        </ul>
        </p>     
    
    <p class="text">
        <b>2. Exercise: (Erythrocytes):</b> 
        <ul class="text">
            <li><b>Weight-Bearing Exercises:</b>Activities like walking, running, and weightlifting help build and maintain bone density. </li>
            <li><b>Flexibility and Balance Exercises:</b>Yoga and tai chi improve joint flexibility and balance, reducing the risk of falls.
            </li>
            
        </ul>
        </p>
        <p class="text">
            <b>3. Healthy Lifestyle Choices:</b> 
            <ul class="text">
                <li><b>Avoid Smoking:</b>Smoking can decrease bone density and increase the risk of fractures. </li>
                <li><b>Limit Alcohol: </b>Excessive alcohol consumption can interfere with the body's ability to absorb calcium.
                </li>
                <li><b>Maintain a Healthy Weight:</b>Reduces stress on weight-bearing joints and lowers the risk of osteoarthritis.
                </li>
                
            </ul>
            </p>
            <p class="text">
                <b>4. Preventing Injuries:</b> 
                <ul class="text">
                    <li><b>Proper Equipment and Techniques: </b>Using appropriate gear and practicing good form during physical activities can prevent bone and joint injuries.</li>
                    <li><b>Safe Environment: </b>Ensuring home and workplace safety to prevent falls and accidents.
                    </li>
                    
                </ul>
                </p>

                <h2 class="text">Medications for Bone and Joint Health</h2>
                <p class="text">
                    <b>1. Pain Relief:</b>
                    <ul class="text">
                        <li><b>Acetaminophen (Tylenol): </b>Commonly used for mild to moderate pain relief.</li>
                        <li><b>Nonsteroidal Anti-Inflammatory Drugs (NSAIDs):</b>Such as ibuprofen (Advil, Motrin) and naproxen (Aleve) for reducing pain and inflammation.
                        </li>
                        
                    </ul>
                    </p>     
                
                <p class="text">
                    <b>2. Bone Health:</b> 
                    <ul class="text">
                        <li><b>Bisphosphonates:</b>Such as alendronate (Fosamax) and risedronate (Actonel) to prevent bone loss and reduce the risk of fractures in osteoporosis.</li>
                        <li><b>Calcium and Vitamin D Supplements:</b>To ensure adequate intake for bone health.
                        </li>
                        <li><b>Selective Estrogen Receptor Modulators (SERMs):</b> Such as raloxifene (Evista) to help maintain bone density in postmenopausal women.
                        </li>
                        
                    </ul>
                    </p>
                    <p class="text">
                        <b>3. Joint Health:</b> 
                        <ul class="text">
                            <li><b>Corticosteroids: </b>Such as prednisone to reduce inflammation in conditions like rheumatoid arthritis.</li>
                            <li><b>Disease-Modifying Antirheumatic Drugs (DMARDs):</b> Such as methotrexate to slow the progression of rheumatoid arthritis.
                            </li>
                            <li><b>Biologics:</b>Such as adalimumab (Humira) and etanercept (Enbrel) to target specific components of the immune system in rheumatoid arthritis.
                            </li>
                            
                        </ul>
                        </p>
                        <p class="text">
                            <b>4. Supplements:</b> 
                            <ul class="text">
                            <li><b>Glucosamine and Chondroitin:</b>Commonly used supplements that may help maintain joint health and reduce symptoms of osteoarthritis.
                            </li>
                            <li><b>Omega-3 Fatty Acids:</b> Found in fish oil, may help reduce inflammation and improve joint health.</li>
                            

                            </ul>
                        </p>
           
            </div>
        </div>
    </div>
</body>
</html>
