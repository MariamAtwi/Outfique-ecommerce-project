<?php
namespace Orders;
if (PHP_SAPI!=='cli') exit;
require __DIR__.'/../../app/modules/orders/bootstrap.php';

restore_exception_handler();
function check(bool $ok,string $label): void {
    if (!$ok) throw new \RuntimeException($label);
    echo "PASS $label\n";
}
function denied(callable $work,string $label): void {
    try { $work(); } catch (\DomainException) { check(true,$label); return; }
    check(false,$label);
}
function stock(): int {
    return query('SELECT stock_quantity FROM product_variants WHERE id=1')->fetchColumn();
}

$name='outfique_orders_test_'.bin2hex(random_bytes(4));
echo "$name\n";
db()->exec("CREATE DATABASE $name CHARACTER SET utf8mb4");
db()->exec("USE $name");
check(query('SELECT DATABASE()')->fetchColumn()===$name,'isolated database');
$root=__DIR__.'/../../database';
function importSql(string $file): void {
    $sql=preg_replace('/^USE clothing_store_db;\s*/im','',preg_replace('/^--.*$/m','',file_get_contents($file)));
    if (preg_match('/\bUSE\s|\bDATABASE\b/i',$sql)) throw new \RuntimeException('Unexpected database selection');
    if (trim($sql)!=='') db()->exec($sql);
}
foreach (glob("$root/schema/0[2-7]*.sql") as $file) {
    importSql($file);
}
$password=password_hash(bin2hex(random_bytes(24)),PASSWORD_DEFAULT);
foreach (['customer','customer','admin'] as $i=>$role) {
    query("INSERT INTO users(first_name,last_name,email,password,role) VALUES('Test','Buyer',?,?,?)",
        ["buyer$i@example.test",$password,$role]);
}
db()->exec("INSERT INTO addresses(user_id,recipient_name,phone,country,city,street,building)
 VALUES(1,'Test Buyer','12345678','Lebanon','Beirut','Main Street','A');
 INSERT INTO sizes(name) VALUES('Test M'),('Test L');
 INSERT INTO colors(name,hex_code) VALUES('Test Ivory','#FFFFFF');
 INSERT INTO categories(name,slug) VALUES('Test','test');
 INSERT INTO products(category_id,name,slug,description,base_price,sale_price)
 VALUES(1,'Linen shirt','test-shirt','Test',25,19.95);
 INSERT INTO product_variants(product_id,size_id,color_id,sku,stock_quantity) VALUES(1,1,1,'T1',6),(1,2,1,'T2',0);
 INSERT INTO coupons(code,is_active,starts_at,expires_at,max_uses,minimum_order,discount_type,discount_value)
 VALUES('SAVE',1,NOW()-INTERVAL 1 DAY,NOW()+INTERVAL 1 DAY,1,10,'percentage',10),
 ('OLD',1,'2000-01-01','2001-01-01',NULL,0,'fixed',5),
 ('FIX',1,NOW()-INTERVAL 1 DAY,NOW()+INTERVAL 1 DAY,NULL,0,'fixed',5),
 ('LATER',1,NOW()+INTERVAL 1 DAY,NOW()+INTERVAL 2 DAY,NULL,0,'fixed',5),
 ('OFF',0,NOW()-INTERVAL 1 DAY,NOW()+INTERVAL 1 DAY,NULL,0,'fixed',5)");
denied(fn()=>CouponValidator::apply('LATER',2000,false),'future coupon');
denied(fn()=>CouponValidator::apply('OFF',2000,false),'disabled coupon');
denied(fn()=>CouponValidator::apply('SAVE',999,false),'minimum order');
query("UPDATE categories SET is_active=0 WHERE id=1");
denied(fn()=>CartService::item(1,1),'disabled category');
query("UPDATE categories SET is_active=1 WHERE id=1");
check(PricingService::quote([['subtotal'=>10500]],'FIX')['shipping']===500,'shipping at discounted $100');
check(PricingService::quote([['subtotal'=>10501]],'FIX')['shipping']===0,'free over discounted $100');
require_once __DIR__.'/../../app/modules/catalog/services/CatalogService.php';
query('UPDATE colors SET is_active=0 WHERE id=1');
check(!\CatalogService::getProductVariants(1),'hidden catalog color');
query('UPDATE colors SET is_active=1 WHERE id=1');
query('UPDATE sizes SET is_active=0 WHERE id=1');
check(count(\CatalogService::getProductVariants(1))===1,'hidden catalog size');
query('UPDATE sizes SET is_active=1 WHERE id=1');
check(CouponValidator::apply('FIX',400,false)===[3,400],'fixed discount capped');
check(CheckoutService::addresses(1)[0]['shipping_address']==='Main Street, A, Lebanon','structured address');
query("UPDATE users SET status='blocked' WHERE id=2");
$_SESSION=['user_id'=>2];
denied(fn()=>actor(),'blocked account');
query("UPDATE users SET status='active' WHERE id=2");
query('UPDATE product_variants SET is_active=0 WHERE id=1');
denied(fn()=>CartService::item(1,1),'disabled variant');
query('UPDATE product_variants SET is_active=1 WHERE id=1');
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
$form=['checkout_key'=>CheckoutService::review($items,$q),'address_id'=>'1','payment'=>'cash_on_delivery'];
$testKey=$form['checkout_key'];
$card=['payment'=>'card']+$form;
denied(fn()=>CheckoutService::place(['payment'=>'wire']+$form),'unsupported method');
denied(fn()=>CheckoutService::place($card),'missing simulation');
denied(fn()=>CheckoutService::place(['simulation'=>'paid']+$card),'forged paid result');
$tests=CheckoutService::simulation($testKey);
denied(fn()=>CheckoutService::place(['simulation'=>$tests['visa']]+$form),'cash cannot include card result');
denied(fn()=>CheckoutService::place(['simulation'=>'approved']+$card),'reject arbitrary token');
$tests=CheckoutService::simulation('different checkout');
denied(fn()=>CheckoutService::place(['simulation'=>$tests['visa']]+$card),'wrong checkout binding');
$tests=CheckoutService::simulation($testKey);
$_SESSION['card_simulation']['expires']=time()-1;
denied(fn()=>CheckoutService::place(['simulation'=>$tests['visa']]+$card),'expired simulation');
$tests=CheckoutService::simulation($testKey);
$_SESSION['card_simulation']['user']=2;
denied(fn()=>CheckoutService::place(['simulation'=>$tests['visa']]+$card),'wrong buyer binding');
$tests=CheckoutService::simulation($testKey);
denied(fn()=>CheckoutService::place(['simulation'=>$tests['decline']]+$card),'declined simulation');
denied(fn()=>CheckoutService::place(['simulation'=>$tests['visa']]+$card),'consumed simulation');
check(stock()===6 && !query('SELECT COUNT(*) FROM orders')->fetchColumn()
    && $_SESSION['bag'][1]===3 && $_SESSION['coupon']==='SAVE','failed payment leaves checkout intact');
db()->exec("CREATE TRIGGER reject_history BEFORE INSERT ON order_status_history FOR EACH ROW
 BEGIN IF @reject=1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='test failure'; END IF; END");
db()->exec('SET @reject=1');
try { CheckoutService::place($form); check(false,'expected failure'); }
catch (\PDOException $e) { check($e->getCode()==='45000' && stock()===6 && !empty($_SESSION['bag'])
    && !query('SELECT COUNT(*) FROM orders')->fetchColumn(),'rollback'); }
db()->exec('SET @reject=0');
$id=CheckoutService::place($form);
$cash=OrderService::details($id,false)['order'];
check($cash['payment_method']==='cash_on_delivery' && $cash['payment_status']==='unpaid','COD starts unpaid');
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
query("UPDATE products SET name='<script>alert(1)</script>' WHERE id=1");
foreach (['cart/index','checkout/index','checkout/success','account/orders/index',
          'account/orders/details','admin/orders/index','admin/orders/details'] as $path) {
    $_SESSION['user_id']=str_starts_with($path,'admin') ? 3 : 1;
    ob_start();
    (static function ($path) { require __DIR__."/../../public/$path.php"; })($path);
    $html=ob_get_clean();
    check(str_contains($html,'</html>') && !str_contains($html,'<script>alert'),"render $path");
    if ($path==='checkout/index') {
        $version=hash_file('sha256',__DIR__.'/../../public/assets/js/cart.js');
        check(str_contains($html,'/assets/js/cart.js?v='.$version.'"'),
            'checkout script URL changes with card JavaScript to prevent stale Visa initialization');
    }
    check(str_contains($html,'/assets/css/orders.css') && str_contains($html,'/assets/js/cart.js')
        && str_contains($html,str_starts_with($path,'admin')?'admin-sidebar':'site-header'),"shared layout $path");
}
foreach (['cancel','deliver'] as $flow) {
    $_SESSION['user_id']=1;
    CartService::change('clear',[]);
    CartService::change('add',$line);
    $initial=stock();
    $items=CartService::items();
    $key=CheckoutService::review($items,PricingService::quote($items,''));
    $tokens=CheckoutService::simulation($key);
    check(array_keys($tokens)===['visa','decline'],"Visa only ($flow)");
    $input=['payment'=>'card','checkout_key'=>$key,'simulation'=>$tokens['visa'],'address_id'=>'1'];
    $cardId=CheckoutService::place($input);
    $paid=OrderService::details($cardId,false)['order'];
    check($paid['payment_method']==='card' && $paid['payment_status']==='paid'
        && stock()===$initial-1 && !CartService::items(),"paid Visa ($flow) checkout");
    denied(fn()=>CheckoutService::place($input),"duplicate Visa ($flow)");
    $_GET=['id'=>$cardId];
    foreach ([[false,true],[false,false],[true,false]] as [$admin,$success]) {
        $_SESSION['user_id']=$admin?3:1;
        ob_start();
        renderOrderDetails($admin,$success);
        $html=ob_get_clean();
        check(str_contains($html,'Credit/Debit Card (simulated)') && str_contains($html,'Paid'),
            "Visa ($flow) payment on ".($admin?'admin details':($success?'confirmation':'customer details')));
    }
    if ($flow==='cancel') {
        $_SESSION['user_id']=1;
        OrderStatusService::change($cardId,'cancelled',false);
        check(stock()===$initial && OrderService::details($cardId,false)['order']['payment_status']==='paid',
            'cancellation restores stock and preserves original simulated payment');
    } else {
        foreach (['confirmed','processing','shipped','delivered'] as $next) {
            OrderStatusService::change($cardId,$next,true);
            check(OrderService::details($cardId,true)['order']['payment_status']==='paid',"paid through $next");
        }
    }
}
foreach (glob("$root/seeds/*.sql") as $file) importSql($file);
$variant=query("SELECT v.id FROM product_variants v JOIN products p ON p.id=v.product_id
 WHERE p.slug='the-column-trouser' AND v.stock_quantity>0 LIMIT 1")->fetchColumn();
check($variant && CartService::item($variant,1)['unit_price']===9900,'shared catalog seeds and sale price');