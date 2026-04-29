<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venereal Disease</title>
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
        .photo{
            padding-left: 300px;
            padding-top: 25px;
            width: 600px;
            height: 400px;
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
                <h1>Venereal Disease</h1>
                <div class="author">
                    <img src="default_profile.png" alt="Default Profile Picture" class="user_img">
                    <span>Written By Anupa Wathudura; July 20, 2024</span>
                </div>
            </div>
            <img class="photo" src="img/STD-1.png">
            <div class="blog-content">
            <h2>Types and Descriptions</h2> 
  <p>
    Venereal diseases, or sexually transmitted infections (STIs), encompass a wide range of infections that are primarily spread through sexual contact. Here are detailed descriptions of some of the most common venereal diseases:

  </p>

  <h2>Chlamydia

</h2>
  <p>
    Chlamydia is one of the most common bacterial STIs, caused by the bacterium Chlamydia trachomatis. It often presents no symptoms, particularly in women, but when symptoms do occur, they may include abnormal genital discharge and burning during urination. If left untreated, chlamydia can lead to serious health issues such as pelvic inflammatory disease (PID) in women, which can cause infertility, and epididymitis in men, which can also lead to infertility. Regular screening and prompt treatment with antibiotics are essential to prevent long-term complications.


</p>

    <h2>Gonorrhea

    </h2>
    <p>
        Gonorrhea, caused by the bacterium Neisseria gonorrhoeae, is another prevalent bacterial STI. It can infect the genital tract, rectum, and throat. Symptoms may include painful urination, increased genital discharge, and, in men, testicular pain. Women may also experience pelvic pain and bleeding between periods. If untreated, gonorrhea can result in PID in women and epididymitis in men, both leading to infertility. Gonorrhea is treated with antibiotics, but some strains have become resistant to multiple drugs, making treatment more challenging.

    </p>
    
    <h2>Syphilis

    </h2>
    <p>
        Syphilis is caused by the bacterium Treponema pallidum and progresses through several stages. The primary stage is characterized by painless sores at the site of infection. The secondary stage may involve skin rashes, mucous membrane lesions, and flu-like symptoms. If not treated, the infection can progress to the latent and late stages, potentially causing severe damage to the heart, brain, and other organs. Syphilis is treated with antibiotics, typically penicillin. Early detection and treatment are crucial to prevent long-term health problems.

    </p>

    <h2>Human Papillomavirus (HPV)

</h2>
    <p>
        HPV is a viral infection with more than 100 different strains, some of which can cause genital warts and others that can lead to cancers, such as cervical, anal, and throat cancers. Most HPV infections are asymptomatic and resolve on their own, but persistent infections with high-risk strains can cause serious health issues. Vaccines are available that protect against the most dangerous strains of HPV and are highly effective in preventing related cancers and genital warts.


    </p>
    <h2>Herpes Simplex Virus (HSV)


    </h2>
    <p>
        Herpes is caused by two types of viruses: HSV-1, which typically causes oral herpes, and HSV-2, which usually causes genital herpes. The infection is characterized by painful blisters or sores on the mouth or genital area. While there is no cure for herpes, antiviral medications can help manage outbreaks and reduce the risk of transmission to partners. Many people with herpes may not experience significant symptoms but can still spread the virus.

    </p>
    <h2>Human Immunodeficiency Virus (HIV)


    </h2>
    <p>
        HIV attacks the bodys immune system, specifically the CD4 cells (T cells), and can lead to acquired immunodeficiency syndrome (AIDS) if not treated. HIV is spread through contact with infected bodily fluids, including blood, semen, vaginal fluids, and breast milk. Early symptoms of HIV infection can resemble the flu, but the virus can remain asymptomatic for years while weakening the immune system. Antiretroviral therapy (ART) can control the virus, helping individuals lead longer, healthier lives and reducing the risk of transmission.

    </p>
    <h2>Trichomoniasis
    </h2>
    <p class="text">
        Trichomoniasis is caused by the parasite Trichomonas vaginalis. Symptoms include itching, burning, redness or soreness of the genitals, discomfort during urination, and unusual discharge. Many infected people, particularly men, may not have symptoms but can still transmit the parasite. Trichomoniasis is treatable with prescription antibiotics, typically metronidazole or tinidazole.

    </p>
    <h2>Hepatitis B


    </h2>
    <p>
        Hepatitis B is a viral infection that affects the liver and can lead to chronic liver disease, liver cancer, and cirrhosis. It is transmitted through contact with infectious body fluids, such as blood, semen, and vaginal secretions. Symptoms of acute hepatitis B include jaundice, fatigue, abdominal pain, and dark urine. Chronic hepatitis B may be asymptomatic for many years before leading to serious liver complications. Vaccination is the most effective way to prevent hepatitis B, and antiviral medications can help manage chronic infections.

    </p>
    <h2>Conclusion

    </h2>
    <p>
        Understanding these venereal diseases is essential for prevention, early detection, and treatment. Safe sex practices, regular screenings, and vaccinations are key strategies in reducing the spread of these infections and maintaining sexual health. Public awareness and education on the symptoms, transmission, and treatment options for STIs can significantly contribute to better health outcomes and reduce the prevalence of these diseases in the community.

    </p>
            
            </div>
        </div>
    </div>
</body>
</html>
