<header id="header" class="header">
    <div class="top-left">
        <div class="navbar-header">
            <a class="navbar-brand" href="<?= BASE_URL ?>admin"></a>
            <a id="menuToggle" class="menutoggle">
                <i class="fa fa-bars"></i>
            </a>
        </div>
    </div>

    <div class="top-right">
        <div class="header-menu">

            <div class="header-left">
                <button class="search-trigger">
                    <i class="fa fa-search"></i>
                </button>

                <div class="form-inline">
                    <form class="search-form">
                        <input class="form-control mr-sm-2" type="text" placeholder="Search ...">
                        <button class="search-close">
                            <i class="fa fa-close"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="user-area dropdown float-right">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    <img class="user-avatar rounded-circle" 
                         src="<?= BASE_URL ?>public/images/admin.jpg" 
                         alt="Admin">
                </a>

                <div class="user-menu dropdown-menu">
                    <a class="nav-link" href="#">
                        <i class="fa fa-user"></i> Profile
                    </a>

                    <a class="nav-link" href="<?= BASE_URL ?>logout">
                        <i class="fa fa-power-off"></i> Logout
                    </a>
                </div>
            </div>

        </div>
    </div>
</header>