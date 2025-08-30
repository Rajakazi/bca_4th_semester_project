<?php
session_start();
include "config.php";

$logged_in = isset($_SESSION['user']);
$user_name = $logged_in ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>NB School</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* RESET & BASE */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f8f9fa;color:#333;transition:background 0.3s,color 0.3s;}
a{text-decoration:none;color:inherit;}

/* NAVBAR */
.navbar{
    display:flex;justify-content:space-between;align-items:center;
    padding:10px 30px;background:linear-gradient(90deg,#ffdd59,#fd79a8,#4b6cb7,#00b894, #ffdd59,rgb(241, 12, 20));
    color:#fff;border-radius:0px;box-shadow:0 5px 15px rgba(0,0,0,0.2);
    position:relative;z-index:10;transition:0.3s;flex-wrap:wrap;
    font-weight: 600;
}
.navbar .logo{display:flex;align-items:center;gap:10px;}
.navbar .logo img{height:40px;border-radius:30px;}
.navbar .nav-links{display:flex;align-items:center;gap:20px;flex-wrap:wrap;}
.navbar .nav-links a{padding:8px 15px;border-radius:6px;color:#fff;transition:0.3s;position:relative;}
.navbar .nav-links a::after{content:"";position:absolute;left:0;bottom:-5px;width:0%;height:2px;background:#ffdd59;transition:0.3s;}
.navbar .nav-links a:hover::after{width:100%;}
.navbar .nav-links a:hover{color:#ffdd59;}
.navbar .search-bar input{padding:6px 12px;border-radius:20px;border:none;outline:none;width:180px;transition:0.3s;}
.navbar .search-bar input:focus{width:250px;box-shadow:0 0 8px rgba(255,221,89,0.7);}

/* RIGHT CONTROLS */
.navbar .right-controls{display:flex;align-items:center;gap:10px;}
.navbar .right-controls button{
    padding:6px 12px;border-radius:20px;border:none;cursor:pointer;transition:0.3s;font-weight:600;
}
#langBtn{background:#00b894;color:#fff;}
#langBtn:hover{opacity:0.9;}
#brightnessBtn{background:#fd79a8;color:#fff;}
#brightnessBtn:hover{opacity:0.9;}
.navbar .profile-dropdown button{
    background:linear-gradient(90deg,#ff9a9e,#fad0c4);color:#fff;
}
.navbar .profile-dropdown button:hover{opacity:0.9;}
.navbar .profile-dropdown{position:relative;}
.navbar .profile-dropdown-content{display:none;position:absolute;right:0;top:45px;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,0.2);border-radius:10px;overflow:hidden;min-width:140px;z-index:100;}
.navbar .profile-dropdown-content a{display:block;padding:10px 15px;color:#333;transition:0.3s;}
.navbar .profile-dropdown-content a:hover{background:#f1f1f1;}
.navbar .profile-dropdown.active .profile-dropdown-content{display:block;}

/* SLIDER */
.slider-container{
    position:relative;width:100%;height:500px;margin-top:0;overflow:hidden;border-radius:0 0 0px 0px;box-shadow:0 5px 20px rgba(0,0,0,0.2);
}
.slides{display:flex;width:600%;height:100%;transition: transform 1s ease-in-out;}
.slides img{width:16.6666%;height:100%;object-fit:cover;border-radius:0 0 20px 20px;}
.slider-caption{
    position:absolute;bottom:25px;left:25px;color:#fff;font-size:32px;font-weight:700;text-shadow:2px 2px 10px rgba(0,0,0,0.7);transition:0.3s;
}

/* FOOTER */
footer{background:#182848;color:#fff;padding:25px;margin-top:800px;border-radius:15px;text-align:center;}
footer .social-icons{display:flex;justify-content:center;gap:20px;margin-top:10px;}
footer .social-icons a{color:#fff;font-size:22px;transition:0.3s;}
footer .social-icons a:hover{color:#ffdd59;}

/* DARK MODE */
body.dark-mode{background:#1c1c1c;color:#f0f0f0;}
body.dark-mode .navbar{background:linear-gradient(90deg,#000428,#004e92);}
body.dark-mode .nav-links a:hover::after{background:#ffdd59;}
body.dark-mode .slider-caption{text-shadow:2px 2px 10px rgba(0,0,0,0.9);}
body.dark-mode footer{background:#000428;}


/* SLIDER */
.slider-container{
    position:relative;width:100%;height:500px;margin-top:0;overflow:hidden;
    border-radius:0 0 0px 0px;box-shadow:0 5px 20px rgba(0,0,0,0.2);
}
.slides{display:flex;width:600%;height:100%;transition:transform 1s ease-in-out;}
.slides img{
    width:16.6666%;height:100%;object-fit:cover;
    border-radius:0 0 20px 20px;
}

/* Overlay */
.slider-container::after{
    content:"";position:absolute;top:0;left:0;width:100%;height:100%;
    background:rgba(0,0,0,0.45); /* semi transparent black */
    z-index:1;
}

/* Caption + Button */
.slider-caption{
    position:absolute;top:50%;left:50%;
    transform:translate(-50%,-50%);
    color:#fff;font-size:36px;font-weight:700;text-align:center;
    text-shadow:2px 2px 12px rgba(0,0,0,0.9);
    z-index:2; /* above overlay */
}
.slider-caption button{
    margin-top:15px;padding:10px 20px;font-size:16px;font-weight:600;
    border:none;border-radius:25px;cursor:pointer;
    background:linear-gradient(90deg,#ff9a9e,#fad0c4);color:#fff;
    box-shadow:0 4px 12px rgba(0,0,0,0.3);transition:0.3s;
}
.slider-caption button:hover{
    transform:scale(1.05);
    box-shadow:0 6px 15px rgba(0,0,0,0.4);
}

        .menu-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 20px;
            font-weight: 600;
        }

        .menu-items {
            display: flex;
            align-items: center;
        }

        .menu-item {
            position: relative;
            margin: 0 15px;
        }

        .menu-item a {
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            display: block;
            font-size: 14px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .menu-item a:hover {
            background: rgba(255,255,255,0.15);
            border-radius: 5px;
        }

        .dropdown-menu {
            position: relative;
        }
        .header-bar {
   
    padding: 10px 20px;
    width: 100%;
    position: relative;   /* ✅ normal flow मा रहने */
    margin: 30px auto;    /* तल space सहित center मा आउने */
   
    border-radius: 8px;

}
/* Header Bar over Slider */
.header-bar {
    margin: -60px auto 20px auto; /* slider माथि overlap गर्न negative margin */
   top: 50px;
    text-align: center;
    position: relative;
    z-index: 10;
}

        .dropdown-options {
            display: none;
            position: absolute;
            background: #1e40af;
            min-width: 140px;
            border-radius: 5px;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 3px 5px rgba(0,0,0,0.2);
        }

        .dropdown-options a {
            padding: 8px 12px;
            font-size: 13px;
            text-align: center;
        }

        .dropdown-menu:hover .dropdown-options {
            display: block;
        }

        .mobile-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-toggle span {
            width: 20px;
            height: 2px;
            background: white;
            margin: 2px 0;
            transition: all 0.3s ease;
        }

        /* Media Queries */
        @media screen and (max-width: 768px) {
            .mobile-toggle {
                display: flex;
                position: absolute;
                right: 20px;
                top: 50%;
                transform: translateY(-50%);
            }

            .menu-items {
                display: none;
                width: 100%;
                position: absolute;
                top: 50px;
                left: 0;
                background: #1e40af;
                flex-direction: column;
                padding: 15px 0;
            }

            .menu-items.active {
                display: flex;
            }

            .menu-item {
                margin: 8px 0;
                text-align: center;
            }

            .dropdown-options {
                position: static;
                background: #1e3a8a;
                width: 100%;
                transform: none;
                box-shadow: none;
            }

            .menu-container {
                justify-content: flex-start;
            }
        }

        @media screen and (max-width: 480px) {
            .menu-item a {
                font-size: 12px;
                padding: 5px 8px;
            }

            .dropdown-options a {
                font-size: 11px;
            }

            .header-bar {
                padding: 6px 0;
            }

            .mobile-toggle span {
                width: 18px;
                height: 2px;
            }
        }

/* Responsive caption */
@media(max-width:900px){
    .slider-caption{font-size:26px;}
}
@media(max-width:600px){
    .slider-caption{font-size:18px;}
    .slider-caption button{font-size:14px;padding:8px 16px;}
}

/* MEDIA QUERIES */
@media(max-width:1200px){
    .slider-container{height:450px;}
    .slider-caption{font-size:28px;}
}
@media(max-width:900px){
    .navbar{flex-direction:column;gap:10px;}
    .navbar .nav-links{justify-content:center;}
    .slider-container{height:350px;}
    .slider-caption{font-size:24px;}
}
@media(max-width:600px){
    .slider-container{height:250px;}
    .slider-caption{font-size:18px;}
    .navbar .search-bar input{width:120px;}
}
.header-bar {
    background: linear-gradient(135deg,#ffdd59, #1e3a8a, #3b82f6,rgb(214, 16, 125));
    padding: 6px 15px;   /* ✅ कम padding */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 50px;        /* ✅ text बराबर fixed height */
    position: relative;
    z-index: 10;
}

/* Menu items height align */
.menu-items {
    display: flex;
    align-items: center; /* ✅ vertically center */
    gap: 10px;
}


</style>
</head>
<body>

<div class="container">
<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
       <img src="img/45b390f095dd40154b9e56bc2ea57279.jpg" alt="">
        <h2>NB School</h2>
    </div>
    <div class="nav-links">
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Management</a>
        <a href="#">Communication</a>
        <a href="#">Contact</a>
    </div>
    <div class="search-bar">
        <input type="text" placeholder="Search...">
    </div>
    <div class="right-controls">
        <button id="langBtn">EN/NP</button>
        <button id="brightnessBtn">Light/Dark</button>
        <div class="profile-dropdown" id="profileDropdown">
        <button id="profileBtn">
    <?php echo $logged_in ? $user_name : "Guest"; ?> 
    <i class="fas fa-caret-down"></i>
</button>

            <div class="profile-dropdown-content">
                <a href="#">Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</div>

<!-- SLIDER -->
<div class="slider-container">
    <div class="slides" id="slides">
        <img src="img/00d1a25768eaeb2dfacd94b264c91da5.jpg" alt="Slide1">
        <img src="img/719a90835d81ee987e7a30312dd116fd.jpg" alt="Slide2">
        <img src="img/f77110f6eabc3c66973d8063ad501587.jpg" alt="Slide3">
        <img src="img/a661f7152f6571fdb4439fb36f72add6.jpg" alt="Slide4">
        <img src="img/c83de842411f089804e11cf856fe099d.jpg" alt="Slide5">
        <img src="img/bf6d2dad5fd0724d9f75639bdedb329b.jpg" alt="Slide6">
    </div>
    <div class="slider-caption" id="sliderCaption">Welcome to NB School</div>
</div>

<div class="slider-caption" id="sliderCaption">
        
        <button>Learn More</button>
    </div>

    
    <header class="header-bar">
        <div class="menu-container">
            <div class="menu-items">
                <div class="menu-item"><a href="home.php">Home</a></div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Teachers</a>
                    <div class="dropdown-options">
                        <a href="#">Teacher List</a>
                        <a href="#">Attendance</a>
                        <a href="#">Assign Subjects</a>
                    </div>
                </div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Students</a>
                    <div class="dropdown-options">
                        <a href="#">Student List</a>
                        <a href="#">Attendance</a>
                        <a href="#">Records</a>
                    </div>
                </div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Classes</a>
                    <div class="dropdown-options">
                        <a href="#">Timetable</a>
                        <a href="#">Subjects</a>
                        
                    </div>
                </div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Exams</a>
                    <div class="dropdown-options">
                        <a href="#">Exam Schedule</a>
                        <a href="#">Marksheet</a>
                        <a href="#">Results</a>
                    </div>
                </div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Library</a>
                    <div class="dropdown-options">
                        <a href="#">Books List</a>
                        <a href="#">Issue</a>
                        <a href="#">Return</a>
                    </div>
                </div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Meeting</a>
                    <div class="dropdown-options">
                        <a href="#">Schedule Meeting</a>
                        <a href="#">Parents Meeting</a>
                        <a href="#">Calendar View</a>
                    </div>
                </div>
                <div class="menu-item dropdown-menu">
                    <a href="#">Settings</a>
                    <div class="dropdown-options">
                        <a href="#">Management</a>
                        <a href="#">System Setting</a>
                        <a href="#"></a>
                    </div>
                </div>
            </div>
            <div class="mobile-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

<!-- FOOTER -->
<footer>
    <p>&copy; <?php echo date('Y'); ?> NB School. All rights reserved.</p>
    <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-google"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
    </div>
</footer>
</div>

<script>
   function handleLogin() {
      alert("Login button clicked!");
      // yaha login system ko code integrate garna milcha
    }

    function handleSignup() {
      alert("Sign Up button clicked!");
      // yaha signup system ko code integrate garna milcha
    }
// SLIDER AUTO
const slides = document.getElementById('slides');
const captions = [
    "Welcome to NB School",
    "Empowering Students",
    "Learn & Grow Every Day",
    "Excellence in Education",
    "Join Our Community",
    "Shaping the Future"
];
const captionText = document.getElementById('sliderCaption');
let index = 0;
function nextSlide(){
    index++;
    if(index>5) index=0;
    slides.style.transform = `translateX(-${index*16.6666}%)`;
    captionText.innerText = captions[index];
}
setInterval(nextSlide, 4000);

// LANGUAGE SWITCH
const langBtn = document.getElementById('langBtn');
langBtn.addEventListener('click', ()=>{
    const nav = document.querySelectorAll('.nav-links a');
    if(langBtn.innerText=="EN/NP"){
        langBtn.innerText="NP/EN";
        captionText.innerText="एनबी स्कूलमा स्वागत छ";
        nav[0].innerText="गृहपृष्ठ";
        nav[1].innerText="बारेमा";
        nav[2].innerText=" व्यवस्थापन";
        nav[3].innerText="अद्यावधिक";
        nav[4].innerText="सम्पर्क";
    } else {
        langBtn.innerText="EN/NP";
        captionText.innerText=captions[index];
        nav[0].innerText="Home";
        nav[1].innerText="About";
        nav[2].innerText="Management";
        nav[3].innerText="Update";
        nav[4].innerText="Contact";
    }
});

// PROFILE DROPDOWN
const profileBtn = document.getElementById('profileBtn');
const profileDropdown = document.getElementById('profileDropdown');
profileBtn.addEventListener('click', ()=>{profileDropdown.classList.toggle('active');});
window.addEventListener('click', e=>{
    if(!profileDropdown.contains(e.target)){profileDropdown.classList.remove('active');}
});

// BRIGHT/DARK MODE
const brightnessBtn = document.getElementById('brightnessBtn');
brightnessBtn.addEventListener('click', ()=>{document.body.classList.toggle('dark-mode');});

const mobileToggle = document.querySelector('.mobile-toggle');
        const menuItems = document.querySelector('.menu-items');

        mobileToggle.addEventListener('click', () => {
            menuItems.classList.toggle('active');
            mobileToggle.classList.toggle('toggle');
        });

        // Close mobile menu when clicking a link
        const menuLinks = document.querySelectorAll('.menu-items a');
        menuLinks.forEach(item => {
            item.addEventListener('click', () => {
                menuItems.classList.remove('active');
                mobileToggle.classList.remove('toggle');
            });
        });
</script>

</body>
</html>
