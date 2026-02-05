<?php

function Menu($items) {

    ob_start();
?>


    <!-- <header data-bs-theme="dark">
        <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand"
                    href="/">CBEAW</a>
                <button class="navbar-toggler"
                    type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse"
                    aria-expanded="false" aria-label="Abrir menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav me-auto mb-2 mb-md-0">


                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page"
                                href="/">Home
                            </a>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Dropdown
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </li>


                    </ul>
                </div>
            </div>
        </nav>
    </header> -->


<?php
    echo "<ul>";
    foreach ($items as $item) {

        echo "<li>";
        if ($item['url']) {
            echo "<a href='{$item['url']}'>{$item['titulo']}</a>";
        } else {
            echo $item['titulo'];
        }

        if (!empty($item['children'])) {
            echo Menu($item['children']);
        }

        echo "</li>";
    }
    echo "</ul>";

    return ob_get_clean();
}
