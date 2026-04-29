<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workouts</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="styles.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <style>
        /* General styles */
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
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make the r-container scrollable */
        }
        .main-content {
            position: relative;
            min-height: 100vh;
            top: 0px;
            left: 10px;
            transition: all 0.5s ease;
            width: calc(100% - 100px);
            padding: 1rem;
        }
        .bmi-container {
            display: flex;
            flex-direction: column;
        }
        .bmi-controls, .bmi-video {
            width: 100%;
            max-width: 600px;
            margin-bottom: 20px;
        }
        #video-container {
            text-align: center;
        }
        #video-container iframe {
            height: 600px; /* Adjust height as needed */
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidemenu">
            <?php include('sidebar.php'); ?>
        </div>
        <div class="r-container">
            <div class="main-content">
                <div class="bmi-container">
                    <div class="bmi-controls">
                        <h1>Select your BMI Range:</h1>
                        <select id="bmi-selector">
                            <option value="18.5-24.9">18.5 - 24.9 (Normal Weight)</option>
                            <option value="25.0-29.9">25.0 - 29.9 (Overweight)</option>
                            <option value="30.0+">30.0+ (Obese)</option>
                        </select>
                    </div>
                    <div class="bmi-video">
                        <div id="video-container"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Call BMI results
        const bmiSelector = document.getElementById('bmi-selector');
        const videoContainer = document.getElementById('video-container');

        bmiSelector.addEventListener('change', function() {
            const selectedValue = this.value;

            let videoEmbed;
            if (selectedValue === "18.5-24.9") {
                videoEmbed = `<iframe width="1080" height="720" src="https://www.youtube.com/embed/6G1uMiFvRWk?list=PL9jpSjr09H4d2wk-6ZQRc0mjMLbpLQvTp" title="20 MIN KILLER FULL BODY Home Workout - No Equipment - No Repeats - Get Fit with Younes Zarou" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
            } else if (selectedValue === "25.0-29.9") {
                videoEmbed = `<iframe width="1080" height="720" src="https://www.youtube.com/embed/szXJSRb3tiY?list=PL9jpSjr09H4d2wk-6ZQRc0mjMLbpLQvTp" title="30 MIN FULL BODY CRUSHER - HIIT WORKOUT with weights, dumbbells I no repeat I stronger together" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
            } else {
                videoEmbed = `<iframe width="1080" height="720" src="https://www.youtube.com/embed/NrMd9xy4dnw?list=PL9jpSjr09H4d2wk-6ZQRc0mjMLbpLQvTp" title="15 MIN SWEATY HIIT Workout with Kai Pflaume! Full Body, No Equipment - Move your body and feel great" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
            }

            videoContainer.innerHTML = videoEmbed;
        });
    </script>
</body>
</html>
