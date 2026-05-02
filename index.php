<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);
$pdo = new PDO("sqlite:./db/database.db");
require_once './db/constants.php';

if($pageactive == false) {
    header('HTTP/1.0 404 Forbidden');
    die();
}

$botwatchpath = 'https://beta.botwall.co/api?';
$api = "7e824bfc-3d77-4a9d-8979-c1a509ca4cdd";

$user_agent = $_SERVER['HTTP_USER_AGENT'];
$user_os        = getOS();
$user_browser   = getBrowser();

$ip = get_ip();

$uri = [
    'api' => $api,
    'ip' => $ip,
    'ua' => $user_agent
];

$url = $botwatchpath . http_build_query($uri);


function get_ip() {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if(getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if(getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if(getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if(getenv('HTTP_FORWARDED'))
       $ipaddress = getenv('HTTP_FORWARDED');
    else if(getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}


function file_get_contents_curl($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_AUTOREFERER, true);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $data = curl_exec($ch);
    curl_close($ch);
    return $data;
}

$result = json_decode(file_get_contents_curl($url), true);

if($result['status'] == 'failed') {
    echo '<pre>';
    echo 'ERROR WITH ANTIBOT, PLEASE CHECK API AND CONTACT ADMIN - RESPONSE :';
    echo '<br>';
    print_r($result);
    echo '</pre>';
    die();
}

$whitelist_array = explode(",",$ipwhitelist);

if (in_array($ip, $whitelist_array)) {
    $_SESSION['blacklisted'] = 'nope';
    $uid = $_SESSION['uid'] = uniqid();
    realVisitor();
    addUser($uid);

    if($cloudflareswitch){
        header("Location: ./portal/cloudflare.php");
    } else{
        header("Location: ./portal/");
    }
    die();
}

if($result['blacklisted'] == false) {
    $_SESSION['blacklisted'] = 'nope';
    $uid = $_SESSION['uid'] = uniqid();
    realVisitor();
    addUser($uid);

    if($cloudflareswitch){
        header("Location: ./portal/cloudflare.php");
    } else{
        header("Location: ./portal/");
    }
    die();
} elseif($result['blacklisted'] == true) {
    $_SESSION['blacklisted'] = 'yep';
    bots();
    header('HTTP/1.0 404 Forbidden');
    die();
}

function addUser($uid) {
    global $pdo, $user_browser, $user_agent, $user_os, $ip;
    $query = "INSERT INTO logs (uid, ip, ua, os, browser, time) VALUES (?,?,?,?,?,?)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$uid, $ip, $user_agent, $user_os, $user_browser, time()]);
}

function realVisitor() {
    $file = './db/visitors.txt';
    $currentContent = file_get_contents($file);
    if(!is_numeric($currentContent)) {
        $currentContent = 0;
    }
    $newContent = 1 + $currentContent;
    file_put_contents($file, $newContent);
}
function bots() {
    $file = './db/bots.txt';
    $currentContent = file_get_contents($file);
    if(!is_numeric($currentContent)) {
        $currentContent = 0;
    }
    $newContent = 1 + $currentContent;
    file_put_contents($file, $newContent);
}

function getOS() {

    global $user_agent;

    $os_platform  = "Unknown OS Platform";

    $os_array     = array(
                          '/windows nt 10/i'      =>  'Windows 10',
                          '/windows nt 6.3/i'     =>  'Windows 8.1',
                          '/windows nt 6.2/i'     =>  'Windows 8',
                          '/windows nt 6.1/i'     =>  'Windows 7',
                          '/windows nt 6.0/i'     =>  'Windows Vista',
                          '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                          '/windows nt 5.1/i'     =>  'Windows XP',
                          '/windows xp/i'         =>  'Windows XP',
                          '/windows nt 5.0/i'     =>  'Windows 2000',
                          '/windows me/i'         =>  'Windows ME',
                          '/win98/i'              =>  'Windows 98',
                          '/win95/i'              =>  'Windows 95',
                          '/win16/i'              =>  'Windows 3.11',
                          '/macintosh|mac os x/i' =>  'Mac OS X',
                          '/mac_powerpc/i'        =>  'Mac OS 9',
                          '/linux/i'              =>  'Linux',
                          '/ubuntu/i'             =>  'Ubuntu',
                          '/iphone/i'             =>  'iPhone',
                          '/ipod/i'               =>  'iPod',
                          '/ipad/i'               =>  'iPad',
                          '/android/i'            =>  'Android',
                          '/blackberry/i'         =>  'BlackBerry',
                          '/webos/i'              =>  'Mobile'
                    );

    foreach ($os_array as $regex => $value)
        if (preg_match($regex, $user_agent))
            $os_platform = $value;

    return $os_platform;
}

function getBrowser() {

    global $user_agent;

    $browser        = "Unknown Browser";

    $browser_array = array(
                            '/msie/i'      => 'Internet Explorer',
                            '/firefox/i'   => 'Firefox',
                            '/safari/i'    => 'Safari',
                            '/chrome/i'    => 'Chrome',
                            '/edge/i'      => 'Edge',
                            '/opera/i'     => 'Opera',
                            '/netscape/i'  => 'Netscape',
                            '/maxthon/i'   => 'Maxthon',
                            '/konqueror/i' => 'Konqueror',
                            '/mobile/i'    => 'Handheld Browser'
                     );

    foreach ($browser_array as $regex => $value)
        if (preg_match($regex, $user_agent))
            $browser = $value;

    return $browser;
}
