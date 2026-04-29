<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Human Anatomy</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="Home.css">
    <link rel="stylesheet" href="anatomy.css">
    <style>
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
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make the r-container scrollable */
        }
    </style>
</head>
<body>
<!--statrt of human anatomy-->
<div class="sidemenu">
    <?php include('sidebar.php'); ?>
</div>
    <div class="r-container">
        <h1>Human Anatomy</h1>
        <div class="grid-container">

            <div class="" id="item1" id="video-container">
                <video src="anatomy_image/Full Virtual 3D Human Body Anatomy.mp4" loop autoplay muted></video>
            </div>

            <div class="grid-item" id="item2">
                <h5>brain</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/brain.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The brain is the central organ 
                            of the nervous system, responsible
                             for processing sensory information, regulating
                              bodily functions, and enabling thought, memory, and emotion.</p>
                    </div>
                    
                </div>
            </div>


                
            <div class="grid-item" id="item2" >
                <h5>Heart</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/heart.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The heart is a muscular 
                            organ that pumps blood throughout the body,
                             delivering oxygen and nutrients to tissues 
                            and removing waste products.</p>
                    </div>
                    
                </div>
            </div>

            <div class="grid-item" id="item2" >
                <h5>Lungs</h5>
                <div class="human_containt">
                    <div >
                        <img src="anatomy_image/lungs.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The lungs are the primary organs of the 
                            respiratory system, facilitating gas exchange 
                            by bringing oxygen into 
                            the bloodstream and expelling carbon dioxide.</p>
                    </div>
                    
                </div>
            </div>

            <div class="grid-item" id="item2" >
                <h5>Liver</h5>
                <div class="human_containt">
                    <div >
                        <img src="anatomy_image/liver.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The liver processes nutrients
                             from the digestive tract, detoxifies 
                             chemicals, metabolizes drugs,
                             and produces bile for digestion.</p>
                    </div>
                    
                </div>
            </div>

            <div class="grid-item" id="item2" >
                <h5>Stomach</h5>
                <div class="human_containt">
                    <div >
                        <img src="anatomy_image/stomach.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The stomach is a muscular organ that breaks 
                            down food with digestive juices and 
                            enzymes, beginning the digestion process.</p>
                    </div>
                    
                </div>
            </div>
            <div class="grid-item" id="item2" >
                <h5>Pancreas</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/pankreas.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The pancreas produces digestive
                             enzymes and hormones, including insulin,
                             which regulate blood sugar levels.</p>
                    </div>
                    
                </div>
            </div>
            <div class="grid-item" id="item2" >
                <h5>Small Intestine</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/Small.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The small intestine is where most digestion and 
                            nutrient absorption occur. It is divided into three parts:
                            the duodenum, jejunum, and ileum.</p>
                    </div>
                    
                </div>
            </div>
            <div class="grid-item" id="item2" >
                <h5>Large Intestine (Colon)</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/intestine.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The large intestine absorbs water 
                            and salts from the material that has 
                            not been digested, forming and expelling solid waste (feces).</p>
                    </div>
                    
                </div>
            </div>
            <div class="grid-item" id="item2" >
                <h5>Kidneys</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/kidney.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The kidneys filter blood to remove waste
                             products and excess fluids, forming urine. 
                            They also regulate electrolyte balance and blood pressure.</p>
                    </div>
                    
                </div>
            </div>

            <div class="grid-item" id="item2" >
                <h5>Thyroid Gland</h5>
                <div class="human_containt">
                    <div >
                        <img  src="anatomy_image/Thyroid.jpg" alt="your doctor photo">
                    </div>
                    <div>
                        <p>The thyroid gland produces hormones that 
                            regulate metabolism, growth, and development.</p>
                    </div>
                    
                </div>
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