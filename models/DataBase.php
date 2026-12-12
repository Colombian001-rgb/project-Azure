<?php
    class DataBase{
        //#  Conexión Local
        //public static function connection(){
           // $hostname = "localhost";
           // $port = "3306";
           // $database = "db_inventory";
            //$username = "root";
            //$password = "";
			//$pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8",$username,$password);
			//$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			//return $pdo;
		//}

        // Conexión Remota
        public static function connection(){
            $hostname = "projectbase.mysql.database.azure.com";
            $port = "3306";
            $database = "db_inventory";
            $username = "adminProject";
            $password = "Project123";
            $options = array(
                PDO::MYSQL_ATTR_SSL_CA => 'assets/_docs_/DigiCertGlobalRootG2.crt.pem', // Ruta al certificado SSL
            );
            $pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8",$username,$password,$options);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        }
	}
?>