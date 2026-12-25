<?php require 'includes/functions.php';
$p=q('SELECT p.*,m.name merchant FROM products p JOIN merchants m ON m.id=p.merchant_id WHERE p.slug=? AND p.status=1 AND m.status=1',[$_GET['slug']??''])->fetch();
if(!$p){http_response_code(404);head('غير موجود');echo '<p>المنتج غير موجود.</p>';foot();exit;}
head($p['name'],mb_substr($p['description'],0,150)); ?>
<div class="item"><h1 class="h3"><?=e($p['name'])?></h1><div class="price"><?=money($p['price'])?></div><p>التاجر: <?=e($p['merchant'])?><br>آخر تحديث: <?=e($p['updated_at'])?></p><p><?=nl2br(e($p['description']))?></p><p><?=nl2br(e($p['specifications']))?></p>
<?php if($p['availability']):?><a class="btn btn-success btn-lg" rel="sponsored nofollow" href="<?=BASE?>/go.php?id=<?=$p['id']?>">اشترِ من التاجر</a><?php else:?><b>غير متوفر حالياً</b><?php endif?>
<p class="mt-3 small">ستكمل الشراء مع التاجر مباشرة.</p></div>
<?php foot();
