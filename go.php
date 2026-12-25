<?php require 'includes/functions.php';
$p=q('SELECT p.*,m.whatsapp,m.website_url FROM products p JOIN merchants m ON m.id=p.merchant_id WHERE p.id=? AND p.status=1 AND p.availability=1 AND m.status=1',[(int)($_GET['id']??0)])->fetch();
if(!$p){http_response_code(404);exit('المنتج غير متاح');}
$url=$p['external_url']?:$p['website_url']; $wa=preg_replace('/\D/','',(string)$p['whatsapp']);
if(!$wa && !preg_match('#^https?://#i',(string)$url)){exit('لا يوجد رابط شراء لهذا المنتج');}
db()->beginTransaction();
q('INSERT INTO clicks(product_id,merchant_id,session_identifier) VALUES(?,?,?)',[$p['id'],$p['merchant_id'],hash('sha256',session_id())]);
$id=db()->lastInsertId(); $code=sprintf('LOQTA-%s-%06d',date('Y'),$id);
q('UPDATE clicks SET referral_code=? WHERE id=?',[$code,$id]);
q('INSERT INTO referrals(product_id,merchant_id,referral_code,click_id) VALUES(?,?,?,?)',[$p['id'],$p['merchant_id'],$code,$id]);
db()->commit();
if(!preg_match('#^https?://#i',(string)$p['external_url']) && $wa) $url="https://wa.me/$wa?text=".rawurlencode("مرحباً، أريد شراء {$p['name']}\nرمز الإحالة: $code\nوجدت المنتج عبر لُقطة");
header('Location: '.$url,true,302);
