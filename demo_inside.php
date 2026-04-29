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
        .blog-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            margin-bottom: 20px;
            border-radius: 5px;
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
        .highlight-box {
            background-color: #e6f7ff;
            padding: 20px;
            border-left: 5px solid #007bff;
            margin: 30px 0;
            border-radius: 5px;
        }
        .highlight-box button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .highlight-box button:hover {
            background-color: #0056b3;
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
                <h1>How To Create an Outstanding Ecommerce Knowledge Base</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Jesse Short &bullet; July 16, 2024</span>
                </div>
            </div>
            <img src="img/blood.jpg" alt="Blog Image" class="blog-image">
            <div class="blog-content">
                <p>When buying something new, it's natural to have questions. You might want to know about a return policy for a piece of furniture or sizing information for a clothing item...</p>

                <h2>What is an ecommerce knowledge base?</h2>
                <p>An <strong>ecommerce knowledge base</strong> is a self-service tool that empowers customers to find answers to common questions about your products and business...</p>

                <h2>What are the benefits of creating a knowledge base for your ecommerce business?</h2>
                <ul>
                    <li>Faster response times for customers...</li>
                    <li>Fewer requests for human agents...</li>
                    <li>Lower cost to serve...</li>
                    <li>Simpler onboarding...</li>
                    <li>A single source of truth...</li>
                </ul>

                <div class="highlight-box">
                    <h2>Help Scout's complete guide to ecommerce customer service</h2>
                    <p>Tips, tactics, and inspo for scaling your ecommerce business and delighting your customers.</p>
                    <button>Check it out</button>
                </div>

                <h2>What to include in an ecommerce help center?</h2>
                <p>There's a lot you could potentially include in an ecommerce knowledge base. That said, there are a few things we think everyone should include to ensure the best experience for customers...</p>
            </div>
        </div>
    </div>
</body>
</html>
