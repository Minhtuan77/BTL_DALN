<?php

namespace MVC;

class Controller {

    protected function render($view, $data = []) {

        extract($data);

        if (isset($_SESSION['trang_thai'])) {

            if ($_SESSION['trang_thai'] == 1) {
                include "./src/Views/".$view.".php";
                return;
            }

            if ($_SESSION['trang_thai'] == 2) {
                $view = "";
                include "./src/Views/admin/dashboard.php";
                return;
            }
        }

        include "./src/Views/".$view.".php";
    }

    protected function checkTai_khoan() {

        if (isset($_SESSION['tai_khoan']) && isset($_SESSION['trang_thai'])) {

            if ($_SESSION['trang_thai'] == 1) {
                return true;
            }

            if ($_SESSION['trang_thai'] == 2) {
                $this->render("admin/dashboard");
            }

            if ($_SESSION['trang_thai'] == 3) {
                return false;
            }
        }

        return false;
    }

    protected function renderAdmin($view = "thongke", $data = []) {

        $data['view'] = $view;
        extract($data);

        if (isset($_SESSION['tai_khoan']) && $_SESSION['trang_thai'] == 2) {
            include "./src/Views/admin/dashboard.php";
        } else {
            header("Location: " . BASE_URL);
        }
    }
}
