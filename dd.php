<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drug Dictionary</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 20px;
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
            padding-left: 40px;
            padding-top: 20px
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            overflow-y: auto; /* Make the r-container scrollable */
        }

        /* Card styles */
        .card-container {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            margin-top: 5px;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 150px; /* Six cards per row with gap */
            height: 200px;
            margin-bottom: 10px;
        }
        .card img {
            width: 150px;
            height: 100px;
        }
        .card-content {
            padding: 20px;
        }
        .card-content h3 {
            margin: 0;
            font-size: 1.2em;
            margin-bottom: 10px;
            text-align: center;
        }
        .card-content p {
            font-size: 0.9em;
            margin-bottom: 10px;
            text-align: center;
        }
        .card-content button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 8px 15px;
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
                    <img src="img/A.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>A</h3>
                        <a href="dd_a_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/B.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>B</h3>
                        <a href="dd_b_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/C.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>C</h3>
                        <a href="dd_c_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/D.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>D</h3>
                        <a href="dd_d_inside.php"><button>Study more</button></a>
                    </div>
                </div>
    
                <div class="card">
                    <img src="img/E.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>E</h3>
                        <a href="dd_e_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/F.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>F</h3>
                        <a href="dd_f_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/G.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>G</h3>
                        <a href="dd_g_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/H.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>H</h3>
                        <a href="dd_h_inside.php"><button>Study more</button></a>
                    </div>
                </div>
                
                <div class="card">
                    <img src="img/I.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>I</h3>
                        <a href="dd_i_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/J.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>J</h3>
                        <a href="dd_j_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/K.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>K</h3>
                        <a href="dd_k_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/L.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>L</h3>
                        <a href="dd_l_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/M.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>M</h3>
                        <a href="dd_m_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/N.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>N</h3>
                        <a href="dd_n_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/O.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>O</h3>
                        <a href="dd_o_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/P.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>P</h3>
                        <a href="dd_p_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Q.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Q</h3>
                        <a href="dd_q_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/R.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>R</h3>
                        <a href="dd_r_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/S.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>S</h3>
                        <a href="dd_s_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/T.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>T</h3>
                        <a href="dd_t_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/U.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>U</h3>
                        <a href="dd_u_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/V.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>V</h3>
                        <a href="dd_v_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/W.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>W</h3>
                        <a href="dd_w_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/X.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>X</h3>
                        <a href="dd_x_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Y.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Y</h3>
                        <a href="dd_y_inside.php"><button>Study more</button></a>
                    </div>
                </div>

                <div class="card">
                    <img src="img/Z.jpg" alt="Blood">
                    <div class="card-content">
                        <h3>Z</h3>
                        <a href="dd_z_inside.php"><button>Study more</button></a>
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
