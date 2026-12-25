<?php if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require 'config/database.php';
$u=trim(readline('Username: '));$p=readline('Password (10+): ');
if($u===''||strlen($p)<10)exit("Invalid\n");
db()->prepare('INSERT INTO admins(name,username,password_hash) VALUES(?,?,?)')->execute([$u,$u,password_hash($p,PASSWORD_DEFAULT)]);echo "OK\n";
