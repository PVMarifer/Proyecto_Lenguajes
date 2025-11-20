
<?php
require_once "global.php";

class Conexion
{
    function __construct()
    {
        # code...
    }

    public static function conectar()
    {
        //conexion oracle

        //Aqui hace la conexion a la base de datos, las variables se encuentran en la clase global
        try {

            $cn = new PDO("oci:dbname=//GAMA:1521/orcl;charset=utf8", DB_USER_ORACLE, DB_PASSWORD_ORACLE);


            $cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $cn;
        } catch (PDOException $ex) {
            die($ex->getMessage());
        }
    }
}
