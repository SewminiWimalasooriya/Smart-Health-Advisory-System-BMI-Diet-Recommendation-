<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meet Your Doctor</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="contact_doc.css">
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
            padding: 50px;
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
<!--statrt of zoom meeting details-->
    <div class="r-container">
        <h4 class="subhead">Connect with Your Doctor Online via Zoom</h4>
        <br>
        <section class="sub_details">
            <p>Dear Patients,</p>
            <br>

            <p>We are pleased to inform you that you can now connect with your doctor online via Zoom for your consultations. This convenient option allows you to receive medical advice
            and solutions from the comfort of your home.</p>
            <br>
        </section>

            <div class="doctor">
                <div >
                    <img id="doctor" src="img/image_nim.jpg" alt="your doctor photo">
                </div>
                
                <div class="doc_details">
                    <br>
                    
                    <b>Name :</b> S.W.R. Wijethunga <br>
                    <b>Reg. num :</b> 17698SMC <br>
                    <b>Position:</b> Doctor
                    <br>
                    <br>
                    <br>
                    

                    <div class="meet">
                        <p >Please click this button to connect with your doctor.</p>
            
                        <div class="button">
                            <a href="https://example.com">
                            
                                <button >Join meeting</button>
                            </a>
                        </div>
            
                    </div>
                </div>
            </div>
        
       <!--time schedule-->
        <h2>Doctor Zoom Meeting Schedule</h2>
        <br>

        <div class="schedule-container">  
            <div class="day">
                <h3>Monday to Friday</h3>
                <ul class="sessions">
                    <li class="session">9:00 AM - 9:30 AM</li>
                    <li class="session">10:00 AM - 10:30 AM</li>
                    <li class="session">1:00 PM - 1:30 PM</li>
                    <li class="session">3:00 PM - 3:30 PM</li>
                    <li class="session">6:00 PM - 6:30 PM</li>
                </ul>
            </div>
    
            <div class="day">
                <h3>Saturday</h3>
                <ul class="sessions">
                    <li class="session">9:00 AM - 9:30 AM</li>
                    <li class="session">10:00 AM - 10:30 AM</li>
                    <li class="session">11:00 AM - 11:30 AM</li>
                    <li class="session">1:00 PM - 1:30 PM</li>
                    <li class="session">5:00 PM - 5:30 PM</li>
                </ul>
            </div>
    
            <div class="day">
                <h3>Sunday</h3>
                <ul class="sessions">
                    <li class="session">Closed</li>
                </ul>
            </div>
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