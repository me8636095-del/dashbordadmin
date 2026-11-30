<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashbord Premium - Fournil D'or</title>
<link rel="stylesheet" href="style.css">

<!-- FONT -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- ICONS -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<!-- CHART JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">

        <img src="Adobe Express - file.png">

        <h2>Fournil D'or</h2>

    </div>

    <ul class="menu">

        <li>
            <a href="#" class="active">
                <i class="fa-solid fa-chart-line"></i>
                Dashbord
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-bread-slice"></i>
                Produits
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-cart-shopping"></i>
                Commandes
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-calendar"></i>
                Réservations
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-star"></i>
                Avis
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-gear"></i>
                Paramètres
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
            placeholder="Rechercher...">

        </div>

        <div class="profile">

            <i class="fa-solid fa-bell"></i>

            <img src="Screenshot_20260507-073452.jpg">

        </div>

    </div>

    <!-- DASHBOARD -->

    <div class="dashbord">

        <!-- LEFT -->

        <div class="left-side">

            <!-- CARDS -->

            <div class="cards">

                <div class="card">

                    <div class="card-top">

                        <div>

                            <h3>Produits</h3>

                            <p>120</p>

                        </div>

                        <i class="fa-solid fa-bread-slice"></i>

                    </div>

                </div>

                <div class="card">

                    <div class="card-top">

                        <div>

                            <h3>Commandes</h3>

                            <p>85</p>

                        </div>

                        <i class="fa-solid fa-cart-shopping"></i>

                    </div>

                </div>

                <div class="card">

                    <div class="card-top">

                        <div>

                            <h3>Réservations</h3>

                            <p>34</p>

                        </div>

                        <i class="fa-solid fa-calendar"></i>

                    </div>

                </div>

                <div class="card">

                    <div class="card-top">

                        <div>

                            <h3>Revenus</h3>

                            <p>950k</p>

                        </div>

                        <i class="fa-solid fa-sack-dollar"></i>

                    </div>

                </div>

            </div>

            <!-- CHART -->

            <div class="chart-box">

                <h2>
                    Statistiques des ventes
                </h2>

                <canvas id="salesChart"></canvas>

            </div>

            <!-- TABLE -->

            <div class="table-box">

                <h2>
                    Derniers produits
                </h2>

                <table>

                    <thead>

                        <tr>

                            <th>Image</th>
                            <th>Produit</th>
                            <th>Prix</th>
                            <th>Statut</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff">
                            </td>

                            <td>Pain au levain</td>

                            <td>2500 FCFA</td>

                            <td>
                                <span class="status">
                                    Disponible
                                </span>
                            </td>

                        </tr>

                        <tr>

                            <td>
                                <img src="https://images.unsplash.com/photo-1512058564366-18510be2db19">
                            </td>

                            <td>Croissant</td>

                            <td>1500 FCFA</td>

                            <td>
                                <span class="status">
                                    Disponible
                                </span>
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="right-side">

            <!-- PROFILE -->

            <div class="profile-box">

                <div class="profile-header">

                    <img src="IMG-20251220-WA0041~2.jpg">

                    <div class="profile-info">

                        <h3>Marie Ettien</h3>

                        <p>Administratrice</p>

                    </div>

                </div>

                <div class="info-list">

                    <div class="info-item">

                        <i class="fa-solid fa-envelope"></i>

                        <span>
                            contact@fournildor.com
                        </span>

                    </div>

                    <div class="info-item">

                        <i class="fa-solid fa-phone"></i>

                        <span>
                            +225 0141054812
                        </span>

                    </div>

                    <div class="info-item">

                        <i class="fa-solid fa-location-dot"></i>

                        <span>
                        yamoussoukro, Côte d'Ivoire
                        </span>

                    </div>

                </div>

            </div>

            <!-- FORM -->

            <div class="form-box">

                <h2>
                    Ajouter un produit
                </h2>

                <form>

                    <input
                    type="text"
                    placeholder="Nom produit">

                    <input
                    type="number"
                    placeholder="Prix">

                    <input
                    type="text"
                    placeholder="Lien image">

                    <select>

                        <option>
                            Pains
                        </option>

                        <option>
                            Viennoiseries
                        </option>

                        <option>
                            Pâtisseries
                        </option>

                    </select>

                    <textarea
                    placeholder="Description">
                    </textarea>

                    <button>

                        Ajouter Produit

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- CHART -->

<script>

const ctx =
document.getElementById('salesChart');

new Chart(ctx, {

    type:'line',

    data:{

        labels:[
            'Lun',
            'Mar',
            'Mer',
            'Jeu',
            'Ven',
            'Sam',
            'Dim'
        ],

        datasets:[{

            label:'Ventes',

            data:[
                12,
                19,
                8,
                15,
                22,
                30,
                25
            ],

            borderWidth:3,

            tension:0.4

        }]

    },

    options:{

        responsive:true

    }

});

</script>

</body>
</html>