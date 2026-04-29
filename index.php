<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="Home.css">
    <Style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
            height: 100vh;
            display: flex;
            overflow: hidden;
        }
        .container {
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
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make the r-container scrollable */
        }
    </Style>
</head>
<body>
        <div class="sidemenu">
            <?php include('sidebar.php'); ?>
        </div>
<div class="r-container">
    <div class="container">
    <section class="section-y">
        <div class="container">
            <div class="green-box">
                <h2>Hi Welcome Doctor Pro</h2>
                <p>Our unwavering commitment to compassionate patient care, innovation and outstanding patient 
                    outcomes has earned us the high position of trust we enjoy. Thank you for joining us.</p>
            </div>
            <div class="blue-box-container">
                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Health Dictionary</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Symptoms Anlysis</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Drugs Dictionary</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Meet Your Doctor</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Sex Doctor</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Supplements</b></a> </div>
                </div>
                
                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Human Anatomy</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Workouts</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>Body Mass Index</b></a> </div>
                </div>

                <div class="blue-box">
                    <div class="ts"><a href="#"><b>First Aid</b></a>
                 </div>
                </div>

                
            </div>
           <div class="green2" style="padding: 0;">
           <div class="gcontainer">
                <div class="green-boxx">
                    <h2>Why Patients Choose Us</h2>
                    <p>Doctor Pro employs, consults, and partners with the most dedicated, talented, and experienced healthcare 
                        professionals to offer some of the most advanced, evidence-based clinical programs in the country to 
                        treat complex diseases through our web application. 
                        We have a sound track record for delivering outstanding results.</p>
                    <br>
                    <p>Doctor Pro also offers the most complete menu of treatments, preventive healthcare and 
                        diagnostic tests for increasingly common lifestyle-based diseases.</p>
                </div>
                <div class="image-container">
                    <img src="img/doc.jpg" alt="Doctors">
                </div>
            </div>
   
            <!--<div class="blue-box"></div>-->
           
            <div class="quick-data">
                <!--<h2 >Quick Data</h2>-->
               
                <div class="data-box"> <a href="#"><b>94.82% | Patients satisfaction rate on service</b> </a>
                </div>
                <div class="data-box"><a href="#"> <b>97.30% |  Compilance to correct patient identification</b></a>
                </div>
                <div class="data-box"><a href="#"><b>88.33% | Hand hygine Compilance</b> </a>
                </div>
                <div class="data-box"><a href="#"><b>0.09% | Rate of Workouts reaction</b> </a>
                </div>
                <div class="data-box"><a href="#"><b>0.17% | Adverse drug reaction</b> </a>
                </div>
                <div class="data-box"><a href="#"><b>0.00% | Rate of patient falls</b> </a>
                </div>
            </div>
          
            </div>
            
        </div>
    </section>
    </div>
</div>    

</body>

<script>
   let btn = document.querySelector('#btn');
   let sidebar = document.querySelector('.sidebar');

   btn.onclick = function () {
    sidebar.classList.toggle('active');
   };
</script>

</html>
