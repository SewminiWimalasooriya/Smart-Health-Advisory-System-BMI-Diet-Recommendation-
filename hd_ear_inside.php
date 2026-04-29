<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EAR HEALTH</title>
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
                <h1>EAR HEALTH</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <h3 class="text">Importance of Ear Health</h3> 
  <p class="text">Ear health is vital for hearing, balance, and overall quality of life. The ears not only allow us to perceive sounds but also play a critical role in maintaining balance. Proper care and prompt treatment of ear issues are essential to prevent long-term complications.</p>
  <h3 class="text">Structure and Functions of the Ear</h3>
  <p class="text">
    <b>1. Outer Ear:</b>
    <ul class="text">
        <li><b>Pinna (Auricle):</b> The visible part of the ear that captures sound waves.</li>
        <li><b>Ear Canal: </b>Transmits sound waves to the eardrum.</li>
    </ul>
    </p>

    <p class="text">
        <b>2. Middle Ear:</b>
        <ul class="text">
            <li><b>Eardrum (Tympanic Membrane):</b>Vibrates in response to sound waves.</li>
            <li><b>Ossicles: </b>Three tiny bones (malleus, incus, stapes) that amplify sound vibrations and transmit them to the inner ear.</li>
        
        </ul>
        </p>
        <p class="text">
            <b>3. Inner Ear:</b>
            <ul class="text">
                <li><b>Cochlea: </b>A spiral-shaped organ that converts sound vibrations into electrical signals sent to the brain.</li>
                <li><b>Semicircular Canals: </b>Part of the vestibular system that helps maintain balance.</li>
            
            </ul>
            </p>


            <img src="img/SoundBytes2023.jpg" class="photo">   
    <h3 class="text">Common Ear Problems</h3>

    <p class="text">
        <b>1. Ear Infections:</b>
        <ul class="text">
            <li><b>Otitis Externa (Swimmer's Ear):</b> Infection of the outer ear canal, often caused by bacteria or fungi.</li>
            <li><b>Otitis Media:</b>Infection of the middle ear, common in children, caused by bacteria or viruses.</li>
           
            
        </ul>
        </p>     
    
    <p class="text">
        <b>2. Hearing Loss:</b> 
        <ul class="text">
            <li><b>Conductive Hearing Loss:</b>Caused by blockages or damage to the outer or middle ear (e.g., earwax buildup, perforated eardrum).</li>
            <li><b>Sensorineural Hearing Loss:</b>Damage to the inner ear or auditory nerve, often age-related or due to noise exposure.
            </li>
            
        </ul>
        </p>
        <p class="text">
            <b>3. Tinnitus:</b> 
            <ul class="text">
                <li>A ringing, buzzing, or humming sound in the ears not caused by external noise, often linked to hearing loss or ear injury.</li>
                
            </ul>
            </p>
            <p class="text">
                <b>4. Balance Disorders:</b> 
                <ul class="text">
                    <li><b>Vertigo:</b>A sensation of spinning or dizziness, often related to inner ear problems.</li>
                    <li><b>Menieres Disease:</b>A disorder of the inner ear causing vertigo, tinnitus, and hearing loss.
                    </li>
                    
                </ul>
                </p>

                <h3 class="text">Medications for Ear Health</h3>
                <p class="text">
                    <b>1. Antibiotics:</b>
                    <ul class="text">
                        <li>Used to treat bacterial ear infections, such as otitis media and otitis externa.</li>
                        <li><b>Common Examples: </b>Amoxicillin, ciprofloxacin ear drops.
                        </li>
                        
                    </ul>
                    </p>     
                
                <p class="text">
                    <b>2. Antifungals:</b> 
                    <ul class="text">
                        <li>Used to treat fungal infections of the outer ear.</li>
                        <li><b>Common Examples: </b>Clotrimazole ear drops.
                        </li>
                        
                    </ul>
                    </p>
                    <p class="text">
                        <b>3. Steroids:</b> 
                        <ul class="text">
                            <li>Reduce inflammation and swelling in cases of severe ear infections or allergies.</li>
                            <li><b>Common Examples: </b>Hydrocortisone ear drops, prednisone.
                            </li>
                            
                        </ul>
                        </p>
                        <p class="text">
                            <b>4. Decongestants and Antihistamines:</b> 
                            <ul class="text">
                            <li>Help reduce nasal and eustachian tube congestion, improving middle ear ventilation.
                            </li>
                            <li><b>Common Examples: </b>Pseudoephedrine, loratadine.</li>
                            

                            </ul>
                        </p>
                        <p class="text">
                                <b>5.Pain Relievers:</b> 
                                <ul class="text">
                                <li>Provide relief from ear pain and discomfort.
                                </li>
                                <li><b>Common Examples: </b>Acetaminophen, ibuprofen.</li>
                                
    
                                </ul>
                            </p>
                            <p class="text">
                                    <b>6.Earwax Removal:</b> 
                                    <ul class="text">
                                    <li>Softening agents and irrigation solutions help remove earwax buildup.
                                    </li>
                                    <li><b>Common Examples:  </b> Carbamide peroxide drops, saline solution.</li>
                                    
        
                                    </ul>
                            </p>
           
            </div>
        </div>
    </div>
</body>
</html>
