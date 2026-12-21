
<?php
session_start();
require_once "db.php";

$isLoggedIn = isset($_SESSION['user_id']);

$mediaResult = $conn->query(
    "SELECT id, title, description, media_type, file_name
     FROM smart_home_media ORDER BY created_at DESC"
);

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Homes | NEXA</title>
<link rel="stylesheet" href="css/style.css">

<style>
*{box-sizing:border-box}
body{margin:0;background:#080808;color:white;font-family:Arial,sans-serif}

/* FIXED NAVIGATION */
header{
    position:sticky;top:0;z-index:9999;
    width:100%;padding:15px 6%;
    background:rgba(8,8,8,.98);
    border-bottom:1px solid #d6b46a;
    display:flex;justify-content:space-between;
    align-items:center;gap:20px;
}
.logo a{
    color:#d6b46a;text-decoration:none;
    font-size:30px;font-weight:bold;letter-spacing:4px;
}
.logo span{display:block;color:white;font-size:9px;letter-spacing:2px}
nav{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:20px}
nav a{color:white;text-decoration:none;font-size:14px;white-space:nowrap}
nav a:hover{color:#d6b46a}
.logout-link{color:#d6b46a}

/* HERO */
.smart-hero{
    min-height:550px;padding:90px 8%;
    position:relative;overflow:hidden;
    display:flex;align-items:center;background:#000
}
.hero-video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.smart-hero:before{
    content:"";position:absolute;inset:0;
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.85))
}
.hero-content{position:relative;z-index:2;max-width:750px}
.smart-hero h1{color:#d6b46a;font-size:52px}
.smart-hero p{font-size:18px;line-height:1.8}

/* SECTIONS */
.smart-section{padding:75px 8%}
.section-heading{text-align:center;margin-bottom:45px}
.section-heading h2{color:#d6b46a;font-size:30px}
.section-heading p{color:#aaa;line-height:1.7}
.smart-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:28px
}
.smart-card{
    background:#171717;border:1px solid #594727;
    border-radius:10px;overflow:hidden;transition:.3s
}
.smart-card:hover{transform:translateY(-5px);border-color:#d6b46a}
.smart-card img,.smart-card video{
    width:100%;height:220px;object-fit:cover;display:block;background:#000
}
.smart-card img{cursor:pointer}
.smart-card-content{padding:25px}
.smart-card h3{color:#d6b46a;font-size:21px}
.smart-card p{color:#bbb;font-size:14px;line-height:1.8}
.no-media{
    text-align:center;color:#aaa;background:#171717;
    padding:35px;border:1px solid #594727
}

/* FULL SCREEN VIEWER */
.viewer{
    display:none;position:fixed;inset:0;z-index:999999;
    background:#000;width:100%;height:100%;
    align-items:center;justify-content:center
}
.viewer.active{display:flex}
.viewer img{
    max-width:100%;max-height:100%;object-fit:contain;
    user-select:none;cursor:grab;transform-origin:center;
    touch-action:none
}
.viewer video{width:100%;height:100%;object-fit:contain;background:#000}
.viewer-close,.viewer-prev,.viewer-next{
    position:absolute;background:transparent;border:0;cursor:pointer;z-index:10
}
.viewer-close{top:0;right:0;width:70px;height:70px}
.viewer-close:after{content:"✕";color:white;font-size:30px}
.viewer-prev,.viewer-next{top:0;height:100%;width:12%}
.viewer-prev{left:0}
.viewer-next{right:0}
.viewer-prev:after{content:"‹";color:white;font-size:55px}
.viewer-next:after{content:"›";color:white;font-size:55px}

/* CONTACT AND FOOTER */
.smart-cta{
    padding:70px 20px;text-align:center;
    background:#171717;border-top:1px solid #594727
}
.btn{
    display:inline-block;background:#d6b46a;color:#080808;
    padding:15px 32px;text-decoration:none;font-weight:bold;border-radius:5px
}
footer{
    background:#101010;padding:35px 20px;
    text-align:center;color:#999;line-height:1.8
}
footer h2{color:#d6b46a;letter-spacing:4px}

@media(max-width:800px){
    header{flex-direction:column;gap:12px}
    nav{gap:13px}
    nav a{font-size:13px}
    .smart-hero{min-height:400px;padding:60px 7%}
    .smart-hero h1{font-size:35px}
    .smart-hero p{font-size:15px}
    .smart-section{padding:50px 6%}
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <a href="index.php">NEXA</a>
        <span>NEXT GENERATION SMART LIFE</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="smart-homes.php">Smart Homes</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About</a>
        <a href="team.php">Our Team</a>
        <a href="contacts.php">Contact</a>
        <a href="cart.php">Cart</a>

        <?php if ($isLoggedIn): ?>
            <a href="my-orders.php">My Orders</a>
            <a href="logout.php" class="logout-link">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section class="smart-hero">
    <video class="hero-video" autoplay muted loop playsinline preload="auto">
        <source src="videos/smart_homes_advert.mp4" type="video/mp4">
    </video>

    <div class="hero-content">
        <h1>SMART HOMES</h1>
        <p>
            Transform your ordinary home into an intelligent
            living environment with NEXA smart technology.
            Experience comfort, convenience and modern innovation.
        </p>
    </div>
</section>

<section class="smart-section">
    <div class="section-heading">
        <h2>INTELLIGENT LIVING SOLUTIONS</h2>
        <p>Discover the technology that makes your home smarter.</p>
    </div>

    <div class="smart-grid">
        <div class="smart-card">
            <img src="images/lighting.jpg" alt="Smart lighting">
            <div class="smart-card-content">
                <h3>Smart Lighting</h3>
                <p>Control your home lighting with intelligent systems designed for convenience and efficiency.</p>
            </div>
        </div>

        <div class="smart-card">
            <img src="images/security.jpg" alt="Smart security">
            <div class="smart-card-content">
                <h3>Smart Security</h3>
                <p>Explore modern cameras, intelligent monitoring and connected security systems.</p>
            </div>
        </div>

        <div class="smart-card">
            <img src="images/curtains.jpg" alt="Automatic curtains">
            <div class="smart-card-content">
                <h3>Automatic Curtains</h3>
                <p>Experience convenient curtain control through modern home automation.</p>
            </div>
        </div>

        <div class="smart-card">
            <img src="images/temperature.jpg" alt="Smart temperature">
            <div class="smart-card-content">
                <h3>Smart Temperature</h3>
                <p>Manage your indoor environment using intelligent temperature control solutions.</p>
            </div>
        </div>
    </div>
</section>

<section class="smart-section">
    <div class="section-heading">
        <h2>OUR SMART HOMES GALLERY</h2>
        <p>Explore our latest smart home projects and installations.</p>
    </div>

    <div class="smart-grid">
        <?php if ($mediaResult && $mediaResult->num_rows > 0): ?>
            <?php while ($item = $mediaResult->fetch_assoc()): ?>
                <?php
                $mediaPath = "uploads/smart-homes/" .
                    rawurlencode(basename($item['file_name']));
                ?>

                <div class="smart-card">
                    <?php if ($item['media_type'] === "image"): ?>
                        <img src="<?php echo clean($mediaPath); ?>"
                             alt="<?php echo clean($item['title']); ?>"
                             class="gallery-media" data-type="image">

                    <?php elseif ($item['media_type'] === "video"): ?>
                        <video class="gallery-media" controls preload="metadata"
                               data-type="video"
                               data-fullsrc="<?php echo clean($mediaPath); ?>">
                            <source src="<?php echo clean($mediaPath); ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>

                    <div class="smart-card-content">
                        <h3><?php echo clean($item['title']); ?></h3>
                        <p><?php echo nl2br(clean($item['description'])); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-media">
                <h3>No Smart Homes Media Available</h3>
                <p>Our latest projects will appear here soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="viewer" id="viewer">
    <button class="viewer-close" onclick="closeViewer()" aria-label="Close"></button>
    <button class="viewer-prev" onclick="changeMedia(-1)" aria-label="Previous"></button>
    <button class="viewer-next" onclick="changeMedia(1)" aria-label="Next"></button>
    <img id="fullImage" src="" alt="" style="display:none">
    <video id="fullVideo" controls playsinline style="display:none"></video>
</div>

<section class="smart-cta">
    <div class="section-heading">
        <h2>READY FOR SMARTER LIVING?</h2>
        <p>Let NEXA introduce you to the next generation of smart life.</p>
        <br>
        <a href="contacts.php" class="btn">CONTACT NEXA</a>
    </div>
</section>

<footer>
    <h2>NEXA</h2>
    <p>Next Generation Smart Life</p>
    <p>Technology • Innovation • Smart Living</p>
    <p>&copy; <?php echo date("Y"); ?> NEXA. All Rights Reserved.</p>
</footer>

<script>
const mediaItems = Array.from(document.querySelectorAll('.gallery-media'));
const viewer = document.getElementById('viewer');
const fullImage = document.getElementById('fullImage');
const fullVideo = document.getElementById('fullVideo');

let currentIndex = 0;
let zoom = 1;
let offsetX = 0, offsetY = 0;
let dragging = false;
let startX = 0, startY = 0;

function updateImageTransform(){
    fullImage.style.transform =
        `translate(${offsetX}px,${offsetY}px) scale(${zoom})`;
}

function resetImageZoom(){
    zoom = 1;
    offsetX = 0;
    offsetY = 0;
    updateImageTransform();
}

function openMedia(index){
    if(!mediaItems.length) return;

    currentIndex = index;
    const item = mediaItems[index];

    viewer.classList.add('active');
    document.body.style.overflow = 'hidden';

    resetImageZoom();
    fullImage.style.display = 'none';
    fullVideo.style.display = 'none';

    fullVideo.pause();
    fullVideo.removeAttribute('src');
    fullVideo.load();

    if(item.dataset.type === 'image'){
        fullImage.src = item.src;
        fullImage.alt = item.alt;
        fullImage.style.display = 'block';
    }else{
        fullVideo.src = item.dataset.fullsrc || item.querySelector('source').src;
        fullVideo.style.display = 'block';
        fullVideo.load();
        fullVideo.play().catch(()=>{});
    }
}

mediaItems.forEach((item,index)=>{
    item.addEventListener('click',event=>{
        event.preventDefault();
        openMedia(index);
    });
});

function closeViewer(){
    viewer.classList.remove('active');
    fullVideo.pause();
    fullVideo.removeAttribute('src');
    fullVideo.load();
    fullImage.src = '';
    document.body.style.overflow = '';
    resetImageZoom();
}

function changeMedia(direction){
    if(!mediaItems.length) return;
    currentIndex = (currentIndex + direction + mediaItems.length) % mediaItems.length;
    openMedia(currentIndex);
}

function zoomIn(){
    zoom = Math.min(zoom + .25,5);
    updateImageTransform();
}

function zoomOut(){
    zoom = Math.max(zoom - .25,1);
    if(zoom === 1){offsetX=0;offsetY=0;}
    updateImageTransform();
}

viewer.addEventListener('wheel',event=>{
    if(!viewer.classList.contains('active') || fullImage.style.display==='none') return;
    event.preventDefault();
    event.deltaY < 0 ? zoomIn() : zoomOut();
},{passive:false});

fullImage.addEventListener('dblclick',()=>{
    zoom = zoom === 1 ? 2 : 1;
    if(zoom === 1){offsetX=0;offsetY=0;}
    updateImageTransform();
});

fullImage.addEventListener('pointerdown',event=>{
    if(zoom <= 1) return;
    dragging = true;
    startX = event.clientX-offsetX;
    startY = event.clientY-offsetY;
    fullImage.setPointerCapture(event.pointerId);
});

fullImage.addEventListener('pointermove',event=>{
    if(!dragging) return;
    offsetX = event.clientX-startX;
    offsetY = event.clientY-startY;
    updateImageTransform();
});

fullImage.addEventListener('pointerup',()=>dragging=false);
fullImage.addEventListener('pointercancel',()=>dragging=false);

document.addEventListener('keydown',event=>{
    if(!viewer.classList.contains('active')) return;
    if(event.key==='Escape') closeViewer();
    if(event.key==='ArrowRight') changeMedia(1);
    if(event.key==='ArrowLeft') changeMedia(-1);
    if(event.key==='+' || event.key==='=') zoomIn();
    if(event.key==='-') zoomOut();
});
</script>

</body>
</html>
