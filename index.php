<?php require 'includes/functions.php';
$w=['p.status=1','m.status=1'];$a=[];
if($s=trim((string)($_GET['q']??''))){$w[]='(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ? OR m.name LIKE ? OR c.name LIKE ?)';array_push($a,...array_fill(0,5,"%$s%"));}
foreach(['category'=>'p.category_id=?','merchant'=>'p.merchant_id=?','min'=>'p.price>=?','max'=>'p.price<=?'] as $k=>$c) if(is_numeric($_GET[$k]??null)){$w[]=$c;$a[]=$_GET[$k];}
$order=['low'=>'p.price','high'=>'p.price DESC'][$_GET['sort']??'']??'p.id DESC';
$page=max(1,(int)($_GET['page']??1));
$rows=q('SELECT p.*,m.name merchant,c.name category FROM products p JOIN merchants m ON m.id=p.merchant_id JOIN categories c ON c.id=p.category_id WHERE '.implode(' AND ',$w)." ORDER BY $order LIMIT 13 OFFSET ".(($page-1)*12),$a)->fetchAll();
head('المنتجات'); ?>
<h1 class="h3"><?=e(setting('slogan'))?></h1>
<div class="d-flex flex-wrap gap-2 my-3"><?php foreach(q('SELECT * FROM categories WHERE status=1') as $c):?><a class="btn btn-sm btn-outline-primary" href="?category=<?=$c['id']?>"><?=e($c['name'])?></a><?php endforeach?></div>
<form class="row g-2 mb-3"><?php foreach(['q','category','merchant'] as $k):?><input type="hidden" name="<?=$k?>" value="<?=e($_GET[$k]??'')?>"><?php endforeach?>
<div class="col"><input class="form-control" type="number" name="min" placeholder="أقل سعر"></div><div class="col"><input class="form-control" type="number" name="max" placeholder="أعلى سعر"></div>
<div class="col"><select class="form-select" name="sort"><option value="">الأحدث</option><option value="low">الأرخص</option><option value="high">الأغلى</option></select></div><div class="col-auto"><button class="btn btn-primary">تطبيق</button></div></form>
<div class="row g-3"><?php foreach(array_slice($rows,0,12) as $p):?><div class="col-6 col-lg-3"><a class="item" href="<?=BASE?>/product/<?=e($p['slug'])?>"><h2 class="h6"><?=e($p['name'])?></h2><div class="price"><?=money($p['price'])?></div><small><?=e($p['merchant'].' | '.$p['category'])?><br><?=$p['availability']?'متوفر':'غير متوفر'?></small></a></div><?php endforeach?></div>
<?php if(!$rows) echo '<p>لا توجد نتائج. جرّب كلمة أخرى.</p>';
if(count($rows)>12) echo '<a class="btn btn-light mt-3" href="?'.e(http_build_query(['page'=>$page+1]+$_GET)).'">الصفحة التالية</a>';
foot();
