<?php 
   $db = new PDO('mysql:host=sql5.freesqldatabase.com;dbname=sql5804283', 'sql5804283', 'LGpa5Bm3a1');
   $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
?>
