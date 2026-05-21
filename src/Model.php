<?php 
namespace MVC;

class Model {

    protected $PDO = NULL;
    protected $sql = "";
    protected $sta = NULL;

    public function __construct() {

        try {

            $this->PDO = new \PDO(
                "mysql:host=".DBHOST.";dbname=".DBNAME.";charset=".DBCHARSET,
                DBUSER,
                DBPASS
            );

            $this->PDO->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        } catch (\PDOException $e) {
            die($e->getMessage());
        }
    }

    public function setQuery($sql) {
        $this->sql = $sql;
    }

    public function GetAll($params = []) {

        $this->sta = $this->PDO->prepare($this->sql);
        $this->sta->execute($params);

        return $this->sta->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function GetOne($params = []) {

        $this->sta = $this->PDO->prepare($this->sql);
        $this->sta->execute($params);

        return $this->sta->fetch(\PDO::FETCH_ASSOC);
    }

    public function Execute($params = []) {

        $this->sta = $this->PDO->prepare($this->sql);
        return $this->sta->execute($params);
    }

    public function __destruct() {
        $this->PDO = NULL;
        $this->sta = NULL;
    }
}
