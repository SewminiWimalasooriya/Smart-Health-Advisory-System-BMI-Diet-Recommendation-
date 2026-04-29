<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplement Home</title>
    <link rel="stylesheet" href="styles.css">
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
            background-color: #fff;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make the r-container scrollable */
        }

        /* Card styles */
        .card-container {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: calc(24% - 24px); /* Four cards per row with gap */
            margin-bottom: 20px;
        }
        .card img {
            width: 100%;
            height: 250px;
        }
        .card-content {
            padding: 20px;
        }
        .card-content h3 {
            margin: 0;
            font-size: 1.2em;
            margin-bottom: 10px;
        }
        .card-content p {
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        .card-content button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }
        .card-content button:hover {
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
            <div class="card-container">
                <div class="card">
                    <img src="img/Amino acid.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Amino Acid</h3>
                        <p>Amino acids are organic compounds that serve as the building blocks of proteins. They contain an amino group, a carboxyl group, and a unique side chain. Twenty amino acids are essential for various biological functions in humans.</p>
                        <a href="supp_amino_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/bacteria.jpg" alt="Bones and Joints">
                    <div class="card-content">
                        <h3>Bacteria</h3>
                        <p>Bacteria are single-celled microorganisms that lack a nucleus. They come in various shapes and can be found in diverse environments. While some bacteria cause diseases, many are essential for processes like digestion and nutrient cycling.</p>
                        <a href="supp_bacteria_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Enzymes.jpg" alt="Image 3">
                    <div class="card-content">
                        <h3>Enzymes</h3>
                        <p>Enzymes are proteins that act as biological catalysts, speeding up chemical reactions in living organisms. They are highly specific, only facilitating particular reactions, and are crucial for processes like digestion, metabolism, and DNA replication.</p>
                        <a href="supp_enzymes_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Vitamins.jpg" alt="Image 4">
                    <div class="card-content">
                        <h3>Vitamins</h3>
                        <p>Vitamins are organic compounds essential for normal growth and metabolism. They are required in small quantities and must be obtained from the diet, as the body either cannot produce them or produces them in insufficient amounts.</p>
                        <a href="supp_vitamins_inside.php"><button>Study more</button></a>
                    </div>
                </div>
            
    
                <div class="card">
                    <img src="img/Proteins.jpg" alt="Image 5">
                    <div class="card-content">
                        <h3>Proteins</h3>
                        <p>Proteins are large molecules composed of amino acids linked together. They serve essential roles in the body, including structural support, enzyme catalysis, immune function, and cell signaling, crucial for overall health and function.</p>
                        <br>
                        <a href="supp_proteins_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Chemicals.jpg" alt="Image 6">
                    <div class="card-content">
                        <h3>Chemicals</h3>
                        <p>Chemicals are substances with specific compositions and properties. They can be elements or compounds, natural or synthetic. Chemicals play crucial roles in industries, medicine, and daily life, impacting everything from materials to biological processes.</p>
                        <a href="supp_chemicals_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Fatty acids.jpg" alt="Image 7">
                    <div class="card-content">
                        <h3>Fatty Acid</h3>
                        <p>Fatty acids are long hydrocarbon chains with a carboxyl group at one end. They are key components of lipids and are important for energy storage, cell membrane structure, and signaling. They can be saturated or unsaturated based on their chemical bonds.</p>
                        <a href="supp_fa_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                
                <div class="card">
                    <img src="img/Supplement.jpg" alt="Image 8">
                    <div class="card-content">
                        <h3>Supplements</h3>
                        <p>Supplements are products taken to enhance the diet, providing nutrients like vitamins, minerals, amino acids, or herbs. They aim to improve health, fill nutritional gaps, or support specific bodily functions. Supplements come in various forms, such as pills, powders, and liquids.</p>
                        <a href="supp_supp_inside.php"><button>Study more</button></a>
                    </div>
                </div>
            </div>
        
        </div>
    </div>
    <script>
        document.querySelector('.edit-profile-pic button')?.addEventListener('click', function() {
            document.querySelector('input[type="file"]').click();
        });
    </script>
</body>
</html>
