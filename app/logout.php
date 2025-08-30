<?
              session_start();
              $ruta_logout = substr($_SESSION['base_url1'], 0, strlen($_SESSION['base_url1']) -1);
              session_destroy();
              header("Location:".$ruta_logout);
              exit;
?>