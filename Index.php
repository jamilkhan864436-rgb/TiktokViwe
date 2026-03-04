<?php
// --- Configuration ---
$api_key = "Db99b6ad61a43f";
$api_url = "https://servercopy.com/api/v2";
$service_id = "12393";

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tiktok_link'])) {
    $link = $_POST['tiktok_link'];
    $post_data = [
        'key' => $api_key, 'action' => 'add', 'service' => $service_id, 'link' => $link, 'quantity' => 500
    ];
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
    $response = curl_exec($ch);
    curl_close($ch);
    $res_data = json_decode($response, true);
    if (isset($res_data['order'])) {
        $message = "<p style='color: #00f2ea; font-weight:bold;'>অর্ডার সফল হয়েছে! আইডি: " . $res_data['order'] . "</p>";
    } else {
        $message = "<p style='color: #ff0050; font-weight:bold;'>অর্ডার ব্যর্থ হয়েছে! আবার চেষ্টা করুন।</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TikTok Free Views - Black Herix</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #010101; color: white; font-family: 'Segoe UI', Roboto, sans-serif; display: flex; flex-direction: column; min-height: 100vh; }
        
        .header { padding: 15px; text-align: center; border-bottom: 1px solid #222; background: #010101; width: 100%; }
        .dev-info { color: #fe2c55; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; }

        .wrapper { width: 100%; max-width: 420px; margin: 20px auto; padding: 0 15px; flex-grow: 1; }
        
        .card { background: #121212; border-radius: 16px; padding: 25px; border: 1px solid #333; box-shadow: 0 10px 30px rgba(0,0,0,0.7); text-align: center; }
        
        .tiktok-logo { width: 50px; margin-bottom: 15px; }
        h2 { font-size: 22px; margin-bottom: 10px; font-weight: 800; color: #fff; }
        p.desc { font-size: 13px; color: #888; margin-bottom: 20px; }

        .ad-container { width: 100%; margin: 15px 0; background: #1a1a1a; border-radius: 10px; min-height: 90px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #222; }

        .counter-box { font-size: 36px; font-weight: 900; color: #fe2c55; margin: 10px 0; text-shadow: 0 0 10px rgba(254, 44, 85, 0.3); }
        .status-text { font-size: 14px; color: #00f2ea; margin-bottom: 15px; font-weight: bold; }

        input[type="text"] { width: 100%; padding: 15px; background: #262626; border: 1px solid #444; border-radius: 10px; color: white; margin-bottom: 15px; font-size: 15px; outline: none; transition: 0.3s; }
        input[type="text"]:focus { border-color: #fe2c55; box-shadow: 0 0 10px rgba(254, 44, 85, 0.2); }

        .btn { width: 100%; padding: 16px; background: #fe2c55; border: none; border-radius: 10px; color: white; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(254, 44, 85, 0.3); }
        .btn:disabled { background: #333; color: #777; cursor: not-allowed; box-shadow: none; }

        .footer { text-align: center; padding: 20px; margin-top: auto; }
        .footer a { color: #00f2ea; text-decoration: none; font-size: 14px; font-weight: bold; border: 1px solid #00f2ea; padding: 8px 20px; border-radius: 50px; transition: 0.3s; }
        .footer a:hover { background: #00f2ea; color: #000; }
        
        .hidden { display: none; }
        .timer-display { color: #ffcc00; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <div class="dev-info">DEVELOPER BY: BLACK HERIX</div>
        <div class="dev-info">POWERED BY: MIRJAPUR CYBER VENOM</div>
    </div>

    <div class="wrapper">
        <div class="card">
            <img src="https://cdn-icons-png.flaticon.com/512/3046/3046121.png" class="tiktok-logo" alt="TikTok">
            <h2>Get 500 Views</h2>
            <p class="desc">Complete the tasks to unlock free views</p>

            <?php if($message) echo $message; ?>

            <div id="ad-logic-area">
                <div class="status-text" id="status-label">অ্যাড বাকি আছে</div>
                <div class="counter-box" id="count-display">10</div>
                
                <div class="ad-container">
                    <script type="text/javascript">
                        atOptions = { 'key' : '0b5496f26a063df2ebb57040e1a1209f', 'format' : 'iframe', 'height' : 90, 'width' : 728, 'params' : {} };
                    </script>
                    <script type="text/javascript" src="https://www.highperformanceformat.com/0b5496f26a063df2ebb57040e1a1209f/invoke.js"></script>
                </div>

                <button class="btn" id="claim-btn" onclick="handleAdStep()">অ্যাড দেখুন</button>
            </div>

            <div id="order-area" class="hidden">
                <form method="POST" id="main-form">
                    <p class="status-text" style="color:#00f2ea;">কনগ্রাচুলেশন! এখন লিঙ্ক দিন</p>
                    <input type="text" name="tiktok_link" placeholder="TikTok Video Link (URL)" required>
                    <button type="submit" class="btn">অর্ডার সাবমিট করুন</button>
                </form>
            </div>

            <div id="cooldown-area" class="hidden">
                <p style="color: #fe2c55; margin-bottom:10px; font-weight:bold;">অপেক্ষা করুন...</p>
                <div class="counter-box" id="big-timer">05:00</div>
                <p class="desc">৫ মিনিট পর আবার ১০টি অ্যাড আসবে</p>
            </div>
        </div>

        <script src="https://pl28510942.effectivegatecpm.com/39/3c/7e/393c7e7eacac1a10dbb649e4b5bc54a3.js"></script>

        <div class="ad-container" style="margin-top:20px; border:none; background:transparent;">
            <script async="async" data-cfasync="false" src="https://pl28510948.effectivegatecpm.com/f090a29aa03655bed94f0ec31505de26/invoke.js"></script>
            <div id="container-f090a29aa03655bed94f0ec31505de26"></div>
        </div>
    </div>

    <div class="footer">
        <a href="https://https://https://t.me/+ngz1XdQWVPMxYWE1">Join Telegram Channel</a>
    </div>

    <script>
        let adsLeft = 10;
        const cooldownKey = 'next_session_time';

        function checkSession() {
            const nextTime = localStorage.getItem(cooldownKey);
            if (nextTime && Date.now() < nextTime) {
                startBigTimer(Math.floor((nextTime - Date.now()) / 1000));
            }
        }

        function handleAdStep() {
            // Open Ad in New Tab
            window.open("https://www.effectivegatecpm.com/x0dducz7?key=618fd46739e206ae16531ee7e9a28b0b", "_blank");
            
            let btn = document.getElementById('claim-btn');
            let status = document.getElementById('status-label');
            btn.disabled = true;
            
            // 7 Seconds Wait Logic
            let wait = 7;
            status.innerText = "অপেক্ষা করুন...";
            
            let waitInterval = setInterval(() => {
                btn.innerText = `অপেক্ষা করুন (${wait}s)`;
                wait--;
                if (wait < 0) {
                    clearInterval(waitInterval);
                    processFinish();
                }
            }, 1000);
        }

        function processFinish() {
            let btn = document.getElementById('claim-btn');
            let status = document.getElementById('status-label');
            
            adsLeft--;
            document.getElementById('count-display').innerText = adsLeft;
            
            if (adsLeft <= 0) {
                document.getElementById('ad-logic-area').classList.add('hidden');
                document.getElementById('order-area').classList.remove('hidden');
            } else {
                btn.disabled = false;
                btn.innerText = "পরবর্তী অ্যাড দেখুন";
                status.innerText = "অ্যাড বাকি আছে";
            }
        }

        document.getElementById('main-form').onsubmit = function() {
            // Set 5 Minutes Cooldown
            const finishTime = Date.now() + (5 * 60 * 1000);
            localStorage.setItem(cooldownKey, finishTime);
        };

        function startBigTimer(seconds) {
            document.getElementById('ad-logic-area').classList.add('hidden');
            document.getElementById('order-area').classList.add('hidden');
            document.getElementById('cooldown-area').classList.remove('hidden');

            let remaining = seconds;
            let timerInterval = setInterval(() => {
                let m = Math.floor(remaining / 60);
                let s = remaining % 60;
                document.getElementById('big-timer').innerText = `${m < 10 ? '0'+m : m}:${s < 10 ? '0'+s : s}`;
                
                if (--remaining < 0) {
                    clearInterval(timerInterval);
                    localStorage.removeItem(cooldownKey);
                    location.reload();
                }
            }, 1000);
        }

        window.onload = checkSession;
    </script>
</body>
</html>
