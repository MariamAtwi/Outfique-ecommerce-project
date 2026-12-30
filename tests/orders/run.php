<?php
namespace Orders;
if (PHP_SAPI!=='cli') exit;
require __DIR__.'/../../app/modules/orders/bootstrap.php';

function check(bool $ok,string $label): void {
    if (!$ok) throw new \RuntimeException($label);
    echo "PASS $label\n";
}
function denied(callable $work,string $label): void {
    try { $work(); } catch (\DomainException) { check(true,$label); return; }
    check(false,$label);
}
function stock(): int {
    return query('SELECT stock FROM product_variants WHERE id=1')->fetchColumn();
}

$name='outfique_orders_test_'.bin2hex(random_bytes(4));
echo "$name\n";
db()->exec("CREATE DATABASE $name CHARACTER SET utf8mb4");
db()->exec("USE $name");
check(query('SELECT DATABASE()')->fetchColumn()===$name,'isolated database');
foreach ([
    'users'=>'role VARCHAR(30)',
    'addresses'=>'user_id INT UNSIGNED,full_name VARCHAR(150),phone VARCHAR(30),city VARCHAR(100),shipping_address TEXT',
    'sizes'=>'name VARCHAR(50)',
    'colors'=>'name VARCHAR(50)',
    'products'=>'name VARCHAR(255),price DECIMAL(10,2),active BOOLEAN',
    'product_images'=>'product_id INT UNSIGNED,path VARCHAR(512)',
    'product_variants'=>'product_id INT UNSIGNED,size_id INT UNSIGNED,color_id INT UNSIGNED,stock INT UNSIGNED',
    'coupons'=>'code VARCHAR(40) UNIQUE,active BOOLEAN,expires_at DATETIME,usage_limit INT,used_count INT,min_subtotal DECIMAL(10,2),kind VARCHAR(12),amount DECIMAL(10,2)'
] as $table=>$columns) db()->exec("CREATE TABLE $table (id INT UNSIGNED PRIMARY KEY,$columns) ENGINE=InnoDB");
check(query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE()
 AND table_name IN ('users','coupons','product_variants') AND column_name='id' AND column_type='int unsigned'")->fetchColumn()==3,'foreign keys');
db()->exec(file_get_contents(__DIR__.'/../../database/schema/05_create_orders.sql'));
db()->exec("INSERT INTO users VALUES(1,'customer'),(2,'customer'),(3,'admin');
 INSERT INTO addresses VALUES(1,1,'Test Buyer','12345678','Beirut','Main Street');
 INSERT INTO sizes VALUES(1,'M');
 INSERT INTO colors VALUES(1,'Ivory');
 INSERT INTO products VALUES(1,'Linen shirt',19.95,1);
 INSERT INTO product_variants VALUES(1,1,1,1,6),(2,1,1,1,0);
 INSERT INTO coupons VALUES(1,'SAVE',1,NULL,1,0,10,'percent',10),(2,'OLD',1,'2001-01-01',NULL,0,0,'fixed',5)");
$_SESSION=['user_id'=>1];
$_SERVER['REQUEST_METHOD']='POST';
denied(fn()=>verifyPost(),'missing CSRF');
denied(fn()=>actor(true),'admin guard');
denied(fn()=>CartService::item(3,1),'missing variant');
denied(fn()=>CartService::item(2,1),'sold out');
$line=['variant_id'=>1,'quantity'=>1];
CartService::change('add',$line);
CartService::change('add',$line);
check($_SESSION['bag'][1]===2,'merge');
denied(fn()=>CartService::change('add',['quantity'=>5]+$line),'stock limit');
CartService::change('remove',$line);
check(!CartService::items(),'remove and empty');
CartService::change('add',$line);
CartService::change('update',['quantity'=>3]+$line);
denied(fn()=>CartService::change('coupon',['code'=>'OLD']),'expired');
denied(fn()=>CartService::change('coupon',['code'=>'BAD']),'unknown coupon');
CartService::change('coupon',['code'=>'SAVE']);
$items=CartService::items();
$q=PricingService::quote($items,'SAVE');
check($q['total']===5886,'updated quantity and rounded discount');
denied(fn()=>CheckoutService::delivery([],1),'required fields');
denied(fn()=>CheckoutService::delivery(['address_id'=>'1'],2),'address ownership');
$form=['checkout_key'=>CheckoutService::review($items,$q),'address_id'=>'1'];
db()->exec("CREATE TRIGGER reject_history BEFORE INSERT ON order_status_history FOR EACH ROW
 BEGIN IF @reject=1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='test failure'; END IF; END");
db()->exec('SET @reject=1');
try { CheckoutService::place($form); check(false,'expected failure'); }
catch (\PDOException $e) { check($e->getCode()==='45000' && stock()===6 && !empty($_SESSION['bag'])
    && !query('SELECT COUNT(*) FROM orders')->fetchColumn(),'rollback'); }
db()->exec('SET @reject=0');
$id=CheckoutService::place($form);
check(stock()===3 && !CartService::items() && OrderService::details($id,false)['order']['total']==='58.86','checkout');
denied(fn()=>CheckoutService::place($form),'duplicate');
denied(fn()=>PricingService::quote($items,'SAVE'),'usage limit');
$_SESSION['user_id']=2;
denied(fn()=>OrderService::details($id,false),'ownership');
denied(fn()=>OrderStatusService::change($id,'cancelled',false),'foreign cancellation');
$_SESSION['user_id']=1;
OrderStatusService::change($id,'cancelled',false);
denied(fn()=>OrderStatusService::change($id,'cancelled',false),'repeat cancellation');
check(stock()===6 && count(OrderModel::listing(1,false,'','',1))===1,'restoration and history');
CartService::change('add',$line);
$form['checkout_key']=CheckoutService::review(CartService::items(),PricingService::quote(CartService::items(),''));
$id=CheckoutService::place($form);
$_SESSION['user_id']=3;
denied(fn()=>OrderStatusService::change($id,'delivered',true),'invalid transition');
foreach (['confirmed','processing','shipped','delivered'] as $next) OrderStatusService::change($id,$next,true);
$data=OrderService::details($id,true);
check(count($data['history'])===5 && $data['order']['payment_status']==='paid'
    && count(OrderModel::listing(3,true,'Buyer','delivered',1))===1,'delivery, tracking and search');

require __DIR__.'/../../app/modules/orders/views.php';
require_once __DIR__.'/../../app/modules/orders/listing.php';
require_once __DIR__.'/../../app/modules/orders/details.php';
$_SESSION['user_id']=2;
$_GET=['id'=>$id];
denied(fn()=>renderOrderListing(admin: true), 'customer denied admin listing');
denied(fn()=>renderOrderDetails(admin: true), 'customer denied admin details');
denied(fn()=>renderOrderDetails(admin: false, success: true), 'foreign confirmation denied');
$_SERVER['SCRIPT_NAME']='/cart/index.php';
check(basePath()==='', 'document root path');
$_SERVER['SCRIPT_NAME']='/Outfique-ecommerce-project/public/cart/index.php';
check(basePath()==='/Outfique-ecommerce-project/public', 'WAMP subdirectory path');
$_SERVER['SCRIPT_NAME']='/public/cart/index.php';
check(basePath()==='/public', 'public path');
$_SESSION['orders_token']=bin2hex(random_bytes(32));
CartService::change('add',$line);
$_GET=['id'=>$id,'product_id'=>1];
query("UPDATE products SET name='<script>alert(1)</script>'");
$css=file_get_contents(__DIR__.'/../../public/assets/css/orders.css');
$css=substr($css,strpos($css,'.orders'));
$frames='';
foreach (['cart/index','checkout/index','checkout/success','account/orders/index',
          'account/orders/details','admin/orders/index','admin/orders/details'] as $path) {
    $_SESSION['user_id']=str_starts_with($path,'admin') ? 3 : 1;
    ob_start();
    (static function ($path) { require __DIR__."/../../public/$path.php"; })($path);
    $html=ob_get_clean();
    check(str_contains($html,'</html>') && !str_contains($html,'<script>alert'),"render $path");
    $html=preg_replace('~<link .*?>|<script .*?</script>~','',$html);
    $html=str_replace('</head>',"<style>$css</style></head>",$html);
    foreach ([320,768,1280] as $width) {
        $frames.='<iframe title="'.$path.'-'.$width.'" width="'.$width.'" height="900" srcdoc="'.e($html).'"></iframe>';
    }
}
$report=sys_get_temp_dir()."/$name.html";
file_put_contents($report,'<!doctype html><body>'.$frames.'<script>
window.onload=()=>{
 const failed=Array.from(document.querySelectorAll("iframe")).filter(frame=>{
   const doc=frame.contentDocument.documentElement;
   return doc.scrollWidth>doc.clientWidth;
 });
 document.body.textContent=failed.length?failed.map(frame=>frame.title).join(","):"PASS 21 viewport checks";
};
</script>');
echo "$report\n";
