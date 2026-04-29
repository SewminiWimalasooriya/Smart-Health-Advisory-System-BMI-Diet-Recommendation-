<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eye Health</title>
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
                <h1>Eye Health</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            
            <h3 class="text">Importance of Eye Health</h3> 
  <p class="text">Healthy eyes are crucial for overall well-being and quality of life. Vision allows us to interact with our environment, perform daily tasks, and enjoy various activities. Maintaining eye health involves regular care and addressing any issues promptly to prevent long-term damage.</p>
  <h3 class="text">Structure and Functions of the Eye</h3>
  <p class="text">
    <b>1. Cornea:</b>
    <ul class="text">
        <li>The clear, dome-shaped surface that covers the front of the eye. It helps focus light onto the retina.</li>
    </ul>
    </p>

    <p class="text">
        <b>2. Lens:</b>
        <ul class="text">
            <li>A transparent, flexible structure behind the iris that changes shape to focus light on the retina.</li>
        
        </ul>
        </p>
        <p class="text">
            <b>3. Retina:</b>
            <ul class="text">
                <li>The light-sensitive layer at the back of the eye that converts light into electrical signals sent to the brain via the optic nerve.</li>
            
            </ul>
            </p>
            <p class="text">
                <b>4. Optic Nerve:</b>
                <ul class="text">
                    <li>Transmits visual information from the retina to the brain.</li>
                
                </ul>
                </p>
                <p class="text">
                    <b>5. Iris and Pupil:</b>
                    <ul class="text">
                        <li>The iris is the colored part of the eye that controls the size of the pupil, which regulates the amount of light entering the eye.</li>
                    
                    </ul>
                    </p>
                    <p class="text">
                        <b>5. Macula:</b>
                        <ul class="text">
                            <li>A small central area in the retina responsible for sharp, detailed vision.</li>
                        
                        </ul>
                        </p>


            <img src="img/download7.jpg" class="photo">   
    <h3 class="text">Common Eye Problems</h3>

    <p class="text">
        <b>1. Refractive Errors:</b>
        <ul class="text">
            <li><b>Myopia (Nearsightedness):</b> Difficulty seeing distant objects clearly.</li>
            <li><b>Hyperopia (Farsightedness):</b>Difficulty seeing close objects clearly.</li>
            <li><b>Astigmatism: </b> Distorted or blurred vision due to an irregularly shaped cornea.</li>
            <li><b>Presbyopia: </b> Age-related loss of the eye's ability to focus on close objects.
            </li>
            
           
            
        </ul>
        </p>     
    
    <p class="text">
        <b>2. Cataracts:</b> 
        <ul class="text">
            <li>Clouding of the lens, leading to decreased vision.</li>
            <li>Symptoms include blurry vision, difficulty with night vision, and faded colors.
            </li>
            
        </ul>
        </p>
        <p class="text">
            <b>3. Glaucoma:</b> 
            <ul class="text">
                <li>A group of eye conditions that damage the optic nerve, often due to high intraocular pressure.</li>
                <li>Can lead to vision loss if not treated.</li>
            </ul>
            </p>
            <p class="text">
                <b>4. Age-Related Macular Degeneration (AMD):</b> 
                <ul class="text">
                    <li>Deterioration of the macula, leading to central vision loss.</li>
                    <li>Symptoms include blurry or dark areas in the center of vision.
                    </li>
                    
                </ul>
                </p>
                <p class="text">
                    <b>5. Diabetic Retinopathy:</b> 
                    <ul class="text">
                        <li>Damage to the blood vessels in the retina caused by diabetes.</li>
                        <li>Symptoms include floaters, blurred vision, and vision loss.
                        </li>
                        
                    </ul>
                    </p>
                    <p class="text">
                        <b>6. Age-Related Macular Degeneration (AMD):</b> 
                        <ul class="text">
                            <li>Insufficient tear production or poor tear quality, leading to eye discomfort and vision problems.</li>
                            
                        </ul>
                        </p>

                <h3 class="text">Common Treatments and Medications</h3>
                <p class="text">
                    <b>1. Corrective Lenses:</b>
                    <ul class="text">
                        <li>Glasses or contact lenses to correct refractive errors.</li>
                        
                    </ul>
                    </p>     
                
                <p class="text">
                    <b>2. Medications for Eye Conditions:</b> 
                    <ul class="text">
                        <li>Antibiotic or Antiviral Eye Drops: For treating infections.</li>
                        <li>Anti-inflammatory Drops: To reduce inflammation in conditions like uveitis.
                        </li>
                        <li>Glaucoma Medications: Eye drops to lower intraocular pressure (e.g., latanoprost, timolol).</li>
                        
                    </ul>
                    </p>
                    <p class="text">
                        <b>3. Surgical Treatments:</b> 
                        <ul class="text">
                            <li><b>Cataract Surgery: </b>Removal of the cloudy lens and replacement with an artificial lens.</li>
                            <li><b>LASIK: </b>Laser surgery to reshape the cornea and correct refractive errors.</li>
                            <li><b>Glaucoma Surgery: </b>Procedures to improve drainage and reduce eye pressure.</li>
                            <li><b>Vitrectomy: </b>Removal of the vitreous gel to treat retinal detachment or severe diabetic retinopathy.</li>
                            
                        </ul>
                        </p>
                        <p class="text">
                            <b>4. Artificial Tears and Lubricating Eye Drops:</b> 
                            <ul class="text">
                            <li>For managing dry eye syndrome.

                            </li>
                            
                            

                            </ul>
                        </p>
                
                        <h3 class="text">Preventive Measures and Home Remedies</h3>
                <p class="text">
                    <b>1. Eye Hygiene:</b>
                    <ul class="text">
                        <li>Wash hands before touching your eyes or handling contact lenses.</li>
                        <li>Remove makeup thoroughly to prevent infections.</li>
                        
                    </ul>
                    </p> 

                    <p class="text">
                        <b>2. Proper Contact Lens Care:</b>
                        <ul class="text">
                            <li>Follow cleaning and storage instructions to avoid infections.
                            </li>
                            <li>Do not wear lenses longer than recommended.</li>
                            
                        </ul>
                        </p> 
                        <p class="text">
                            <b>3. Adequate Lighting:</b>
                            <ul class="text">
                                <li>Ensure good lighting when reading or working to reduce eye strain.
                                </li>
                                
                                
                            </ul>
                            </p> 
                            <p class="text">
                                <b>4. Cold Compress:</b>
                                <ul class="text">
                                    <li>Use a cold compress to relieve discomfort from eye strain or irritation.

                                    </li>
                                    
                                    
                                </ul>
                                </p> 
           
            </div>
        </div>
    </div>
</body>
</html>
