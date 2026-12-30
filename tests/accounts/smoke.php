<?php
// CLI only. Requires a disposable database and server, never a shared store.
if (PHP_SAPI!=='cli' || getenv('OUTFIQUE_TEST')!=='isolated') exit;
require __DIR__.'/../../app/config/database.php';
if (db()->query('SELECT DATABASE()')->fetchColumn()!=='outfique_test') exit(2);
$client=curl_init();
curl_setopt_array($client,[CURLOPT_COOKIEFILE=>'',CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>6]);
function request($path,$data=null,$status=200,$contains='') {
    global $client,$csrf;
    curl_setopt($client,CURLOPT_URL,'http://127.0.0.1:38519/public/'.$path);
    if ($data!==null) curl_setopt($client,CURLOPT_POSTFIELDS,http_build_query($data+['csrf'=>$csrf ?? '']));
    else curl_setopt($client,CURLOPT_HTTPGET,true);
    $body=curl_exec($client);
    $code=curl_getinfo($client,CURLINFO_RESPONSE_CODE);
    if ($code!==$status || !str_contains($body,$contains)) {
        echo "FAIL $path $code expected $status $contains ".substr(strip_tags((string)$body),0,500);
        exit(1);
    }
    if (preg_match('/name="csrf" value="([^"]+)"/',$body,$match)) $csrf=$match[1];
    echo "PASS $path $code $contains\n";
}
function submit($action,$data=[]) {
    request('actions/accounts/index.php',['action'=>$action]+$data,303);
}
$login=['email'=>'test@example.com','password'=>'Sample-pass1'];
$fields=$login+['first_name'=>'Alex','last_name'=>'Test','confirm_password'=>$login['password']];
request('account/profile.php',null,303);
request('auth/register.php');
request('actions/accounts/index.php',['csrf'=>'wrong'],403);
submit('register',$fields+['role'=>'admin']);
request('auth/login.php',null,200,'Account created');
submit('register',$fields);
request('auth/register.php',null,200,'already registered');
submit('login',['password'=>'wrong']+$login);
request('auth/login.php',null,200,'Unable to sign in');
submit('login',$login);
request('account/profile.php',null,200,'Alex');
request('admin/index.php',null,403);
submit('profile',['first_name'=>'Updated']+$fields);
request('account/profile.php',null,200,'Updated');
$address=['id'=>0,'recipient_name'=>'Guest','street'=>'First','country'=>'Lebanon','city'=>'Beirut','phone'=>'12345678'];
submit('save',$address);
request('account/addresses.php',null,200,'Default');
submit('save',['street'=>'Second']+$address);
submit('default',['id'=>2]);
submit('save',['id'=>2,'street'=>'Third']+$address);
request('account/addresses.php',null,200,'Third');
submit('delete',['id'=>2]);
request('account/addresses.php',null,200,'Default');
submit('password',['current_password'=>$login['password'],'password'=>'Replacement1','confirm_password'=>'Replacement1']);
request('account/profile.php',null,200,'Password changed');
request('auth/logout.php',[],303);
request('auth/login.php');
submit('login',$login);
request('auth/login.php',null,200,'Unable to sign in');
$login['password']='Replacement1';
submit('login',$login);
request('account/profile.php',null,200,'Updated');
queryDb("UPDATE users SET status='blocked' WHERE id=1");
request('account/profile.php',null,303);
request('auth/login.php');
$second=['email'=>'another@example.com'];
submit('register',$second+$fields);
submit('login',$second+$fields);
request('account/addresses.php');
submit('delete',['id'=>1]);
request('account/addresses.php',null,200,'Address unavailable');
queryDb("UPDATE users SET role='admin' WHERE email='another@example.com'");
request('admin/index.php',null,200,'Administration');
request('auth/logout.php',[],303);
request('auth/login.php');
for ($i=0;$i<6;$i++) submit('login',['email'=>'limit@example.com','password'=>'incorrect']);
request('auth/login.php',null,200,'Too many attempts');
