<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitamins</title>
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
                <h1>Vitamins</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Waruni Nethmini; July 20, 2024</span>
                </div>
            </div>
            
            <div class="blog-content">
            <section>
                    <h2>What are Vitamins?</h2>
                    <p>Vitamins are essential organic compounds that are required in small amounts by the body for various physiological functions. They play crucial roles in metabolism, immunity, and overall health.</p>
                </section>
                <section>
                    <h2>Types of Vitamins</h2>
                    <p>Vitamins are classified into two main categories:</p>
                    <ul>
                        <li><strong>Water-Soluble Vitamins</strong>: These vitamins dissolve in water and are not stored in the body in significant amounts. They include:
                            <ul>
                                <li>Vitamin C (ascorbic acid)</li>
                                <li>B Vitamins:
                                    <ul>
                                    <br><li>Vitamin B1 (thiamine)</li>
                                        <li>Vitamin B2 (riboflavin)</li>
                                        <li>Vitamin B3 (niacin)</li>
                                        <li>Vitamin B5 (pantothenic acid)</li>
                                        <li>Vitamin B6 (pyridoxine)</li>
                                        <li>Vitamin B7 (biotin)</li>
                                        <li>Vitamin B9 (folate or folic acid)</li>
                                        <li>Vitamin B12 (cobalamin)</li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <br><li><strong>Fat-Soluble Vitamins</strong>: These vitamins dissolve in fat and are stored in the liver and fatty tissues. They include:
                            <ul>
                                <li>Vitamin A (retinol)</li>
                                <li>Vitamin D (calciferol)</li>
                                <li>Vitamin E (tocopherol)</li>
                                <li>Vitamin K (phylloquinone)</li>
                            </ul>
                        </li>
                    </ul>
                </section>
                <section>
                    <h2>Roles of Vitamins</h2>
                    <ul>
                        <li><strong>Antioxidant Properties</strong>: Vitamins like Vitamin C and E help protect cells from damage caused by free radicals.</li>
                        <li><strong>Metabolic Functions</strong>: B vitamins play key roles in energy production, metabolism of carbohydrates, fats, and proteins.</li>
                        <li><strong>Immune Support</strong>: Vitamin D is crucial for immune function, while Vitamin C supports immune response and collagen formation.</li>
                        <li><strong>Bone Health</strong>: Vitamin D aids in calcium absorption and bone mineralization.</li>
                        <li><strong>Vision and Skin Health</strong>: Vitamin A is essential for vision, and Vitamin E supports skin health.</li>
                        <li><strong>Blood Clotting</strong>: Vitamin K is necessary for blood clotting and bone health.</li>
                    </ul>
                </section>
                <section>
                    <h2>Sources of Vitamins</h2>
                    <p>Vitamins are obtained through a balanced diet that includes a variety of foods:</p>
                    <ul>
                        <li><strong>Vegetables and Fruits</strong>: Provide vitamins A, C, and various B vitamins.</li>
                        <li><strong>Dairy Products</strong>: Source of Vitamin D and B vitamins.</li>
                        <li><strong>Meat, Fish, and Eggs</strong>: Provide Vitamin B12, D, and other B vitamins.</li>
                        <li><strong>Nuts, Seeds, and Oils</strong>: Rich in Vitamin E.</li>
                        <li><strong>Green Leafy Vegetables</strong>: Good sources of Vitamin K.</li>
                    </ul>
                </section>
       
        
     
        </div>
    </section>
           
            </div>
        </div>
    </div>
</body>
</html>
