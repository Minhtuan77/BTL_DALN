<?php 
namespace MVC\Controllers\admins;
use MVC\Controller;
use MVC\Models\DanhGia;

    class DanhGiaController extends Controller{
        protected $danhgia;
        public function __construct(){
            $this->danhgia = new DanhGia();
        }

        public function AllDanhGia(){
            $title = "Quản lý đánh giá";
            $danhgia = $this->danhgia->listDanhGia();
            return $this->renderAdmin('danhgia/index', compact('danhgia','title'));
        }
        
        public function thongKe(){
            $title = "Thông kê đánh giá";
            $thongke = $this->danhgia->thongKeDanhGia();

            //  var_dump($thongke);
            return $this->renderAdmin('danhgia/thongke', compact('title','thongke'));
        }

        public function editDanhGia()
{
    $title = "Sửa đánh giá";

    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $danhgia = $this->danhgia->getDanhGiaBySanPham($id);

        return $this->renderAdmin('danhgia/edit', compact('title','danhgia'));
    }
}

        public function updateDanhGia()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $id = $_POST['id'];
        $diem_so = $_POST['diem_so'];
        $noi_dung = $_POST['noi_dung'];

        $this->danhgia->updateDanhGia($id, $diem_so, $noi_dung);

        header("Location: " . BASE_URL . "admin-thong-ke");
        exit;
    }
}

      
    }

?>